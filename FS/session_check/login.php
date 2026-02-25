<?php
session_start();

// Create session data
$_SESSION['username'] = "Abdullah";
$_SESSION['logged_in'] = true;

// Redirect to dashboard
header("Location: dashboard.php");
exit;
?>
