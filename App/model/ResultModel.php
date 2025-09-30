<?php
class ResultModel {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function getExamInfo($attemptId) {
        $stmt = $this->conn->prepare("SELECT e.title AS exam_title, sa.score
                                      FROM student_attempts sa
                                      JOIN exams e ON sa.exam_id = e.id
                                      WHERE sa.id = ?");
        $stmt->bind_param("i", $attemptId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

        public function total_score($exam_id) {
        $stmt = $this->conn->prepare("SELECT sum(marks) as marks
                                      FROM questions 
                                      WHERE exam_id = ?");
        $stmt->bind_param("i", $exam_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAnswersWithDetails($attemptId) {
        $stmt = $this->conn->prepare("
            SELECT q.question_text, q.question_type, q.marks, sa.answer, sa.marks_awarded, sa.educator_comment
            FROM student_answers sa
            JOIN questions q ON sa.question_id = q.id
            WHERE sa.attempt_id = ?
        ");
        $stmt->bind_param("i", $attemptId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
