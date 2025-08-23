<?php
// edit_profile.php: Edit user profile
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();
if (!$user) {
    die('User not found.');
}
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    if (empty($username) || empty($email)) {
        $error = 'Username and email are required.';
    } else {
        $sql = "UPDATE users SET username='$username', email='$email' WHERE id='$userId'";
        if ($conn->query($sql)) {
            $success = 'Profile updated successfully.';
            $user = $conn->query("SELECT * FROM users WHERE id = $userId")->fetch_assoc();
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
  <title>Edit Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="card">
      <div class="card-body">
        <h2>Edit Profile</h2>
        <?php if ($error): ?>
          <div class="alert alert-danger"> <?= $error ?> </div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success"> <?= $success ?> </div>
        <?php endif; ?>
        <form method="POST" action="edit_profile.php">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username" value="<?= htmlspecialchars($user['username']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" required>
          </div>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
        <form method="POST" action="delete_profile.php" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.');">
          <button type="submit" class="btn btn-danger mt-3">Delete Account</button>
        </form>
        <a href="profile.php?id=<?= $userId ?>" class="btn btn-secondary mt-3">Back to Profile</a>
      </div>
    </div>
  </div>
</body>
</html>
