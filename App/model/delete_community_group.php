<?php
include_once('../controller/config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['group_id']);
    $group = selectOne('community_group', ['id' => $group_id]);

    if (!$group) {
        echo json_encode(['success' => false, 'message' => 'Group not found']);
        exit;
    }

    $user = selectOne('user', ['index_number' => $_SESSION['index_number']]);
    if ($group['owner_id'] != $user['id']) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM community_group WHERE id=?");
    $stmt->bind_param("i", $group_id);
    $stmt->execute();

    // Optionally delete related group_users
    $stmt2 = $conn->prepare("DELETE FROM group_members WHERE group_id=?");
    $stmt2->bind_param("i", $group_id);
    $stmt2->execute();

    echo json_encode(['success' => true]);
}
