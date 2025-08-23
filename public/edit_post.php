<?php
// edit_post.php: Edit an existing blog post
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$error = '';
$success = '';
$postId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$userId = $_SESSION['user_id'];
$post = $conn->query("SELECT * FROM posts WHERE id = $postId AND user_id = $userId")->fetch_assoc();
if (!$post) {
    die('Post not found or you do not have permission to edit this post.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $photoPath = $post['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $photoTmp = $_FILES['photo']['tmp_name'];
        $photoName = basename($_FILES['photo']['name']);
        $targetDir = '../uploads/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $targetFile = $targetDir . uniqid() . '_' . $photoName;
        if (move_uploaded_file($photoTmp, $targetFile)) {
            $photoPath = $targetFile;
        } else {
            $error = 'Photo upload failed.';
        }
    }
    if (empty($title) || empty($content)) {
        $error = 'Title and content are required.';
    } else {
        $sql = "UPDATE posts SET title='$title', content='$content', photo='$photoPath' WHERE id='$postId' AND user_id='$userId'";
        if ($conn->query($sql)) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; margin: 0; }
    .card { background: #fff; border-radius: 1.5rem; box-shadow: 0 8px 32px 0 rgba(31,38,135,0.15); padding: 2rem; color: #222; margin-top: 3rem; }
    button { padding: 0.75rem; background: linear-gradient(90deg, #2575fc 0%, #11998e 100%); color: #fff; border: none; border-radius: 1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(17,153,142,0.15); transition: background 0.3s, box-shadow 0.3s; }
    button:hover { background: linear-gradient(90deg, #11998e 0%, #2575fc 100%); box-shadow: 0 4px 16px rgba(17,153,142,0.25); }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <h2 class="text-center mb-4">Edit Post</h2>
          <?php if ($error): ?>
            <div class="alert alert-danger text-center"> <?= $error ?> </div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success text-center"> <?= $success ?> </div>
          <?php endif; ?>
          <form method="POST" action="edit_post.php?id=<?= $postId ?>" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="photo" class="form-label">Photo (optional):</label>
              <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
              <?php if (!empty($post['photo'])): ?>
                <div class="mt-2">
                  <img src="<?= str_replace('..', '.', $post['photo']) ?>" alt="Current Photo" class="img-fluid rounded" style="max-height:150px;object-fit:cover;">
                  <div class="text-muted small">Current photo</div>
                </div>
              <?php endif; ?>
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($post['title']) ?>" placeholder="Post Title" required>
            </div>
            <div class="mb-3">
              <textarea class="form-control" name="content" rows="6" placeholder="Post Content" required><?= htmlspecialchars($post['content']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Post</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
