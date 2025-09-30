<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_institution.php'); ?>
<?php include_once('sidebar5.php'); ?>
<?php include_once('alert.php'); ?>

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
							<!-- Tour Modal -->
<div class="modal fade" id="affiliatorTourModal" tabindex="-1" role="dialog" aria-labelledby="affiliatorTourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="affiliatorTourModalLabel">🎓 Profile Tour</h4>
      </div>
      <div class="modal-body">
        would you like a quick tour of how to edit your profile and change passwords?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startAffiliatorTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	My Profile
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">My Profile</a></li>
    	</ol>
	</section>
    
<?php 
include_once('../controller/config.php');

$index=$_SESSION["index_number"];
$get_institution=selectOne('institution_user',['index_number'=>$index]);
$inst=$get_institution['institution'];
$sql="SELECT * FROM institution WHERE id='$inst'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$full_name=$row['full_name'];
$i_name=$row['i_name'];
$gender=$row['gender'];
$address=$row['address'];
$phone=$row['phone'];
$email=$row['email'];
$image=$row['image_name'];
$video=$row['introduction_video'];

?>
    
	<section class="content"> 
    	<div class="row">
        	<div class="col-md-12">
            	<div class="panel"><!--panel bg-maroon--> 
                	<div class="panel-heading bg-aqua-active">	
                    	<h4 class="panel-title" id="hname"><?php echo $full_name; ?></h4>
                    </div>				
                    <div class="panel-body"><!--panel-body -->
                    	<div class="row"  id="my_profile">
                			<div class="col-md-3"> 
                				<img id="photo2" alt="User Pic" src="../<?php echo $image; ?>" class="img-circle img-responsive"> 
                			</div>
                			<div class=" col-md-9"> 
                  				<table class="table table-bordered table-striped">
                    				<tbody>
                      					<tr>
                        					<td class="col-md-4">Full Name</td>
                        					<td id="full_name"><?php echo $full_name; ?></td>
                      					</tr>
                      					
                             			<tr>
                        					<td>Address</td>
                        					<td id="address"><?php echo $address; ?> </td>
                      					</tr>
                      					<tr>
                        					<td>Email</td>
                        					<td id="email"><?php echo $email; ?> </td>
                      					</tr>
                                        <tr>
                        					<td>Phone Number</td>
                        					<td id="phone"><?php echo $phone; ?> </td>
                      					</tr>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
                         <p class="alert-info" id="note1"><strong></strong></p>
                     </div>
                     <div class="panel-footer text-right" id="panel_footer">
                    	<a href="#" onClick="editMyProfile('<?php echo $inst; ?>')" type="button" class="btn btn-sm btn-warning" id="btnEdit">Edit&nbsp;&nbsp;<i class="glyphicon glyphicon-edit"></i></a><!--MSK-00151-->
                        <span class="pull-right" id="spanEdit"></span>
                    </div>
            	</div><!--/. panel--> 
        	</div>
		</div><!--/.row --> 
	</section><!-- /.section -->
    
<script>

