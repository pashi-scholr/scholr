<?php
include_once('../controller/config.php');
session_start();

$action = $_POST['action'];
$group_id = $_POST['group_id'];
$user_id = $_SESSION['index_number'];

if ($action === 'join') {
    $stmt = $conn->prepare("INSERT IGNORE INTO group_members (group_id, user_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $group_id, $user_id);
    $stmt->execute();
    echo json_encode(['status' => 'joined']);
} elseif ($action === 'leave') {
    $stmt = $conn->prepare("DELETE FROM group_members WHERE group_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $group_id, $user_id);
    $stmt->execute();
    echo json_encode(['status' => 'left']);
}
?>
