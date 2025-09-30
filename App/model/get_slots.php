<?php
include_once('../controller/config.php');

$subject_id = $_POST['subject_id'];
$std_id = $_POST['std_id'];

$get_teacher = selectOne('subject', ['id' => $subject_id]);
$t_id = $get_teacher['index_number'];

$response = [];

$get_student = selectOne('student', ['id' => $std_id]);
$std_index = $get_student['index_number'];

$check_course_purchase = selectOne('course_logs', [
    'index_number' => $std_index,
    'progress_status' => 0,
    'course_id' => $subject_id
]);

$log_id = $check_course_purchase['id'];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

foreach ($days as $day) {
    $stmt = $conn->prepare("
        SELECT id AS slot_id, start_time as time, start_time, end_time, booked, subject_id 
        FROM timetable 
        WHERE subject_id = ? AND day = ?
    ");
    $stmt->bind_param("is", $subject_id, $day);
    $stmt->execute();
    $result = $stmt->get_result();
    $slots = [];

    while ($row = $result->fetch_assoc()) {
        // 🟡 Begin availability logic
        $slot_booked_by = (int)$row['booked'];
        $slot_course_id = (int)$row['subject_id'];
        $available = true;

        if ($slot_booked_by !== 0) {
            // Check if the student who booked has paid
            $stmt2 = $conn->prepare("
                SELECT 1 FROM course_logs 
                WHERE index_number = ? AND course_id = ?
            ");
            $stmt2->bind_param("ii", $slot_booked_by, $slot_course_id);
            $stmt2->execute();
            $stmt2->store_result();
            $has_paid = $stmt2->num_rows > 0;
            $stmt2->close();

            if ($has_paid) {
                $available = false; // Slot locked
            }
        }
        // 🟡 End availability logic

        // Timezone conversion
        $s_time = $row['start_time'];
        $e_time = $row['end_time'];
        $get_student_user = selectOne('student', ['id' => $std_id]);
        $student_country = $get_student_user['country'];

        $get_teacher_user = selectOne('teacher', ['index_number' => $t_id]);
        $teacher_country = $get_teacher_user['country'];

        $teacherTimeZone = $timezones[$teacher_country][0];
        $studentTimeZone = $timezones[$student_country][0];

        $convertedStartTime = convertTimeZone($s_time, $teacherTimeZone, $studentTimeZone);
        $convertedEndTime = convertTimeZone($e_time, $teacherTimeZone, $studentTimeZone);

        $zimOffset = getOffset($teacherTimeZone, $s_time);
        $nlOffset = getOffset($studentTimeZone, $s_time);

        $slots[] = [
            'slot_id' => $row['slot_id'],
            'time' => $row['time'],
            'start_time' => $convertedStartTime,
            'end_time' => $convertedEndTime,
            'available' => $available,
            'booked_by_me' => ($slot_booked_by === (int)$std_id)
        ];
    }

    $response[$day] = $slots;
}

// Remove dd($response); if present in production
header('Content-Type: application/json');
echo json_encode($response);