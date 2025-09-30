<?php
include_once('../controller/config.php');
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$userId = $data['user_id'];
$groupId = $data['group_id'];
//dd($userId);
$response = ['success' => false];

$check = mysqli_query($conn, "SELECT * FROM group_members WHERE user_id = $userId AND group_id = $groupId");
if (mysqli_num_rows($check) > 0) {
    // Leave group
    mysqli_query($conn, "DELETE FROM group_members WHERE user_id = $userId AND group_id = $groupId");
    $response['action'] = 'left';
} else {
    // Join group
    mysqli_query($conn, "INSERT INTO group_members (user_id, group_id) VALUES ($userId, $groupId)");
    $response['action'] = 'joined';
}

$response['success'] = true;
echo json_encode($response);
