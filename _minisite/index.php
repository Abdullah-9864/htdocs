<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini Site</title>
</head>
<body>

    <h1>Welcome to Mini Site!</h1>
    <p>This is the home page.</p>

    <?php if(isset($_SESSION['username'])): ?>
        <p>You are logged in as: <b><?php echo $_SESSION['username']; ?></b></p>
        <a href="dashboard.php">Go to Dashboard</a> | 
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <p>You are not logged in.</p>
        <a href="login.php">Login</a>
    <?php endif; ?>

</body>
</html>