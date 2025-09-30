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

.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}


.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.5s;
    animation-name: animatetop;
    animation-duration: 0.5s;
	

}

.modal-content1 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: 25%; 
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

.cal-table{
	
width:100%;
padding:0;
margin:0;	
}

#calendar_dates{
	padding:10px;
	margin-left:10px;
	width:95%;	
	
}

.tHead{
	
	height:40px;
	background-color:#8e1c82;
	color:#FFF;
	text-align:center;
	border:1px solid #FFF;
	width:70px;
}

.cal-tr{
	height:50px;
	
}

.td_no_number{
	border:1px solid white;
	width:70px;
	background-color:#979045;
	padding:0;
}



.cal-number-td{
	border:1px solid white;
	width:70px;
	background-color:#677be2 ;
	color:white;
	
		
}


.h5{
	color:#FFF;
	display: inline-block;
	background:#636;
	width:15px;
	height:15px;	
	font-size:11px;
	font-weight:bold;
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
	text-align:center;
	float:right;
	padding-top:1px;
	margin-bottom:50%;
	
}
.div-event-c{
	margin-top:65%;
	height:17px;
	
}

#cal_month{
	width:20%;
	border-radius:5%;
	
	padding:0;
}
#cal_year{
	width:15%;
	border-radius:5%;
	margin-left:5px;
	padding:0;
}

#btnShow{
	
	margin-left:5px;
	
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Dashboard
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Dashboard</a></li>
    	</ol>
	</section>
    
<?php
include_once('../controller/config.php');

$my_index= $_SESSION["index_number"];

$sql="SELECT * FROM student WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name

?>    
	
     <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row" id="step-dashboard">
      <div class="col-md-3 col-sm-6 col-xs-12">
          <a style="text-decoration:none" href="my_subject.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="fa fa-book"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">My Courses</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM course_logs WHERE index_number='$my_index'";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div></a>
          <!-- /.info-box -->
        </div>

        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <a style="text-decoration:none" href="subscriptions.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:grey;"><i class="fa fa-home"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">My Subscriptions</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM booking_logs  where index_number='$my_index' and status in ('0','1')";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];
/*
$sql111="SELECT count(id) FROM course_logs  where index_number='$my_index' and progress_status in ('0')";
$total_count111=0;

$result111=mysqli_query($conn,$sql111);
$row111=mysqli_fetch_assoc($result111);
$total_count111=$row111['count(id)'];*/

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div></a>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>
      </div>
      <!-- /.row -->
     <h4><?php echo $name; ?>,<strong><span style="color:#cf4ed4;"> Welcome back! </span></strong></h4>
       
</script>
<!-- Tour Modal -->
<div class="modal fade" id="startTourModal" tabindex="-1" role="dialog" aria-labelledby="tourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="tourModalLabel">🎓 Student Tour</h4>
      </div>
      <div class="modal-body">
        Welcome <?php echo $name; ?>, would you like a quick tour of your student dashboard?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
		<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<center><h4 class="box-title" id="live-session-join">My Timetable</h4></center>
			<?php	include_once('../controller/config.php');

			$index=$_SESSION["index_number"];
			//dd($index);
			$sql222="select  subject.class_size as size
			from course_logs
			inner join subject
			on course_logs.course_id=subject.id
			inner join timetable
			on course_logs.course_id=timetable.subject_id
			where course_logs.index_number='$index' and timetable.booked != '$index'";
			$result222=mysqli_query($conn,$sql222);
			$data[]="";
			while($row222=mysqli_fetch_assoc($result222)){
           if($row222['size']==1){
			$data[]=$row['size'];
		   }
			}
			if(!empty($data)){
			?>
			<p style="color:red;"><Strong>Notice: </Strong>You have One on One Sessions Please got to 'Courses > My Courses' to book slots so that they will be available to your timetable</p>
			<?php };?>
                <div class="box">
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead style="color:white; background-color:#666;">
                                <th class="col-md-1">Time</th>
                                <th class="col-md-1">Sunday</th>
                                <th class="col-md-1">Monday</th>
                                <th class="col-md-1">Tuesday</th>
                                <th class="col-md-1">Wednesday</th>
                                <th class="col-md-1">Thursday</th>
                                <th class="col-md-1">Friday</th>
                                <th class="col-md-1">Saturday</th>
                             </thead>
                             <tbody>
                                
<?php

$current_year=date('Y');
            
           
$sql2="select  course_logs.course_id as s_id,subject.index_number as t_id
       from course_logs
	   inner join subject
	   on course_logs.course_id=subject.id
	   where course_logs.index_number='$index'";
	   
