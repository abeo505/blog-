<?php
// profile.php: User public profile page
session_start();
require_once '../config/db_connect.php';
$userId = isset($_GET['id']) ? intval($_GET['id']) : ($_SESSION['user_id'] ?? 0);
$user = $conn->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();
if (!$user) {
    die('User not found.');
}
$posts = $conn->query("SELECT * FROM posts WHERE user_id = $userId ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile: <?= htmlspecialchars($user['username']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8f9fa;">
  <div class="container mt-5">
    <div class="card mb-4">
      <div class="card-body">
        <h2><?= htmlspecialchars($user['username']) ?>'s Profile</h2>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? 'N/A') ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($user['role'] ?? 'user') ?></p>
        <p><strong>Joined:</strong> <?= $user['created_at'] ?? 'N/A' ?></p>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']): ?>
          <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h4>Posts by <?= htmlspecialchars($user['username']) ?></h4>
        <?php while ($post = $posts->fetch_assoc()): ?>
          <?php
            $likeCount = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = " . $post['id'])->fetch_assoc()['cnt'];
            $liked = false;
            if (isset($_SESSION['user_id'])) {
              $liked = $conn->query("SELECT 1 FROM likes WHERE post_id = " . $post['id'] . " AND user_id = " . $_SESSION['user_id'])->fetch_assoc();
            }
          ?>
          <div class="border rounded p-2 mb-3">
            <h5><?= htmlspecialchars($post['title']) ?></h5>
            <div class="text-muted small mb-1">Posted on <?= $post['created_at'] ?></div>
            <?php if (!empty($post['photo'])): ?>
              <img src="<?= htmlspecialchars($post['photo']) ?>" alt="Post Photo" class="img-fluid rounded mb-2" style="max-height:150px;object-fit:cover;">
            <?php endif; ?>
            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
            <form method="POST" action="profile.php?id=<?= $user['id'] ?>#post<?= $post['id'] ?>" style="display:inline;">
              <input type="hidden" name="like_post_id" value="<?= $post['id'] ?>">
              <button type="submit" class="btn btn-sm <?= $liked ? 'btn-success' : 'btn-outline-success' ?>">
                <?= $liked ? 'Unlike' : 'Like' ?> (<?= $likeCount ?>)
              </button>
            </form>
            <a href="comment.php?id=<?= $post['id'] ?>" class="btn btn-outline-secondary btn-sm">Comments</a>
          </div>
        <?php endwhile; ?>
<?php
// ...existing code...
// Handle like/unlike
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_post_id']) && isset($_SESSION['user_id'])) {
    $likePostId = intval($_POST['like_post_id']);
    $userId = $_SESSION['user_id'];
    $liked = $conn->query("SELECT 1 FROM likes WHERE post_id = $likePostId AND user_id = $userId")->fetch_assoc();
    if ($liked) {
        $conn->query("DELETE FROM likes WHERE post_id = $likePostId AND user_id = $userId");
    } else {
        $conn->query("INSERT IGNORE INTO likes (post_id, user_id) VALUES ($likePostId, $userId)");
    }
    // Redirect to avoid resubmission
    header("Location: profile.php?id=$userId#post$likePostId");
    exit;
}
?>
      </div>
    </div>
    <a href="index.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
</body>
</html>
