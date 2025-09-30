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
	$owner=$_SESSION['index_number'];
}elseif($get_user['type']=="Parents"){
	include_once('header_parents.php'); 
	include_once('sidebar3.php');
	$owner=$_SESSION['index_number'];
}
elseif($get_user['type']=="Affiliator"){
	include_once('header_affiliator.php'); 
	include_once('sidebar4.php');
	$owner=$_SESSION['index_number'];
}elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
	$get_institution=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_institution['institution'];
}
?>
<?php include_once('alert.php'); ?>

<style>
body { 
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}

.msk-fade {  
      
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

@media only screen and (max-width: 500px) {
	
.content {
	width:100% !important;
}

#example1{
	width:100% !important;
}
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
							<!-- Tour Modal -->
<div class="modal fade" id="institutionAdminTourModal" tabindex="-1" role="dialog" aria-labelledby="institutionAdminTourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="institutionAdminTourModalLabel">🎓 Venue Management Tour</h4>
      </div>
      <div class="modal-body">
        Would you like a quick tour of how to add and manage your venues?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startInstitutionAdminTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Venue
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Venue</a></li>
        </ol>
	</section>

    <!-- Main content -->
	 <?php if($get_user['type']!="Studernt"):?>
		<?php if($get_user['type']=="Admin" && $can_create==1){?>
    <section class="content">
    	<div class="row"><!-- left column -->
            <div class="col-md-12"><!-- general form elements -->
              	<div class="box box-primary" id="add-venue">
                	<div class="box-header with-border">
                  		<h3 class="box-title">Add Venue</h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../index.php" method="post" enctype="multipart/form-data">             
						<div class="box-body">
                			<div class="form-group" id="divName">
                    			<label for="">Name</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter venue name" name="name" autocomplete="off">                    
                    		</div>
                            <div class="form-group" id="divVenueAddress">
                      			<label for="">Address</label>
                      			<input type="text" class="form-control rounded-input" id="venue_address" placeholder="Enter venue address" name="venue_address"  		autocomplete="off">
                    		</div>
							 <div class="form-group" id="divVenueType">
                      			<label for="">Venue Type <small>eg(House,Cafe,Institution etc)</small></label>
                      			<input type="text" class="form-control rounded-input" id="venue_type" placeholder="Enter venue type" name="venue_type"  		autocomplete="off">
                    		</div>
<div class="pictures-section" id="image-section">
  <div class="row">

    <!-- Image 1 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="0">
        <img id="output0" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 1</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 2 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="1">
        <img id="output1" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 2</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 3 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="2">
        <img id="output2" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 3</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

  </div>
</div>


							
                    		<div class="form-group" id="divStudentCount">
                      			<label for="">Student Count</label>
                      			<input type="text" class="form-control rounded-input" id="student_count" placeholder="Enter student count" name="student_count"  		autocomplete="off">
                    		</div>
							
                		</div><!-- /.box-body -->
                		<div class="box-footer">
                  			<input type="hidden" name="do" value="add_venue" />
							  <input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']?>" />
							  <input type="hidden" name="institution" value="<?php echo $owner;?>" />
                    		<button type="submit" class="btn btn-primary" id="btnvenueSubmit" >Submit</button>
                 		</div>
                	</form>
              	</div><!-- /.box -->
            </div>
		</div>
	</section><!-- End of form section -->
	<?php }else{?>
		<?php if($get_user['type']=="Institution"){
			$get_all_currencies=selectOne('billing_details',['index_number'=>$owner]); 
			
			?>
			<?php }else{ $get_all_currencies=selectOne('billing_details',['index_number'=>$_SESSION['index_number']]);?>
				<?php }?>
		 
		<?php if(!empty($get_all_currencies['prefered_currency'])){?>
		<section class="content">
    	<div class="row"><!-- left column -->
            <div class="col-md-12"><!-- general form elements -->
              	<div class="box box-primary" id="add-venue">
                	<div class="box-header with-border">
                  		<h3 class="box-title">Add Venue</h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../index.php" method="post" enctype="multipart/form-data">             
						<div class="box-body">
                			<div class="form-group" id="divName">
                    			<label for="">Name</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter venue name" name="name" autocomplete="off">                    
                    		</div>
                            <div class="form-group" id="divVenueAddress">
                      			<label for="">Address</label>
                      			<input type="text" class="form-control rounded-input" id="venue_address" placeholder="Enter venue address" name="venue_address"  		autocomplete="off">
                    		</div>
							 <div class="form-group" id="divVenueType">
                      			<label for="">Venue Type <small>eg(House,Cafe,Institution etc)</small></label>
                      			<input type="text" class="form-control rounded-input" id="venue_type" placeholder="Enter venue type" name="venue_type"  		autocomplete="off">
                    		</div>
<div class="form-group" id="divFacilities">
  <label for="facilities">Facilities</label>
  <select name="facilities[]" id="facilities" class="form-control select2" multiple="multiple" required>
    <?php
    $facilities = mysqli_query($conn, "SELECT id, facility_name FROM facilities ORDER BY facility_name ASC");
    while($row = mysqli_fetch_assoc($facilities)){
        echo '<option value="'.$row['id'].'">'.$row['facility_name'].'</option>';
    }
    ?>
  </select>
  <small class="form-text text-muted">Select one or more facilities.</small>
</div>

<div class="pictures-section" id="image-section">
  <div class="row">

    <!-- Image 1 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="0">
        <img id="output0" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 1</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 2 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="1">
        <img id="output1" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 2</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image1" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 3 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="2">
        <img id="output2" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 3</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image2" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

  </div>
</div>
<br><br>
							
                    		<div class="form-group" id="divStudentCount">
                      			<label for="">Student Count</label>
                      			<input type="text" class="form-control rounded-input" id="student_count" placeholder="Enter student count" name="student_count"  		autocomplete="off">
                    		</div>
							<div class="form-group" id="divCurrencyType">
                      			<label for="">Currency</label>
									
									<input type="text" class="form-control rounded-input" value="<?php echo $get_all_currencies['prefered_currency'];?>" id="currency" placeholder="" name="currency" readonly autocomplete="off">
                    		</div>
                		</div><!-- /.box-body -->
                		<div class="box-footer">
                  			<input type="hidden" name="do" value="add_venue" />
							  <input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']?>" />
							  <input type="hidden" name="institution" value="<?php echo $owner;?>" />
                    		<button type="submit" class="btn btn-primary" id="btnvenueSubmit">Submit</button>
                 		</div>
                	</form>
              	</div><!-- /.box -->
            </div>
		</div>
	</section><!-- End of form section -->
		<?php 
	}
	else{
	?>
			<section class="content">
    	<div class="row"><!-- left column -->
            <div class="col-md-12"><!-- general form elements -->
              	<div class="box box-primary">
                	<P><h4>To create a venue, please first enter your banking details under Settings > My Account." <a href="billing.php"> Click here </a> to continue</h></P>	
              	</div><!-- /.box -->
            </div>
		</div>
	</section><!-- End of form section -->
	<?php }}?>
   <?php endif;?>
<script>

$("form").submit(function (e) {
//MSK-000098-form submit
	
	var name = $('#name').val();	
	var student_count = $('#student_count').val();
	var venue_address = $('#venue_address').val();	

	$('#image').change(function(){
	//MSK-00098
			
	var fileSize = this.files[0].size;	
    var maxSize = 921600;// bytes
	var ext = $('#image').val().split('.').pop().toLowerCase();
	var imageNoError = 0;
	
	if($.inArray(ext, ['png','jpg','jpeg']) == -1){
		//MSK-00099
		output.src="../uploads/error.png";
		$("#btnvenueSubmit").attr("disabled", true);
		$('#divImage').addClass('has-error');
		$('#divImage').addClass('has-feedback');
		$('#divImage').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"                                title="The file type is not allowed" ></span>');
		
	}else{

		if(fileSize > maxSize) {
			//MSK-0000
			output.src="../uploads/error.png";
			$("#btnvenueSubmit").attr("disabled", true);
			$('#divImage').addClass('has-error');
			$('#divImage').addClass('has-feedback');	
			$('#divImage').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
			
					
		}else{
			// MSK-00101
			output.src = URL.createObjectURL(this.files[0]);	
			//console.log("working");
			$("#btnvenueSubmit").attr("disabled", false);	
			$('#divImage').removeClass('has-error');
			$('#spanPhoto').remove();// MSK-00101
			
		}
	}
});


	$('#image1').change(function(){
	//MSK-00098
			
	var fileSize = this.files[0].size;	
    var maxSize = 921600;// bytes
	var ext = $('#image1').val().split('.').pop().toLowerCase();
	var imageNoError = 0;
	
	if($.inArray(ext, ['png','jpg','jpeg']) == -1){
		//MSK-00099
		output1.src="../uploads/error.png";
		$("#btnvenueSubmit").attr("disabled", true);
		$('#divImage1').addClass('has-error');
		$('#divImage1').addClass('has-feedback');
		$('#divImage1').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"                                title="The file type is not allowed" ></span>');
		
	}else{

		if(fileSize > maxSize) {
			//MSK-00100
			output1.src="../uploads/error.png";
			$("#btnvenueSubmit").attr("disabled", true);
			$('#divImage1').addClass('has-error');
			$('#divImage1').addClass('has-feedback');	
			$('#divImage1').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
			
					
		}else{
			// MSK-00101
			output1.src = URL.createObjectURL(this.files[0]);	
			$("#btnvenueSubmit").attr("disabled", false);	
			$('#divImage1').removeClass('has-error');
			$('#spanPhoto1').remove();// MSK-00101
			
		}
	}
});
$('#image2').change(function(){
	//MSK-00098
			
	var fileSize = this.files[0].size;	
    var maxSize = 921600;// bytes
	var ext = $('#image2').val().split('.').pop().toLowerCase();
	var imageNoError = 0;
	
	if($.inArray(ext, ['png','jpg','jpeg']) == -1){
		//MSK-00099
		output2.src="../uploads/error.png";
		$("#btnvenueSubmit").attr("disabled", true);
		$('#divImage2').addClass('has-error');
		$('#divImage2').addClass('has-feedback');
		$('#divImage2').append('<span id="spanPhoto2" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"                                title="The file type is not allowed" ></span>');
		
	}else{

		if(fileSize > maxSize) {
			//MSK-00100
			output2.src="../uploads/error.png";
			$("#btnvenueSubmit").attr("disabled", true);
			$('#divImage2').addClass('has-error');
			$('#divImage2').addClass('has-feedback');	
			$('#divImage2').append('<span id="spanPhoto2" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
			
					
		}else{
			// MSK-00101
			output2.src = URL.createObjectURL(this.files[0]);	
			$("#btnvenueSubmit").attr("disabled", false);	
			$('#divImage2').removeClass('has-error');
			$('#spanPhoto2').remove();// MSK-00101
			
		}
	}
});

	
	if(name == ''){
		//MSK-00099-name 
		$("#btnvenueSubmit").attr("disabled", true);
		$('#divName').addClass('has-error has-feedback');	
		$('#divName').append('<span id="spanName" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The name is required" ></span>');	
				
		$("#name").keydown(function() {
			//MSK-00100-name  
			$("#btnvenueSubmit").attr("disabled", false);	
			$('#divName').removeClass('has-error has-feedback');
			$('#spanName').remove();
			
		});	
		
	}else{
		
	}

	if(student_count == ''){
		//MSK-00099-student_count
		$("#btnvenueSubmit").attr("disabled", true);
		$('#divStudentCount').addClass('has-error has-feedback');
		$('#divStudentCount').append('<span id="spanStudentCount" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The student count is required" ></span>');	
		
		$("#student_count").keydown(function() {
			//MSK-00100-student_count
			$("#btnvenueSubmit").attr("disabled", false);	
			$('#divStudentCount').removeClass('has-error has-feedback');
			$('#spanStudentCount').remove();
			
		});
	
	}else{
		
	}
				 		
	if(name == '' || student_count == ''){
		//MSK-000098- form validation failed
		$("#btnvenueSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnvenueSubmit").attr("disabled", false);
		
	}


});
</script> 
 
   
<!--run Insert alert using PHP $ JS/jQuery  -->          
<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
//MSK-000143-6-PHP-JS-INSERT
	
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#venue_Duplicated');
			myModal.modal('show');
			
    		
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
				
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
}
?><!--./Insert alert -->        
    
<!-- table for view all records -->
     <?php $getuser_role=selectOne('user',['index_number'=>$_SESSION['index_number']]);

?>  
    <!-- Main content -->
    <section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">All Venue Subscriptions</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" style="overflow-x:auto;">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
                    		<thead>
                        		<th>ID</th>
                            	<th>Name</th>
                                <th>Venue Address</th>
                                <th>Student Count</th>
                            	<th>Current Occupants</th>
                                <th>Venue Status</th>	
                                <th>Published Status</th>
                            	<th id="edit-approved-venue">Action</th>
                        	</thead>
                        	<tbody>
<?php

include_once('../controller/config.php');
if($get_user['type']=="Admin"){
	$result=selectAll('venue');
}
/*elseif($get_user['type']=="Student"){
	$result=selectAll('venue',['approved_status'=>1]);//approved/published venues

}*/
else{
	$result=selectAll('venue',['institution'=>$owner]);
}

$count = 0;
$cant_remove=0;
$cant_remove1=0;
if(count($result) > 0){
	foreach( $result as $row){	
	$count++;
	$id=$row['id'];
?>   
                        		<tr>
                            		<td><?php echo $count; ?></td>
               <!--MSK-00015-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id']; ?>"><?php echo $row['venue_address']; ?></td>
                                    <td id="td3_<?php echo $row['id']; ?>"><?php echo $row['student_count']; ?></td>
                                    <?php
                                     //get all current valid bookings
                                     $getAllBookings=selectAll('booking_logs',['type_id'=>$row['id'],'status'=>1,'type'=>1]);
                                       $bookings=count($getAllBookings);
                                    ?>
               <!--MSK-000115-td2--><td id="td4_<?php echo $row['id']; ?>"><?php echo $bookings."/".$row['student_count']; ?></td>
                                    <td id="td5_<?php echo $row['id']; ?>"><?php 
									if($row['status']==1){
										echo "<a class='btn btn-xs btn-danger ' href=''>Closed</a>";
									}else{
										echo "<a class='btn btn-xs btn-warning ' href=''>Open</a>";
									}
									 ?></td>
									 <?php if(!empty($getuser_role) && ($getuser_role['type']=="Admin" || $getuser_role['type']=="Institution" || $getuser_role['type']=="Parents" || $getuser_role['type']=="Student" || $getuser_role['type']=="Affiliator" || $getuser_role['type']=="Teacher")){
										if($row['approved_status']==1){
											echo "<td>Published</td>";
										}else{
											echo "<td>Waiting Approval</td>";
										}
                                   
								}?>
                                	<td>  
                                    
<?php
$sql1="SELECT * FROM timetable WHERE classroom_id='$id'";	
   
$result1=mysqli_query($conn,$sql1);

if(mysqli_num_rows($result1) > 0){
	$cant_remove=1;
}else{
	$cant_remove=0;
}

$sql2="SELECT * FROM exam_timetable WHERE classroom_id='$id'";	   
$result2=mysqli_query($conn,$sql2);

if(mysqli_num_rows($result2) > 0){
	$cant_remove1=1;
}else{
	$cant_remove1=0;
}

$check_if_booked=selectOne('booking_logs',['index_number'=>$_SESSION['index_number'],'type_id'=>$id]);
if(!empty($getuser_role) && ($getuser_role['type']=="Admin" || $getuser_role['type']=="Institution" || $getuser_role['type']=="Teacher") ){
if($cant_remove > 0 ||  $cant_remove1 > 0){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
	if($row['approved_status']==1){
		echo ' <a href="venue_details.php?id='.$id.'" class="btn btn-primary btn-xs"  data-id="'.$id.'">Share&nbsp;&nbsp;<i class="fa-solid fa-share"></i></a>';	
		}
}else{
	if(!empty($check_if_booked)){
	echo '<a href="booking_logs.php" class="btn btn-info btn-xs"  >View</a>';
}
else{
	if(empty($check_if_booked) && $getuser_role['type']=="Admin"){
	//	echo ' <a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';	
	}
	
}    
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
		if($row['approved_status']==1){
			echo ' <a href="venue_details.php?id='.$id.'" class="btn btn-primary btn-xs"  data-id="'.$id.'">Share&nbsp;&nbsp;<i class="fa fa-share"></i></a>';	
				}
}
}else{
		if(!empty($check_if_booked)){
		//echo ' <a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$id.'">Cancel</a>';
		echo '<a href="booking_logs.php" class="btn btn-info btn-xs"  >View</a>';
	}
	else{

		echo '<a href="venue2.php" class="btn btn-warning btn-xs" >Subscribe</a>';
	//	echo '<a href="venue2.php?category_filter="'.$row['name'].'" class="btn btn-warning btn-xs" >Subscribe</a>';
	}
}

?>                                    
  
                               		</td>                                
                            	</tr>
<?php } } ?>
                        	</tbody>
                    	</table>	                
               		</div>
              	</div>
            </div>
		</div>
	</section> <!-- End of table section -->
    
	<!-- //MSK-00103 Modal-Update form -->  
	<div class="modal msk-fade" id="modalUpdateform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Edit Venue</h4>
   							</div>
                            <div class="panel-body"> <!-- Start of modal body--> <?php if($getuser_role['type']=="Admin"):?>
							<div class="form-group" id="divNameUpdate">
                                    <label for="">Name</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off" readonly>
                                </div> 
								<div class="form-group" id="divVenueAddressUpdate">
                                    <label for="">Venue Address</label>
                                    <input class="form-control " type="text" id="venue_address1" name="venue_address" autocomplete="off" readonly>
                                </div>
								 <div class="form-group" id="divVenueType">
                      			<label for="">Venue Type <small>eg(House,Cafe,Institution etc)</small></label>
                      			<input type="text" class="form-control rounded-input" id="venue_type" placeholder="Enter venue type" name="venue_type"  		autocomplete="off">
                    		</div>
								<div class="pictures-section">
								<div class="row">
									<div class="col-md-4">
									<div class="form-group" id="divImageUpdate">
							<img id="output11" style="width:130px;height:150px;" />
                      			<label for="">Image1</label>
                      			<input type="file" class="form-control rounded-input" id="image11" placeholder="" name="image" autocomplete="off" required><span><small><p><strong>NB </strong>Image uploads should not exceed 800KB.</p></small></span>
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImageUpdate1">
							<img id="output12" style="width:130px;height:150px;" />
                      			<label for="">Image2</label>
                      			<input type="file" class="form-control rounded-input" id="image12" placeholder="" name="image1" autocomplete="off" required><span><small><p><strong>NB </strong>Image uploads should not exceed 800KB.</p></small></span>
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImageUpdate2">
							<img id="output13" style="width:130px;height:150px;" />
                      			<label for="">Image3</label>
                      			<input type="file" class="form-control rounded-input" id="image13" placeholder="" name="image2" autocomplete="off" required><span><small><p><strong>NB </strong>Image uploads should not exceed 800KB.</p></small></span>
                    		</div>
									</div>
								</div>
							</div>
                                <div class="form-group" id="divSCountUpdate">
                                    <label for="">Student Count</label>
                                    <input class="form-control " type="text" id="student_count1" name="student_count" autocomplete="off" readonly>
                                </div>

								<div class="form-group" id="divPriceUpdate">
                                    <label for="">Venue Price/Month</label>
                                    <input class="form-control " type="text" id="total_amount1" name="total_amount" autocomplete="off" >
                                </div>
								
								<div class="form-group" id="divCurrencyType">
                      			<label for="">Currency</label>
                      			<select type="text" class="form-control rounded-select" id="currency1" placeholder="" name="currency" autocomplete="off"  required >
								  <option value="Instant"></option>
									<?php $get_all_currencies=selectAll('currency');
									foreach($get_all_currencies as $currency):?>
									<option value="<?php echo $currency['currency_code'];?>"><?php echo $currency['currency_code'];?></option>
									<?php endforeach;?>
									</select>
                    		</div>
							
							<?php else:?>
								<div class="form-group" id="divNameUpdate">
                                    <label for="">Name</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off">
                                </div> 
								<div class="form-group" id="divVenueAddressUpdate">
                                    <label for="">Venue Address</label>
                                    <input class="form-control " type="text" id="venue_address1" name="venue_address" autocomplete="off">
                                </div>
<div class="form-group">
    <label for="facilities1">Facilities</label>
    <select type="text" class="form-control rounded-select" id="facilities1" name="facilities[]" multiple="multiple">
        <?php 
        $allFacilities = selectAll('facilities'); // Master facilities table
        foreach($allFacilities as $facility): ?>
            <option value="<?= $facility['id'] ?>"><?= $facility['facility_name'] ?></option>
        <?php endforeach; ?>
    </select>
</div>

							<div class="pictures-section" id="image-section">
  <div class="row">

    <!-- Image 1 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="0">
        <img id="output11" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 1</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image" id="image11" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 2 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="1">
        <img id="output12" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 2</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image1" id="image12" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

    <!-- Image 3 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="2">
        <img id="output13" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 3</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image2" id="image13" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>

  </div>
</div>
<br><br><br><br><br>
                                <div class="form-group" id="divSCountUpdate">
                                    <label for="">Student Count</label>
                                    <input class="form-control " type="text" id="student_count1" name="student_count" autocomplete="off">
                                </div>
								<div class="form-group" id="divPriceUpdate">
                                    <label for="">Venue Price/Month</label>
                                    <input class="form-control " type="text" id="total_amount1" name="total_amount" autocomplete="off" readonly>
                                </div>

								<div class="form-group" id="divCurrencyType">
                      			<label for="">Currency</label>
                      			<input type="text" class="form-control rounded-input" id="currency1" placeholder="" name="currency" autocomplete="off"  required readonly>
									</input>
                    		</div>
								
							<?php endif;?>
							<?php if($getuser_role['type']=="Admin"):?>
								<input class="form-control " type="hidden" id="venue_status1" name="venue_status" autocomplete="off">
								<div class="form-group" id="divCurrencyType">
                      			<label for="">Published</label>
                      			<select type="text" class="form-control rounded-select" id="approved_status1" placeholder="" name="approved_status" autocomplete="off"  required>
								  <option value="1">Publish</option>
								  <option value="0">Disabled</option>
									</select>
                    		</div>
								<?php else:?>
									<div class="form-group" id="divStatusUpdate">
                                    <label for="">Venue Status</label>
                                    <select type="text" class="form-control rounded-select" id="venue_status1" placeholder="" name="venue_status" autocomplete="off"  required>
								  <option value="1">Closed</option>
								  <option value="0">Open</option>
									</select>
                                </div>
									
									<input class="form-control " type="hidden" id="approved_status1" name="approved_status" autocomplete="off">
								<?php endif;?>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="id" id="id" value="">
                                <button type="button" onClick="UpdateVenue(this)" id="btnvenueSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>
                            </div><!--/.panel-footer-->  
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form --> 



		<!-- //MSK-00103 Modal-Update form -->  
		<div class="modal msk-fade" id="modalAddBookingform" tabindex="-1" role="dialog" aria-labelledby="modalAddBookingform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Subscription Request</h4>
   							</div>
							   <form role="form1" action="../index.php" method="post">  
                            <div class="panel-body"> <!-- Start of modal body-->   
							<div class="form-group" id="divName">
							<label for="">Satelite Type</label>
							<input class="form-control " type="text" id="type" name="type" autocomplete="off" readonly>
                                
                                </div> 
							
                                <div class="form-group" id="divTypeIdUpdate">
                                    <label for="">Location -address</label>
                                      <input class="form-control " type="text" id="type_id" name="type_id" autocomplete="off">
                                
                                </div> 
                                <div class="form-group" id="divStartUpdate">
                                    <label for="">Starting/Per Day</label>
                                    <input class="form-control " type="datetime-local" id="start_date" name="start_date" autocomplete="off">
                                </div>
								
                                <div class="form-group" id="divEndUpdate">
                                    <label for="">Ending/Per Day</label>
                                    <input class="form-control " type="datetime-local" id="end_date" name="end_date" autocomplete="off">
                                </div>

								<div class="form-group" id="divAmountUpdate">
                                    <label for="">Monthly Fee</label>
                                    <input class="form-control " type="text" id="total_amount" name="price" autocomplete="off" readonly>
                                </div>

								<div class="form-group" id="divMonthsUpdate">
                                    <label for="">Months</label>
                                    <input class="form-control " type="number" id="months" min="1" name="months" autocomplete="off" required>
                                </div>
								
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
							<div id="paypal-button-container"></div>
							<input type="hidden" name="do"  id="payment_for" value="add_booking" />
							<input type="hidden" name="id1"  id="id1" />
							<input type="hidden" name="index_number"  id="index_number" value="<?php echo $_SESSION['index_number'];?>" />
							<input type="hidden" name="currency"  id="currency" />
                    		<button type="submit" class="btn btn-primary" id="btnvenueSubmit2">Submit PAY Later</button>
                            </div><!--/.panel-footer-->  
							</form>
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form --> 


	  <!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalAddBookingform2" tabindex="-1" role="dialog" aria-labelledby="modalAddBookingform2" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Checkout:</h4>
                			</div>
                			<form action="https://www.payfast.co.za/eng/process" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body-->

							          <div  id="divAddress">
                      			<p  id="address22" ></p>
                    		</div>

                        <div  id="divAmount">
							<p>Monthly Fee</p>
                      			<h2  id="total_amount22" ></h2>
                    		</div>
							
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_processor.php/notify">
										
                                    <input type="hidden" name="amount" id="amount22">
                                    <input type="hidden" name="item_name" id="item_name">
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
									<input type="hidden" name="custom_int2" value="003">
									<div class="form-group" id="divMonthsUpdate">
                                    <label for="">Months</label>
                                    <input class="form-control " type="number" id="months" min="1" name="custom_str2" autocomplete="off" required>
                                </div>
                                    <input type="hidden" name="name_first" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['full_name'])) {echo $get_user['full_name'];}else{ echo "N/A";} ?>">
                                    <input type="hidden" name="email_address" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['email'])) {echo $get_user['email']; }else{ echo "N/A";}?>">
                                    <!--<input type="hidden" name="cell_number" value="">-->
                                    <?php
