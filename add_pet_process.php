<?php
header('Content-Type: application/json');
session_start();

// Check login
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

require_once 'db_connect.php'; // $conn as PDO

function jsonError($msg, $code = 500) {
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $msg]);
    exit;
}

try {
    $user_id = $_SESSION['user_id'];
    $pet_name = trim($_POST['pet_name'] ?? '');
    $breed_id = intval($_POST['breed_id'] ?? 0);
    $dob = $_POST['dob'] ?? null;
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $color = $_POST['color'] ?? null;
    $weight = $_POST['weight'] ?? null;
    $size = $_POST['size'] ?? null;

    if (empty($pet_name) || $breed_id <= 0) {
        jsonError("Pet name and breed are required", 400);
    }

    // Handle file uploads as BLOBs
    function getFileBlob($key) {
        return !empty($_FILES[$key]['tmp_name']) ? file_get_contents($_FILES[$key]['tmp_name']) : null;
    }

    $pet_photo  = getFileBlob('pet_photo');
    $vac_proof1 = getFileBlob('vac_proof1');
    $vac_proof2 = getFileBlob('vac_proof2');

    $sql = "INSERT INTO pets 
            (breed_id, pet_name, dob, age, gender, color, weight, size, pet_photo, vac_proof1, vac_proof2, user_id)
            VALUES 
            (:breed_id, :pet_name, :dob, :age, :gender, :color, :weight, :size, :pet_photo, :vac_proof1, :vac_proof2, :user_id)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':breed_id', $breed_id, PDO::PARAM_INT);
    $stmt->bindParam(':pet_name', $pet_name);
    $stmt->bindParam(':dob', $dob);
    $stmt->bindParam(':age', $age);
    $stmt->bindParam(':gender', $gender);
    $stmt->bindParam(':color', $color);
    $stmt->bindParam(':weight', $weight);
    $stmt->bindParam(':size', $size);
    $stmt->bindParam(':pet_photo', $pet_photo, PDO::PARAM_LOB);
    $stmt->bindParam(':vac_proof1', $vac_proof1, PDO::PARAM_LOB);
    $stmt->bindParam(':vac_proof2', $vac_proof2, PDO::PARAM_LOB);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();

    // Prepare preview image (use JPEG as fallback, but could detect mime type)
    $preview = $pet_photo 
        ? 'data:image/jpeg;base64,' . base64_encode($pet_photo) 
        : 'default-pet.png';

    echo json_encode([
        'success' => true,
        'name' => $pet_name,
        'photo' => $preview
    ]);
    exit;

} catch (PDOException $e) {
    jsonError("Database error: " . $e->getMessage());
} catch (Exception $e) {
    jsonError("General error: " . $e->getMessage());
}
