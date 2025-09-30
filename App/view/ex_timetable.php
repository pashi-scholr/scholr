<?php
if (!isset($_SERVER['HTTP_REFERER'])) {
    header('location:../index.php');
    exit;
}
?>

<?php include_once('head.php'); ?>
<?php include_once('header_student.php'); ?>
<?php include_once('sidebar1.php'); ?>

<style>
.form-control-feedback {
    pointer-events: auto;
}
.set-width-tooltip + .tooltip > .tooltip-inner {
    min-width: 180px;
}
</style>

<?php
include_once('../controller/config.php');
$index = $_SESSION["index_number"];
//dd($_SESSION);
// Get student's country
$sql_student = "SELECT country FROM student WHERE index_number='$index'";
$res_student = mysqli_query($conn, $sql_student);
$row_student = mysqli_fetch_assoc($res_student);
$student_country = $row_student['country'];


// Get student's classes
$sql_class = "SELECT id FROM course_logs WHERE index_number='$index'";
$res_class = mysqli_query($conn, $sql_class);
$class_ids = [];
while ($row = mysqli_fetch_assoc($res_class)) {
    $class_ids[] = $row['course_id'];
}
$class_ids_str = implode(",", $class_ids);

// Get exams for those classes
$sql_exams = "
    SELECT e.id AS exam_id,e.*, s.name AS subject_name, t.full_name AS teacher_name, t.country AS teacher_country,s.id AS course_id
    FROM exams e
    JOIN subject s ON e.course_id = s.id
    JOIN teacher t ON s.index_number = t.index_number
    ORDER BY  e.start_time
";

$res_exams = mysqli_query($conn, $sql_exams);

//date_default_timezone_set('Your/Timezone'); // Set correctly
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Exam Timetable</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-calendar"></i> Home</a></li>
            <li><a href="#">Exam Timetable</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Your Exams</h3>
                <h4 style="color:red">INSTRUCTION: Always refresh the page to get updated exam ACTION buttons.</h4>
            </div>

            <div class="box-body table-responsive">
                <table id="example1" class="table table-bordered table-striped" >
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Exam Type</th>
                            <th>Teacher</th>
                            <th>Exam Date</th>
                            <th>Duration(Mins)</th>
                            <th>Venue</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($res_exams) == 0) {
                           // echo "<tr><td colspan='6'>No exams scheduled.</td></tr>";
                        }

                        while ($row = mysqli_fetch_assoc($res_exams)) {
                            $id=$row['exam_id'];
                            $type=$row['type'];
                            if($type=="mock"){
                             $type="Practice Test";
                            }else{
                                  $type="Final Exam";
                            }
                            
                            $subject = $row['subject_name'];
                            $teacher = $row['teacher_name'];
                            $duration=$row['duration_minutes'];
                            $teacher_country = $row['teacher_country'];
                            $teacher_timezone = $timezones[$teacher_country] ?? 'CAT';
                            $get_student_user=selectOne('student',['index_number'=>$index]);
		                    $student_country=$get_student_user['country'];
                            $student_timezone = $timezones[$student_country] ?? 'CAT';
                            $date = $row['start_time'];
                            $start_time = $row['start_time'];
                            $end_time = $row['end_time'];
                            $room = "Online";//$row['room'];

                           $original_time = date("h:i A", strtotime($start_time)) . " - " . date("h:i A", strtotime($end_time));
                            /* $converted_start = convertTimeZone("$date $start_time", $teacher_timezone, $student_timezone);
                            $converted_end = convertTimeZone("$date $end_time", $teacher_timezone, $student_timezone);
                            $converted_time = "$converted_start - $converted_end";*/
                          /*  $teacherTimeZone = $timezones[$teacher_country][0]; // Africa/Harare
$studentTimeZone = $timezones[$student_country][0]; // Asia/Tokyo

$teacherStartTime = $s_time; 
$convertedStartTime = convertTimeZone($teacherStartTime, $teacherTimeZone, $studentTimeZone);

$teacherEndTime = $e_time; 
$convertedEndTime = convertTimeZone($teacherEndTime, $teacherTimeZone, $studentTimeZone);
$zimOffset = getOffset($teacherTimeZone, $teacherStartTime);
$nlOffset = getOffset($studentTimeZone, $teacherStartTime);*/

                            echo "<tr>
                                <td>$subject</td>
                                <td>$type</td>
                                <td>$teacher</td>
                                <td>$date</td>
                                <td>$duration</td>
                                <td>$room</td>
                               <td>";?>
<?php
// Check if student has an attempt for this exam
$student_attempt_sql = "SELECT id, status FROM student_attempts WHERE student_id=? AND exam_id=? LIMIT 1";
/*$student_id_stmt = $conn->prepare("SELECT id FROM user WHERE index_number = ?");
$student_id_stmt->bind_param("s", $index);
$student_id_stmt->execute();
$student_id_result = $student_id_stmt->get_result();
$student_id_row = $student_id_result->fetch_assoc();*/
$student_id = $index;

$attempt_stmt = $conn->prepare($student_attempt_sql);
$attempt_stmt->bind_param("ii", $student_id, $row['id']); // $row['id'] is exam_id
$attempt_stmt->execute();
$attempt_result = $attempt_stmt->get_result();

if ($attempt_result->num_rows === 0) {
    $now = new DateTime(); // current time
$start_time = new DateTime($date);
$end_time = clone $start_time;
$duration=$duration+1;
$end_time->modify("+{$duration} minutes");

if ($now < $start_time) {
    $exam_status = 'Waiting for exam';
    $button = "btn btn-warning btn-xs";
} elseif ($now >= $start_time && $now <= $end_time) {
    $exam_status = 'Take exam';
    $button = "btn btn-primary btn-xs";
} else {
    $exam_status = 'Exam expired';
    $button = "btn btn-danger btn-xs";
}
if ($exam_status === 'Take exam'){
    echo "<a href='take_exam.php?exam_in_progress=" . $id . "' class='btn btn-primary btn-xs'>Take Exam</a>";
}else{
    echo "<a href='#' class='$button'>$exam_status</a>"; 
}
} else {
    $attempt = $attempt_result->fetch_assoc();
    if ($attempt['status'] == 'pending') {
        echo "<span class='btn btn-warning btn-xs'>Pending Grading</span>";
    } elseif ($attempt['status'] == 'graded') {
        echo "<a href='student_result_view.php?attempt_id=" . $attempt['id'] . "&exam_id=".$row['id']."' class='btn btn-success btn-xs'>View Results</a>";
    } else {
        echo "<span class='btn btn-default btn-xs'>Unavailable</span>";
    }
}
//echo "</tr>";
?>
</td>

                            </tr>
                       <?php }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php include_once('footer.php'); ?>
