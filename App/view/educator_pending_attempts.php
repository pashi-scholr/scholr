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
require_once '../model/AttemptModel.php';
$model = new AttemptModel($conn);
$pendingAttempts = $model->getPendingAttempts();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Exam
            <small>Attempts</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Exam Attempts</a></li>
        </ol>
	</section>
  <!-- table for view all records -->
       
	<!-- Main content -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">Exam Attempts</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!-- MSK-00093-->
                		<table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th class="col-md-1">ID</th>
                                <th class="col-md-1">Student Name</th>
                                <th class="col-md-1">Exam Title</th>
                                <th class="col-md-1">Attempt Date</th>
                                <th class="col-md-2">Action</th>
                            </thead>
                        	<tbody>

<?php foreach ($pendingAttempts as $attempt): 
  $count++;
  ?>
  
                                <tr>
                                    <td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $attempt['id']; ?>"><?= htmlspecialchars($attempt['student_name']) ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $attempt['id']; ?>"><?= htmlspecialchars($attempt['exam_title']) ?></td>
                <!--MSK-000115-td2--><td id="td3_<?php echo $attempt['id']; ?>"><?= htmlspecialchars($attempt['completed_at']) ?></td>
               <!--MSK-000115-td3--><td id="td4_<?php echo $attempt['id']; ?>"><a href="grade_attempt_form.php?attempt_id=<?= $attempt['id'] ?>" class="btn btn-primary">Grade</a></td>
            
                            	</tr>
<?php endforeach; ?>
                        	</tbody>
                    	</table>
                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
    	</div><!-- ./row -->
	</section> <!-- End of table section --> 

</div><!-- /.content-wrapper -->  
               

               
<?php include_once('footer.php');?>
