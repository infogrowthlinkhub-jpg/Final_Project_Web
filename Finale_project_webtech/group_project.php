<?php
// Start session and check authentication
require_once 'includes/auth_check.php';

// Get user information from session
$userName = $_SESSION['user_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Group Projects - UniTask</title>
  <link rel="stylesheet" href="assets/css/Styles.css">
  <link rel="stylesheet" href="assets/css/group-project.css">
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
        <li><a href="Dashboard.php">Dashboard</a></li>
        <li><a href="task-manager.php">Tasks</a></li>
        <li><a href="group_project.php" class="active">Projects</a></li>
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
  <main class="project-main">
    <div class="container">

      <!-- Page Header -->
      <div class="page-header">
        <div>
          <h1>👥 Group Project Collaboration</h1>
          <p>Create and manage your team projects effortlessly</p>
        </div>
        <a href="Dashboard.php" class="btn btn-secondary">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7"/>
          </svg>
          Back to Dashboard
        </a>
      </div>

      <!-- Project Creation Wizard -->
      <div class="wizard-container">
        
        <!-- Progress Steps -->
        <div class="wizard-steps">
          <div class="step active" data-step="1">
            <div class="step-number">1</div>
            <div class="step-label">Project Details</div>
          </div>
          <div class="step-connector"></div>
          <div class="step" data-step="2">
            <div class="step-number">2</div>
            <div class="step-label">Assign Tasks</div>
          </div>
          <div class="step-connector"></div>
          <div class="step" data-step="3">
            <div class="step-number">3</div>
            <div class="step-label">Track Progress</div>
          </div>
        </div>

        <!-- Step 1: Project Details -->
        <div class="wizard-content active" data-content="1">
          <div class="wizard-card">
            <div class="wizard-header">
              <h2>Step 1: Project Details</h2>
              <p>Enter the basic information about your group project</p>
            </div>
            
            <form class="wizard-form">
              <div class="form-group">
                <label class="form-label">Project Name</label>
                <input 
                  type="text" 
                  class="form-control" 
                  id="projectName"
                  placeholder="e.g., Web Development Final Project" 
                  required 
                  minlength="3"
                />
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Number of Members</label>
                  <input 
                    type="number" 
                    class="form-control" 
                    id="numMembers"
                    placeholder="Enter number" 
                    required 
                    min="2" 
                    max="20"
                  />
                </div>
                <div class="form-group">
                  <label class="form-label">Team Leader</label>
                  <input 
                    type="text" 
                    class="form-control" 
                    id="leaderName"
                    placeholder="Enter leader name" 
                    required 
                    minlength="2"
                  />
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Project Description (Optional)</label>
                <textarea 
                  class="form-control" 
                  id="projectDesc"
                  placeholder="Describe your project..." 
                  rows="3"
                ></textarea>
              </div>

              <div class="wizard-actions">
                <button type="button" class="btn btn-primary" onclick="goToStep(2)">
                  Continue to Tasks
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                  </svg>
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Step 2: Assign Tasks -->
        <div class="wizard-content" data-content="2">
          <div class="wizard-card">
            <div class="wizard-header">
              <h2>Step 2: Assign Tasks</h2>
              <p>Define tasks for your team members</p>
            </div>

            <div class="tasks-container" id="tasksContainer">
              <div class="task-input-group">
                <label class="form-label">Task 1</label>
                <div class="task-input-row">
                  <input 
                    type="text" 
                    class="form-control task-input" 
                    placeholder="Enter task name"
                    data-task="1"
                  />
                  <input 
                    type="text" 
                    class="form-control assigned-input" 
                    placeholder="Assigned to"
                  />
                </div>
              </div>

              <div class="task-input-group">
                <label class="form-label">Task 2</label>
                <div class="task-input-row">
                  <input 
                    type="text" 
                    class="form-control task-input" 
                    placeholder="Enter task name"
                    data-task="2"
                  />
                  <input 
                    type="text" 
                    class="form-control assigned-input" 
                    placeholder="Assigned to"
                  />
                </div>
              </div>

              <div class="task-input-group">
                <label class="form-label">Task 3</label>
                <div class="task-input-row">
                  <input 
                    type="text" 
                    class="form-control task-input" 
                    placeholder="Enter task name"
                    data-task="3"
                  />
                  <input 
                    type="text" 
                    class="form-control assigned-input" 
                    placeholder="Assigned to"
                  />
                </div>
              </div>
            </div>

            <div class="wizard-actions">
              <button type="button" class="btn btn-secondary" onclick="goToStep(1)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
                Back
              </button>
              <button type="button" class="btn btn-primary" onclick="createProject()">
                Create Project
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M5 13l4 4L19 7"/>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Step 3: Track Progress -->
        <div class="wizard-content" data-content="3">
          <div class="wizard-card">
            <div class="wizard-header">
              <h2>Step 3: Team Progress</h2>
              <p>Monitor your team's progress (Click cards to update status)</p>
            </div>

            <div class="progress-grid">
              <div class="progress-card pending" onclick="cycleStatus(this)">
                <div class="progress-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <h3>Pending</h3>
                <p class="progress-count">0 tasks</p>
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 0%"></div>
                </div>
              </div>

              <div class="progress-card in-progress" onclick="cycleStatus(this)">
                <div class="progress-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                </div>
                <h3>In Progress</h3>
                <p class="progress-count">0 tasks</p>
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 0%"></div>
                </div>
              </div>

              <div class="progress-card completed" onclick="cycleStatus(this)">
                <div class="progress-icon">
                  <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <h3>Completed</h3>
                <p class="progress-count">0 tasks</p>
                <div class="progress-bar">
                  <div class="progress-fill" style="width: 0%"></div>
                </div>
              </div>
            </div>

            <div class="wizard-actions">
              <button type="button" class="btn btn-secondary" onclick="resetWizard()">
                Start New Project
              </button>
              <a href="Dashboard.php" class="btn btn-primary">
                Go to Dashboard
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </main>

  <script src="assets/js/group_project_ajax.js"></script>
  <script>
    function goToStep(step) {
      // Hide all steps
      document.querySelectorAll('.wizard-content').forEach(content => {
        content.classList.remove('active');
      });
      document.querySelectorAll('.step').forEach(s => {
        s.classList.remove('active');
      });

      // Show target step
      document.querySelector(`.wizard-content[data-content="${step}"]`).classList.add('active');
      document.querySelector(`.step[data-step="${step}"]`).classList.add('active');
      
      // Mark previous steps as completed
      for (let i = 1; i < step; i++) {
        document.querySelector(`.step[data-step="${i}"]`).classList.add('completed');
      }
    }

    function cycleStatus(card) {
      if (card.classList.contains('pending')) {
        card.className = 'progress-card in-progress';
        card.querySelector('h3').textContent = 'In Progress';
      } else if (card.classList.contains('in-progress')) {
        card.className = 'progress-card completed';
        card.querySelector('h3').textContent = 'Completed';
      } else {
        card.className = 'progress-card pending';
        card.querySelector('h3').textContent = 'Pending';
      }
    }

    function resetWizard() {
      goToStep(1);
      document.getElementById('projectName').value = '';
      document.getElementById('numMembers').value = '';
      document.getElementById('leaderName').value = '';
      document.getElementById('projectDesc').value = '';
      document.querySelectorAll('.task-input, .assigned-input').forEach(input => {
        input.value = '';
      });
    }
  </script>
</body>
</html>