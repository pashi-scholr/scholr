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
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php'); 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php'); 
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}elseif($get_user['type']=="Institution"){
	$get_instituion_id=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_instituion_id['institution'];
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
}?>
<?php include_once('alert.php'); ?>

<style>

body { 
	overflow-y:scroll;
}
.cut-off-2lines {
  -webkit-box-orient: vertical;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  overflow: hidden;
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

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
            Course
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Course</a></li>
        </ol>
	</section>

	<!-- Main content -->   
    
<!-- table for view all records -->
       
	<!-- Main content -->
	<section class="content" > <!-- Start of table section -->
		<div class="row" id="table1"><!--MSK-000132-1-->
			<div class="col-md-12">
				<div class="box">
                	<div class="box-header">
						<h3 class="box-title">All Courses</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
                    		<thead>
                        		<th>ID</th>
                            	<th>Course Title</th>
								<th>Class Size</th>
                                <th>Tutor</th>
								<?php if($_SESSION['type']=="Admin"){?>
                                <th>Owner</th>
								<?php }?>
                                <th>Course Status</th>
                            	<th>Action</th>
                        	</thead>
                        	<tbody>
<?php
include_once('../controller/config.php');
if($_SESSION['type']=="Admin"){
	$sql="SELECT * FROM subject";
}elseif($_SESSION['type']=="Institution"){
	$sql="SELECT * FROM subject where owner='".$owner."'";
}else{
	$sql="SELECT * FROM subject where index_number=".$_SESSION['index_number']." and status not like '2' ";
}

$result=mysqli_query($conn,$sql);
$count = 0;
$cant_remove1=0;
$cant_remove2=0;
$cant_remove3=0;
$cant_remove4=0;
$cant_remove5=0;
$cant_remove6=0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
		$id=$row['id'];
?>   
								<tr>
									<td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
			     <!--MSK-000115-td1--><td id="td2_<?php echo $row['id']; ?>"><?php 
				                            $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo $class_size_name['class_name'];
										   }else{
											echo "N/A";
										   }
				 ?></td>
                 <!--MSK-000115-td1--><td id="td3_<?php echo $row['id']; ?>"><?php 
                 $get_tutor=selectOne('teacher',['index_number'=>$row['index_number']]);
                 if(!empty($get_tutor)){
                    echo $get_tutor['full_name'];
                 }
                 ?></td>
				 <?php if($_SESSION['type']=="Admin"){?>
                  <!--MSK-000115-td1--><td id="td4_<?php echo $row['id']; ?>"><?php echo $row['subject_owner']; ?></td>
				  <?php }?>
                 <!--MSK-000115-td1--><td id="td5_<?php echo $row['id']; ?>"><?php 
                 if($row['status']==0){
                    echo "Hidden";
                 }elseif($row['status']==1){
                    echo "Published";
                 }elseif($row['status']==2){
                    echo "Blocked";
                 }
                ?></td>
                                	<td>    
                                    
<?php 

$sql1="SELECT * FROM exam_timetable WHERE subject_id='$id'";	
   
$result1=mysqli_query($conn,$sql1);

if(mysqli_num_rows($result1) > 0){
	$cant_remove1=1;
}else{
	$cant_remove1=0;
}

$sql2="SELECT * FROM student_exam WHERE subject_id='$id'";	
   
$result2=mysqli_query($conn,$sql2);

if(mysqli_num_rows($result2) > 0){
	$cant_remove2=1;
}else{
	$cant_remove2=0;
}

$sql3="SELECT * FROM student_payment_history WHERE subject_id='$id'";	
   
$result3=mysqli_query($conn,$sql3);

if(mysqli_num_rows($result3) > 0){
	$cant_remove3=1;
}else{
	$cant_remove3=0;
}

$sql4="SELECT * FROM subject_routing WHERE subject_id='$id'";	
   
$result4=mysqli_query($conn,$sql4);

if(mysqli_num_rows($result4) > 0){
	$cant_remove4=1;
}else{
	$cant_remove4=0;
}

$sql5="SELECT * FROM teacher_salary_history WHERE subject_id='$id'";	
   
$result5=mysqli_query($conn,$sql5);

if(mysqli_num_rows($result5) > 0){
	$cant_remove5=1;
}else{
	$cant_remove5=0;
}

$sql6="SELECT * FROM timetable WHERE subject_id='$id'";	
   
$result6=mysqli_query($conn,$sql6);

if(mysqli_num_rows($result6) > 0){
	$cant_remove6=1;
}else{
	$cant_remove6=0;
}


