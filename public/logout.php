<?php
// logout.php: Log out user and redirect to login page
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
