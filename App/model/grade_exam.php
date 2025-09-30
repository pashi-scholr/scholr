<?php
include_once('../controller/config.php');
$attemptId = $_POST['attempt_id'];
$marks = $_POST['marks'];
$comments = $_POST['comments'];

$totalStructured = 0;

foreach ($marks as $answerId => $mark) {
    $comment = $comments[$answerId] ?? null;
    $stmt = $conn->prepare("UPDATE student_answers SET marks_awarded = ?, educator_comment = ? WHERE id = ?");
    $stmt->bind_param("isi", $mark, $comment, $answerId);
    $stmt->execute();
    $totalStructured += $mark;
}

// Fetch MCQ score (if any)
$stmt = $conn->prepare("SELECT SUM(marks_awarded) AS total_mcq FROM student_answers WHERE attempt_id = ? AND is_correct IS NOT NULL");
$stmt->bind_param("i", $attemptId);
$stmt->execute();
$mcqScore = $stmt->get_result()->fetch_assoc()['total_mcq'] ?? 0;

// Combine scores
$totalScore = $mcqScore + $totalStructured;

$stmt = $conn->prepare("UPDATE student_attempts SET score = ?, status = 'graded' WHERE id = ?");
$stmt->bind_param("di", $totalScore, $attemptId);
$stmt->execute();

header("Location: ../view/educator_pending_attempts.php?message=Grading+Complete");