function editMyProfile(my_index){
	
	var xhttp = new XMLHttpRequest();//MSK-000131-Start Ajax  
		xhttp.onreadystatechange = function() {		
				
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('my_profile').innerHTML = this.responseText;//MSK-000132
										
				var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
					xhttp1.onreadystatechange = function() {		
							
						if (this.readyState == 4 && this.status == 200) {
													
							var myArray = eval(xhttp1.responseText);
							console.log(myArray);
							document.getElementById("id1").value =myArray[0];
							document.getElementById("full_name1").value =myArray[1];//MSK-000114
							//document.getElementById("i_name1").value =myArray[2];//MSK-000114
							document.getElementById("address1").value =myArray[2];//MSK-000114
							document.getElementById("phone1").value =myArray[3];//MSK-000114
							document.getElementById("email1").value =myArray[4];//MSK-000114
							document.getElementById("profile_pic1").src ="../"+myArray[5];
							document.getElementById("user_name1").innerHTML =myArray[1];//MSK-000114
							document.getElementById("password1").value =myArray[6];//MSK-000114
							document.getElementById("intro_video").src =myArray[7];//MSK-000114
							
							$("#panel_footer").hide();
							$("#note1").hide();
							
							$('[name="fileToUpload"]').change(function (){
								
								var fileSize = this.files[0].size;	
								var maxSize = 1000000;// bytes
								var ext = $('#fileToUpload').val().split('.').pop().toLowerCase();
								var imageNoError = 0;
								
								if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
									//MSK-00099
									profile_pic1.src="../uploads/error.png";
									$("#btnUpdate").attr("disabled", true);
									$('#divPhoto').addClass('has-error has-feedback');
									$('#divPhoto').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file type is not allowed" ></span>');
									
								}else{
							
									if(fileSize > maxSize) {
										//MSK-00100
										profile_pic1.src="../uploads/error.png";
										$("#btnUpdate").attr("disabled", true);
										$('#divPhoto').addClass('has-error has-feedback');
										$('#divPhoto').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
										
									}else{
										// MSK-00101
										profile_pic1.src = URL.createObjectURL(this.files[0]);	
										$('#divPhoto').removeClass('has-error has-feedback');
										$('#spanPhoto').remove();// MSK-00101
										$('#spanPhoto1').remove();// MSK-00101
										$("#btnUpdate").attr("disabled", false);
										//$("#i_path1").val()=profile_pic1.src;
										
									}
								}

							});

							$('[name="videoFileToUpload"]').change(function (){
								
								var fileSizeVideo = this.files[0].size;	
								var maxSizeVideo = 30000000;// bytes
								var ext = $('#videoFileToUpload').val().split('.').pop().toLowerCase();
								var videoNoError = 0;
								
								if($.inArray(ext, ['mp4','avi']) == -1) {
									//MSK-00099
									intro_video.src="../uploads/error.png";
									$("#btnUpdate").attr("disabled", true);
									$('#divVideo').addClass('has-error has-feedback');
									$('#divVideo').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file type is not allowed" ></span>');
									
								}else{
							
									if(fileSizeVideo > maxSizeVideo) {
										//MSK-00100
										intro_video.src="../uploads/error.png";
										$("#btnUpdate").attr("disabled", true);
										$('#divVideo').addClass('has-error has-feedback');
										$('#divVideo').append('<span id="spanVideo1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large must not be greater than 30MB." ></span>');		
										
									}else{
										// MSK-00101
										intro_video.src = URL.createObjectURL(this.files[0]);
										//console.log(intro_video);
										$('#divVideo').removeClass('has-error has-feedback');
										$('#spanVideo').remove();// MSK-00101
										$('#spanVideo1').remove();// MSK-00101
										$("#btnUpdate").attr("disabled", false);
										//$("#v_path1").val()=intro_video.src;
										
									}
								}

							});
							
							$("form").submit(function (e){
							
								var full_name = document.getElementById("full_name1").value;
								var i_name = document.getElementById("i_name1").value;
								var address = document.getElementById("address1").value;
								var phone = document.getElementById("phone1").value;
								var email = document.getElementById("email1").value;
								
								var password = document.getElementById("password1").value;
								
								var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;	
								//var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
								
								if(full_name == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdFullName1').addClass('has-error has-feedback');
									$('#tdFullName2').addClass('has-error has-feedback');
									$('#tdFullName2').append('<span id="spanFullName" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"    title="The full name is required" ></span>');	
										
									$("#full_name1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdFullName2').removeClass('has-error has-feedback');
										$('#spanFullName').remove();
										
									});
							
								}else{
									
								}
	
								if(i_name == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdIName1').addClass('has-error has-feedback');
									$('#tdIName2').addClass('has-error has-feedback');
									$('#tdIName2').append('<span id="spanIName" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"    title="The intial name is required" ></span>');	
										
									$("#i_name1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdIName2').removeClass('has-error has-feedback');
										$('#spanIName').remove();
										
									});
							
								}else{
									
								}
	
								if(address == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdAddress1').addClass('has-error has-feedback');
									$('#tdAddress2').addClass('has-error has-feedback');
									$('#tdAddress2').append('<span id="spanAddress" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The address is required" ></span>');	
										
									$("#address1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdAddress2').removeClass('has-error has-feedback');
										$('#spanAddress').remove();
										
									});
							
								}else{
									
								}
	
								if(phone == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdPhone1').addClass('has-error has-feedback');
									$('#tdPhone2').addClass('has-error has-feedback');
									$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The phone number is required" ></span>');	
										
									$("#phone1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdPhone2').removeClass('has-error has-feedback');
										$('#spanPhone').remove();
										
									});
							
								}else{
									
									/*if (telformat.test(phone) == false){ 
										//MSK-00104-phone
										$('#tdPhone2').addClass('has-error has-feedback');
										$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid phone number" ></span>');
										
										$("#phone1" ).keydown(function() {
											//MSK-00105-phone
											var $field = $(this);
											var beforeVal = $field.val();// this is the value before the keypress
								
											setTimeout(function() {
								
												var afterVal = $field.val();// this is the value after the keypress
												
													if (telformat.test(afterVal) == true){
														//MSK-00106-phone
														$("#btnUpdate").attr("disabled", false);
														$('#tdPhone2').removeClass('has-error has-feedback');
														$('#spanPhone').remove();
														$('#spanPhone').remove();
														$('#tdPhone2').addClass('has-success has-feedback');
														$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-ok form-control-feedback"></span>');
														
													}else{
														//MSK-00107-phone
														$("#btnUpdate").attr("disabled", true);
														$('#spanPhone').remove();
														$('#tdPhone2').addClass('has-error has-feedback');
														$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid phone number" ></span>');
												
													}
												
											}, 0);
													
										});
										
									}else{
										
									}*/
									
								}
	
								if(email == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdEmail1').addClass('has-error has-feedback');
									$('#tdEmail2').addClass('has-error has-feedback');
									$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The email address is required" ></span>');	
										
									$("#email1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdEmail2').removeClass('has-error has-feedback');
										$('#spanEmail').remove();
										
									});
							
								}else{
									
									if (mailformat.test(email) == false){ 
										//MSK-00108-email
										$('#tdEmail2').addClass('has-error has-feedback');
										$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid email address" ></span>');
										
										$("#email1").keydown(function(){
											//MSK-00109-email
											var $field = $(this);// this is the value before the keypress
											var beforeVal = $field.val();
								
											setTimeout(function() {
								
												var afterVal = $field.val();// this is the value after the keypress
												
													if (mailformat.test(afterVal) == true){
														//MSK-00110-email
														$("#btnUpdate").attr("disabled", false);
														$('#tdEmail2').removeClass('has-error has-feedback');
														$('#spanEmail').remove();
														$('#tdEmail2').addClass('has-success has-feedback');
														$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-ok form-control-feedback"></span>');
														
													}else{
														//MSK-00111-email
														$("#btnUpdate").attr("disabled", true);
														$('#spanEmail').remove();
														$('#tdEmail2').addClass('has-error has-feedback');
														$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid email address" ></span>');
													
													}
												
											}, 0);
													
										});
										
									}else{
										
									}
			  
								}
	
								if(password == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('tdPassword1').addClass('has-error has-feedback');
									$('#tdPassword2').addClass('has-error has-feedback');
									$('#tdPassword2').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The password is required" ></span>');	
										
									$("#password1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdPassword2').removeClass('has-error has-feedback');
										$('#spanPassword').remove();
										
									});
							
								}else{
									
								}
							
								if(full_name == '' || i_name == '' || address == '' || phone == ''|| email == '' || mailformat.test(email) == false || password == ''){
								
									$("#btnUpdate").attr("disabled",true);	
									
									e.preventDefault();
									return false;
									
								}else{
									//We submit the form.		
								}
							});
						}
											
					};
						
					xhttp1.open("GET", "../model/get_institution_profile.php?my_index=" + my_index , true);												
					xhttp1.send();//MSK-000131-End Ajax
							
			}
								
		};
						
		xhttp.open("GET", "my_profile_update_form5.php" , true);												
  		xhttp.send();//MSK-000131-End Ajax
		
};

</script> 

<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_update")){
//MSK-000143-6-PHP-JS-INSERT
  
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#update_Success');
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
			
			var myModal = $('#connection_Problem');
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

?>	

<!--redirect your own url when clicking browser back button -->

     		
</div><!-- /.content-wrapper -->  
             
<?php include_once('footer.php');?>