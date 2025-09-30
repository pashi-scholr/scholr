<?php
class AnswerModel {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }

    public function getStructuredAnswers($attemptId) {
        $stmt = $this->conn->prepare("SELECT sa.id AS answer_id, q.question_text, sa.answer, q.marks
                                      FROM student_answers sa
                                      JOIN questions q ON sa.question_id = q.id
                                      WHERE sa.attempt_id = ? AND q.question_type != 'multiple_choice'");
        $stmt->bind_param("i", $attemptId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
