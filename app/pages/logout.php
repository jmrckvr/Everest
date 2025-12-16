<?php
include '../config/auth.php';

// Logout the user
$auth->logout();

// Redirect to login page
header('Location: /Login');
exit();