if($cant_remove1 > 0 || $cant_remove2 > 0 || $cant_remove3 > 0 || $cant_remove4 > 0 || $cant_remove5 > 0 || $cant_remove6 > 0 ){
	if($can_edit==1){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
	}
}else{
	if($can_edit==1){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-warning btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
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
          						<h4 class="modal-title custom_align" id="Heading">Edit Course</h4>
                            </div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                            <div class="panel-body"> <!-- Start of modal body--> 
                                <div class="form-group" id="divSubjectUpdate">
                                    <label for="">Subject</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off" readonly > 
                                </div> 
								<div class="form-group" id="divDescriptionUpdate">
                      			<label for="">Course Description</label>
                      			<textarea type="textbox" class="form-control ckeditor" name="description" id="description1" autocomplete="off" readonly > </textarea>
                    		</div>
							<div class="form-group" id="divPhotoUpdate1">
                            <label for="">Image</label>
                            </div>
							<div class="form-group" id="divImageUpdate">
							<img id="output1" style="width:130px;height:150px;" />
                      			<input type="file" class="form-control rounded-input" id="image1" placeholder="" name="image" autocomplete="off" readonly   style="margin-top:7px; ">
								  <span><small><p><strong>NB </strong>Image uploads should not exceed 800KB.</p></small></span>
                    		</div>
							<div class="">
								<label for="">Video Tutorial</label>
							</div>					
							<div class="form-group" id="divVideoUpdate">
							<video id="output2" width="320" height="240" controls >
							<source  type="video/mp4">
							</video>
                      			<input type="file" class="form-control rounded-input" id="video1" placeholder="" name="video" style="margin-top:7px; " autocomplete="off" readonly > 
                    		</div>
							<div class="form-group" id="divEbookUpdate">
							<a id="output3">View Book</a> <br>
                      			<label for="">E-Book</label>
                      			<input type="file" class="form-control rounded-input" id="book1" placeholder="" name="book " style="margin-top:7px; " autocomplete="off" readonly > 
                    		</div>
							<div class="form-group" id="divPriceUpdate">
                      			<label for="">Price</label>
                      			<input type="text" class="form-control rounded-input" id="price1" placeholder="" name="price" autocomplete="off" readonly > 
                    		</div>

							<div class="form-group" id="divClassSize">
                      			<label for="">Class Size</label>
                      			<input type="text" class="form-control rounded-input" id="class_size1" placeholder="" name="class_size" autocomplete="off" readonly >			
                    		</div>
							<div class="form-group" id="divStatusUpdate">
                      			<label for="">Course Status</label>
								<select name="status" class="form-control rounded-select" id="status1">
                                <option value="1">Published Course</option>
									<option value="2">Blocked Course</option>
								</select>
                    		</div>
                            <div class="panel-footer bg-gray-light">
							<input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="id1"  name="id" value="" />
									<input type="hidden" id="index_number1" name="index_number" value="" />
                                    <input type="hidden" name="do" value="update_subject">
                                    <button type="submit" class="btn btn-info" id="btnSubmit1" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>       
        	  				</div><!--/.panel-footer--> 
							  </form> 
            			</div><!--/.panel-->
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                        
        	</div><!-- /.modal-content -->  		 
		</div><!-- /.modal-dialog -->            
	</div><!--/.Modal-Update form -->                     </div><!--/.modal body-->

          

		<!-- //MSK-00103 Modal-Promote Course form -->  
		<div class="modal msk-fade" id="modalPromoteCourseformZAR" tabindex="-1" role="dialog" aria-labelledby="modalPromoteCourseform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">                 
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Promote Course</h4>
                            </div>
                			<form action="https://www.payfast.co.za/eng/process" method="post" enctype="multipart/form-data" id="form3">
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="col-md-12 tab" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px;">
            
                      <div style="height: 200px; overflow: hidden;" class="col-12 px-0">
					  <img id="output11" style="width:100%;height:100%;" />
					     </div>

                      <!--<div style="height: 120px; overflow: hidden;" class="col-12 px-0">
					  <video id="output12" width="100%" height="240" controls >
							<source  type="video/mp4">
							</video>
                          </div>-->
        
								<div style="width: 100%; padding-right: 20px;">
                <h5 class="cut-off-1line" style="margin: 10px 10px;" id="name11"></h5>
                <h6 style="margin: 10px 10px;" id="tutor"></h6>
                </div>
                <p class="cut-off-2lines" style="margin: 10px 5px;" id="course_type11"></p>
					<p class="cut-off-2lines" style="margin: 10px 5px;" id="description11"></p>
               
						</div>
					</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">#Days</label>
                      			<input type="number" class="form-control rounded-input" id="days1" placeholder="" name="custom_int2" autocomplete="off" required>
                    		</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Promotion Type</label>
								  <select name="promo_type" class="form-control rounded-input" id="promo_type" onchange="toggleDiv()">
									<?php $getPromoType=selectAll('promotion_type');
									foreach($getPromoType as $promoType){
										echo "<option value='".$promoType['id']."'>".$promoType['name']."</option>";
									}
									?>
								</select>
							</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Start Date</label>
                      			<input type="date" class="form-control rounded-input" id="start_date1" placeholder="" name="item_name" autocomplete="off"  required>
                    		</div>
							<p id="promo_type_desc"></p>
							<h5 id="price11"></h5> 

							<div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="http://localhost:81/sms/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="http://localhost:81/sms/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_processor/notify">

                                    <input type="hidden" name="amount" id="amount">
                                    <!--<input type="hidden" name="item_name" id="item_name">-->
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
									<input type="hidden" name="custom_int2" value="002">
                                    <input type="hidden" name="name_first" value="<?php $get_user=selectOne('teacher',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['full_name'])) {echo $get_user['full_name'];}else{ echo "N/A";} ?>">
                                    <input type="hidden" name="email_address" value="<?php $get_user=selectOne('teacher',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['email'])) {echo $get_user['email']; }else{ echo "N/A";}?>">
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
</div><!--/.modal body-->
    

		<!-- //MSK-00103 Modal-Promote Course form -->  
		<div class="modal msk-fade" id="modalPromoteCourseformUSD" tabindex="-1" role="dialog" aria-labelledby="modalPromoteCourseform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">                 
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Promote Course</h4>
                            </div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form3">
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="col-md-12 tab" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px;">
            
                      <div style="height: 200px; overflow: hidden;" class="col-12 px-0">
					  <img id="output111" style="width:100%;height:100%;" />
					     </div>

                     <!--<div style="height: 120px; overflow: hidden;" class="col-12 px-0">
					  <video id="output12" width="100%" height="240" controls >
							<source  type="video/mp4">
							</video>
                          </div>-->
        
								<div style="width: 100%; padding-right: 20px;">
                <h5 class="cut-off-1line" style="margin: 10px 10px;" id="name111"></h5>
                <h6 style="margin: 10px 10px;" id="tutor1"></h6>
                </div>
                <p class="cut-off-2lines" style="margin: 10px 5px;" id="course_type111"></p>
					<p class="cut-off-2lines" style="margin: 10px 5px;" id="description111"></p>
               
						</div>
					</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">#Days</label>
                      			<input type="number" class="form-control rounded-input" id="days11" placeholder="" name="days" autocomplete="off" >
                    		</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Promotion Type</label>
								  <select name="promo_type" class="form-control rounded-input" id="promo_type1" onchange="toggleDiv1()">
									<?php $getPromoType=selectAll('promotion_type');
									foreach($getPromoType as $promoType){
										echo "<option value='".$promoType['id']."'>".$promoType['name']."</option>";
									}
									?>
								</select>
							</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Start Date</label>
                      			<input type="date" class="form-control rounded-input" id="start_date1" placeholder="" name="start_date" autocomplete="off" >
                    		</div>
							<p id="promo_type_desc1"></p>
							<h5 id="price111"></h5> 

							<div class="panel-footer bg-gray-light">
                                    <input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="total_amount"  name="total_amount" value="" />
                                    <input type="hidden" id="id"  name="id" value="" />
                                    <div id="paypal-button-container"></div>
                                    <input type="hidden" name="payment_for" id="payment_for" value="">
                                    <input type="hidden" name="index_number" id="index_number" value="">
                                    <input type="hidden" name="currency" id="currency" value="">
                            	</div><!--/.panel-footer-->
							  </form> 
            			</div><!--/.panel-->
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                        
        	</div><!-- /.modal-content -->  		 
		</div><!-- /.modal-dialog -->            
	</div><!--/.Modal-Update form -->          
</div><!--/.modal body-->

<script>

function showModal(Updateform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(Updateform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				var bookPath = path.concat(myArray1[5]);

				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("description1").value =myArray1[2];
				document.getElementById("output1").src ='../'+myArray1[3];
				document.getElementById("output2").src ='../'+myArray1[4];
				document.getElementById("output3").href ='../'+myArray1[5];
				document.getElementById("price1").value =myArray1[6];
				document.getElementById("status1").value =myArray1[7];
				document.getElementById("index_number1").value =myArray1[8];
                document.getElementById("class_size1").value =myArray1[7];

				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;

				$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 100000000;// bytes
					var ext = $('#image1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
    						//MSK-00120-photo
							
							output1.src="../uploads/error.png";
							
							$("#btnSubmit1").attr("disabled", true);
							$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output1.src="../uploads/error.png";
								
								$("#btnSubmit1").attr("disabled", true);
								$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The image size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output1.src = URL.createObjectURL(this.files[0]);
								
								$("#btnSubmit1").attr("disabled", false);	
								$('#divImageUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanPhoto').remove();
	   
							}
						}
					});


					$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 10000000000;// bytes
					var ext = $('#video1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['mp4']) == -1) {
    						//MSK-00120-photo
							
							output2.src="../uploads/error.png";
							
							$("#btnSubmit1").attr("disabled", true);
							$('#divVideoUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divVideoUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output2.src="../uploads/error.png";
								
								$("#btnSubmit1").attr("disabled", true);
								$('#divVideoUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divVideoUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The video size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output2.src = URL.createObjectURL(this.files[0]);
								
								$("#btnSubmit1").attr("disabled", false);	
								$('#divVideoUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanVideo').remove();
	   
							}
						}
					});

					$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 10000000000;// bytes
					var ext = $('#book1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['pdf']) == -1) {
    						//MSK-00120-photo
							
							output3.href="../uploads/error.png";
							
							$("#btnSubmit1").attr("disabled", true);
							$('#divBookUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divBookUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output3.href="../uploads/error.png";
								
								$("#btnSubmit1").attr("disabled", true);
								$('#divBookUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divBookUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The pdf size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output3.href = URL.createObjectURL(this.files[0]);
								
								$("#btnSubmit1").attr("disabled", false);	
								$('#divBookUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanVideo').remove();
	   
							}
						}
					});

    		}
			
  		};	
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};