/**
 * @param array $data
 * @param null $passPhrase
 * @return string
 */
function generateSignature($data, $passPhrase = null) {
    // Create parameter string
    $pfOutput = '';
    foreach( $data as $key => $val ) {
        if($val !== '') {
            $pfOutput .= $key .'='. urlencode( trim( $val ) ) .'&';
        }
    }
    // Remove last ampersand
    $getString = substr( $pfOutput, 0, -1 );
    if( $passPhrase !== null ) {
        $getString .= '&passphrase='. urlencode( trim( $passPhrase ) );
    }
    return md5( $getString );
}?>
                                   <!--<input type="hidden" name="signature" value="<?php 
                                     //$data=array('name_first'=>$get_user['full_name'],'email_address'=>$get_user['email']);
                                     //$passPhrase="23gHjksRBWatg3";
                                  // echo generateSignature($data,$passPhrase);?>">-->
                                    <input type="submit" value="Pay Now" class="btn btn-info" style="width: 100%; margin-top: 5px;">
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->  
    
<script>

function showModal(Updateform){
//MSK-00104
	
	var Id = $(Updateform).data("id");  
		
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("venue_address1").value =myArray1[2];
				document.getElementById("student_count1").value =myArray1[3];
				document.getElementById("venue_status1").value =myArray1[4];
				document.getElementById("total_amount1").value =myArray1[5];
				document.getElementById("approved_status1").value =myArray1[6];
				document.getElementById("currency1").value =myArray1[7];
				document.getElementById("output11").src ='../'+myArray1[10];
				document.getElementById("output12").src ='../'+myArray1[11];
				document.getElementById("output13").src ='../'+myArray1[12];
				document.getElementById("venue_type").value =myArray1[14];
				document.getElementById("venue_type").value = myArray1[14];

// Populate facilities for Select2
var selectedFacilitiesObjects = myArray1[15]; // array of objects
var selectedFacilitiesIds = selectedFacilitiesObjects.map(f => f.id); // extract IDs
$('#facilities1').val(selectedFacilitiesIds).trigger('change');



				$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 100000000;// bytes
					var ext = $('#image1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
    						//MSK-00120-photo
							
							output11.src="../uploads/error.png";
							
							$("#btnvenueSubmit1").attr("disabled", true);
							$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output11.src="../uploads/error.png";
								
								$("#btnvenueSubmit1").attr("disabled", true);
								$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The image size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output11.src = URL.createObjectURL(this.files[0]);
								
								$("#btnvenueSubmit1").attr("disabled", false);	
								$('#divImageUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanPhoto').remove();
	   
							}
						}
					});

					$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 100000000;// bytes
					var ext = $('#image11').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
    						//MSK-00120-photo
							
							output12.src="../uploads/error.png";
							
							$("#btnvenueSubmit1").attr("disabled", true);
							$('#divImageUpdate1').addClass('has-error has-feedback msk-col-md-4');
							$('#divImageUpdate1').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output12.src="../uploads/error.png";
								
								$("#btnvenueSubmit1").attr("disabled", true);
								$('#divImageUpdate1').addClass('has-error has-feedback msk-col-md-4');	
								$('#divImageUpdate1').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The image size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output12.src = URL.createObjectURL(this.files[0]);
								
								$("#btnvenueSubmit1").attr("disabled", false);	
								$('#divImageUpdate1').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanPhoto1').remove();
	   
							}
						}
					});

					$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 100000000;// bytes
					var ext = $('#image2').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
    						//MSK-00120-photo
							
							output13.src="../uploads/error.png";
							
							$("#btnvenueSubmit1").attr("disabled", true);
							$('#divImageUpdate2').addClass('has-error has-feedback msk-col-md-4');
							$('#divImageUpdate2').append('<span id="spanPhoto2" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output13.src="../uploads/error.png";
								
								$("#btnvenueSubmit1").attr("disabled", true);
								$('#divImageUpdate2').addClass('has-error has-feedback msk-col-md-4');	
								$('#divImageUpdate2').append('<span id="spanPhoto2" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The image size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output13.src = URL.createObjectURL(this.files[0]);
								
								$("#btnvenueSubmit1").attr("disabled", false);	
								$('#divImageUpdate2').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanPhoto').remove();
	   
							}
						}
					});
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_venue.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
	 
};

