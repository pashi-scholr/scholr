<?php
include('../controller/config.php');

$model = new ExamModel($conn);
$draftExamId = $_GET['exam_id'] ?? null;

$exam = $model->getExam($draftExamId);
$questions = $model->getExamQuestions($draftExamId);

include_once('head.php'); 
$user=$_SESSION['index_number'];
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
 $owner="";
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php');
 $owner=0; 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php');
	$owner=$_SESSION['index_number'];
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}elseif($get_user['type']=="Parents"){
  $user_type="Parents";
	include_once('header_parents.php'); 
	include_once('sidebar3.php'); 
}elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
	$get_institution=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_institution['institution'];
}
?>
    <style>
        .correct-answer {
            font-weight: bold;
            color: green;
        }
        .question-box {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #f9f9f9;
        }
        .answer-option {
            margin-left: 15px;
        }
    </style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>Preview Exam</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-calendar"></i> Home</a></li>
            <li><a href="#">Preview Exam</a></li>
        </ol>
    </section>
        <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Preview Exams</h3>
            </div>

            <div class="box-body ">
<div class="container_new">
    <h3>Preview: <?php echo htmlspecialchars($exam['title']); ?></h3>
    <p><strong>Duration:</strong> <?php echo htmlspecialchars($exam['duration_minutes']); ?> minutes</p>
    <p><strong>Type:</strong> <?php echo ucfirst(htmlspecialchars($exam['type'])); ?></p>

    <ol>
    <?php while ($q = $questions->fetch_assoc()): 
       
        ?>
        <li class="question-box">
            <strong><?php echo htmlspecialchars($q['question_text']); ?></strong>
            <br><small><em>Type: <?php echo ucfirst($q['question_type']); ?></em></small>

            <?php if ($q['question_type'] === 'multiple_choice'): ?>
                <ul>
                    <?php
                    $options = ['a', 'b', 'c', 'd'];
                    foreach ($options as $opt) {
                        $key = 'option_' . $opt;
                        if (!empty($q[$key])) {
                            $isCorrect = strtolower($q['correct_option']) === $opt;
                            ?>
                            <li class="answer-option <?php echo $isCorrect ? 'correct-answer' : ''; ?>">
                                <?php echo strtoupper($opt) . '. ' . htmlspecialchars($q[$key]); ?>
                                <?php if ($isCorrect): ?> <span class="label label-success">Correct</span> <?php endif; ?>
                            </li>
                            <?php
                        }
                    }
                    ?>
                </ul>

            <?php elseif ($q['question_type'] == 'structured' || $q['question_type'] == 'paragraph' || $q['question_type'] == 'essay'  || $q['question_type'] == 'fill'): ?>
                <p><em>Structured response (text)</em></p>
                <?php if (!empty($q['answer_text'])): ?>
                    <p><strong>Expected Answer:</strong> <?php echo htmlspecialchars($q['answer_text']); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </li>
    <?php endwhile; ?>
    </ol>
       <?php if($exam['status']=="draft"):?>
    <a href="../model/exam_model.php?action=finalizeExam&exam_id=<?php echo $draftExamId; ?>&publish=true" class="btn btn-success">Confirm & Publish</a>
     <a href="create_exam.php?edit=1&exam_id=<?php echo $draftExamId; ?>" class="btn btn-warning">Go Back & Edit</a>
    <?php else:?>
        <a href="../model/exam_model.php?action=finalizeExam&exam_id=<?php echo $draftExamId; ?>&publish=false" class="btn btn-success">Disable Exam</a>
        <?php endif;?>
   
</div>

            </div>
        </div>
    </section>
</div>
<?php //include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>
