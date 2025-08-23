<?php
// admin.php: Blog admin dashboard
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
require_once '../config/db_connect.php';
// Get stats
$userCount = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
$postCount = $conn->query("SELECT COUNT(*) as cnt FROM posts")->fetch_assoc()['cnt'];
$commentCount = $conn->query("SELECT COUNT(*) as cnt FROM comments")->fetch_assoc()['cnt'];
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 10");
$posts = $conn->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 10");
$comments = $conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id ORDER BY comments.created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8f9fa;">
  <div class="container mt-5">
    <h2 class="mb-4">Admin Dashboard</h2>
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Users</h5>
            <p class="card-text display-6"><?= $userCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Posts</h5>
            <p class="card-text display-6"><?= $postCount ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Comments</h5>
            <p class="card-text display-6"><?= $commentCount ?></p>
          </div>
        </div>
      </div>
    </div>
    <h4>Recent Users</h4>
    <ul class="list-group mb-4">
      <?php while ($u = $users->fetch_assoc()): ?>
        <li class="list-group-item">ID: <?= $u['id'] ?> | <?= htmlspecialchars($u['username']) ?> | <?= $u['role'] ?? 'user' ?></li>
      <?php endwhile; ?>
    </ul>
    <h4>Recent Posts</h4>
    <ul class="list-group mb-4">
      <?php while ($p = $posts->fetch_assoc()): ?>
        <li class="list-group-item">ID: <?= $p['id'] ?> | <?= htmlspecialchars($p['title']) ?> | User ID: <?= $p['user_id'] ?></li>
      <?php endwhile; ?>
    </ul>
    <h4>Recent Comments</h4>
    <ul class="list-group mb-4">
      <?php while ($c = $comments->fetch_assoc()): ?>
        <li class="list-group-item">ID: <?= $c['id'] ?> | <?= htmlspecialchars($c['username']) ?>: <?= htmlspecialchars($c['content']) ?></li>
      <?php endwhile; ?>
    </ul>
    <a href="../public/index.php" class="btn btn-secondary">Back to Dashboard</a>
  </div>
</body>
</html>