function showModal2(AddBookingform){
//MSK-00104
	
	var Id = $(AddBookingform).data("id");  
		
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				document.getElementById("type").value =myArray1[1];
				document.getElementById("type_id").value =myArray1[2];
				document.getElementById("total_amount").value =myArray1[5];
				//document.getElementById("index_number").value =myArray1[5];
				document.getElementById("id1").value =myArray1[0];
				document.getElementById("currency").value ='USD';
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_venue.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
	 
};


function showModal22(AddBookingform2){

	
var Id = $(AddBookingform2).data("id"); 
//console.log(Id);
var path = "../"; 

var xhttp = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      var myArray2 = eval( xhttp.responseText );
      //MSK-00118
      //document.getElementById("id1").value =myArray1[0];
      document.getElementById("item_name").value =myArray2[1];
      document.getElementById("address22").innerText =myArray2[2];
      document.getElementById("item_description").value =myArray2[9];
      document.getElementById("amount22").value =myArray2[5];
      document.getElementById("total_amount22").innerText =myArray2[8];
      
     // document.getElementById("ratings").className="checked";
      }
    
    };	
  
    xhttp.open("GET", "../model/get_venue.php?id=" + Id , true);//MSK-00116-Ajax End											
    xhttp.send();
 
};

$("form1").submit(function (e) {
//MSK-000098-form submit
	
	//var name = $('#name').val();	
	//var student_count = $('#student_count').val();
	///var venue_address = $('#venue_address').val();	
	
	//var Id1 = document.getElementById('id').value;
	var name =  $('#type').val();	
	var type_id= $('#type_id').val();	
	var start_date =  $('#start_date').val();	
	var end_date =  $('#end_date').val();	
	

	if(name == ''){
		//MSK-00109-name
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divNameUpdate').addClass('has-error has-feedback');	
		$('#divNameUpdate').append('<span id="spanNameUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The name is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divNameUpdate').removeClass('has-error has-feedback');
			$('#spanNameUpdate').remove();
			
		});	
	}else{
		
	}

	if(start_date == ''){
		//MSK-00109-student_count
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divStartUpdate').addClass('has-error has-feedback');
		$('#divStartUpdate').append('<span id="spanStartUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The start date and time is required" ></span>');	
		
		$("#start1").keydown(function() {
			//MSK-00110-student_count
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divStartUpdate').removeClass('has-error has-feedback');
			$('#spanStartUpdate').remove();
			
		});
	
	}else{
		
	}

	if(end_date == ''){
		//MSK-00109-student_count
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divEndUpdate').addClass('has-error has-feedback');
		$('#divEndUpdate').append('<span id="spanEndUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The start date and time is required" ></span>');	
		
		$("#end1").keydown(function() {
			//MSK-00110-student_count
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divEndUpdate').removeClass('has-error has-feedback');
			$('#spanEndUpdate').remove();
			
		});
	
	}else{
		
	}
	if(type_id == ''){
		//MSK-00109-student_count
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divTypeIdUpdate').addClass('has-error has-feedback');
		$('#divTypeIdUpdate').append('<span id="spanTypeID" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The  Location is required" ></span>');	
		
		$("#type_id1").keydown(function() {
			//MSK-00110-student_count
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divTypeIdUpdate').removeClass('has-error has-feedback');
			$('#spanTypeID').remove();
			
		});
	
	}else{
		
	}
				 		
	if(name1 == '' || start_date == '' || end_date=='' || type_id==''){
		//MSK-000098-validation failed
		$("#btnvenueSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnvenueSubmit").attr("disabled", false);
		
	}


});
  
