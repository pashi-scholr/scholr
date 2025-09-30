<?php
include_once('../controller/config.php');
session_start();

if (!isset($_SESSION['index_number'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$group_id = $_POST['group_id'];


// Validate uploaded file
if (!isset($_FILES['owner_image']) || $_FILES['owner_image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Invalid file']);
    exit;
}

$targetDir = "../uploads/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0755, true);
}

$ext = pathinfo($_FILES['owner_image']['name'], PATHINFO_EXTENSION);
$filename = uniqid('owner_', true) . '.' . strtolower($ext);
$targetPath = $targetDir . $filename;

if (move_uploaded_file($_FILES['owner_image']['tmp_name'], $targetPath)) {
    $relativePath = "uploads/" . $filename;

    // Update DB
    $stmt = $conn->prepare("UPDATE community_group SET owner_image = ? WHERE id = ?");
    $stmt->bind_param("si", $relativePath, $group_id);
    $stmt->execute();

    echo json_encode(['success' => true, 'imagePath' => $relativePath]);
} else {
    echo json_encode(['success' => false, 'message' => 'Upload failed']);
}
