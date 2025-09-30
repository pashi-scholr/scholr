<?php
include_once('../controller/config.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = $_POST['post_id'];
    $user_id = $_POST['user_id'];
    $comment = trim($_POST['comment']);
 $parent_id = isset($_POST['parent_id']) ? $_POST['parent_id'] : null;
    if ($comment != "") {
        $sql = "INSERT INTO group_comments (post_id, user_id, comment,parent_id) VALUES (?, ?, ?, ?)";
        //dd($sql);
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisi", $post_id, $user_id, $comment, $parent_id);
        if ($stmt->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }
    } else {
        echo 'empty';
    }
}
?>
