<?php
// Start session and check authentication
require_once 'includes/auth_check.php';
require_once 'config/DBconnection.php';
require_once 'models/Task-manager.php';
require_once 'models/Group_project.php';

// Get user information from session
$userName = $_SESSION['user_name'] ?? 'Student';
$userEmail = $_SESSION['user_email'] ?? '';
$userId = $_SESSION['user_id'];

// Get statistics
$taskModel = new Task($conn);
$projectModel = new GroupProject($conn);

$taskStats = $taskModel->getTaskStats($userId);
$projectStats = $projectModel->getProjectStats($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - UniTask</title>
  <link rel="stylesheet" href="assets/css/Styles.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>

  <!-- Navigation -->
  <nav class="navbar">
    <div class="navbar-container">
      <a href="Dashboard.php" class="navbar-brand">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        UniTask
      </a>
      <ul class="navbar-menu">
        <li><a href="Dashboard.php" class="active">Dashboard</a></li>
        <li><a href="task-manager.php">Tasks</a></li>
        <li><a href="group_project.php">Projects</a></li>
        <li><a href="about.php">About</a></li>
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
      </ul>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="dashboard-main">
    <div class="container">
      
      <!-- Header -->
      <div class="dashboard-header">
        <div>
          <h1>Welcome back, <?php echo htmlspecialchars($userName); ?>! 👋</h1>
          <p>Here's what's happening with your tasks and projects today.</p>
        </div>
        <div class="header-actions">
          <a href="task-manager.php" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 4v16m8-8H4"/>
            </svg>
            New Task
          </a>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="stats-grid">
        <div class="stat-card stat-primary">
          <div class="stat-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <div class="stat-content">
            <h3><?php echo $taskStats['total'] ?? 0; ?></h3>
            <p>Total Tasks</p>
          </div>
        </div>

        <div class="stat-card stat-success">
          <div class="stat-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="stat-content">
            <h3><?php echo $taskStats['completed'] ?? 0; ?></h3>
            <p>Completed</p>
          </div>
        </div>

        <div class="stat-card stat-warning">
          <div class="stat-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="stat-content">
            <h3><?php echo $taskStats['pending'] ?? 0; ?></h3>
            <p>In Progress</p>
          </div>
        </div>

        <div class="stat-card stat-secondary">
          <div class="stat-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
          <div class="stat-content">
            <h3><?php echo $projectStats['total_projects'] ?? 0; ?></h3>
            <p>Group Projects</p>
          </div>
        </div>
      </div>

      <!-- Progress Section -->
      <div class="progress-section">
        <div class="section-header">
          <h2>Overall Progress</h2>
          <p id="progressText">Loading...</p>
        </div>
        <div class="progress-bar-wrapper">
          <div class="progress-bar">
            <div id="progressBarFill" class="progress-bar-fill"></div>
          </div>
        </div>
      </div>

      <!-- Content Grid -->
      <div class="dashboard-grid">
        
        <!-- Recent Tasks -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3>Recent Tasks</h3>
            <div class="task-controls">
              <input type="search" id="taskSearch" placeholder="Search tasks..." class="search-input">
              <select id="taskFilter" class="filter-select">
                <option value="all">All</option>
                <option value="completed">Completed</option>
                <option value="in-progress">In Progress</option>
              </select>
            </div>
          </div>
          <div class="card-body">
            <ul id="dashboardTasks" class="task-list">
              <li class="loading">Loading tasks...</li>
            </ul>
          </div>
          <div class="card-footer">
            <a href="task-manager.php" class="view-all-link">
              View all tasks
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="dashboard-card">
          <div class="card-header">
            <h3>Quick Actions</h3>
          </div>
          <div class="card-body">
            <div class="quick-actions">
              <a href="task-manager.php" class="action-button">
                <div class="action-icon">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 4v16m8-8H4"/>
                  </svg>
                </div>
                <div class="action-content">
                  <h4>Add Task</h4>
                  <p>Create a new task</p>
                </div>
              </a>

              <a href="group_project.php" class="action-button">
                <div class="action-icon">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </div>
                <div class="action-content">
                  <h4>New Project</h4>
                  <p>Start a group project</p>
                </div>
              </a>

              <a href="task-manager.php" class="action-button">
                <div class="action-icon">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                  </svg>
                </div>
                <div class="action-content">
                  <h4>View All Tasks</h4>
                  <p>Manage your tasks</p>
                </div>
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </main>

  <script src="assets/js/dashboard_ajax.js"></script>
</body>
</html>