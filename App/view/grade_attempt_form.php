<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_teacher.php'); ?>
<?php include_once('sidebar2.php'); ?>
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
require_once '../model/AnswerModel.php';
$attemptId = $_GET['attempt_id'] ?? null;

if (!$attemptId) {
    die("Attempt ID is required.");
}

$model = new AnswerModel($conn);
$answers = $model->getStructuredAnswers($attemptId);

?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Exam
            <small>Grading</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Exam Grading</a></li>
        </ol>
	</section>
  	<!-- Main content -->
    <section class="content">
    	<div class="row">
        	<!-- left column -->
            <div class="col-md-12">
            	<!-- general form elements -->
              	<div class="box box-primary">
                	<div class="box-header with-border">
                  		<h3 class="box-title"></h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../model/grade_exam.php" method="post" enctype="multipart/form-data">
                  		<div class="box-body col-md-4">
                        <input type="hidden" name="attempt_id" value="<?= htmlspecialchars($attemptId) ?>">
  <?php
  $count=0;
  foreach ($answers as $row):
  $count++; ?>
    <div>
      <p><?php echo $count.".";?> <strong><?= htmlspecialchars($row['question_text']." [".$row['marks']." marks]") ?></strong></p>
      <div class="form-group" id="divSubject">
      <p>Student Answer: <?= nl2br(htmlspecialchars($row['answer'])) ?></p>
      <input type="number"  class="form-control rounded-input" name="marks[<?= $row['answer_id'] ?>]" max="<?= $row['marks'] ?>" placeholder="Earned Marks" required>
      </div>
      <div class="form-group" id="divDescription">
      <textarea class="form-control rounded-input" name="comments[<?= $row['answer_id'] ?>]" placeholder="Comment (optional)"></textarea>
      </div>
    </div>
  <?php endforeach; ?>

                    		
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
							<div class="col-md-12">
						  <button type="submit" class="btn btn-primary">Submit Grades</button>
							</div>
						</div>
					</form>
				</div><!-- /.box -->
			</div>
		</div>
	</section><!-- End of form section -->
</div><!-- /.content-wrapper -->  
               

               
<?php include_once('footer.php');?>
