<?php
// create_post.php: Create a new blog post
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $userId = $_SESSION['user_id'];
    $photoPath = '';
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
        $sql = "INSERT INTO posts (user_id, title, content, photo) VALUES ('$userId', '$title', '$content', '$photoPath')";
        if ($conn->query($sql)) {
            $success = 'Post created successfully.';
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
  <title>Create Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8f9fa; min-height: 100vh; margin: 0; }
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
          <h2 class="text-center mb-4">Create New Post</h2>
          <?php if ($error): ?>
            <div class="alert alert-danger text-center"> <?= $error ?> </div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success text-center"> <?= $success ?> </div>
          <?php endif; ?>
          <form method="POST" action="create_post.php" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="photo" class="form-label">Photo (optional):</label>
              <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" name="title" placeholder="Post Title" required>
            </div>
            <div class="mb-3">
              <textarea class="form-control" name="content" rows="6" placeholder="Post Content" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Create Post</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