function toggleDiv() {
    let value1 = document.getElementById("promo_type").value;
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				var myArray2 = eval(xhttp.responseText);
				//console.log(myArray2)
				document.getElementById("promo_type_desc").innerText =myArray2[2];
				var price=myArray2[3];
				var days=document.getElementById('days1').value;
                 var total=(price*days).toFixed(2);
				 var currency="ZAR";
					var total2=currency+' '+total;
				document.getElementById("amount").value =total;
				document.getElementById("price11").innerText =total2;

			}	
		};	  	  
	  xhttp.open("GET", "../model/get_promotion.php?id=" +value1, true);												
		xhttp.send();//MSK-00105-Ajax End
}

function toggleDiv1() {
    let value1 = document.getElementById("promo_type1").value;
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				var myArray2 = eval(xhttp.responseText);
				//console.log(myArray2)
				document.getElementById("promo_type_desc1").innerText =myArray2[2];
				var price=myArray2[3];
				var days=document.getElementById('days11').value;
                 var total=(price*days).toFixed(2);
				 var currency="USD";
					var total2=currency+' '+total;
				document.getElementById("total_amount").value =total;
				document.getElementById("price111").innerText =total2;


			}	
		};	  	  
	  xhttp.open("GET", "../model/get_promotion.php?id=" +value1, true);												
		xhttp.send();//MSK-00105-Ajax End
}
function showModal5(PromoteCourseform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteCourseform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				console.log(myArray1)
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name11").innerText =myArray1[1];
				document.getElementById("item_name").value =myArray1[1];
				document.getElementById("item_description").value =myArray1[11];
				document.getElementById("description11").innerText =myArray1[2];
				document.getElementById("output11").src ='../'+myArray1[3];
			//	document.getElementById("output12").src ='../'+myArray1[4];
				document.getElementById("payment_for").value ="Promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("course_type11").innerText ="Dummy Course";//myArray1[7];
				//document.getElementById("course_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor").innerText ="Rayen";//myArray1[1];
				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;
    		}
			
  		};	  
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};

