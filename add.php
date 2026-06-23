<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $pdo->prepare("INSERT INTO students (name, email, major) VALUES (?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['major']
    ]);

    setMessage("Student added successfully!");
    header("Location: index.php");
    exit;
}
?>

<h2>Add Student</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="major" placeholder="Major" required>
    <button type="submit">Save</button>
</form>