<?php
// login.php: Login page and handler
session_start();
require_once '../config/db_connect.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result && $row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid password.';
        }
    } else {
        $error = 'User not found.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login & Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="public/css/auth.css">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      margin: 0;
    }
    .card {
      background: #fff;
      border-radius: 1.5rem;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
      padding: 2rem;
      color: #222;
    }
    button {
      padding: 0.75rem;
      background: linear-gradient(90deg, #2575fc 0%, #11998e 100%);
      color: #fff;
      border: none;
      border-radius: 1rem;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(17,153,142,0.15);
      transition: background 0.3s, box-shadow 0.3s;
    }
    button:hover {
      background: linear-gradient(90deg, #11998e 0%, #2575fc 100%);
      box-shadow: 0 4px 16px rgba(17,153,142,0.25);
    }
  </style>
</head>
<body>
  <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row w-100 justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card p-4 shadow-sm">
          <?php if ($error): ?>
            <div class="alert alert-danger text-center"> <?= $error ?> </div>
          <?php endif; ?>
          <div id="login-form">
            <h2 class="text-center mb-4">Login</h2>
            <form method="POST" action="login.php">
              <div class="mb-3">
                <input type="text" class="form-control" name="username" placeholder="Username" required>
              </div>
              <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="switch-link text-center mt-3">Don't have an account? <a href="registration.php">Register</a></div>
          </div>
          <div id="register-form" style="display:none;">
            <h2 class="text-center mb-4">Register</h2>
            <form method="POST" action="registration.php">
              <div class="mb-3">
                <input type="text" class="form-control" name="username" placeholder="Username" required>
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
              </div>
              <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
              </div>
              <button type="submit" class="btn btn-success w-100">Register</button>
            </form>
            <div class="switch-link text-center mt-3" id="to-login">Already have an account? Login</div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="public/js/auth.js"></script>
</body>
</html>
