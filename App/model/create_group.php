<?php
include_once('../controller/config.php');
session_start();

$response = ['success' => false];

$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$access = mysqli_real_escape_string($conn, $_POST['access']);
$owner_id = $_SESSION['index_number'];
$get_user=selectOne('user',['index_number'=>$owner_id]);
$owner_id=$get_user['id'];

if (!isset($_FILES['image'])) {
    echo json_encode($response);
    exit;
}
//dd($_POST);
$image = $_FILES['image'];
$ext = pathinfo($image['name'], PATHINFO_EXTENSION);
$allowed = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array(strtolower($ext), $allowed)) {
    echo json_encode($response);
    exit;
}

$targetDir = "../uploads/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$filename = uniqid('group_') . '.' . $ext;
$targetFile = $targetDir . $filename;
$relativePath = "uploads/$filename";

if (move_uploaded_file($image['tmp_name'], $targetFile)) {
    $sql = "INSERT INTO community_group (name, description,created_by, image, owner_id, created_at,access)
            VALUES ('$name', '$description','$owner_id', '$relativePath', '$owner_id', NOW(),'$access')";
    if (mysqli_query($conn, $sql)) {
        $groupId = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO group_members (group_id, user_id) VALUES ('$groupId', '$owner_id')");
        $response['success'] = true;
    }
}
//dd($response);
echo json_encode($response);
