<?php
$host = "localhost";
$dbname = "vett";
$username = "root"; // change if needed
$password = "";     // change if needed

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Avoid echoing output to prevent interfering with redirects
    die("Database connection failed: " . $e->getMessage());
}
// Intentionally no closing PHP tag to avoid accidental output