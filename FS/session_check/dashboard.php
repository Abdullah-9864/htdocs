<?php
session_start();

// If session not found, block access
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['username']; ?></p>

<a href="logout.php">Logout</a>

</body>
</html>
