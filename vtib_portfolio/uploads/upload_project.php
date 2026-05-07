<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'config/db.php';

if(isset($_POST['upload'])){

    $student_id = $_SESSION['user_id'];

    $project_name = trim($_POST['project_name']);

    $description = trim($_POST['description']);

    $status = $_POST['status'];

    $contact_email = null;

    $download_code = null;

    // ====================================
    // IMAGE VALIDATION
    // ====================================

    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    $imageName = $_FILES['image']['name'];

    $imageTmp = $_FILES['image']['tmp_name'];

    $imageExt = strtolower(
        pathinfo($imageName, PATHINFO_EXTENSION)
    );

    if(!in_array($imageExt, $allowed)){

        $_SESSION['message'] = "Only JPG, PNG & GIF allowed";

        header("Location: upload_project.php");

        exit();
    }

    // ====================================
    // UNIQUE IMAGE NAME
    // ====================================

    $newImageName =
    time() . "_" . $student_id . "." . $imageExt;

    $imagePath = "uploads/images/" . $newImageName;

    move_uploaded_file($imageTmp, $imagePath);

    // ====================================
    // FREE PROJECT
    // ====================================

    if($status == "Free"){

        if(
            isset($_FILES['code_zip']) &&
            $_FILES['code_zip']['error'] == 0
        ){

            $zipName = $_FILES['code_zip']['name'];

            $zipTmp = $_FILES['code_zip']['tmp_name'];

            $zipExt = strtolower(
                pathinfo($zipName, PATHINFO_EXTENSION)
            );

            if($zipExt != "zip"){

                $_SESSION['message'] =
                "Only ZIP files allowed";

                header("Location: upload_project.php");

                exit();
            }

            $newZipName =
            time() . "_code_" . $student_id . ".zip";

            $zipPath = "uploads/codes/" . $newZipName;

            move_uploaded_file($zipTmp, $zipPath);

            $download_code = $zipPath;
        }
    }

    // ====================================
    // PAID PROJECT
    // ====================================

    if($status == "Paid"){

        $contact_email =
        trim($_POST['contact_email']);

        if(
            !filter_var(
                $contact_email,
                FILTER_VALIDATE_EMAIL
            )
        ){

            $_SESSION['message'] =
            "Invalid contact email";

            header("Location: upload_project.php");

            exit();
        }
    }

    // ====================================
    // INSERT INTO DATABASE
    // ====================================

    $sql = "
    INSERT INTO projects
    (
        student_id,
        project_name,
        description,
        image_path,
        status,
        download_code,
        contact_email
    )

    VALUES
    (
        :student_id,
        :project_name,
        :description,
        :image_path,
        :status,
        :download_code,
        :contact_email
    )
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        ':student_id' => $student_id,

        ':project_name' => $project_name,

        ':description' => $description,

        ':image_path' => $imagePath,

        ':status' => $status,

        ':download_code' => $download_code,

        ':contact_email' => $contact_email
    ]);

    $_SESSION['message'] =
    "Project uploaded successfully";

    header("Location: upload_project.php");

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Upload Project</title>

<link rel="stylesheet" href="assets/style.css">

<style>

.dynamic-fields{
    margin-top:20px;
}

</style>

</head>

<body>

<div class="container">

    <div class="brand">

        <h1>NEXup</h1>

        <p>Upload Your Project</p>

    </div>

    <?php

    if(isset($_SESSION['message'])){

        echo "
        <div class='success-message'>
        ".$_SESSION['message']."
        </div>
        ";

        unset($_SESSION['message']);
    }

    ?>

    <form
    method="POST"
    enctype="multipart/form-data">

        <!-- PROJECT NAME -->

        <div class="input-group">

            <label>Project Name</label>

            <input
            type="text"
            name="project_name"
            placeholder="Enter project name"
            required>

        </div>

        <!-- DESCRIPTION -->

        <div class="input-group">

            <label>Description</label>

            <textarea
            name="description"
            rows="5"
            placeholder="Describe your project"
            required></textarea>

        </div>

        <!-- IMAGE -->

        <div class="input-group">

            <label>Project Image</label>

            <input
            type="file"
            name="image"
            required>

        </div>

        <!-- STATUS -->

        <div class="radio-group">

            <label class="radio-option">

                <input
                type="radio"
                name="status"
                value="Free"
                checked>

                Free

            </label>

            <label class="radio-option">

                <input
                type="radio"
                name="status"
                value="Paid">

                Paid

            </label>

        </div>

        <!-- FREE PROJECT ZIP -->

        <div
        class="input-group dynamic-fields"
        id="zipField">

            <label>Upload Code ZIP</label>

            <input
            type="file"
            name="code_zip">

        </div>

        <!-- PAID CONTACT EMAIL -->

        <div
        class="input-group dynamic-fields"
        id="emailField"
        style="display:none;">

            <label>Contact Email</label>

            <input
            type="email"
            name="contact_email"
            placeholder="Enter contact email">

        </div>

        <button
        type="submit"
        name="upload">

        Upload Project

        </button>

    </form>

</div>

<script>

const freeRadio =
document.querySelector(
'input[value="Free"]'
);

const paidRadio =
document.querySelector(
'input[value="Paid"]'
);

const zipField =
document.getElementById('zipField');

const emailField =
document.getElementById('emailField');

freeRadio.addEventListener('change', () => {

    zipField.style.display = "block";

    emailField.style.display = "none";
});

paidRadio.addEventListener('change', () => {

    zipField.style.display = "none";

    emailField.style.display = "block";
});

</script>

</body>
</html>