<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

require 'config/db.php';

$student_id = $_SESSION['user_id'];

$sql = "
SELECT *
FROM projects
WHERE student_id = :student_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':student_id' => $student_id
]);

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="dashboard-wrapper">

<div class="container">

<div class="dashboard">

<h2>
Welcome,
<?= $_SESSION['user_name']; ?>
</h2>

<p>
Manage your uploaded projects
</p>

<a href="upload_project.php">

<button>
Upload New Project
</button>

</a>

</div>

</div>

<table class="dashboard-table">

<tr>
    <th>ID</th>
    <th>Project</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach($projects as $project): ?>

<tr>

<td>
<?= $project['id']; ?>
</td>

<td><?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

require 'config/db.php';

$student_id = $_SESSION['user_id'];

$sql = "
SELECT *
FROM projects
WHERE student_id = :student_id
ORDER BY id DESC
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':student_id' => $student_id
]);

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="dashboard-wrapper">

<div class="container">

<div class="dashboard">

<h2>
Welcome, <?= htmlspecialchars($_SESSION['user_name']); ?>
</h2>

<p>
Manage your uploaded projects
</p>

<a href="upload_project.php">

<button>
+ Upload New Project
</button>

</a>

</div>

</div>

<!-- =========================
     PROJECT TABLE
========================= -->

<table class="dashboard-table">

<tr>
    <th>ID</th>
    <th>Project</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php if(count($projects) > 0): ?>

<?php foreach($projects as $project): ?>

<tr>

<td>
<?= $project['id']; ?>
</td>

<td>
<?= htmlspecialchars($project['project_name']); ?>
</td>

<td>
<?= $project['status']; ?>
</td>

<td>

<!-- EDIT -->
<a
href="edit_project.php?id=<?= $project['id']; ?>"
class="action-btn edit-btn">

Edit

</a>

<!-- DELETE -->
<a
href="delete_project.php?id=<?= $project['id']; ?>"
class="action-btn delete-btn"
onclick="return confirm('Are you sure you want to delete this project?');">

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="4"
style="text-align:center;padding:30px;color:#cbd5e1;">

No projects found. Start by uploading one.

</td>

</tr>

<?php endif; ?>

</table>

</div>

</body>
</html>
<?= $project['project_name']; ?>
</td>

<td>
<?= $project['status']; ?>
</td>

<td>

<a
href="#"
class="action-btn edit-btn">

Edit

</a>

<a
href="#"
class="action-btn delete-btn">

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>