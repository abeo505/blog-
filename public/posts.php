<?php
// posts.php: List all posts for users
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$posts = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Posts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(120deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; margin: 0; }
    .post-card { background: #fff; border-radius: 1rem; box-shadow: 0 4px 16px rgba(31,38,135,0.10); padding: 1.5rem; margin-bottom: 2rem; }
    .post-title { font-size: 1.5rem; font-weight: 600; }
    .post-meta { color: #888; font-size: 0.95rem; margin-bottom: 1rem; }
  </style>
</head>
<body style="background:#f8f9fa;">
  <div class="container py-5">
    <h2 class="mb-4">All Posts</h2>
    <?php while ($post = $posts->fetch_assoc()): ?>
      <div class="post-card">
        <div class="post-title"> <?= htmlspecialchars($post['title']) ?> </div>
        <div class="post-meta">By <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?> </div>
        <div><?= nl2br(htmlspecialchars($post['content'])) ?></div>
      </div>
    <?php endwhile; ?>
  </div>
</body>
</html>
