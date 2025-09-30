<?php
include_once('../controller/config.php');
$data = json_decode(file_get_contents("php://input"), true);
$userId = $data['user_id'];
$examId = $data['exam_id'];
$time = date('Y-m-d H:i:s');

//$conn = new mysqli("localhost", "root", "", "your_db");
$stmt = $conn->prepare("INSERT INTO tab_switches (user_id, exam_id, switch_time) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $userId, $examId, $time);
$stmt->execute();

echo json_encode(['status' => 'logged']);
?>
