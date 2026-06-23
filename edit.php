<?php
include "db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, major=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['major'],
        $id
    ]);

    setMessage("Student updated successfully!");
    header("Location: index.php");
    exit;
}
?>

<h2>Edit Student</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $student['name'] ?>" required>
    <input type="email" name="email" value="<?= $student['email'] ?>" required>
    <input type="text" name="major" value="<?= $student['major'] ?>" required>
    <button type="submit">Update</button>
</form>