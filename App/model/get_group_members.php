<?php
include_once('../controller/config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group_id = intval($_POST['group_id']);

    $members = runQuery("
        SELECT gu.*, u.type AS user_type, u.index_number, u.id AS uid
        FROM group_members gu
        JOIN user u ON gu.user_id = u.id
        WHERE gu.group_id = $group_id
    ");

    foreach ($members as &$m) {
        $table = $m['user_type'];
        $index_number = $m['index_number'];
        $details = runQuery("SELECT full_name, image_name FROM `$table` WHERE index_number = '$index_number' LIMIT 1");

        if ($details && count($details) > 0) {
            $m['full_name'] = $details[0]['full_name'];
            $m['image_name'] = !empty($details[0]['image_name']) ? $details[0]['image_name'] : 'uploads/empty_profile_picture.webp';
        } else {
            $m['full_name'] = 'Unknown User';
            $m['image_name'] = 'uploads/empty_profile_picture.webp';
        }
    }
//dd($m['image_name']);
    $currentUser = selectOne('user', ['index_number' => $_SESSION['index_number']]);
    $group = selectOne('community_group', ['id' => $group_id]);

    foreach ($members as $m) {
        echo '<div class="d-flex align-items-center mb-2 member-item">';
        echo '<img src="../' . $m['image_name'] . '" class="rounded-circle mr-2" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">';
        echo '<span class="flex-grow-1">' . htmlspecialchars($m['full_name']) . '</span>';

        if ($group['owner_id'] == $currentUser['id'] && $m['uid'] != $currentUser['id']) {
            echo '<button class="btn btn-sm btn-danger removeMemberBtn" data-user-id="' . $m['uid'] . '" style="padding:4px 6px;">';
            echo '<i class="fa fa-trash" aria-hidden="true"></i>';
            echo '</button>';
        }
        echo '</div>';
    }
}
