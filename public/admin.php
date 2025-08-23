<?php
// admin.php: Admin dashboard
session_start();
require_once '../config/db_connect.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/login.php');
    exit;
}
$userCount = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$postCount = $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(120deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; margin: 0; }
    .admin-card { background: #fff; border-radius: 1.5rem; box-shadow: 0 8px 32px 0 rgba(31,38,135,0.15); padding: 2rem; color: #222; margin-top: 3rem; }
    .stat { font-size: 1.2rem; margin-bottom: 1rem; }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="admin-card text-center">
          <h2>Admin Dashboard</h2>
          <div class="stat">Total Users: <?= $userCount ?></div>
          <div class="stat">Total Posts: <?= $postCount ?></div>
          <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
