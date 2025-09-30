<?php
// like_group.php
include_once('../controller/config.php');
session_start();

$group_id = $_POST['group_id'];
$user_id = $_POST['user_id'];

// Check if already liked
$likeCheck = selectOne('group_likes', ['group_id' => $group_id, 'user_id' => $user_id]);

if ($likeCheck) {
    // Unlike
    delete('group_likes', ['id' => $likeCheck['id']]);
} else {
    // Like
    create('group_likes', ['group_id' => $group_id, 'user_id' => $user_id]);
}

// Return updated count
$countRow = runQuery("SELECT COUNT(*) AS total FROM group_likes WHERE group_id = $group_id")[0];
echo $countRow['total'];
