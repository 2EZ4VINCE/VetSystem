<?php
require_once 'db_connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $new_date = $_POST['new_date'];

    // Validate input
    if (empty($appointment_id) || empty($new_date)) {
        echo "All fields are required.";
        exit();
    }

    try {
        $query = "UPDATE appointments SET appointment_date = :new_date WHERE id = :appointment_id AND user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(':new_date', $new_date);
        $stmt->bindValue(':appointment_id', $appointment_id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();

        header('Location: myappointments.php');
        exit();
    } catch (Exception $e) {
        echo "Failed to reschedule appointment: " . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reschedule Appointment</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Reschedule Appointment</h1>
        <form method="POST" class="mt-3">
            <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
            <div class="form-group">
                <label for="new_date">New Date</label>
                <input type="date" name="new_date" id="new_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Reschedule</button>
        </form>
    </div>
</body>
</html>
