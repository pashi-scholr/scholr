<?php
include_once('../controller/config.php');
session_start();

$userId = intval($_POST['user_id']);
$commentId = intval($_POST['comment_id']);
$liked = false;

// Check if like already exists
$checkSql = "SELECT 1 FROM comment_likes WHERE comment_id = $commentId AND user_id = $userId LIMIT 1";
$checkResult = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkResult) > 0) {
    // Unlike
    $deleteSql = "DELETE FROM comment_likes WHERE comment_id = $commentId AND user_id = $userId";
    mysqli_query($conn, $deleteSql);
    $liked = false;
} else {
    // Like
    $insertSql = "INSERT INTO comment_likes (comment_id, user_id) VALUES ($commentId, $userId)";
    mysqli_query($conn, $insertSql);
    $liked = true;
}

// Get new like count
$countSql = "SELECT COUNT(*) AS total FROM comment_likes WHERE comment_id = $commentId";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$newCount = $countRow['total'] ?? 0;

echo json_encode([
    'success'   => true,
    'liked'     => $liked,
    'likeCount' => $newCount
]);
exit;
