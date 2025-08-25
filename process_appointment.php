<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debugging
    var_dump($_POST);

    $userId = $_SESSION['user_id'];
    $description = trim($_POST['description']);
    $appointmentDate = isset($_POST['date']) ? trim($_POST['date']) : null;
    $services = isset($_POST['services']) ? $_POST['services'] : []; // multiple services

    // Admin will set time and status, so keep null for now
    $appointmentTime = null;

    // Validate input
    if (empty($description) || empty($appointmentDate) || empty($services)) {
        echo "All fields are required.";
        exit;
    }

    try {
        $conn->beginTransaction();

        // 1️⃣ Insert appointment first
        $stmt = $conn->prepare("
            INSERT INTO appointments (user_id, description, appointment_date, appointment_time, status)
            VALUES (?, ?, ?, ?, 'Pending')
        ");
        $stmt->execute([$userId, $description, $appointmentDate, $appointmentTime]);

        // Get the appointment_id we just inserted
        $appointmentId = $conn->lastInsertId();

        // 2️⃣ Insert selected services into appointment_services
        $stmtService = $conn->prepare("
            INSERT INTO appointment_services (appointment_id, service_id) 
            VALUES (?, ?)
        ");

        foreach ($services as $serviceId) {
            $stmtService->execute([$appointmentId, $serviceId]);
        }

        $conn->commit();

        echo "Appointment booked successfully!";
        header("Location: myappointments.php");
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        echo "Failed to book appointment: " . $e->getMessage();
    }
}
?>
