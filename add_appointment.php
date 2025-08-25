<?php
require_once 'db_connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// ✅ Handle booking form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $description = $_POST['description'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $services = isset($_POST['services']) ? $_POST['services'] : []; // array of service IDs

    // Insert into appointments (NO service_id here anymore)
    $query = "INSERT INTO appointments (user_id, description, appointment_date, appointment_time) 
              VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isss", $user_id, $description, $appointment_date, $appointment_time);

    if ($stmt->execute()) {
        $appointment_id = $stmt->insert_id; // get new appointment ID

        // ✅ Create invoice (total = 0 initially)
        $stmtInvoice = $conn->prepare("INSERT INTO invoices (appointment_id, user_id, invoice_date, total) 
                                       VALUES (?, ?, NOW(), 0)");
        $stmtInvoice->bind_param("ii", $appointment_id, $user_id);
        $stmtInvoice->execute();
        $invoice_id = $stmtInvoice->insert_id;

        $grandTotal = 0;

        // ✅ Loop through selected services
        if (!empty($services)) {
            foreach ($services as $service_id) {
                // Insert into appointment_services
                $stmtAppService = $conn->prepare("INSERT INTO appointment_services (appointment_id, service_id) 
                                                  VALUES (?, ?)");
                $stmtAppService->bind_param("ii", $appointment_id, $service_id);
                $stmtAppService->execute();

                // Fetch service details (name + fee)
                $stmtService = $conn->prepare("SELECT service_name, service_fee FROM services WHERE id = ?");
                $stmtService->bind_param("i", $service_id);
                $stmtService->execute();
                $serviceResult = $stmtService->get_result();
                $service = $serviceResult->fetch_assoc();

                if ($service) {
                    $serviceFee  = $service['service_fee'];
                    $quantity = 1;

                    // Insert into invoice_items
                    $stmtItem = $conn->prepare("INSERT INTO invoice_items (invoice_id, service_id, quantity, price) 
                                                VALUES (?, ?, ?, ?)");
                    $stmtItem->bind_param("iiid", $invoice_id, $service_id, $quantity, $serviceFee);
                    $stmtItem->execute();

                    $grandTotal += $serviceFee;
                }
            }
        }

        // ✅ Update invoice total
        $stmtUpdateInvoice = $conn->prepare("UPDATE invoices SET total = ? WHERE id = ?");
        $stmtUpdateInvoice->bind_param("di", $grandTotal, $invoice_id);
        $stmtUpdateInvoice->execute();

        // Redirect after booking + invoice creation
        header('Location: myappointments.php');
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}

// ✅ Fetch appointments for the logged-in user
$user_id = $_SESSION['user_id'];
$query = "
    SELECT a.id, a.description, a.appointment_date, a.appointment_time,
           GROUP_CONCAT(s.service_name SEPARATOR ', ') as services
    FROM appointments a
    JOIN appointment_services aps ON a.id = aps.appointment_id
    JOIN services s ON aps.service_id = s.id
    WHERE a.user_id = ?
    GROUP BY a.id
    ORDER BY a.appointment_date, a.appointment_time";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Error preparing query: " . $conn->error);
}
$stmt->bind_param('i', $user_id);
if (!$stmt->execute()) {
    die("Error executing query: " . $stmt->error);
}
$result = $stmt->get_result();
if (!$result) {
    die("Error fetching results: " . $stmt->error);
}
?>
