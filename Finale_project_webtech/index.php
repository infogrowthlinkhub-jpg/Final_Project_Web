<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: Dashboard.php");
    exit();
}

// Check for logout message
$message = $_GET['message'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniTask - Student Task Management Platform</title>
  <link rel="stylesheet" href="assets/css/Styles.css">
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar">
    <div class="navbar-container">
      <a href="index.php" class="navbar-brand">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        UniTask
      </a>
      <ul class="navbar-menu">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="Login.php">Login</a></li>
        <li><a href="signup_process.php" class="btn btn-primary btn-sm">Sign Up</a></li>
      </ul>
    </div>
  </nav>

  <?php if ($message): ?>
  <div class="alert-banner">
    <div class="container">
      <div class="alert alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <?php echo htmlspecialchars($message); ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <div class="hero-badge">
        <span>✨ For University Students</span>
      </div>
      <h1 class="hero-title">
        Organize Your Academic Life
        <span class="gradient-text">Effortlessly</span>
      </h1>
      <p class="hero-description">
        UniTask helps you manage individual tasks and group projects with ease. 
        Stay on top of deadlines, collaborate with teammates, and achieve academic success.
      </p>
      <div class="hero-buttons">
        <a href="signup_process.php" class="btn btn-primary btn-lg">
          Get Started Free
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="#features" class="btn btn-outline btn-lg">
          Learn More
        </a>
      </div>
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-number">1000+</div>
          <div class="stat-label">Active Students</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">5000+</div>
          <div class="stat-label">Tasks Completed</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">500+</div>
          <div class="stat-label">Group Projects</div>
        </div>
      </div>
    </div>
    <div class="hero-image">
      <div class="floating-card card-1">
        <div class="card-icon">✓</div>
        <div class="card-text">Task Completed!</div>
      </div>
      <div class="floating-card card-2">
        <div class="card-icon">📊</div>
        <div class="card-text">85% Progress</div>
      </div>
      <div class="floating-card card-3">
        <div class="card-icon">👥</div>
        <div class="card-text">4 Team Members</div>
      </div>
      <div class="hero-illustration">
        <svg viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="50" y="50" width="300" height="200" rx="10" fill="#2563eb" opacity="0.1"/>
          <rect x="70" y="80" width="100" height="15" rx="5" fill="#2563eb"/>
          <rect x="70" y="110" width="150" height="15" rx="5" fill="#7c3aed"/>
          <rect x="70" y="140" width="120" height="15" rx="5" fill="#10b981"/>
          <circle cx="320" cy="100" r="30" fill="#f59e0b" opacity="0.2"/>
          <circle cx="320" cy="100" r="20" fill="#f59e0b"/>
        </svg>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="features-section">
    <div class="container">
      <div class="section-header">
        <h2>Everything You Need to Succeed</h2>
        <p>Powerful features designed specifically for university students</p>
      </div>
      
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
          </div>
          <h3>Task Management</h3>
          <p>Create, organize, and track your personal academic tasks with ease. Set priorities and deadlines to stay on schedule.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <h3>Group Collaboration</h3>
          <p>Work seamlessly with your team. Assign tasks, track progress, and ensure everyone stays aligned on group projects.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <h3>Progress Tracking</h3>
          <p>Visualize your productivity with intuitive dashboards. Monitor completion rates and identify areas for improvement.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3>Deadline Management</h3>
          <p>Never miss a due date again. Set reminders and organize tasks by priority to manage your time effectively.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <h3>Secure & Private</h3>
          <p>Your data is encrypted and secure. We prioritize your privacy with industry-standard security measures.</p>
        </div>

        <div class="feature-card">
          <div class="feature-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
          </div>
          <h3>Mobile Friendly</h3>
          <p>Access your tasks anywhere, anytime. Our responsive design works perfectly on all your devices.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="cta-content">
      <h2>Ready to Transform Your Academic Experience?</h2>
      <p>Join thousands of students who are already using UniTask to stay organized and achieve their goals.</p>
      <a href="signup_process.php" class="btn btn-primary btn-lg">
        Create Your Free Account
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-section">
        <h4>UniTask</h4>
        <p>Empowering students to achieve academic excellence through better organization and collaboration.</p>
      </div>
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="Login.php">Login</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h4>Contact</h4>
        <ul>
          <li>Email: support@unitask.edu</li>
          <li>Phone: +233 123 456 789</li>
          <li>Ashesi University Campus</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 UniTask | Created by Team TaskMasters - Fannareme, Malika, Moctar & Peter</p>
    </div>
  </footer>

</body>
</html>