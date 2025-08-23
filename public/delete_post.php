<?php
// delete_post.php: Delete a blog post
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user_id'];
if ($postId > 0) {
    // Only allow user to delete their own post
    $post = $conn->query("SELECT * FROM posts WHERE id = $postId AND user_id = $userId")->fetch_assoc();
    if ($post) {
        // Delete photo file if exists
        if (!empty($post['photo']) && file_exists($post['photo'])) {
            unlink($post['photo']);
        }
        $conn->query("DELETE FROM posts WHERE id = $postId AND user_id = $userId");
    }
}
header('Location: index.php');
exit;
