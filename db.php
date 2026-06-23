<?php
session_start();

$host = "localhost";
$dbname = "student_system";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function setMessage($msg, $type = "success") {
    $_SESSION['message'] = $msg;
    $_SESSION['type'] = $type;
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        echo "<div class='alert {$_SESSION['type']}'>".$_SESSION['message']."</div>";
        unset($_SESSION['message']);
    }
}
?>