<?php
session_start();
require_once __DIR__ . '/config/db_connection.php';
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
header('Location: login.php'); exit();
}
$user_id = $_SESSION['user_id'];


// Handle quick POST to create task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_task'])) {
$title = trim($_POST['title']);
$description = trim($_POST['description']);
$due_date = $_POST['due_date'] ?: null;
$project_id = $_POST['project_id'] ?: null;


$stmt = $pdo->prepare('INSERT INTO tasks (user_id, project_id, title, description, due_date, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
$stmt->execute([$user_id, $project_id, $title, $description, $due_date, 'pending']);
header('Location: TaskManager.php?message=Task+created');
exit();
}


// Fetch user's tasks
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY due_date IS NULL, due_date ASC');
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
<section class="tasks-list">
    <!-- Existing tasks will go here -->
    <?php foreach ($tasks as $task): ?>
        <div class="task-item" data-task-id="<?= $task['id'] ?>">
            <h3><?= htmlspecialchars($task['title']) ?></h3>
            <p><?= htmlspecialchars($task['description']) ?></p>
            <p>Due: <?= $task['due_date'] ?: "No due date" ?></p>
            <p>Status: <?= $task['status'] ?></p>
        </div>
    <?php endforeach; ?>
</section>


?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tasks — UniTask</title>
<link rel="stylesheet" href="assets/css/tasks.css">
</head>
<body>
<header class="site-header">
<div class="container">
<h1 class="logo">UniTask</h1>
<nav>
<a href="Dashboard.php">Dashboard</a>
<a href="TaskManager.php">Tasks</a>
<a href="group_project.php">Groups</a>
<a href="about.php">About</a>
<a class="btn-logout" href="logout.php">Logout</a>
</nav>
</div>
</header>


<main class="container tasks-layout">
<section class="task-form">
<h2>Create Task</h2>
<form method="post" novalidate>
<input name="title" placeholder="Title" required>
</html>