function showModal6(PromoteCourseform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteCourseform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				console.log(myArray1)
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name111").innerText =myArray1[1];
				document.getElementById("description111").innerText =myArray1[2];
				document.getElementById("output111").src ='../'+myArray1[3];
			//	document.getElementById("output12").src ='../'+myArray1[4];
				document.getElementById("payment_for").value ="Promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("course_type111").innerText ="Dummy Course";//myArray1[7];
				//document.getElementById("course_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor1").innerText ="Rayen";//myArray1[1];
				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;
    		}
			
  		};	  
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};


$("#form2").submit(function(e){
//MSK-000098-form2 submit

	var Id1 = document.getElementById('id1').value;
	var name1 = document.getElementById('name1').value;
	var decription1=document.getElementById("description1").value;
	var image1=document.getElementById("image1").value;
	var video1=document.getElementById("video1").value;
	var book1=document.getElementById("book1").value;
	var	price1=document.getElementById("price1").value;
	var status=document.getElementById("status1").value;
	var class_size1=document.getElementById("class_size1").value;

	if(name1 == ''){
		//MSK-00123-full_name 
		$('#divFullNameUpdate').addClass('has-error has-feedback');
		$('#divFullNameUpdate').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The title is required" ></span>');
			
		$("#name1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divFullNameUpdate').removeClass('has-error has-feedback');
			$('#divFullNameUpdate').children("span").remove();
			
		});
		
	}else{
			
	}
	if(class_size1 == ''){
		//MSK-00123-full_name 
		$('#divClassSize').addClass('has-error has-feedback');
		$('#divClassSize').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The title is required" ></span>');
			
		$("#class_size1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divClassSize').removeClass('has-error has-feedback');
			$('#divClassSize').children("span").remove();
			
		});
		
	}else{
			
	}
	
	if(description1 == ''){
		//MSK-00123-i_name 
		$('#divDescriptionUpdate').addClass('has-error has-feedback');
		$('#divDescriptionUpdate').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The description is required" ></span>');
		
		$("#description1").keydown(function(){
			//MSK-00124-i_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divDescriptionUpdate').removeClass('has-error has-feedback');
			$('#divDescriptionUpdate').children("span").remove();
			
		});
		
	}else{
			
	}
	


	if(name1 == '' || description1 == '' || class_size1=='' ){
		//MSK-000098- form2 validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
		
	}else{
		$("#btnSubmit1").attr("disabled", false);
		//return true;
	}
});

