<?php
// like.php: Show all users who liked a post
session_start();
require_once '../config/db_connect.php';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($postId <= 0) {
    die('Invalid post ID.');
}
$post = $conn->query("SELECT * FROM posts WHERE id = $postId")->fetch_assoc();
if (!$post) {
    die('Post not found.');
}
$likes = $conn->query("SELECT users.username, likes.created_at FROM likes JOIN users ON likes.user_id = users.id WHERE likes.post_id = $postId ORDER BY likes.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Likes for <?= htmlspecialchars($post['title']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="card mb-4">
      <div class="card-body">
        <h3>Users who liked: <?= htmlspecialchars($post['title']) ?></h3>
        <?php
          $likeCount = $conn->query("SELECT COUNT(*) as cnt FROM likes WHERE post_id = $postId")->fetch_assoc()['cnt'];
          $liked = false;
          if (isset($_SESSION['user_id'])) {
            $liked = $conn->query("SELECT 1 FROM likes WHERE post_id = $postId AND user_id = " . $_SESSION['user_id'])->fetch_assoc();
          }
        ?>
        <form method="POST" action="like.php?id=<?= $postId ?>" style="display:inline;">
          <input type="hidden" name="like_post_id" value="<?= $postId ?>">
          <button type="submit" class="btn btn-sm <?= $liked ? 'btn-success' : 'btn-outline-success' ?> mb-3">
            <?= $liked ? 'Unlike' : 'Like' ?> (<?= $likeCount ?>)
          </button>
        </form>
        <ul class="list-group">
          <?php while ($like = $likes->fetch_assoc()): ?>
            <li class="list-group-item">
              <strong><?= htmlspecialchars($like['username']) ?></strong>
              <span class="text-muted small">liked at <?= $like['created_at'] ?></span>
            </li>
          <?php endwhile; ?>
        </ul>
        <a href="profile.php?id=<?= $post['user_id'] ?>" class="btn btn-secondary mt-3">Back to Profile</a>
      </div>
    </div>
  </div>
</body>
<?php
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
    header("Location: like.php?id=$likePostId");
    exit;
}
?>
</html>
