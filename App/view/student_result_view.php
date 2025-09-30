<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_student.php'); ?>
<?php include_once('sidebar1.php'); ?>
<?php include_once('alert.php'); ?>

<style>

body { 
	overflow-y:scroll;
}
.modal-content1 {
   position: absolute;
   left: 125px; 
}
@media only screen and (max-width: 500px) {

	.modal-content1 {
   		
		position:static;
   
	}
}

.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
}
.set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
	 
}

.msk-fade{  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}

/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

</style>
<?php
include_once('../controller/config.php');
require_once '../model/ResultModel.php';

$attemptId = $_GET['attempt_id'] ?? null;
if (!$attemptId) {
    die("Attempt ID is missing.");
}
$exam_id=$_GET['exam_id'];
$model = new ResultModel($conn);
$examInfo = $model->getExamInfo($attemptId);
$answers = $model->getAnswersWithDetails($attemptId);
$total_marks=$model->total_score($exam_id);
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Exam
            <small>Overview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Exam Overview</a></li>
        </ol>
	</section>
  	<!-- Main content -->
    <section class="content">
<div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Overview</h3>
            </div>

            <div class="box-body">
<div class="meta">
    <p><strong>Exam Title:</strong> <?= htmlspecialchars($examInfo['exam_title']) ?></p>
    <p class="score"> <h4>Total Score: <?= htmlspecialchars(number_format($examInfo['score']/$total_marks['marks']*100),0) ?>%</h4></p>
</div>
<hr>
<?php foreach ($answers as $index => $row): ?>
    <div class="question">
        <p><strong>Q<?= $index + 1 ?>:</strong> <?= nl2br(htmlspecialchars($row['question_text'])) ?></p>
        <p><strong>Answer:</strong> <?= nl2br(htmlspecialchars($row['answer'])) ?></p>
        <p><strong>Marks Awarded:</strong> <?= htmlspecialchars($row['marks_awarded'] ?? 0) ?> / <?= htmlspecialchars($row['marks']) ?></p>
        <?php if (!empty($row['educator_comment'])): ?>
            <p class="comment">Educator Comment: <?= nl2br(htmlspecialchars($row['educator_comment'])) ?></p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
            </div>
        </div>
</section><!-- End of form section -->
</div><!-- /.content-wrapper -->  
               

               
<?php include_once('footer.php');?>
