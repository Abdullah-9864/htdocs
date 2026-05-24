<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header('Location: login.php');
    // exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h1>Dashboard</h1>
    <p>Welcome, <b><?php echo $_SESSION['username']; ?></b>!</p>

    <hr>

    <h2>Session Info:</h2>
    <p>You are logged in as: <b><?php echo $_SESSION['username']; ?></b></p>

    <hr>

    <h2>Database Info:</h2>
    <?php
        $query = "SELECT * FROM users";
        $result = mysqli_query($conn, $query);
        while($row = mysqli_fetch_assoc($result)){
            echo "ID: " . $row['id'] . " | ";
            echo "Username: " . $row['username'] . "<br>";
        }
    ?>

    <hr>

    <a href="index.php">Home</a> | 
    <a href="logout.php">Logout</a>

</body>
</html>