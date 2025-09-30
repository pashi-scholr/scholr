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
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Role
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Role</a></li>
        </ol>
	</section>

    <!-- Main content -->
	 <?php if($get_user['type']=="Admin"):?>
    <section class="content">
    	<div class="row"><!-- left column -->
            <div class="col-md-12"><!-- general form elements -->
              	<div class="box box-primary">
                	<div class="box-header with-border">
                  		<h3 class="box-title">Add role</h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../index.php" method="post">             
						<div class="box-body">
                			<div class="form-group" id="divName">
                    			<label for="">Role</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter role name" name="name" autocomplete="off">                    
                    		</div>
                		</div><!-- /.box-body -->
                		<div class="box-footer">
                  			<input type="hidden" name="do" value="add_role" />
							  <input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']?>" />
                    		<button type="submit" class="btn btn-primary" id="btnSubmit">Submit</button>
                 		</div>
                	</form>
              	</div><!-- /.box -->
            </div>
		</div>
	</section><!-- End of form section -->
   <?php endif;?>
<script>

$("form").submit(function (e) {
//MSK-000098-form submit
	
	var name = $('#name').val();	
	
	if(name == ''){
		//MSK-00099-name 
		$("#btnSubmit").attr("disabled", true);
		$('#divName').addClass('has-error has-feedback');	
		$('#divName').append('<span id="spanName" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The role name is required" ></span>');	
				
		$("#name").keydown(function() {
			//MSK-00100-name  
			$("#btnSubmit").attr("disabled", false);	
			$('#divName').removeClass('has-error has-feedback');
			$('#spanName').remove();
			
		});	
		
	}else{
		
	}


				 		
	if(name == ''){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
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
			
			var myModal = $('#role_Duplicated');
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
                  		<h3 class="box-title">All roles</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" style="overflow-x:auto;">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
                    		<thead>
                        		<th>ID</th>
                            	<th>Name</th>
                                <th>role Address</th>
                                <th>Student Count</th>
                            	<th>Current Occupants</th>
                                <th>role Status</th>
								<?php if(!empty($getuser_role) && ($getuser_role['type']=="Admin" || $getuser_role['type']=="Institution")){
                                   echo "<th>Published Status</th>";
								}?>
                            	<th>Action</th>
                        	</thead>
                        	<tbody>
<?php

include_once('../controller/config.php');
if($get_user['type']=="Admin"){
	$result=selectAll('role');
}
elseif($get_user['type']=="Student"){
	$result=selectAll('role',['approved_status'=>1]);//approved/published roles

}
else{
	$result=selectAll('role',['institution'=>$owner]);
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
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id']; ?>"><?php echo $row['role_address']; ?></td>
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
									 <?php if(!empty($getuser_role) && ($getuser_role['type']=="Admin" || $getuser_role['type']=="Institution")){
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
if(!empty($getuser_role) && ($getuser_role['type']=="Admin" || $getuser_role['type']=="Institution")){
if($cant_remove > 0 ||  $cant_remove1 > 0){
	
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
	
}else{
	if(!empty($check_if_booked)){
	echo '<a href="booking_logs.php" class="btn btn-info btn-xs"  >View Log</a>';
}
else{
	if(empty($check_if_booked) && $getuser_role['type']=="Admin"){
		echo ' <a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';	
	}
	
}    
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
}
}else{
		if(!empty($check_if_booked)){
		//echo ' <a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$id.'">Cancel</a>';
		echo '<a href="booking_logs.php" class="btn btn-info btn-xs"  >View Log</a>';
	}
	else{
		if($row['currency']=="USD"){
		echo '<a href="#modalAddBookingform" onClick="showModal2(this)" class="btn btn-success btn-xs" data-id="'.$id.'" data-toggle="modal" >Subscribe</a>';
		}else{
		echo '<a href="#modalAddBookingform2" onClick="showModal22(this)" class="btn btn-success btn-xs" data-id="'.$id.'" data-toggle="modal" >Subscribe</a>';
		}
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
          						<h4 class="modal-title custom_align" id="Heading">Edit role</h4>
   							</div>
                            <div class="panel-body"> <!-- Start of modal body--> <?php if($getuser_role['type']=="Admin"):?>
							<div class="form-group" id="divNameUpdate">
                                    <label for="">Name</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off" readonly>
                                </div> 
								<div class="form-group" id="divroleAddressUpdate">
                                    <label for="">role Address</label>
                                    <input class="form-control " type="text" id="role_address1" name="role_address" autocomplete="off" readonly>
                                </div>
                                <div class="form-group" id="divSCountUpdate">
                                    <label for="">Student Count</label>
                                    <input class="form-control " type="text" id="student_count1" name="student_count" autocomplete="off" readonly>
                                </div>

								<div class="form-group" id="divPriceUpdate">
                                    <label for="">role Price/Month</label>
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
								<div class="form-group" id="divroleAddressUpdate">
                                    <label for="">role Address</label>
                                    <input class="form-control " type="text" id="role_address1" name="role_address" autocomplete="off">
                                </div>
                                <div class="form-group" id="divSCountUpdate">
                                    <label for="">Student Count</label>
                                    <input class="form-control " type="text" id="student_count1" name="student_count" autocomplete="off">
                                </div>
								<div class="form-group" id="divPriceUpdate">
                                    <label for="">role Price/Month</label>
                                    <input class="form-control " type="text" id="total_amount1" name="total_amount" autocomplete="off" readonly>
                                </div>

								<div class="form-group" id="divCurrencyType">
                      			<label for="">Currency</label>
                      			<input type="text" class="form-control rounded-input" id="currency1" placeholder="" name="currency" autocomplete="off"  required readonly>
									</input>
                    		</div>
								
							<?php endif;?>
							<?php if($getuser_role['type']=="Admin"):?>
								<input class="form-control " type="hidden" id="role_status1" name="role_status" autocomplete="off">
								<div class="form-group" id="divCurrencyType">
                      			<label for="">Published</label>
                      			<select type="text" class="form-control rounded-select" id="approved_status1" placeholder="" name="approved_status" autocomplete="off"  required>
								  <option value="1">Publish</option>
								  <option value="0">Disabled</option>
									</select>
                    		</div>
								<?php else:?>
									<div class="form-group" id="divStatusUpdate">
                                    <label for="">role Status</label>
                                    <select type="text" class="form-control rounded-select" id="role_status1" placeholder="" name="role_status" autocomplete="off"  required>
								  <option value="1">Closed</option>
								  <option value="0">Open</option>
									</select>
                                </div>
									
									<input class="form-control " type="hidden" id="approved_status1" name="approved_status" autocomplete="off">
								<?php endif;?>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="id" id="id" value="">
                                <button type="button" onClick="Updaterole(this)" id="btnSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>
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
                                    <input class="form-control " type="number" id="months" min="1" name="months" autocomplete="off">
                                </div>
								
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
							<div id="paypal-button-container"></div>
							<input type="hidden" name="do"  id="payment_for" value="add_booking" />
							<input type="hidden" name="id1"  id="id1" />
							<input type="hidden" name="index_number"  id="index_number" value="<?php echo $_SESSION['index_number'];?>" />
							<input type="hidden" name="currency"  id="currency" />
                    		<button type="submit" class="btn btn-primary" id="btnSubmit2">Submit PAY Later</button>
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
				document.getElementById("role_address1").value =myArray1[2];
				document.getElementById("student_count1").value =myArray1[3];
				document.getElementById("role_status1").value =myArray1[4];
				document.getElementById("total_amount1").value =myArray1[5];
				document.getElementById("approved_status1").value =myArray1[6];
				document.getElementById("currency1").value =myArray1[7];

    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_role.php?id=" + Id , true);												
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
		
    xhttp.open("GET", "../model/get_role.php?id=" + Id , true);												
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
  
    xhttp.open("GET", "../model/get_role.php?id=" + Id , true);//MSK-00116-Ajax End											
    xhttp.send();
 
};

$("form1").submit(function (e) {
//MSK-000098-form submit
	
	//var name = $('#name').val();	
	//var student_count = $('#student_count').val();
	///var role_address = $('#role_address').val();	
	
	//var Id1 = document.getElementById('id').value;
	var name =  $('#type').val();	
	var type_id= $('#type_id').val();	
	var start_date =  $('#start_date').val();	
	var end_date =  $('#end_date').val();	
	

	if(name == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divNameUpdate').addClass('has-error has-feedback');	
		$('#divNameUpdate').append('<span id="spanNameUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The name is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divNameUpdate').removeClass('has-error has-feedback');
			$('#spanNameUpdate').remove();
			
		});	
	}else{
		
	}

	if(start_date == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divStartUpdate').addClass('has-error has-feedback');
		$('#divStartUpdate').append('<span id="spanStartUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The start date and time is required" ></span>');	
		
		$("#start1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divStartUpdate').removeClass('has-error has-feedback');
			$('#spanStartUpdate').remove();
			
		});
	
	}else{
		
	}

	if(end_date == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divEndUpdate').addClass('has-error has-feedback');
		$('#divEndUpdate').append('<span id="spanEndUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The start date and time is required" ></span>');	
		
		$("#end1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divEndUpdate').removeClass('has-error has-feedback');
			$('#spanEndUpdate').remove();
			
		});
	
	}else{
		
	}
	if(type_id == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divTypeIdUpdate').addClass('has-error has-feedback');
		$('#divTypeIdUpdate').append('<span id="spanTypeID" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The  Location is required" ></span>');	
		
		$("#type_id1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divTypeIdUpdate').removeClass('has-error has-feedback');
			$('#spanTypeID').remove();
			
		});
	
	}else{
		
	}
				 		
	if(name1 == '' || start_date == '' || end_date=='' || type_id==''){
		//MSK-000098-validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
	}


});
  
function Updaterole(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var role_address1= document.getElementById('role_address1').value;
	var student_count1 = document.getElementById('student_count1').value;
	var price1 = document.getElementById('total_amount1').value;
	var role_status1 = document.getElementById('role_status1').value;
	var currency = document.getElementById('currency1').value;
	var approved_status = document.getElementById('approved_status1').value;
	var index_number = <?php echo $_SESSION['index_number'];?>
	

	

	if(name1 == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divNameUpdate').addClass('has-error has-feedback');	
		$('#divNameUpdate').append('<span id="spanNameUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The name is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divNameUpdate').removeClass('has-error has-feedback');
			$('#spanNameUpdate').remove();
			
		});	
	}else{
		
	}

	if(role_address1 == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divroleAddressUpdate').addClass('has-error has-feedback');
		$('#divroleAddressUpdate').append('<span id="spanroleAddress" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The address is required" ></span>');	
		
		$("#role_address1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divroleAddressUpdate').removeClass('has-error has-feedback');
			$('#spanroleAddress').remove();
			
		});
	
	}else{
		
	}

	if(student_count1 == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divSCountUpdate').addClass('has-error has-feedback');
		$('#divSCountUpdate').append('<span id="spanStudentCount" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The snumber of occupants is required" ></span>');	
		
		$("#student_count1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divSCountUpdate').removeClass('has-error has-feedback');
			$('#spanStudentCount').remove();
			
		});
	
	}else{
		
	}
			 		
	if(name1 == '' || role_address1 == '' || student_count1==''){
		//MSK-000098-validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		$("#btnSubmit1").attr("disabled", false);
		var do1 = "update_role";	
		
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
			
  			xhttp.open("GET", "../model/update_role.php?id=" + Id1 + "&name="+name1 + "&role_address="+role_address1 +"&status="+role_status1+ "&student_count="+ student_count1+ "&do="+do1+"&price="+price1+"&currency="+currency+"&index_number="+index_number+"&approved_status="+approved_status, true);												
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
		
    	var myModal = $('#role_Duplicated');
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
	var table_name= "role";//give data table name
		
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
						
						xhttp1.open("GET", "role.php" , true);												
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