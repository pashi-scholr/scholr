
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
$model = new ExamModel($conn);
$user=$_SESSION['index_number'];
$exams = $model->getAllExams($user);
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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>Manage Exams</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-calendar"></i> Home</a></li>
            <li><a href="#">Manage Exams</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"> Exams</h3>
            </div>

            <div class="box-body table-responsive">
                <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Exam Title</th>
                <th>Type</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($exam = $exams->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $exam['title']; ?></td>
                    <td><?php echo ucfirst($exam['type']); ?></td>
                    <td><?php echo $exam['duration_minutes']; ?> mins</td>
                    <td><?php echo $exam['status']; ?></td>
                    <td>
                        <?php
                        $hasAttempts = $model->hasStudentAttempts($exam['id']);
                        ?>
                        <a href="preview_exam.php?exam_id=<?php echo $exam['id']; ?>" class="btn btn-info btn-xs">Preview</a>
                        <?php if (!$hasAttempts): ?>
                            <a href="create_exam.php?edit=1&exam_id=<?php echo $exam['id']; ?>" class="btn btn-warning btn-xs">Edit</a>
                            <a href="../model/exam_model.php?action=deleteExam&exam_id=<?php echo $exam['id']; ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-xs">Delete</a>
                        <?php else: ?>
                            <span class="label label-default">Locked</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
<?php //include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>

</body>
</html>