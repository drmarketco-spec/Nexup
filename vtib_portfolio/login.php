<?php
// Start the session to track logged-in users
session_start();

// Include database connection file
require 'config/db.php';

// Initialize error message variable
$error = "";

// Check if the login form was submitted
if (isset($_POST['login'])) {
    // Get and sanitize form inputs
    $email = trim($_POST['email']);   // remove spaces around email
    $password = $_POST['password'];   // raw password input

    // Prepare SQL query to fetch user by email
    $sql = "SELECT * FROM students WHERE email = :email";
    $stmt = $pdo->prepare($sql);

    // Execute query with bound parameter
    $stmt->execute([':email' => $email]);

    // Fetch the user record as an associative array
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        // Store user info in session for later use
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name']; // matches DB column

        // Redirect to dashboard after successful login
        header("Location: dashboard.php");
        exit();
    } else {
        // If login fails, show error message
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!-- Link to external CSS file for styling -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Student Login</h2>

    <!-- Display error message if login fails -->
    <?php if ($error): ?>
        <p style="color:red; margin-bottom:15px;">
            <?= $error ?>
        </p>
    <?php endif; ?>

    <!-- Login form -->
    <form method="POST">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <!-- Link to registration page -->
    <div class="link">
        Don't have an account?
        <a href="register.php">Register</a>
    </div>
</div>
</body>
</html>
