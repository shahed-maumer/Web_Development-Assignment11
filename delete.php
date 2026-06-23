<?php
include "db.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
$stmt->execute([$id]);

setMessage("Student deleted successfully!", "error");
header("Location: index.php");
exit;
?>