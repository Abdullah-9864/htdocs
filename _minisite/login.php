<?php
session_start();
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
    } else {
        $error = "Wrong username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Login Page</h1>

    <?php if(isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validate()">
        <label>Username:</label>
        <input type="text" id="username" name="username"> <br><br>
        <label>Password:</label>
        <input type="password" id="password" name="password"> <br><br>
        <button type="submit">Login</button>
    </form>

    <!-- JavaScript added here -->
    <script>
        function validate() {
            let username = document.getElementById('username').value;
            let password = document.getElementById('password').value;

            if(username == '' || password == '') {
                alert('Please fill all fields!');
                return false;  // stop form from submitting
            }
            return true;  // allow form to submit
        }
    </script>

</body>
</html>