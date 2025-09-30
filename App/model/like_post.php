<?php
include_once('../controller/config.php');
session_start();

$post_id = $_POST['post_id'];
$user_id = $_POST['user_id'];

$liked = selectOne('group_post_likes', ['post_id' => $post_id, 'user_id' => $user_id]);

if ($liked) {
    delete('group_post_likes', ['id' => $liked['id']]);
} else {
    create('group_post_likes', ['post_id' => $post_id, 'user_id' => $user_id]);
}

$countRow = runQuery("SELECT COUNT(*) AS total FROM group_post_likes WHERE post_id = $post_id");
echo $countRow['total'];
