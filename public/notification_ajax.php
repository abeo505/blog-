<?php
// notification_ajax.php: Return unseen notifications for AJAX polling
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
$notifications = $conn->query("SELECT n.*, u.username, p.title FROM notifications n JOIN users u ON n.actor_id = u.id JOIN posts p ON n.post_id = p.id WHERE n.user_id = $userId AND n.seen = 0 ORDER BY n.created_at DESC LIMIT 10");
$data = [];
while ($n = $notifications->fetch_assoc()) {
    $msg = '';
    if ($n['type'] == 'like') {
        $msg = "<strong>" . htmlspecialchars($n['username']) . "</strong> liked your post <a href='index.php#post" . $n['post_id'] . "'>\"" . htmlspecialchars($n['title']) . "\"</a>";
    } elseif ($n['type'] == 'comment') {
        $msg = "<strong>" . htmlspecialchars($n['username']) . "</strong> commented on your post <a href='index.php#post" . $n['post_id'] . "'>\"" . htmlspecialchars($n['title']) . "\"</a>";
    }
    $data[] = [
        'id' => $n['id'],
        'msg' => $msg,
        'created_at' => $n['created_at']
    ];
}
// Mark as seen
$conn->query("UPDATE notifications SET seen = 1 WHERE user_id = $userId AND seen = 0");
echo json_encode($data);
