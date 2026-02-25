<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

// Get current time in Karachi (PKT)
date_default_timezone_set('Asia/Karachi');
$currentTime = date('h:i A');
$currentDate = date('l, F j, Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard - CodeLearn by LogicBin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #2563eb;
      --secondary-color: #1e40af;
      --accent-color: #3b82f6;
      --text-color: #1f2937;
      --light-text: #6b7280;
      --background: #f9fafb;
      --card-bg: #ffffff;
      --pakistan-green: #006600;
    }

    * {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: var(--background);
      color: var(--text-color);
      line-height: 1.6;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: white;
      padding: 1rem 2rem;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      display: flex;
      align-items: center;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-color);
    }

    .logo i {
      margin-right: 0.5rem;
      color: var(--pakistan-green);
    }

    .pakistan-flag {
      display: inline-block;
      width: 24px;
      height: 16px;
      margin-left: 0.5rem;
      background: linear-gradient(to right, var(--pakistan-green) 33%, white 33%, white 66%, var(--pakistan-green) 66%);
      position: relative;
      vertical-align: middle;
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

    .user-greeting {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: var(--primary-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
    }

    .welcome-message {
      margin: 2rem 0;
    }

    .welcome-message h1 {
      font-size: 2rem;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }

    .welcome-message p {
      color: var(--light-text);
      font-size: 1.1rem;
    }

    .time-date {
      color: var(--light-text);
      font-size: 0.9rem;
      margin-left: auto;
    }

    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }

    .card {
      background-color: var(--card-bg);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }

    .card-title {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--text-color);
    }

    .card-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
    }

    .card-html {
      background-color: #e34c26;
    }

    .card-css {
      background-color: #264de4;
    }

    .card-js {
      background-color: #f7df1e;
      color: black;
    }

    .card-projects {
      background-color: var(--pakistan-green);
    }

    .card-value {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .card-description {
      color: var(--light-text);
      font-size: 0.9rem;
    }

    .course-progress {
      margin: 2rem 0;
    }

    .progress-title {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 1rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .progress-bar {
      height: 10px;
      background-color: #e5e7eb;
      border-radius: 5px;
      margin-bottom: 1rem;
      overflow: hidden;
    }

    .progress-fill {
      height: 100%;
      background-color: var(--primary-color);
      border-radius: 5px;
    }

    .progress-stats {
      display: flex;
      justify-content: space-between;
      font-size: 0.9rem;
      color: var(--light-text);
    }

    .quick-links {
      margin: 2rem 0;
    }

    .quick-links h2 {
      font-size: 1.3rem;
      margin-bottom: 1rem;
      color: var(--text-color);
    }

    .links-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
    }

    .link-card {
      background-color: var(--card-bg);
      padding: 1.2rem;
      border-radius: 8px;
      text-align: center;
      transition: transform 0.2s, box-shadow 0.2s;
      border: 1px solid #e5e7eb;
    }

    .link-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border-color: var(--primary-color);
    }

    .link-icon {
      font-size: 1.5rem;
      color: var(--primary-color);
      margin-bottom: 0.5rem;
    }

    .link-text {
      font-weight: 500;
      color: var(--text-color);
    }

    .announcements {
      margin: 2rem 0;
      background-color: var(--card-bg);
      padding: 1.5rem;
      border-radius: 12px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .announcements h2 {
      font-size: 1.3rem;
      margin-bottom: 1rem;
      color: var(--text-color);
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .announcement-item {
      padding: 1rem;
      border-left: 4px solid var(--primary-color);
      margin-bottom: 1rem;
      background-color: #f3f4f6;
      border-radius: 0 8px 8px 0;
    }

    .announcement-title {
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .announcement-date {
      font-size: 0.8rem;
      color: var(--light-text);
    }

    footer {
      margin-top: 3rem;
      padding: 1.5rem;
      text-align: center;
      color: var(--light-text);
      border-top: 1px solid #e5e7eb;
    }

    .logout-btn {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      background-color: #ef4444;
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: background-color 0.2s;
    }

    .logout-btn:hover {
      background-color: #dc2626;
    }

    @media (max-width: 768px) {
      .container {
        padding: 1rem;
      }

      .dashboard-cards {
        grid-template-columns: 1fr;
      }

      .welcome-message h1 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <i class="fas fa-code"></i>
      CodeLearn<span class="pakistan-flag"></span>
    </div>
    <div class="user-greeting">
      <div class="user-avatar">
        <?php echo strtoupper(substr($_SESSION['user']['name'], 0, 1)); ?>
      </div>
      <div class="time-date">
        <div><?php echo $currentTime; ?></div>
        <div><?php echo $currentDate; ?></div>
      </div>
    </div>
  </header>

  <div class="container">
    <div class="welcome-message">
      <h1>Assalamu Alaikum, <?php echo htmlspecialchars(explode(' ', $_SESSION['user']['name'])[0]); ?>!</h1>
      <p>Welcome to your CodeLearn student dashboard. Let's continue your learning journey.</p>
    </div>

    <div class="dashboard-cards">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">HTML Progress</h3>
          <div class="card-icon card-html">
            <i class="fab fa-html5"></i>
          </div>
        </div>
        <div class="card-value">75%</div>
        <p class="card-description">Complete the basics to unlock advanced modules</p>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">CSS Progress</h3>
          <div class="card-icon card-css">
            <i class="fab fa-css3-alt"></i>
          </div>
        </div>
        <div class="card-value">60%</div>
        <p class="card-description">Master styling with our interactive lessons</p>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">JavaScript Progress</h3>
          <div class="card-icon card-js">
            <i class="fab fa-js-square"></i>
          </div>
        </div>
        <div class="card-value">45%</div>
        <p class="card-description">Bring your pages to life with JS</p>
      </div>

      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Your Projects</h3>
          <div class="card-icon card-projects">
            <i class="fas fa-project-diagram"></i>
          </div>
        </div>
        <div class="card-value">3</div>
        <p class="card-description">Projects completed so far</p>
      </div>
    </div>

    <div class="course-progress">
      <div class="progress-title">
        <h2>Current Course Progress</h2>
        <span>Web Development Fundamentals</span>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" style="width: 65%;"></div>
      </div>
      <div class="progress-stats">
        <span>65% Complete</span>
        <span>18/28 lessons</span>
      </div>
    </div>

    <div class="quick-links">
      <h2>Quick Links</h2>
      <div class="links-grid">
        <a href="courses.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-book"></i>
          </div>
          <div class="link-text">Your Courses</div>
        </a>
        <a href="assignments.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-tasks"></i>
          </div>
          <div class="link-text">Assignments</div>
        </a>
        <a href="quizzes.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-question-circle"></i>
          </div>
          <div class="link-text">Take a Quiz</div>
        </a>
        <a href="certificates.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-certificate"></i>
          </div>
          <div class="link-text">Your Certificates</div>
        </a>
        <a href="community.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="link-text">Student Community</div>
        </a>
        <a href="support.html" class="link-card">
          <div class="link-icon">
            <i class="fas fa-headset"></i>
          </div>
          <div class="link-text">Get Support</div>
        </a>
      </div>
    </div>

    <div class="announcements">
      <h2>
        <i class="fas fa-bullhorn"></i>
        Important Announcements
      </h2>
      <div class="announcement-item">
        <div class="announcement-title">New JavaScript Course Available</div>
        <p>We've just launched our advanced JavaScript course with projects tailored for Pakistani market needs.</p>
        <div class="announcement-date">Posted on June 15, 2023</div>
      </div>
      <div class="announcement-item">
        <div class="announcement-title">Ramadan Timing Adjustments</div>
        <p>During Ramadan, our support hours will be adjusted to 10 AM - 4 PM Pakistan Time.</p>
        <div class="announcement-date">Posted on March 20, 2023</div>
      </div>
      <div class="announcement-item">
        <div class="announcement-title">LogicBin Career Fair 2023</div>
        <p>Join our annual career fair on December 10th in Lahore. Meet top tech employers in Pakistan.</p>
        <div class="announcement-date">Posted on November 1, 2023</div>
      </div>
    </div>
  </div>

  <button class="logout-btn" onclick="window.location.href='../logout.php'">
    <i class="fas fa-sign-out-alt"></i>
    Logout
  </button>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> CodeLearn by LogicBin. Serving students across Pakistan.</p>
  </footer>

  <script>
    // Simple greeting based on time of day
    document.addEventListener('DOMContentLoaded', function() {
      const hour = new Date().getHours();
      let greeting = 'Assalamu Alaikum';

      if (hour < 12) {
        greeting = 'Assalamu Alaikum - Good Morning';
      } else if (hour < 17) {
        greeting = 'Assalamu Alaikum - Good Afternoon';
      } else {
        greeting = 'Assalamu Alaikum - Good Evening';
      }

      const welcomeMessage = document.querySelector('.welcome-message h1');
      welcomeMessage.textContent = greeting + ', ' + welcomeMessage.textContent.split(', ')[1];
    });
  </script>
</body>
</html>
