<?php
// delete_profile.php: Delete user account
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
// Delete user and all their posts/comments
$conn->query("DELETE FROM users WHERE id = $userId");
// Destroy session and redirect
session_destroy();
header('Location: login.php');
exit;
