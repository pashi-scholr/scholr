<?php
include_once('../controller/config.php');

// Ensure this is an AJAX POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids_json = $_POST['user_ids'] ?? '[]';
    $ids = json_decode($ids_json, true);
   
    if (!is_array($ids)) {
        echo json_encode([]);
        exit;
    }

    $ids = array_map('intval', $ids);
    if (empty($ids)) {
        echo json_encode([]);
        exit;
    }

    $id_string = implode(',', $ids);
    //dd($id_string);
    $sql = "SELECT user_id FROM user_sessions WHERE user_id IN ($id_string) AND last_active >= NOW() - INTERVAL 60 SECOND";
    $result = $conn->query($sql);
//dd($sql);
    $online = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $online[] = (int)$row['user_id'];
        }
    }
//dd($online);
    echo json_encode($online);
}
?>
