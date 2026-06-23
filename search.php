<?php
include "db.php";

$keyword = $_GET['q'] ?? '';

$students = [];

if ($keyword) {
    $stmt = $pdo->prepare("
        SELECT * FROM students 
        WHERE name LIKE ? OR email LIKE ? OR major LIKE ?
    ");
    $stmt->execute(["%$keyword%", "%$keyword%", "%$keyword%"]);
    $students = $stmt->fetchAll();
}
?>

<h2>Search Students</h2>

<form method="GET">
    <input type="text" name="q" placeholder="Search..." value="<?= $keyword ?>">
    <button type="submit">Search</button>
</form>

<table>
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Major</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr>
        <td><?= $s['id'] ?></td>
        <td><?= $s['name'] ?></td>
        <td><?= $s['email'] ?></td>
        <td><?= $s['major'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="index.php">Back</a>