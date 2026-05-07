<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config/db.php';

$id = $_GET['id'];
$student_id = $_SESSION['user_id'];

/* =========================
   FETCH FILES FIRST
========================= */

$sql = "
SELECT *
FROM projects
WHERE id = :id
AND student_id = :student_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id,
    ':student_id' => $student_id
]);

$project = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$project){
    die("Unauthorized or not found");
}

/* =========================
   DELETE FILES
========================= */

if(file_exists($project['image_path'])){
    unlink($project['image_path']);
}

if($project['download_code'] &&
file_exists($project['download_code'])){
    unlink($project['download_code']);
}

/* =========================
   DELETE FROM DB
========================= */

$sql = "
DELETE FROM projects
WHERE id = :id
AND student_id = :student_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id,
    ':student_id' => $student_id
]);

header("Location: dashboard.php");
exit();
?>