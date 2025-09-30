<?php
class AttemptModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getPendingAttempts() {
        $stmt = $this->conn->query("SELECT sa.id, u.email AS student_name, e.title AS exam_title,sa.completed_at AS completed_at
                                    FROM student_attempts sa
                                    JOIN user u ON sa.student_id = u.index_number
                                    JOIN exams e ON sa.exam_id = e.id
                                    WHERE sa.status = 'pending'");
        return $stmt->fetch_all(MYSQLI_ASSOC);
    }

    public function getStudentAttempts($studentId) {
    $stmt = $this->conn->prepare("SELECT id, score, status FROM student_attempts WHERE student_id = ?");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

}
