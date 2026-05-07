<?php
$host = "localhost";
$dbname = "vtib_portfolio"; // updated database name
$username = "root";
$password = ""; // update if you set a password in phpMyAdmin

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: ensure proper encoding
    $pdo->exec("SET NAMES utf8mb4");

} catch(PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>
