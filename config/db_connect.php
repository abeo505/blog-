<?php
// db_connect.php: Database connection for dona
$host = 'localhost';
$user = 'root';
$password = '';
$db = 'dona';
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
?>
