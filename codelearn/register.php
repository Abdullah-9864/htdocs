<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - CodeLearn by LogicBin</title>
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
      background-image: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
    }

    .register-container {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 450px;
      text-align: center;
    }

    .logo {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      color: #2563eb;
      font-size: 1.5rem;
      font-weight: 700;
    }

    .logo i {
      margin-right: 0.5rem;
    }

    .welcome-text {
      color: #4b5563;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }

    .form-group {
      text-align: left;
      margin-bottom: 1rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #374151;
      font-weight: 500;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="tel"] {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.2s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="tel"]:focus {
      border-color: #2563eb;
      outline: none;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .password-strength {
      font-size: 0.8rem;
      color: #6b7280;
      margin-top: 0.25rem;
      text-align: left;
    }

    input[type="submit"] {
      width: 100%;
      padding: 0.75rem;
      background-color: #2563eb;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
      margin-top: 0.5rem;
    }

    input[type="submit"]:hover {
      background-color: #1d4ed8;
    }

    .footer-link {
      margin-top: 1.5rem;
      font-size: 0.9rem;
      color: #6b7280;
    }

    .footer-link a {
      color: #2563eb;
      text-decoration: none;
      font-weight: 500;
    }

    .footer-link a:hover {
      text-decoration: underline;
    }

    .pakistan-flag {
      display: inline-block;
      margin-left: 0.5rem;
      width: 20px;
      height: 13px;
      background: linear-gradient(to right, #006600 33%, white 33%, white 66%, #006600 66%);
      position: relative;
    }

    .pakistan-flag::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 3 2"><path fill="white" d="M0 0h3v2H0z"/><path fill="%23006600" d="M0 0h1.2v2H0z"/><path fill="white" d="M1.2 0H3v.8H1.2zM1.2 1.2H3V2H1.2z"/><path fill="%23006600" d="M1.8 0h.6v.4H1.8zM1.8.8h.6v.4H1.8zM1.2 0h.6v.4H1.2zM1.2.8h.6v.4H1.2z"/></svg>');
      background-size: contain;
    }

    .phone-input {
      display: flex;
      align-items: center;
    }

    .country-code {
      padding: 0.75rem;
      background-color: #f3f4f6;
      border: 1px solid #d1d5db;
      border-radius: 6px 0 0 6px;
      border-right: none;
      color: #6b7280;
    }

    .phone-number {
      flex: 1;
      border-radius: 0 6px 6px 0;
    }

    .terms-text {
      font-size: 0.8rem;
      color: #6b7280;
      margin: 1rem 0;
      text-align: left;
    }

    .terms-text a {
      color: #2563eb;
    }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="logo">
      <i class="fas fa-code"></i>
      <span>CodeLearn<span class="pakistan-flag"></span></span>
    </div>
    <p class="welcome-text">Create your account to start learning with CodeLearn</p>

    <form action="register_process.php" method="POST">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required placeholder="Abdullah Shahid">
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" required placeholder="abdullah@example.com">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="8" placeholder="Minimum 8 characters">
        <p class="password-strength">Use 8 or more characters with a mix of letters, numbers & symbols</p>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <div class="phone-input">
          <span class="country-code">+92</span>
          <input type="tel" id="phone" name="phone" class="phone-number" required placeholder="3XXXXXXXXXX" pattern="[0-9]{10}" title="10-digit Pakistani phone number without leading zero">
        </div>
      </div>

      <div class="terms-text">
        <input type="checkbox" id="terms" name="terms" required>
        <label for="terms">I agree to CodeLearn's <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
      </div>

      <input type="submit" value="Create Account">

      <div class="footer-link">
        Already have an account? <a href="login.php">Login</a>
      </div>
    </form>
  </div>

  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
