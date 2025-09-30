<?php
include_once('../controller/config.php');

$group_id = $_POST['group_id'];
$user_id = $_POST['user_id'];
$text = trim($_POST['text'] ?? '');
$mediaPath = '';

if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION);
    $filename = 'uploads/' . uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['media']['tmp_name'], "../$filename");
    $mediaPath = $filename;
}

$query = "INSERT INTO group_posts (group_id, user_id, text, media) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("iiss", $group_id, $user_id, $text, $mediaPath);
$success = $stmt->execute();

if ($success) {
  echo json_encode(['status' => 'success']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'DB error']);
}
