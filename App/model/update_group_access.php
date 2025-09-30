<?php
include_once('../controller/config.php');

if (isset($_POST['group_id'], $_POST['access'])) {
    $groupId = intval($_POST['group_id']);
    $access = $_POST['access'] === "Public" ? "Public" : "Private";

    $stmt = $conn->prepare("UPDATE community_group SET access = ? WHERE id = ?");
    $stmt->bind_param("si", $access, $groupId);
    $success = $stmt->execute();

    echo json_encode(["success" => $success]);
    exit;
}

echo json_encode(["success" => false]);
?>
