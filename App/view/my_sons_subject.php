<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_parents.php'); ?>
<?php include_once('sidebar3.php'); ?>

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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    			<!-- Tour Modal -->
<div class="modal fade" id="parentTourModal" tabindex="-1" role="dialog" aria-labelledby="parentTourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="parentTourModalLabel">🎓 Suject/Courses Tour</h4>
      </div>
      <div class="modal-body">
        would you like a quick tour of your Childs Courses Reports and Progress?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startParentTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Subject
            <small>Routing</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Subject Routing</a></li>
        </ol>
	</section>

	<!-- table for view all records -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">My Child's Subject</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!-- MSK-00093-->
                		<table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th class="col-md-1">ID</th>
                                <th class="col-md-2">Name</th>
                                <th class="col-md-3">Subject</th>
                                <th class="col-md-2">Teacher</th>
                                <th class="col-md-1" id="step-monitoring">Progress</th>
                            </thead>
                        	<tbody>
<?php
include_once('../controller/config.php');

$index=$_SESSION["index_number"];
$user_type=$_SESSION['type'];
$current_year=date('Y');

$sql1="SELECT * FROM parents WHERE index_number='$index'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$my_son_index=$row1['my_son_index'];
  
/*
$sql="select subject_routing.id as sr_id,subject_routing.fee as s_fee,grade.name as g_name,subject.name as s_name,teacher.i_name as t_name
	  from student_subject
	  inner join subject_routing
      on student_subject.sr_id=subject_routing.id
	  inner join grade
      on subject_routing.grade_id=grade.id 
      inner join subject
      on subject_routing.subject_id=subject.id 
      inner join teacher
      on subject_routing.teacher_id=teacher.id
	  where student_subject.index_number='$my_son_index' and year='$current_year'";*/

      $sons_array=explode(',',$my_son_index);
$one=0;
$total=count($sons_array);
//dd($total);
while($one<$total){
	$my_son=$sons_array[$one];
      $sql="select student.full_name as std_name,student.id as std_id,subject.id as s_id,subject.name as s_name,teacher.full_name as t_name,course_logs.progress_status as p_status,course_logs.id as c_id,course_logs.registerd_at as reg
	  from course_logs
	  inner join subject
      on course_logs.course_id=subject.id
      inner join student
      on course_logs.index_number=student.index_number
      inner join teacher
      on subject.index_number=teacher.index_number
	  where course_logs.index_number='$my_son'";
$result=mysqli_query($conn,$sql);
$count = 0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
        $grade_id=$row['s_id'];
		$count++;
?>   
                                <tr>
                                    <td><?php echo $count; ?></td>
                                    <td><?php echo $row['std_name']; ?></td>
               						<td><?php echo $row['s_name']; ?></td>
               						<td><?php echo $row['t_name']; ?></td>
                                       <td><?php
                                       if($row['p_status']==1){
                                       echo '<a class="btn btn-xs btn-sucess" href="#modalPreviewform" onClick="showPreviewModal(this)" class="btn btn-warning btn-xs"  data-id="'.$row["std_id"].','.$grade_id.'" data-toggle="modal" id="child-performance-reports">Completed</a>';
                                       }
                                       elseif($row['p_status']==0){
                                        echo "<a class='btn btn-xs btn-warning' href=''>In-Progress</a>";
                                       }elseif($row['p_status']==2){
										echo "<a class='btn btn-xs btn-danger' href=''>Cancelled</a>";
									   } ?></td>
                            	</tr>
<?php } } $one++;}?>
                        	</tbody>
                    	</table>
                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
    	</div><!-- ./row -->
	</section> <!-- End of table section --> 
    <?php include('educator_report_view.php');?>
<!--redirect your own url when clicking browser back button -->

 	 	
</div><!-- /.content-wrapper -->  
                            
<?php include_once('footer.php');?>