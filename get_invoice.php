<?php
require 'db_connect.php';

if (!isset($_GET['id'])) {
    echo "<p class='text-danger'>No appointment ID provided.</p>";
    exit;
}

$appointmentId = intval($_GET['id']);

// Get appointment & client info
$stmt = $conn->prepare("
    SELECT a.id AS appointment_id, a.appointment_date, a.appointment_time, a.description,
           u.first_name, u.last_name
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    WHERE a.id = ?
");
$stmt->execute([$appointmentId]);
$appointment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appointment) {
    echo "<p class='text-danger'>Appointment not found.</p>";
    exit;
}

// Get services for this appointment
$stmt = $conn->prepare("
    SELECT s.service_name, s.service_fee
    FROM appointment_services aps
    JOIN services s ON aps.service_id = s.id
    WHERE aps.appointment_id = ?
");
$stmt->execute([$appointmentId]);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$grandTotal = 0;
foreach ($services as $s) {
    $grandTotal += $s['service_fee'];
}
?>

<!-- Invoice Layout -->
<div class="p-3">
  <div class="text-center mb-4">
    <h4>🐾 Sniff and Licks Veterinary Clinic</h4>
    <small class="text-muted">123 Pet Street, Manila | (02) 123-4567</small>
    <hr>
  </div>

  <p><strong>Appointment ID:</strong> <?= htmlspecialchars($appointment['appointment_id']) ?></p>
  <p><strong>Date:</strong> <?= htmlspecialchars($appointment['appointment_date']) ?></p>
  <p><strong>Time:</strong> <?= htmlspecialchars($appointment['appointment_time']) ?></p>
  <p><strong>Client:</strong> <?= htmlspecialchars($appointment['first_name'] . " " . $appointment['last_name']) ?></p>
  <p><strong>Description:</strong> <?= htmlspecialchars($appointment['description']) ?></p>
  <hr>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Service</th>
        <th>Fee</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['service_name']) ?></td>
        <td>₱<?= number_format($s['service_fee'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <th class="text-end">Grand Total</th>
        <th>₱<?= number_format($grandTotal, 2) ?></th>
      </tr>
    </tfoot>
  </table>

  <p class="text-center mt-4"><em>Thank you for trusting Sniff and Licks Veterinary Clinic!</em></p>
</div>
