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
   FETCH PROJECT (SECURE)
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
    die("Project not found or unauthorized");
}

/* =========================
   UPDATE LOGIC
========================= */

if(isset($_POST['update'])){

    $project_name = trim($_POST['project_name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $image_path = $project['image_path'];

    /* =========================
       IMAGE REPLACEMENT
    ========================= */

    if(!empty($_FILES['image']['name'])){

        $allowed = ['jpg','jpeg','png','gif'];

        $imgName = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

        if(!in_array($ext, $allowed)){
            die("Invalid image type");
        }

        $newName = time() . "_" . $student_id . "." . $ext;

        $image_path = "uploads/images/" . $newName;

        move_uploaded_file($tmp, $image_path);

        /* delete old image */
        if(file_exists($project['image_path'])){
            unlink($project['image_path']);
        }
    }

    /* =========================
       UPDATE DB
    ========================= */

    $sql = "
    UPDATE projects SET
        project_name = :project_name,
        description = :description,
        status = :status,
        image_path = :image_path
    WHERE id = :id
    AND student_id = :student_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':project_name' => $project_name,
        ':description' => $description,
        ':status' => $status,
        ':image_path' => $image_path,
        ':id' => $id,
        ':student_id' => $student_id
    ]);

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Project</title>

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container">

<div class="brand">

<h1>Edit Project</h1>

</div>

<form method="POST" enctype="multipart/form-data">

<div class="input-group">

<label>Project Name</label>

<input
type="text"
name="project_name"
value="<?= $project['project_name']; ?>">

</div>

<div class="input-group">

<label>Description</label>

<textarea
name="description"
rows="5">

<?= $project['description']; ?>

</textarea>

</div>

<div class="input-group">

<label>Status</label>

<select name="status">

<option value="Free"
<?php if($project['status']=='Free') echo 'selected'; ?>>

Free

</option>

<option value="Paid"
<?php if($project['status']=='Paid') echo 'selected'; ?>>

Paid

</option>

</select>

</div>

<div class="input-group">

<label>Current Image</label>

<img
src="<?= $project['image_path']; ?>"
style="width:100%;border-radius:12px;margin-bottom:10px;">

</div>

<div class="input-group">

<label>Replace Image</label>

<input type="file" name="image">

</div>

<button type="submit" name="update">

Update Project

</button>

</form>

</div>

</body>
</html>