function UpdateVenue(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var venue_address1= document.getElementById('venue_address1').value;
	var student_count1 = document.getElementById('student_count1').value;
	var price1 = document.getElementById('total_amount1').value;
	var venue_status1 = document.getElementById('venue_status1').value;
	var currency = document.getElementById('currency1').value;
	var approved_status = document.getElementById('approved_status1').value;
	var facilities = $('#facilities1').val(); // array of selected facility IDs
var facilities_json = JSON.stringify(facilities || []);

	var index_number = <?php echo $_SESSION['index_number'];?>
	

	

	if(name1 == ''){
		//MSK-00109-name
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divNameUpdate').addClass('has-error has-feedback');	
		$('#divNameUpdate').append('<span id="spanNameUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The name is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divNameUpdate').removeClass('has-error has-feedback');
			$('#spanNameUpdate').remove();
			
		});	
	}else{
		
	}

	if(venue_address1 == ''){
		//MSK-00109-student_count
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divVenueAddressUpdate').addClass('has-error has-feedback');
		$('#divVenueAddressUpdate').append('<span id="spanVenueAddress" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The address is required" ></span>');	
		
		$("#venue_address1").keydown(function() {
			//MSK-00110-student_count
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divVenueAddressUpdate').removeClass('has-error has-feedback');
			$('#spanVenueAddress').remove();
			
		});
	
	}else{
		
	}

	if(student_count1 == ''){
		//MSK-00109-student_count
		$("#btnvenueSubmit1").attr("disabled", true);
		$('#divSCountUpdate').addClass('has-error has-feedback');
		$('#divSCountUpdate').append('<span id="spanStudentCount" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The snumber of occupants is required" ></span>');	
		
		$("#student_count1").keydown(function() {
			//MSK-00110-student_count
			$("#btnvenueSubmit1").attr("disabled", false);	
			$('#divSCountUpdate').removeClass('has-error has-feedback');
			$('#spanStudentCount').remove();
			
		});
	
	}else{
		
	}
			 		
	if(name1 == '' || venue_address1 == '' || student_count1==''){
		//MSK-000098-validation failed
		$("#btnvenueSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		$("#btnvenueSubmit1").attr("disabled", false);
		var do1 = "update_venue";	
		
		var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
  			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
					console.log(xhttp.responseText);
					var myArray2 = eval(xhttp.responseText);
					var msg = myArray2[4];
					
					if(msg==1){//MSK-000113
						
						//MSK-000114
						document.getElementById("td1_"+Id1 ).innerHTML =myArray2[1];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[2];
						document.getElementById("td3_"+Id1 ).innerHTML =myArray2[3];
						document.getElementById("td4_"+Id1 ).innerHTML =myArray2[4];
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);//MSK-000116
						
					}
			
					if(msg==2){//MSK-000118
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
						
					}

					if(msg==3){//MSK-000119
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
		
					}
			
					if(msg==4){//MSK-000120
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
		
					}
			
    			}
			
  			};
			
  			xhttp.open("GET", "../model/update_venue.php?id=" + Id1 +
    "&name=" + encodeURIComponent(name1) +
    "&venue_address=" + encodeURIComponent(venue_address1) +
    "&status=" + encodeURIComponent(venue_status1) +
    "&student_count=" + encodeURIComponent(student_count1) +
    "&price=" + encodeURIComponent(price1) +
    "&currency=" + encodeURIComponent(currency) +
    "&index_number=" + encodeURIComponent(index_number) +
    "&approved_status=" + encodeURIComponent(approved_status) +
    "&facilities=" + encodeURIComponent(facilities_json) +
    "&do=update_venue", true);
  			xhttp.send();//MSK-00111-Ajax End
		
	}

};


