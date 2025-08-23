<?php
// notification.php: Simple notification center for user actions
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db_connect.php';
$userId = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8f9fa;">
  <div class="container mt-5">
    <h2 class="mb-4">Your Notifications</h2>
    <div id="notifList">
      <!-- Notifications will be loaded here by AJAX -->
    </div>
    <a href="index.php" class="btn btn-secondary mt-4">Back to Dashboard</a>
  </div>
  <script>
  function loadNotifications() {
    fetch('notification_ajax.php')
      .then(response => response.json())
      .then(data => {
        var notifList = document.getElementById('notifList');
        if (Array.isArray(data) && data.length > 0) {
          var html = '<ul class="list-group">';
          data.forEach(function(n) {
            html += '<li class="list-group-item">'
              + '<strong>' + n.actor + '</strong> ';
            if (n.type === 'like') {
              html += 'liked your post <a href="index.php#post' + n.post_id + '">"' + n.title + '"</a>';
            } else if (n.type === 'comment') {
              html += 'commented on your post <a href="index.php#post' + n.post_id + '">"' + n.title + '"</a>';
            }
            html += ' <span class="text-muted small ms-2">' + n.created_at + '</span>';
            html += '</li>';
          });
          html += '</ul>';
          notifList.innerHTML = html;
        } else {
          notifList.innerHTML = '<div class="alert alert-info">No notifications yet.</div>';
        }
      });
  }
  setInterval(loadNotifications, 5000); // Poll every 5 seconds
  loadNotifications();
  </script>
</body>
</html>
