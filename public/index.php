<?php
// index.php: User dashboard after login
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
$user = $conn->query("SELECT username FROM users WHERE id = $userId")->fetch_assoc();
$username = $user ? $user['username'] : 'User';
$posts = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");

$userId = $_SESSION['user_id'];
$user = $conn->query("SELECT username FROM users WHERE id = $userId")->fetch_assoc();
$username = $user ? $user['username'] : 'User';
$posts = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");

// Like system modularization
require_once 'like_system.php';

// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_content'], $_POST['post_id'])) {
    $commentContent = $conn->real_escape_string($_POST['comment_content']);
    $commentPostId = intval($_POST['post_id']);
    if (!empty($commentContent) && $commentPostId > 0) {
        $conn->query("INSERT INTO comments (post_id, user_id, content) VALUES ($commentPostId, $userId, '$commentContent')");
    }
}
// Handle like/unlike modularly
handle_like_action($conn, $userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f8f9fa;
      min-height: 100vh;
      margin: 0;
    }
    .dashboard-card {
      background: #fff;
      border-radius: 1.5rem;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
      padding: 2rem;
      color: #222;
      margin-top: 3rem;
    }
    .logout-btn {
      background: linear-gradient(90deg, #2575fc 0%, #11998e 100%);
      color: #fff;
      border: none;
      border-radius: 1rem;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(17,153,142,0.15);
      transition: background 0.3s, box-shadow 0.3s;
      padding: 0.75rem 2rem;
    }
    .logout-btn:hover {
      background: linear-gradient(90deg, #11998e 0%, #2575fc 100%);
      box-shadow: 0 4px 16px rgba(17,153,142,0.25);
    }
  </style>
</head>
<body style="background:#f8f9fa;">
  <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Blog Dashboard</a>
      <div class="d-flex align-items-center ms-auto">
        <span class="me-3 fw-bold">Logged in as: <a href="profile.php?id=<?= $userId ?>" class="text-decoration-none"><?= htmlspecialchars($username) ?></a></span>
        <div class="me-3 position-relative">
          <a href="notification.php" id="notifBell" class="btn btn-light position-relative" title="Notifications">
            <span class="bi bi-bell" style="font-size:1.5em;"></span>
            <span id="notifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
          </a>
        </div>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="dashboard-card text-center mb-4">
          <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
          <p>You are successfully logged in.</p>
        </div>
        <h3 class="mb-3">Recent Posts</h3>
        <a href="create_post.php" class="btn btn-success mb-4">Create New Post</a>
        <?php while ($post = $posts->fetch_assoc()): ?>
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title"> <?= htmlspecialchars($post['title']) ?> </h5>
              <h6 class="card-subtitle mb-2 text-muted">By <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?> </h6>
              <?php if (!empty($post['photo'])): ?>
                <img src="<?= htmlspecialchars($post['photo']) ?>" alt="Post Photo" class="img-fluid rounded mb-2" style="max-height:200px;object-fit:cover;">
              <?php endif; ?>
              <p class="card-text"> <?= nl2br(htmlspecialchars($post['content'])) ?> </p>
              <?php if ($userId && $post['user_id'] != $userId): ?>
                <button type="button" class="btn btn-sm btn-outline-danger like-btn" 
                  data-post-id="<?= $post['id'] ?>"
                  data-liked="<?= $conn->query("SELECT 1 FROM likes WHERE post_id = " . $post['id'] . " AND user_id = " . $userId)->fetch_assoc() ? '1' : '0' ?>">
                  <span class="like-icon" style="font-size:1.2em;vertical-align:middle;">
                    <?= $conn->query("SELECT 1 FROM likes WHERE post_id = " . $post['id'] . " AND user_id = " . $userId)->fetch_assoc() ? '&#10084;&#65039;' : '&#9825;' ?>
                  </span>
                  <span class="like-count">
                    <?= $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = " . $post['id'])->fetch_assoc()['cnt'] ?>
                  </span>
                </button>
              <?php endif; ?>
<script>
// Like/unlike AJAX
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.like-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var postId = btn.getAttribute('data-post-id');
      var formData = new FormData();
      formData.append('post_id', postId);
      fetch('like_action.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          btn.setAttribute('data-liked', data.liked ? '1' : '0');
          btn.className = 'btn btn-sm ' + (data.liked ? 'btn-danger' : 'btn-outline-danger') + ' like-btn';
          btn.querySelector('.like-icon').innerHTML = data.liked ? '&#10084;&#65039;' : '&#9825;';
          btn.querySelector('.like-count').textContent = data.likeCount;
        }
      });
    });
  });
});
</script>
</body>
<?php

?>
              <?php if ($post['user_id'] == $userId): ?>
                <a href="edit_post.php?id=<?= $post['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                <a href="delete_post.php?id=<?= $post['id'] ?>" class="btn btn-danger btn-sm ms-2" onclick="return confirm('Are you sure you want to delete this post?');">Delete</a>
              <?php endif; ?>
              <a href="comment.php?id=<?= $post['id'] ?>" class="btn btn-outline-secondary btn-sm ms-2">Comments</a>
              <a href="like.php?id=<?= $post['id'] ?>" class="btn btn-link btn-sm">See who liked</a>

              <!-- Comments Section -->
              <hr>
              <h6 class="mb-2">Comments:</h6>
              <?php
                $showAll = isset($_GET['show_all']) && $_GET['show_all'] == $post['id'];
                if ($showAll) {
                  $comments = $conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = " . $post['id'] . " ORDER BY comments.created_at ASC");
                } else {
                  $comments = $conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = " . $post['id'] . " ORDER BY comments.created_at ASC LIMIT 3");
                }
                $totalComments = $conn->query("SELECT COUNT(*) as cnt FROM comments WHERE post_id = " . $post['id'])->fetch_assoc()['cnt'];
                while ($comment = $comments->fetch_assoc()):
              ?>
                <div class="border rounded p-2 mb-2 bg-light">
                  <strong><?= htmlspecialchars($comment['username']) ?>:</strong>
                  <span><?= nl2br(htmlspecialchars($comment['content'])) ?></span>
                  <div class="text-muted small"><?= $comment['created_at'] ?></div>
                </div>
              <?php endwhile; ?>
              <?php if (!$showAll && $totalComments > 3): ?>
                <a href="index.php?show_all=<?= $post['id'] ?>#post<?= $post['id'] ?>" class="btn btn-link">Show all comments (<?= $totalComments ?>)</a>
              <?php elseif ($showAll && $totalComments > 3): ?>
                <a href="index.php#post<?= $post['id'] ?>" class="btn btn-link">Show less</a>
              <?php endif; ?>
              <!-- Add Comment Form -->
              <form method="POST" action="index.php#post<?= $post['id'] ?>" class="mt-2">
                <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                <div class="input-group">
                  <input type="text" name="comment_content" class="form-control" placeholder="Add a comment..." required>
                  <button type="submit" class="btn btn-outline-primary">Comment</button>
                </div>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
  <script>
// Notification AJAX polling and list display
setInterval(fetchNotifications, 5000); // Poll every 5 seconds
fetchNotifications();
</script>
</body>
</html>
