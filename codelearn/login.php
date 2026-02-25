<?php
session_start();
include 'connect.php'; // Ensure this file contains your DB connection

$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id();
                $_SESSION['user'] = $user;

                // Redirect based on user role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: admin.php");
                        exit;
                    case 'instructor':
                        header("Location: instructor.php");
                        exit;
                    default:
                        header("Location: student.php");
                        exit;
                }
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "Invalid email or password.";
        }
    } else {
        $message = "Please enter both email and password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - CodeLearn by LogicBin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      font-family: 'Poppins', sans-serif;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #f5f7fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 1.5rem;
      color: #2d3748;
      font-weight: 600;
    }

    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      color: #4299e1;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .logo i {
      margin-right: 0.5rem;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      font-size: 1rem;
    }

    input[type="submit"] {
      width: 100%;
      padding: 0.75rem;
      background-color: #4299e1;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    input[type="submit"]:hover {
      background-color: #3182ce;
    }

    .error-message {
      color: #e53e3e;
      margin-bottom: 1rem;
      font-size: 0.9rem;
    }

    .footer-link {
      margin-top: 1.5rem;
      font-size: 0.9rem;
      color: #718096;
    }

    .footer-link a {
      color: #4299e1;
      text-decoration: none;
    }

    .footer-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="logo">
      <i class="fas fa-code"></i>
      <span>CodeLearn</span>
    </div>
    <h2>Login to Your Account</h2>

    <?php if ($message): ?>
      <p class="error-message"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <input
        type="email"
        name="email"
        placeholder="Enter your email"
        value="<?php echo htmlspecialchars($email); ?>"
        required
      /><br />
      <input
        type="password"
        name="password"
        placeholder="Enter your password"
        required
      /><br /><br />
      <input type="submit" value="Login" />

      <div class="footer-link">
        Don't have an account? <a href="register.php">Register</a>
      </div>
    </form>
  </div>

  <!-- Font Awesome for the logo icon -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
