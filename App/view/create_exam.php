<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php 
include_once('../controller/config.php');
include_once('head.php'); 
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

$is_edit = isset($_GET['edit']) && $_GET['edit'] == 1 && isset($_GET['exam_id']);
$exam_data = [];

if ($is_edit) {
    $exam_id = $_GET['exam_id'];
    $exam_data = selectOne('exams', ['id' => $exam_id]);
}
?>

<style>

body { 
	overflow-y:scroll;
}
.modal-content1 {
   position: absolute;
   left: 125px; 
}
.checked {
  color: orange;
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

.cut-off-1line {
  overflow: hidden;
  max-width: 100%;
  text-overflow: ellipsis;
  width: fit-content;
  white-space: nowrap;
}

.cut-off-2lines {
  -webkit-box-orient: vertical;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  overflow: hidden;
}

</style>


<!-- Content Wrapper -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?= $is_edit ? 'Edit Exam' : 'Create Exam' ?>
            <small><?= $is_edit ? 'Update existing exam' : 'New' ?></small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Courses Routing</a></li>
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
                	<form role="form" action="../index.php" method="post" enctype="multipart/form-data">
                  		<div class="box-body col-md-4">
                    	<input type="hidden" name="action" value="<?= $is_edit ? 'updateExam' : 'createExam' ?>">
                    <?php if ($is_edit): ?>
                        <input type="hidden" name="exam_id" value="<?= $exam_data['id'] ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Exam Title</label>
                        <input type="text" class="form-control rounded-input" name="title" placeholder="Exam Title" required
                            value="<?= $is_edit ? htmlspecialchars($exam_data['title']) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label>Exam Type</label>
                        <select name="type" class="form-control rounded-select">
                            <option value="mock" <?= $is_edit && $exam_data['type'] == 'mock' ? 'selected' : '' ?>>Test</option>
                            <option value="final" <?= $is_edit && $exam_data['type'] == 'final' ? 'selected' : '' ?>>Final Exam</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Start Time</label>
                        <input type="datetime-local" class="form-control rounded-input" name="start_time"
                            value="<?= $is_edit ? date('Y-m-d\TH:i', strtotime($exam_data['start_time'])) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label>Duration(Mins)</label>
                        <input type="number" class="form-control rounded-input" name="duration_minutes"
                            value="<?= $is_edit ? $exam_data['duration_minutes'] : '' ?>">
                    </div>

                    <div class="form-group">
                        <label>Question Type</label>
                        <select name="question_type" class="form-control rounded-select">
                            <option value="multiple_choice" <?= $is_edit && $exam_data['question_type'] == 'multiple_choice' ? 'selected' : '' ?>>Multiple Choice</option>
                            <option value="structured" <?= $is_edit && $exam_data['question_type'] == 'structured' ? 'selected' : '' ?>>Structured</option>
                            <option value="mixed" <?= $is_edit && $exam_data['question_type'] == 'mixed' ? 'selected' : '' ?>>Mixed</option>
                        </select>
                    </div>

                    <!--<div class="form-group">
                        <label>Total Questions</label>-->
                        <input type="hidden" class="form-control rounded-input" name="total_questions"
                            value="1">
                    <!--</div>-->

                    <div class="form-group">
                        <label>Course</label>
                        <select name="course_id" class="form-control rounded-select">
                            <?php 
                            $courses = selectAll('subject',['index_number'=>$_SESSION['index_number']]);
                            foreach($courses as $course):
                            ?>
                            <option value="<?= $course['id'] ?>" <?= $is_edit && $exam_data['course_id'] == $course['id'] ? 'selected' : '' ?>>
                                <?= $course['name'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
							<div class="col-md-12">
							<button type="submit" class="btn btn-primary btn-block" name="do" value="<?= $is_edit ? 'update_exam' : 'create_exam' ?>">
                                <?= $is_edit ? 'Update Exam' : 'Create Exam' ?>
                             </button>
							</div>
						</div>
					</form>
				</div><!-- /.box -->
			</div>
		</div>
	</section><!-- End of form section -->
</div> 
<?php //include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>
