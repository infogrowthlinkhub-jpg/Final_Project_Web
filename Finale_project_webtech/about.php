<?php
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$userName = $_SESSION['user_name'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - UniTask</title>
  <link rel="stylesheet" href="assets/css/Styles.css">
  <link rel="stylesheet" href="assets/css/about.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar">
    <div class="navbar-container">
      <a href="<?php echo $isLoggedIn ? 'Dashboard.php' : 'index.php'; ?>" class="navbar-brand">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        UniTask
      </a>
      <ul class="navbar-menu">
        <?php if ($isLoggedIn): ?>
          <li><a href="Dashboard.php">Dashboard</a></li>
          <li><a href="task-manager.php">Tasks</a></li>
          <li><a href="group_project.php">Projects</a></li>
          <li><a href="about.php" class="active">About</a></li>
          <li>
            <div class="user-dropdown">
              <button class="user-button">
                <div class="user-avatar"><?php echo strtoupper(substr($userName, 0, 1)); ?></div>
                <span><?php echo htmlspecialchars($userName); ?></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M6 9l6 6 6-6"/>
                </svg>
              </button>
              <div class="dropdown-menu">
                <a href="logout.php">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
                  </svg>
                  Logout
                </a>
              </div>
            </div>
          </li>
        <?php else: ?>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php" class="active">About</a></li>
          <li><a href="Login.php">Login</a></li>
          <li><a href="signup_process.php" class="btn btn-primary btn-sm">Sign Up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="about-hero">
    <div class="container">
      <h1>About UniTask</h1>
      <p>Empowering students to achieve academic excellence through better organization</p>
    </div>
  </section>

  <!-- Story Section -->
  <section class="about-section">
    <div class="container">
      <div class="content-grid">
        <div class="content-text">
          <h2>Our Story</h2>
          <p>
            UniTask was born from a simple observation: university students struggle to manage 
            multiple assignments, projects, and deadlines simultaneously. As students ourselves, 
            we experienced the stress of juggling coursework, group projects, and personal commitments.
          </p>
          <p>
            We created UniTask to solve this problem—a platform designed specifically for students, 
            by students. Our goal is to make academic life simpler by providing intuitive tools 
            for task management and team collaboration.
          </p>
        </div>
        <div class="content-image">
          <div class="image-placeholder">
            <svg width="100%" height="100%" viewBox="0 0 400 300" fill="none">
              <rect width="400" height="300" fill="url(#gradient1)"/>
              <circle cx="200" cy="150" r="80" fill="white" opacity="0.2"/>
              <defs>
                <linearGradient id="gradient1" x1="0" y1="0" x2="400" y2="300">
                  <stop offset="0%" stop-color="#2563eb"/>
                  <stop offset="100%" stop-color="#7c3aed"/>
                </linearGradient>
              </defs>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="mission-vision">
    <div class="container">
      <div class="mv-grid">
        <div class="mv-card">
          <div class="mv-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
          </div>
          <h3>Our Mission</h3>
          <p>
            To empower university students to manage their academic workload effectively by 
            providing a simple, collaborative, and efficient task management platform. We aim 
            to reduce stress, enhance productivity, and promote teamwork for better academic success.
          </p>
        </div>

        <div class="mv-card">
          <div class="mv-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </div>
          <h3>Our Vision</h3>
          <p>
            To become the leading digital platform that inspires academic excellence, teamwork, 
            and personal growth for students around the world through smart organization and 
            innovative technology.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section">
    <div class="container">
      <div class="section-header">
        <h2>Meet Team TaskMasters</h2>
        <p>The brilliant minds behind UniTask</p>
      </div>

      <div class="team-grid">
        <div class="team-card">
          <div class="team-avatar">
            <div class="avatar-placeholder">F</div>
          </div>
          <h3>Fannareme</h3>
          <p class="team-role">Project Manager & Frontend Developer</p>
          <p class="team-bio">
            Leading the team with vision and coordinating all project activities. 
            Specializes in creating intuitive user interfaces.
          </p>
          <div class="team-skills">
            <span class="skill-tag">Leadership</span>
            <span class="skill-tag">React</span>
            <span class="skill-tag">UI Design</span>
          </div>
        </div>

        <div class="team-card">
          <div class="team-avatar">
            <div class="avatar-placeholder">M</div>
          </div>
          <h3>Malika</h3>
          <p class="team-role">UI/UX Designer & Documentation Lead</p>
          <p class="team-bio">
            Crafting beautiful and user-friendly designs that make task management 
            a delightful experience.
          </p>
          <div class="team-skills">
            <span class="skill-tag">Figma</span>
            <span class="skill-tag">CSS</span>
            <span class="skill-tag">Design Systems</span>
          </div>
        </div>

        <div class="team-card">
          <div class="team-avatar">
            <div class="avatar-placeholder">M</div>
          </div>
          <h3>Moctar</h3>
          <p class="team-role">Backend Developer (Database & PHP)</p>
          <p class="team-bio">
            Building robust backend systems and managing data architecture. 
            Ensures security and scalability.
          </p>
          <div class="team-skills">
            <span class="skill-tag">PHP</span>
            <span class="skill-tag">MySQL</span>
            <span class="skill-tag">APIs</span>
          </div>
        </div>

        <div class="team-card">
          <div class="team-avatar">
            <div class="avatar-placeholder">P</div>
          </div>
          <h3>Peter</h3>
          <p class="team-role">Functionality Lead (JavaScript Developer)</p>
          <p class="team-bio">
            Bringing features to life with clean, efficient code. 
            Focuses on interactivity and user experience.
          </p>
          <div class="team-skills">
            <span class="skill-tag">JavaScript</span>
            <span class="skill-tag">AJAX</span>
            <span class="skill-tag">DOM</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-section">
    <div class="container">
      <div class="contact-card">
        <div class="contact-content">
          <h2>Contact Us</h2>
          <p>Have questions, suggestions, or feedback? We'd love to hear from you!</p>
          
          <?php if (isset($_GET['success'])): ?>
          <div class="alert alert-success">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?php echo htmlspecialchars($_GET['success']); ?>
          </div>
          <?php endif; ?>

          <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-error">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?php echo htmlspecialchars($_GET['error']); ?>
          </div>
          <?php endif; ?>

          <!-- Contact Form -->
          <form class="contact-form" method="post" action="controllers/contact_process.php">
            <div class="form-row">
              <div class="form-group">
                <label for="name" class="form-label">Your Name</label>
                <input 
                  type="text" 
                  id="name" 
                  name="name" 
                  class="form-control" 
                  placeholder="Enter your name"
                  required 
                />
              </div>

              <div class="form-group">
                <label for="email" class="form-label">Your Email</label>
                <input 
                  type="email" 
                  id="email" 
                  name="email" 
                  class="form-control" 
                  placeholder="you@example.com"
                  required 
                />
              </div>
            </div>

            <div class="form-group">
              <label for="message" class="form-label">Your Message</label>
              <textarea 
                id="message" 
                name="message" 
                class="form-control" 
                rows="5" 
                placeholder="Write your message here..."
                required
              ></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              Send Message
            </button>
          </form>

          <!-- Contact Information -->
          <div class="contact-info">
            <div class="contact-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              <span>support@unitask.edu</span>
            </div>
            <div class="contact-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
              <span>+233 123 456 789</span>
            </div>
            <div class="contact-item">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Ashesi University Campus, Ghana</span>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="quick-links">
            <a href="<?php echo $isLoggedIn ? 'Dashboard.php' : 'index.php'; ?>" class="link-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              <?php echo $isLoggedIn ? 'Dashboard' : 'Home'; ?>
            </a>
            <?php if (!$isLoggedIn): ?>
            <a href="signup.php" class="link-item">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
              </svg>
              Sign Up
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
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
          <li><a href="<?php echo $isLoggedIn ? 'Dashboard.php' : 'index.php'; ?>">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <?php if (!$isLoggedIn): ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="signup.php">Sign Up</a></li>
          <?php endif; ?>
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