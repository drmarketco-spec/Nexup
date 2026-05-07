<?php

require 'config/db.php';

$sql = "SELECT * FROM projects";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

<title>Project Gallery</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="project-grid">

<?php foreach($projects as $project): ?>

<div class="project-card">

    <img
    src="<?= $project['image_path']; ?>"
    alt="Project">

    <div class="project-content">

        <?php if($project['status'] == 'Free'): ?>

            <span class="badge free">
                Free Project
            </span>

        <?php else: ?>

            <span class="badge paid">
                Paid Project
            </span>

        <?php endif; ?>

        <h3>
            <?= $project['project_name']; ?>
        </h3>

        <p>
            <?= $project['description']; ?>
        </p>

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

            Contact to Buy

            </a>

        <?php endif; ?>

        <br><br>

        <a
        href="view_project.php?id=<?= $project['id']; ?>"
        class="project-btn">

        View Details

        </a>

    </div>

</div>

<?php endforeach; ?>

</div>

</body>
</html>