$result2=mysqli_query($conn,$sql2);
while($row2=mysqli_fetch_assoc($result2)){
	$s_id=$row2['s_id'];
	$t_id=$row2['t_id'];
	
	$sql3="SELECT 
           DISTINCT start_time,end_time
	       FROM
  		      timetable
	       WHERE
  		   subject_id='$s_id' AND teacher_id='$t_id'  AND  (timetable.booked=1 || timetable.booked='$index')
	       ORDER BY
  		      start_time";
	
	$result3=mysqli_query($conn,$sql3);
	while($row3=mysqli_fetch_assoc($result3)){
		$s_time=$row3['start_time'];
		$e_time=$row3['end_time'];
		$get_student_user=selectOne('student',['index_number'=>$index]);
		$student_country=$get_student_user['country'];
		$get_teacher_user=selectOne('teacher',['index_number'=>$t_id]);
		$teacher_country=$get_teacher_user['country'];
		// Example: Convert 8:00 AM Zimbabwe time to Japan time
$teacherTimeZone = $timezones[$teacher_country][0]; // Africa/Harare
$studentTimeZone = $timezones[$student_country][0]; // Asia/Tokyo

$teacherStartTime = $s_time; 
$convertedStartTime = convertTimeZone($teacherStartTime, $teacherTimeZone, $studentTimeZone);

$teacherEndTime = $e_time; 
$convertedEndTime = convertTimeZone($teacherEndTime, $teacherTimeZone, $studentTimeZone);
	
?>    
                 	<tr>
                    	<th  style="color:white; background-color:#666;">
                        	<?php echo $convertedStartTime." - ".$convertedEndTime; ?>			
                            
                        </th>
                        <td bgcolor="#e93981" style="color:white;">
<?php 
include_once('../controller/config.php');

$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Sunday'";
	  	  
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){ 
		
?>    	
                      
					   		<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
							
                       	
<?php } } ?>
	
						</td>
						 <td bgcolor="#d7cb40" style="color:white;">
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Monday'";
	  
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) { 
	while($row=mysqli_fetch_assoc($result)){ 
?>    	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
							
                            
<?php } } ?>
						</td>
						<td bgcolor="#fad02c" style="color:white;">
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Tuesday'";
	  
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) { 
	while($row=mysqli_fetch_assoc($result)){ 
?>    	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                        	  <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
<?php  } } ?>
    					</td>
						<td bgcolor="#0c807f" style="color:white;">
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Wednesday'";

$result=mysqli_query($conn,$sql);	  
if (mysqli_num_rows($result) > 0) { 
	while($row=mysqli_fetch_assoc($result)){ 
?>    	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
							
                            
                     	
<?php } } ?>
    					</td>
						<td bgcolor="#e93981" style="color:white;">
                        
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Thursday'";
	  
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) { 
	while($row=mysqli_fetch_assoc($result)){ 
?>    	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
							
                           
                     	
<?php } } ?>
    					</td>
						<td bgcolor="#1ed7bd" style="color:white;">
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Friday'";
	  
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
?>    	
                     	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
							<?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
							
                            
<?php  } } ?>
    					</td>
						 <td bgcolor="#fad02c" style="color:white;">
<?php 
include_once('../controller/config.php');
	
$sql="select subject.name as s_name,teacher.full_name as t_name,class_room.name as c_name,course_type,url,timetable.location as t_location,venue.name as v_name
      from timetable
	  inner join subject
	  on timetable.subject_id=subject.id
	   inner join venue
	  on timetable.location=venue.id
	  inner join teacher
	  on timetable.teacher_id=teacher.index_number
	  inner join class_room
	  on timetable.classroom_id=class_room.id
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Saturday'";
	 
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) { 
	while($row=mysqli_fetch_assoc($result)){
	
?>    	
							<?php if($row['course_type']=="Instant"){?><?php echo $row['s_name']; ?><br>
						    <?php echo $row['t_name']; ?><br>
                            <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} ?> <?php if($row['t_location']==1):?>
				                             <a  href="<?php echo urldecode($row['url']);?>" onclick="alert('You are about to join this class.');" target="_blank" class="btn btn-warning text-white" style="color:white; cursor:pointer;" >Join</a><br>
											 <?php endif;?>
							<?php }else{
								echo $row['s_name'];?><br>
							<?php echo $row['t_name']; ?><br>
                              <?php if($row['t_location']==1){echo $row['c_name'];}else{ echo $row['v_name'];} }?><br>
                            
<?php } } ?>
    					</td>
					</tr>
<?php } } ?>
                            </tbody>
                        </table>
                    </div><!-- /.box-body -->	
                </div><!-- /.box -->
            </div><!-- /.col-md-10 -->
        </div><!-- /.row -->
<!--redirect your own url when clicking browser back button -->


</div><!-- /.content-wrapper -->    
<?php include_once('footer.php'); ?>