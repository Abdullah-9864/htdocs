<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CodeLearn - Start Your IT Journey</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-poppins bg-gray-50">
  <!-- Navigation -->
  <header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <i class="fas fa-code text-2xl text-blue-600"></i>
        <h1 class="text-2xl font-bold text-gray-800">CodeLearn</h1>
      </div>
      <nav class="flex space-x-6">
        <a href="#" class="text-gray-600 hover:text-blue-600 transition">Home</a>
        <a href="#" class="text-gray-600 hover:text-blue-600 transition">Courses</a>
        <a href="#" class="text-gray-600 hover:text-blue-600 transition">About</a>
        <a href="#" class="text-gray-600 hover:text-blue-600 transition">Contact</a>
      </nav>
      <div class="flex space-x-4">
        <a href="login.php" class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition">Login</a>
        <a href="register.php" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Register</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-20">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-4xl md:text-5xl font-bold mb-6">Learn the Basics of <span class="text-yellow-300">HTML, CSS & JavaScript</span></h2>
      <p class="text-xl mb-8 max-w-2xl mx-auto">Start your IT journey with our simple, interactive, and effective courses. Perfect for beginners and aspiring developers.</p>
      <div class="flex justify-center space-x-4">
        <a href="#" class="px-6 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100 transition">Get Started</a>
        <a href="#" class="px-6 py-3 border-2 border-white rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">Watch Demo</a>
      </div>
      <!-- Hero Image (Optional) -->
      <div class="mt-12">
        <img src="https://via.placeholder.com/800x400/FFFFFF/000000?text=CodeLearn+Hero" alt="Learning illustration" class="rounded-lg shadow-2xl mx-auto max-w-4xl">
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-16 bg-white">
    <div class="container mx-auto px-6">
      <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Why Choose CodeLearn?</h3>
      <div class="grid md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="bg-gray-50 p-8 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="text-blue-600 mb-4">
            <i class="fas fa-laptop-code text-3xl"></i>
          </div>
          <h4 class="text-xl font-semibold mb-3 text-gray-800">Interactive Lessons</h4>
          <p class="text-gray-600">Learn by doing with hands-on exercises and real-world projects.</p>
        </div>
        <!-- Feature 2 -->
        <div class="bg-gray-50 p-8 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="text-blue-600 mb-4">
            <i class="fas fa-clock text-3xl"></i>
          </div>
          <h4 class="text-xl font-semibold mb-3 text-gray-800">Self-Paced Learning</h4>
          <p class="text-gray-600">Study at your own pace, anytime and anywhere.</p>
        </div>
        <!-- Feature 3 -->
        <div class="bg-gray-50 p-8 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="text-blue-600 mb-4">
            <i class="fas fa-certificate text-3xl"></i>
          </div>
          <h4 class="text-xl font-semibold mb-3 text-gray-800">Certification</h4>
          <p class="text-gray-600">Earn certificates to showcase your new skills.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Courses Section -->
  <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
      <h3 class="text-3xl font-bold text-center mb-12 text-gray-800">Our Courses</h3>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Course 1 -->
        <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="bg-blue-100 p-4 rounded-lg mb-4">
            <i class="fas fa-html5 text-3xl text-blue-600"></i>
          </div>
          <h4 class="text-xl font-semibold mb-2 text-gray-800">HTML Basics</h4>
          <p class="text-gray-600 mb-4">Learn the structure of web pages with HTML5.</p>
          <a href="#" class="text-blue-600 font-semibold hover:underline">Start Learning →</a>
        </div>
        <!-- Course 2 -->
        <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="bg-blue-100 p-4 rounded-lg mb-4">
            <i class="fas fa-css3-alt text-3xl text-blue-600"></i>
          </div>
          <h4 class="text-xl font-semibold mb-2 text-gray-800">CSS Styling</h4>
          <p class="text-gray-600 mb-4">Master the art of styling with CSS3 and Flexbox.</p>
          <a href="#" class="text-blue-600 font-semibold hover:underline">Start Learning →</a>
        </div>
        <!-- Course 3 -->
        <div class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition">
          <div class="bg-blue-100 p-4 rounded-lg mb-4">
            <i class="fas fa-js text-3xl text-blue-600"></i>
          </div>
          <h4 class="text-xl font-semibold mb-2 text-gray-800">JavaScript Fundamentals</h4>
          <p class="text-gray-600 mb-4">Bring your pages to life with JavaScript.</p>
          <a href="#" class="text-blue-600 font-semibold hover:underline">Start Learning →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-16">
    <div class="container mx-auto px-6 text-center">
      <h3 class="text-3xl font-bold mb-6">Ready to Start Learning?</h3>
      <p class="text-xl mb-8 max-w-2xl mx-auto">Join thousands of students who are already building their future with CodeLearn.</p>
      <a href="register.php" class="px-6 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100 transition">Sign Up Now</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-12">
    <div class="container mx-auto px-6">
      <div class="grid md:grid-cols-4 gap-8">
        <div>
          <div class="flex items-center space-x-2 mb-4">
            <i class="fas fa-code text-2xl text-blue-400"></i>
            <h4 class="text-xl font-bold">CodeLearn</h4>
          </div>
          <p class="text-gray-400">Your gateway to mastering web development from scratch.</p>
        </div>
        <div>
          <h5 class="text-lg font-semibold mb-4">Quick Links</h5>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition">Home</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Courses</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">About Us</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Contact</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-lg font-semibold mb-4">Resources</h5>
          <ul class="space-y-2">
            <li><a href="#" class="text-gray-400 hover:text-white transition">Blog</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Tutorials</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">FAQs</a></li>
            <li><a href="#" class="text-gray-400 hover:text-white transition">Support</a></li>
          </ul>
        </div>
        <div>
          <h5 class="text-lg font-semibold mb-4">Connect With Us</h5>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
      </div>
      <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
        <p>&copy; 2023 CodeLearn by LogicBin. All rights reserved.</p>
      </div>
    </div>
  </footer>
</body>
</html>
