<?php
require 'db_connect.php';

// Helper to redirect and stop
function go(string $url): void {
    header('Location: ' . $url);
    exit;
}

// Only accept POST submissions with the expected button
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register'])) {
    go('landingpage.php');
}

$first_name    = trim($_POST['first_name'] ?? '');
$last_name     = trim($_POST['last_name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$username      = trim($_POST['username'] ?? '');
$password      = $_POST['password'] ?? '';
$confirm_pass  = $_POST['confirm_password'] ?? '';
$role          = $_POST['role'] ?? 'client'; // default to client
$address       = trim($_POST['address'] ?? '');
$phone_number  = trim($_POST['phone_number'] ?? '');

// Basic validation
if ($first_name === '' || $last_name === '' || $email === '' || $username === '' || $password === '') {
    go('landingpage.php?register_error=missing');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    go('landingpage.php?register_error=invalid_email');
}

if ($password !== $confirm_pass) {
    go('landingpage.php?register_error=password_mismatch');
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Optional: proactively check duplicates for clearer errors
    $dup = $conn->prepare('SELECT COUNT(*) FROM users WHERE email = :email OR username = :username');
    $dup->execute([':email' => $email, ':username' => $username]);
    if ($dup->fetchColumn() > 0) {
        go('landingpage.php?register_error=duplicate');
    }

    $stmt = $conn->prepare("INSERT INTO users 
        (first_name, last_name, email, username, password_hash, role, address, phone_number, created_at) 
        VALUES 
        (:first_name, :last_name, :email, :username, :password_hash, :role, :address, :phone_number, NOW())");

    $stmt->execute([
        ':first_name'    => $first_name,
        ':last_name'     => $last_name,
        ':email'         => $email,
        ':username'      => $username,
        ':password_hash' => $hashed_password,
        ':role'          => $role,
        ':address'       => $address,
        ':phone_number'  => $phone_number
    ]);

    go('landingpage.php?registered=1');
} catch (PDOException $e) {
    // Fallback generic error (avoid echoing content that breaks redirects)
    go('landingpage.php?register_error=db');
}

// No closing PHP tag to avoid accidental output