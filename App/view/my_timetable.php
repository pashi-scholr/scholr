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

<style>

.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Timetable
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">My Timetable</a></li>
    	</ol>
	</section>
        <!-- Student Timetable Modal -->
<div class="modal fade" id="studentTimetableTourModal" tabindex="-1" role="dialog" aria-labelledby="studentTimetableTourLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="studentTimetableTourLabel">📅 Student Timetable Tour</h4>
      </div>
      <div class="modal-body">
        Learn how to access live classes and understand your class schedule.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startStudentTimetableTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- table for view all records -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">My Timetable </h3>
						<?php 
			include_once('../controller/config.php');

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
                    </div><!-- /.box-header -->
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

$sql1="SELECT * FROM course_logs WHERE index_number='$index'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);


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
$zimOffset = getOffset($teacherTimeZone, $teacherStartTime);
$nlOffset = getOffset($studentTimeZone, $teacherStartTime);
//dd($zimOffset."  ".$nlOffset);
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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Sunday'";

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
						 <td bgcolor="#90adc6" style="color:white;">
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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Monday'";
	  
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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Tuesday'";
	  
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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Wednesday'";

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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Thursday'";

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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Friday'";
	  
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
	  where  timetable.subject_id='$s_id' and timetable.teacher_id='$t_id' and  (timetable.booked=1 || timetable.booked='$index') and timetable.start_time='$s_time' and timetable.end_time='$e_time' and timetable.day='Saturday'";
	 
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
        </div>
     </section>   
      
</div><!-- /.content-wrapper -->  

<!--redirect your own url when clicking browser back button -->




<?php include_once('footer.php');?>   