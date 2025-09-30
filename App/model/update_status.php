<?php
session_start();
//
//require 'db.php'; // connection file
include_once('../controller/config.php');

$user_id = $_SESSION['id'] ?? null;
//dd($user_id);
if ($user_id) {
    $stmt = $conn->prepare("REPLACE INTO user_sessions (user_id, last_active) VALUES (?, NOW())");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}
?>