function Update_alert(msg){
//MSK-000117	
	if(msg==1){
		
    	var myModal = $('#update_Success');
		myModal.modal('show');
		
		clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
			
    	}, 3000));
    	
				
	}
	
	if(msg==2){
		
    	var myModal = $('#connection_Problem');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	
	if(msg==3){

    	var myModal = $('#update_error1');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	
	if(msg==4){
		
    	var myModal = $('#venue_Duplicated');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	
};

</script>    

<!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade " id="deleteConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to Delete this Record
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000125 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>

   
<script>

$('body').on('click', '.confirm-delete', function (e){
//MSK-000122		
    e.preventDefault();
    var id = $(this).data('id');
	$('#deleteConfirm').data('id1', id).modal('show');//MSK-000123
 	
});



$('#btnYes').click(function() {
//MSK-000126
    
    var id = $('#deleteConfirm').data('id1');	
	var do1 = "delete_record";	
	var table_name= "venue";//give data table name
		
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000130
				
					$("#deleteConfirm").modal('hide');	        		
					var page = myArray[1];
				
					var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
						xhttp1.onreadystatechange = function() {		
				
							if (this.readyState == 4 && this.status == 200) {
										
								document.getElementById('table1').innerHTML = this.responseText;//MSK-000132
								cTablePage(page);//MSK-000133
								Delete_alert(myArray[0]);//MSK-000134	
							
							}
								
						};
						
						xhttp1.open("GET", "venue.php" , true);												
  						xhttp1.send();//MSK-000131-End Ajax
				
					}
		
					if(myArray[0]==2){//MSK-000137
			
						$("#deleteConfirm").modal('hide');
						Delete_alert(myArray[0]);//MSK-000138
				
					}
    		}
			
  		};	
    xhttp.open("GET", "../model/delete_record.php?id=" + id + "&do="+do1 + "&table_name="+table_name + "&page="+currentPage , true);												
  	xhttp.send();//MSK-000127-Ajax End
	 			   		
});

function cTablePage(page){
//MSK-000135	
	var currentPage1 = (page-1)*10;
	
	$(function(){
		$("#example1").DataTable({
			"displayStart": currentPage1,    
			"bDestroy": true       
   		});
						
	});
					  
	window.scrollTo(0,document.body.scrollHeight);
	
};


function Delete_alert(msg){
//MSK-000136	
	if(msg==1){
		
    	var myModal = $('#delete_Success');
		myModal.modal('show');
		
		clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
			
    	}, 3000));
			
	}
	
	if(msg==2){
		
    	var myModal = $('#connection_Problem');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}

};	

	
</script>  

<!--redirect your own url when clicking browser back button -->	 
</div><!-- /.content-wrapper -->  
<?php include_once('payments_cdn.php');?>                
<?php include_once('footer.php');?>
<script>
$(document).ready(function() {
    $('#facilities').select2({
        placeholder: "Select facilities",
        allowClear: true,
        width: '100%'  // Makes it responsive inside Bootstrap form-control
    });
});
$('#facilities1').select2({
    placeholder: "Select facilities",
    width: '100%'
});

</script>
