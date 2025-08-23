<?php
// registration.php: Registration page and handler
require_once '../config/db_connect.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $exists = $conn->query("SELECT id FROM users WHERE username='$username' OR email='$email'");
    if ($exists && $exists->num_rows > 0) {
        $error = 'Username or email already exists.';
    } else {
        $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql)) {
            $success = 'Registration successful. <a href=\"login.php\">Login here</a>.';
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
  <title>Register</title>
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
          <?php if ($success): ?>
            <div class="alert alert-success text-center"> <?= $success ?> </div>
          <?php endif; ?>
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
          <div class="switch-link text-center mt-3">
            Already have an account? <a href="login.php">Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
