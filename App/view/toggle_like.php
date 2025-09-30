<?php
include_once('../controller/config.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];
$commentId = intval($_POST['comment_id']);

// Check if already liked
$exists = runQuery("SELECT 1 FROM comment_likes WHERE comment_id = $commentId AND user_id = $userId");

if ($exists) {
    // Unlike
    runQuery("DELETE FROM comment_likes WHERE comment_id = $commentId AND user_id = $userId");
    $liked = false;
} else {
    // Like
    runQuery("INSERT INTO comment_likes (comment_id, user_id) VALUES ($commentId, $userId)");
    $liked = true;
}

// Get new count
$newCount = runQuery("SELECT COUNT(*) AS total FROM comment_likes WHERE comment_id = $commentId")[0]['total'];

echo json_encode(['success' => true, 'liked' => $liked, 'likeCount' => $newCount]);