//MSK-000125
function cTablePage(page){
	
	var currentPage1 = (page-1)*10;
	
	$(function(){
		$("#example1").DataTable({
			"displayStart": currentPage1,    
			"bDestroy": true       
   		});
						
	});
					  
	window.scrollTo(0,document.body.scrollHeight);
	
};
 /* 
function Updatesubject(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var decription1=document.getElementById("description1").value;
	var image1=document.getElementById("image1").value;
	var video1=document.getElementById("video1").value;
	var book1=document.getElementById("book1").value;
	var	price1=document.getElementById("price1").value;
	var status=document.getElementById("status1").value;

	if(name1 == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divSubjectUpdate').addClass('has-error has-feedback');	
		$('#divSubjectUpdate').append('<span id="spanSubjectUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Course Title is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divSubjectUpdate').removeClass('has-error has-feedback');
			$('#spanSubjectUpdate').remove();
			
		});	
	}else{
		
	}

	if(description1 == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divUpdateDescription').addClass('has-error has-feedback');	
		$('#divUpdateDescription').append('<span id="spanDescriptionUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Description is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divUpdateDescription').removeClass('has-error has-feedback');
			$('#spanDescriptionUpdate').remove();
			
		});	
	}else{
		
	}
	
	if(name1 == '' || description1==''){
		//MSK-000098-validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		var do1 = "update_subject";	
		
		var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
  			xhttp.onreadystatechange = function() {
			
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
					var myArray2 = eval(xhttp.responseText);
					var msg = myArray2[2];
			
					if(msg==1){//MSK-000112
					
						document.getElementById("td1_"+Id1 ).innerHTML =myArray2[1];//MSK-000114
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
  		
		xhttp.open("GET", "../model/update_subject.php?id=" + Id1 + "&name="+name1  + "&description="+decription1 + "&price="+price1 + "&status="+status1 + "&video="+video1 + "&book="+book1 + "&image="+image1 + "&do="+do1, true);												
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
		
    	var myModal = $('#subject_Duplicated');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	 
};
*/
</script>   
<?php
// MSK-000143-24-PHP-JS-UPDATE
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_update")){
  
$msg=$_GET['msg'];
$page=$_GET['page'];

	if($msg==1){
		
		echo '<script>','cTablePage('.$page.');','</script>';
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
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#connection_Problem');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	if($msg==3){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#upload_error1');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		
	}
	
	if($msg==4){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#update_error1');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	
}
?>
    <!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade" id="deleteConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
	var table_name = "subject";
		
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
						
						xhttp1.open("GET", "show_subject_table.php" , true);												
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
