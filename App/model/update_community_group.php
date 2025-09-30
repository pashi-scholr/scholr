<?php
include_once('../controller/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['group_id']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $access = $_POST['access'];

    // Fetch the current group
    $group = selectOne('community_group', ['id' => $group_id]);
    if (!$group) {
        echo json_encode(['success' => false, 'message' => 'Group not found']);
        exit;
    }

    // Check if current user is the owner
    session_start();
    $currentUser = selectOne('user', ['index_number' => $_SESSION['index_number']]);
    if ($group['owner_id'] != $currentUser['id']) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $imagePath = $group['image']; // Keep old image if no new one

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../uploads/';
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }

    $sql = "UPDATE community_group 
            SET name=?, description=?, access=?, image=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $name, $description, $access, $imagePath, $group_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
}
