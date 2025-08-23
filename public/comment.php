<?php
// comment.php: Standalone comment system for a single post
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user_id'];
$post = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = $postId")->fetch_assoc();
if (!$post) {
    die('Post not found.');
}
// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new comment
    if (isset($_POST['comment_content']) && !isset($_POST['edit_comment_id'])) {
        $commentContent = $conn->real_escape_string($_POST['comment_content']);
        if (!empty($commentContent)) {
            $conn->query("INSERT INTO comments (post_id, user_id, content) VALUES ($postId, $userId, '$commentContent')");
        }
    }
    // Edit comment
    if (isset($_POST['edit_comment_id'], $_POST['edit_comment_content'])) {
        $editCommentId = intval($_POST['edit_comment_id']);
        $editCommentContent = $conn->real_escape_string($_POST['edit_comment_content']);
        // Only allow owner to edit
        $check = $conn->query("SELECT * FROM comments WHERE id = $editCommentId AND user_id = $userId")->fetch_assoc();
        if ($check && !empty($editCommentContent)) {
            $conn->query("UPDATE comments SET content = '$editCommentContent' WHERE id = $editCommentId");
        }
    }
}
// Handle delete comment
if (isset($_GET['delete_comment'])) {
    $deleteCommentId = intval($_GET['delete_comment']);
    // Only allow owner to delete
    $check = $conn->query("SELECT * FROM comments WHERE id = $deleteCommentId AND user_id = $userId")->fetch_assoc();
    if ($check) {
        $conn->query("DELETE FROM comments WHERE id = $deleteCommentId");
        header("Location: comment.php?id=$postId");
        exit;
    }
}
// Fetch comments
$showAll = isset($_GET['show_all']) && $_GET['show_all'] == $postId;
if ($showAll) {
    $comments = $conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = $postId ORDER BY comments.created_at ASC");
} else {
    $comments = $conn->query("SELECT comments.*, users.username FROM comments JOIN users ON comments.user_id = users.id WHERE comments.post_id = $postId ORDER BY comments.created_at ASC LIMIT 3");
}
$totalComments = $conn->query("SELECT COUNT(*) as cnt FROM comments WHERE post_id = $postId")->fetch_assoc()['cnt'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comments for <?= htmlspecialchars($post['title']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="card mb-4">
      <div class="card-body">
        <h3><?= htmlspecialchars($post['title']) ?></h3>
        <h6 class="text-muted">By <?= htmlspecialchars($post['username']) ?> on <?= $post['created_at'] ?></h6>
        <?php if (!empty($post['photo'])): ?>
          <img src="<?= htmlspecialchars($post['photo']) ?>" alt="Post Photo" class="img-fluid rounded mb-2" style="max-height:200px;object-fit:cover;">
        <?php endif; ?>
        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <h5>Comments</h5>
        <?php while ($comment = $comments->fetch_assoc()): ?>
          <div class="border rounded p-2 mb-2 bg-light">
            <strong><?= htmlspecialchars($comment['username']) ?>:</strong>
            <?php if (isset($_GET['edit_comment']) && $_GET['edit_comment'] == $comment['id'] && $comment['user_id'] == $userId): ?>
              <form method="POST" action="comment.php?id=<?= $postId ?>">
                <input type="hidden" name="edit_comment_id" value="<?= $comment['id'] ?>">
                <div class="input-group mb-2">
                  <input type="text" name="edit_comment_content" class="form-control" value="<?= htmlspecialchars($comment['content']) ?>" required>
                  <button type="submit" class="btn btn-success">Save</button>
                  <a href="comment.php?id=<?= $postId ?>" class="btn btn-secondary">Cancel</a>
                </div>
              </form>
            <?php else: ?>
              <span><?= nl2br(htmlspecialchars($comment['content'])) ?></span>
              <div class="text-muted small"><?= $comment['created_at'] ?></div>
              <?php if ($comment['user_id'] == $userId): ?>
                <div class="mt-1">
                  <a href="comment.php?id=<?= $postId ?>&edit_comment=<?= $comment['id'] ?>" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                  <a href="comment.php?id=<?= $postId ?>&delete_comment=<?= $comment['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this comment?');">Delete</a>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
        <?php if (!$showAll && $totalComments > 3): ?>
          <a href="comment.php?id=<?= $postId ?>&show_all=<?= $postId ?>" class="btn btn-link">Show all comments (<?= $totalComments ?>)</a>
        <?php elseif ($showAll && $totalComments > 3): ?>
          <a href="comment.php?id=<?= $postId ?>" class="btn btn-link">Show less</a>
        <?php endif; ?>
        <form method="POST" action="comment.php?id=<?= $postId ?>" class="mt-3">
          <div class="input-group">
            <input type="text" name="comment_content" class="form-control" placeholder="Add a comment..." required>
            <button type="submit" class="btn btn-outline-primary">Comment</button>
          </div>
        </form>
      </div>
    </div>
    <a href="index.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
  </div>
</body>
</html>
