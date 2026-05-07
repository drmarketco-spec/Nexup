<?php

require 'config/db.php';

if(!isset($_GET['id'])){
    die("Project ID missing");
}

$id = $_GET['id'];

$sql = "
SELECT *
FROM projects
WHERE id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$project){
    die("Project not found");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>
<?= $project['project_name']; ?>
</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="view-project">

<img
src="<?= $project['image_path']; ?>"
alt="Project">

<div class="view-content">

<?php if($project['status'] == 'Free'): ?>

<span class="badge free">
Free Project
</span>

<?php else: ?>

<span class="badge paid">
Paid Project
</span>

<?php endif; ?>

<h1>
<?= $project['project_name']; ?>
</h1>

<br>

<p>
<?= $project['description']; ?>
</p>

<br><br>

<?php if($project['status'] == 'Free'): ?>

<a
href="<?= $project['download_code']; ?>"
class="project-btn"
download>

Download Code

</a>

<?php else: ?>

<a
href="mailto:<?= $project['contact_email']; ?>"
class="project-btn">

Contact Seller

</a>

<?php endif; ?>

</div>

</div>

</body>
</html>