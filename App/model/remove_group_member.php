<?php
include_once('../controller/config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['group_id']);
    $user_id_to_remove = intval($_POST['user_id']);

    $group = selectOne('community_group', ['id' => $group_id]);
    $currentUser = selectOne('user', ['index_number' => $_SESSION['index_number']]);

    if ($group['owner_id'] != $currentUser['id']) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM group_members WHERE group_id=? AND user_id=?");
    $stmt->bind_param("ii", $group_id, $user_id_to_remove);
    $stmt->execute();

    echo json_encode(['success' => true]);
}
