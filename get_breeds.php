<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

$pet_type = $_GET['pet_type'] ?? null;

$sql = "SELECT breed_id, pet_type, breed FROM breeds";
$params = [];

if ($pet_type) {
    $sql .= " WHERE pet_type = :pet_type";
    $params[':pet_type'] = $pet_type;
}

$sql .= " ORDER BY pet_type, breed";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $breeds = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($breeds);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
