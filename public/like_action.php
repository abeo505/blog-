<?php
// like_action.php: AJAX handler for like/unlike
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
if (!isset($_POST['post_id'])) {
    echo json_encode(['error' => 'No post id']);
    exit;
}
$postId = intval($_POST['post_id']);
$liked = $conn->query("SELECT 1 FROM likes WHERE post_id = $postId AND user_id = $userId")->fetch_assoc();
if ($liked) {
    $conn->query("DELETE FROM likes WHERE post_id = $postId AND user_id = $userId");
    $isLiked = false;
} else {
    $conn->query("INSERT IGNORE INTO likes (post_id, user_id) VALUES ($postId, $userId)");
    $isLiked = true;
}
$likeCount = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = $postId")->fetch_assoc()['cnt'];
echo json_encode([
    'success' => true,
    'liked' => $isLiked,
    'likeCount' => $likeCount
]);
