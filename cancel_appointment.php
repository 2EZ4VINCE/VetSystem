<?php
require_once 'db_connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'];

    // Validate input
    if (empty($appointment_id)) {
        echo "Appointment ID is required.";
        exit();
    }

    try {
        $query = "UPDATE appointments SET status = 'Cancelled' WHERE id = :appointment_id AND user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(':appointment_id', $appointment_id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();

        header('Location: myappointments.php');
        exit();
    } catch (Exception $e) {
        echo "Failed to cancel appointment: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Appointment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Cancel Appointment</h1>
        <form method="POST" class="mt-3">
            <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
            <p>Are you sure you want to cancel this appointment?</p>
            <button type="submit" class="btn btn-danger">Cancel Appointment</button>
            <a href="myappointments.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>
