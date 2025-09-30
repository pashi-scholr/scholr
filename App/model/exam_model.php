<?php

if(isset($_POST['action'])=='submitExam' && !isset($_POST['student_exam'])){
  include('controller/config.php');
}elseif(isset($_POST['student_exam'])=='student_exam'){
 include('../controller/config.php');
}else{
  include('../controller/config.php');
}

//include('exam_model.php');

$model = new ExamModel($conn);
//dd($_POST);
$action = $_GET['action'] ?? $_POST['action'] ;

switch ($action) {
/*case 'submitExam':
    $studentId = $_POST['student_id'];
    $examId = $_POST['exam_id'];
    $answers = $_POST['answers'];

    // Determine exam type
    $stmt = $conn->prepare("SELECT question_type FROM questions WHERE exam_id = ?");
    $stmt->bind_param("i", $examId);
    $stmt->execute();
    $result = $stmt->get_result();

    $hasMCQ = $hasStructured = false;
    while ($row = $result->fetch_assoc()) {
        if ($row['question_type'] === 'multiple_choice') {
            $hasMCQ = true;
        } else {
            $hasStructured = true;
        }
    }

    if ($hasMCQ && !$hasStructured) {
        $examType = 'multiple_choice';
    } elseif (!$hasMCQ && $hasStructured) {
        $examType = 'structured';
    } else {
        $examType = 'mixed';
    }

    // Insert student attempt
    $status = 'completed';
    $stmt = $conn->prepare("INSERT INTO student_attempts (student_id, exam_id, started_at, completed_at, status, exam_type) VALUES (?, ?, NOW(), NOW(), ?, ?)");
    $stmt->bind_param("iiss", $studentId, $examId, $status, $examType);
    $stmt->execute();
    $attemptId = $stmt->insert_id;

    // Process answers
    $score = 0;
    $totalMarks = 0;

    foreach ($answers as $questionId => $answer) {
        // Fetch question details
        $stmt = $conn->prepare("SELECT question_type, correct_option, marks FROM questions WHERE id = ?");
        $stmt->bind_param("i", $questionId);
        $stmt->execute();
        $question = $stmt->get_result()->fetch_assoc();

        if ($question['question_type'] === 'multiple_choice') {
            $isCorrect = ($answer === $question['correct_option']) ? 1 : 0;
            $earnedMarks = $isCorrect ? $question['marks'] : 0;
            $score += $earnedMarks;
            $totalMarks += $question['marks'];

            // Store answer
            
            $stmt = $conn->prepare("INSERT INTO student_answers (attempt_id,exam_id,student_id, question_id, answer, is_correct) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiisi", $attemptId,$examId,$studentId, $questionId, $answer, $isCorrect);
            $stmt->execute();
        } else {
            // Store structured answer
            $stmt = $conn->prepare("INSERT INTO student_answers (attempt_id,exam_id,student_id, question_id, answer) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiis", $attemptId,$examId,$studentId, $questionId, $answer);
            $stmt->execute();
        }
    }

    // Update score if applicable
    if ($examType === 'multiple_choice') {
        $percentage = ($totalMarks > 0) ? ($score / $totalMarks) * 100 : 0;
        $stmt = $conn->prepare("UPDATE student_attempts SET score = ? WHERE id = ?");
        $stmt->bind_param("di", $percentage, $attemptId);
        $stmt->execute();

        // Redirect to result page
        header("Location: view/result.php?attempt_id=$attemptId");
        exit();
    } else {
        // Redirect back with success message
        header("Location: view/ex_timetable.php?course_id=$examId&message=success");
        exit();
    }*/
    case 'submitExam':
    $studentId = $_POST['student_id'];
    $examId = $_POST['exam_id'];
    $answers = $_POST['answers'];

    // 1. Determine exam type
    $stmt = $conn->prepare("SELECT question_type FROM questions WHERE exam_id = ?");
    $stmt->bind_param("i", $examId);
    $stmt->execute();
    $result = $stmt->get_result();

    $hasMCQ = $hasStructured = false;
    while ($row = $result->fetch_assoc()) {
        if ($row['question_type'] === 'multiple_choice') {
            $hasMCQ = true;
        } elseif ($row['question_type'] === 'structured' || $row['question_type'] === 'essay' || $row['question_type'] === 'paragraph' || $row['question_type'] === 'fill') {
            $hasStructured = true;
        }
    }

    $examType = $hasMCQ && $hasStructured ? 'mixed' :
                ($hasMCQ ? 'multiple_choice' : 'structured');
    $status = ($examType === 'multiple_choice') ? 'graded' : 'pending';

    // 2. Insert attempt
    $stmt = $conn->prepare("INSERT INTO student_attempts (student_id, exam_id, started_at, completed_at, status, exam_type) VALUES (?, ?, NOW(), NOW(), ?, ?)");
    $stmt->bind_param("iiss", $studentId, $examId, $status, $examType);
    $stmt->execute();
    $attemptId = $stmt->insert_id;

    // 3. Process answers
    $score = 0;
    $totalMarks = 0;

    foreach ($answers as $questionId => $answer) {
        $stmt = $conn->prepare("SELECT question_type, correct_option, marks FROM questions WHERE id = ?");
        $stmt->bind_param("i", $questionId);
        $stmt->execute();
        $question = $stmt->get_result()->fetch_assoc();

        if ($question['question_type'] === 'multiple_choice') {
            $isCorrect = ($answer === $question['correct_option']) ? 1 : 0;
            $earnedMarks = $isCorrect ? $question['marks'] : 0;
            $score += $earnedMarks;
            $totalMarks += $question['marks'];

            $stmt = $conn->prepare("INSERT INTO student_answers (attempt_id, exam_id, student_id, question_id, answer, is_correct, marks_awarded) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiisii", $attemptId, $examId, $studentId, $questionId, $answer, $isCorrect, $earnedMarks);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO student_answers (attempt_id, exam_id, student_id, question_id, answer, is_correct, marks_awarded) VALUES (?, ?, ?, ?, ?, NULL, NULL)");
            $stmt->bind_param("iiiis", $attemptId, $examId, $studentId, $questionId, $answer);
            $stmt->execute();
        }
    }

    // 4. Finalize score for MCQ
    if ($examType === 'multiple_choice') {
        $percentage = ($totalMarks > 0) ? ($score / $totalMarks) * 100 : 0;
        $stmt = $conn->prepare("UPDATE student_attempts SET score = ? WHERE id = ?");
        $stmt->bind_param("di", $percentage, $attemptId);
        $stmt->execute();

        header("Location: ../view/result.php?attempt_id=$attemptId");
        exit();
    } else {
        header("Location: ../view/ex_timetable.php?course_id=$examId&message=success");
        exit();
    }

    break;

        case 'createExam':
          // Step 1: Insert exam
          $title = $_POST['title'];
          $type = $_POST['type'];
          $question_type=$_POST['question_type'];
          $duration = $_POST['duration_minutes'];
          $date=$_POST['start_time'];
          $total_q = $_POST['total_questions'];
          $status = 'draft'; // default until finalized
          $course_id=$_POST['course_id'];
          $stmt = $conn->prepare("INSERT INTO exams (title, type,start_time,duration_minutes, status,course_id,total_questions) VALUES (?, ?, ?, ?, ?, ?, ?)");
          $stmt->bind_param("sssisii", $title, $type,$date ,$duration, $status,$course_id,$total_q);
          $stmt->execute();
          $exam_id = $stmt->insert_id;
  


          /* Step 2: Insert questions
          if (isset($_POST['questions']) && is_array($_POST['questions'])) {
              foreach ($_POST['questions'] as $index => $question) {
                  $question_text = $question['text'];
                  $question_type = $question['type'];
  
                  $stmt = $conn->prepare("INSERT INTO exam_questions (exam_id, question_text, question_type) VALUES (?, ?, ?)");
                  $stmt->bind_param("iss", $exam_id, $question_text, $question_type);
                  $stmt->execute();
                  $question_id = $stmt->insert_id;
  
                  // Step 3: If multiple choice, insert answers
                  if ($question_type == 'multiple_choice' && isset($question['answers'])) {
                      foreach ($question['answers'] as $ansText) {
                          $stmt = $conn->prepare("INSERT INTO exam_answers (question_id, answer_text) VALUES (?, ?)");
                          $stmt->bind_param("is", $question_id, $ansText);
                          $stmt->execute();
                      }
                  }
              }
          }*/
  
          // Redirect to preview
          header("Location: view/add_questions.php?exam_id=$exam_id&total_questions=$total_q&question_type=$question_type");
          break;

case 'save_questions':
    $exam_id = (int)$_POST['exam_id'];
    $questions = $_POST['questions'];

       $deleted_questions = $_POST['deleted_questions'] ?? [];

if (!empty($deleted_questions)) {
    foreach ($deleted_questions as $deleted_id) {
        $deleted_id = (int)$deleted_id;
        $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
        $stmt->bind_param("i", $deleted_id);
        $stmt->execute();
    }
}
    foreach ($questions as $position => $q) {
        $question_type = trim($q['type']);
        $question_text = trim($q['question_text']);

        // Normalize all non-MCQ types to be handled similarly
        $is_mcq = ($question_type === 'mcq');

        // Common check
        if (empty($question_text)) continue;
         //dd($_POST);
        // For MCQ
        if ($is_mcq) {
            $question_type="multiple_choice";
            $option_a = trim($q['option_a']);
            $option_b = trim($q['option_b']);
            $option_c = trim($q['option_c']);
            $option_d = trim($q['option_d']);
            $correct_option = trim($q['correct_option']);
          //dd($_POST);
            if (empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($correct_option)) {
                continue;
            }
              // dd($_POST);
            if (!empty($q['question_id'])) {
                $qid = (int)$q['question_id'];
                $stmt = $conn->prepare("UPDATE questions 
                    SET question_text = ?, question_type = ?, option_a = ?, option_b = ?, option_c = ?, option_d = ?, correct_option = ?, position = ? 
                    WHERE id = ?");
                $stmt->bind_param("sssssssii", $question_text, $question_type, $option_a, $option_b, $option_c, $option_d, $correct_option, $position, $qid);
            } else {
                $stmt = $conn->prepare("INSERT INTO questions 
                    (exam_id, question_text, question_type, option_a, option_b, option_c, option_d, correct_option, position) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isssssssi", $exam_id, $question_text, $question_type, $option_a, $option_b, $option_c, $option_d, $correct_option, $position);
            }

        } else {
            $answer_text = trim($q['answer_text']);
            $marks = isset($q['marks']) ? (int)$q['marks'] : 1;

            if (empty($answer_text)) continue;

            if (!empty($q['question_id'])) {
                $qid = (int)$q['question_id'];
                $stmt = $conn->prepare("UPDATE questions 
                    SET question_text = ?, question_type = ?, answer_text = ?, marks = ?, position = ? 
                    WHERE id = ?");
                $stmt->bind_param("sssiii", $question_text, $question_type, $answer_text, $marks, $position, $qid);
            } else {
                $stmt = $conn->prepare("INSERT INTO questions 
                    (exam_id, question_text, question_type, answer_text, marks, position) 
                    VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("isssii", $exam_id, $question_text, $question_type, $answer_text, $marks, $position);
            }
        }
           //dd($question_type);
        $stmt->execute();
    }

    header('Location: view/manage_exams.php');
    break;


        case 'finalizeExam':
          $examId = $_GET['exam_id'];
          $publish=$_GET['publish'];
          if($publish=="true"){
           $conn->query("UPDATE exams SET status = 'published' WHERE id = $examId");
          }else{
            $conn->query("UPDATE exams SET status = 'draft' WHERE id = $examId");
          }
          
          header('Location: ../view/manage_exams.php');
          break;
      
      case 'deleteExam':
          $examId = $_GET['exam_id'];
          if (!$model->hasStudentAttempts($examId)) {
              $model->deleteExam($examId);
          }
          header('Location: ../view/manage_exams.php');
          break;
          case 'updateExam':
    $exam_id = $_POST['exam_id'];

    $data = [
        'title' => $_POST['title'],
        'type' => $_POST['type'],
        'start_time' => $_POST['start_time'],
        'end_time' => $_POST['end_time'],
        'question_type' => $_POST['question_type'],
        'total_questions' => $_POST['total_questions'],
        'duration_minutes' => $_POST['duration_minutes'],
        'course_id' => $_POST['course_id']
    ];

    update('exams', $exam_id, $data);

    // Redirect to add_questions with query params
    header("Location: view/add_questions.php?exam_id=$exam_id&total_questions={$data['total_questions']}&question_type={$data['question_type']}");
    exit;
    break;

    default:
        // Handle other actions if needed
        break;

}

