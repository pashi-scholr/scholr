<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php 
include_once('head.php'); 
include_once('../controller/config.php');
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
}
elseif($get_user['type']=="Affiliator"){
	include_once('header_affiliator.php'); 
	include_once('sidebar4.php'); 
}
elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
}?>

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
			<?php if($get_user['type']!="Admin"):
				$get_affiliator_type=selectOne('affiliator',['index_number'=>$_SESSION['index_number']]);
				?>
				<?php
					if($get_affiliator_type['agent']=='Yes'){
						echo "Agent commissions";
					}else{
						echo "Affiliator commissions";
					}
					?>
			<?php else:?>
				Course Base Price Controller
				<?php endif;?>
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Price Controller</a></li>
        </ol>
	</section>

    <!-- Main content -->
<?php if($get_user['type'] =="Admin"):?>

    <section class="content">
  <div class="panel-body">
  <div class="row">
  <div class="col-md-12">
	<form action="../index.php" method="POST" role="form">

<div class="panel-group" id="accordion">
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#senderdetails">
				P1.Details</a>
			</h4>
		</div>
		<div id="senderdetails" class="panel-collapse collapse in">
			<div class="panel-body">
            <div class="remittance-receiver-section">
            <?php $get_tier1=selectOne('base_prices',['id'=>1]);?>
					<div class="form-group col-md-5">
						<label>Price Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T1id" value="<?php if(isset($get_tier1)) {echo $get_tier1['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="price_name" value="<?php if(isset($get_tier1)) {echo $get_tier1['price_name'];} ?>" placeholder="Price Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>Minutes:</label>
						<input class="form-control input-sm" type="text" name="minutes" value="<?php if(isset($get_tier1)) {echo $get_tier1['minutes'];} ?>" placeholder="Enter Course Minutes"  />
					</div>
                    <div class="form-group col-md-5">
						<label>Amount:</label>
						<input class="form-control input-sm" type="text" name="amount" value="<?php if(isset($get_tier1)) {echo $get_tier1['amount'];} ?>" placeholder="Enter Amount..." required />
					</div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#receiverdetails">
				P2.Details</a>
			</h4>
		</div>
		<div id="receiverdetails" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                    <?php $get_tier2=selectOne('base_prices',['id'=>2]);?>
					<div class="form-group col-md-5">
						<label>Price Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T2id" value="<?php if(isset($get_tier2)) {echo $get_tier2['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="price_name2" value="<?php if(isset($get_tier2)) {echo $get_tier2['price_name'];} ?>" placeholder="Price Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>Minutes:</label>
						<input class="form-control input-sm" type="text" name="minutes2" value="<?php if(isset($get_tier2)) {echo $get_tier2['minutes'];} ?>" placeholder="Enter Course Minutes"  />
					</div>
					
                    <div class="form-group col-md-5">
						<label>Amount:</label>
						<input class="form-control input-sm" type="text" name="amount2" value="<?php if(isset($get_tier2)) {echo $get_tier2['amount'];} ?>" placeholder="Enter Amount..." required />
					</div>
<!--CLOSE RETRIEVE T2 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#transactiondetails">
				P3.Details</a>
			</h4>
		</div>
		<div id="transactiondetails" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier3=selectOne('base_prices',['id'=>3]);?>
					<div class="form-group col-md-5">
						<label>Price Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T3id" value="<?php if(isset($get_tier3)) {echo $get_tier3['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="price_name3" value="<?php if(isset($get_tier3)) {echo $get_tier3['price_name'];} ?>" placeholder="Price Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>Minutes:</label>
						<input class="form-control input-sm" type="text" name="minutes3" value="<?php if(isset($get_tier3)) {echo $get_tier3['minutes'];} ?>" placeholder="Enter Course Minutes"  />
					</div>
					
                    <div class="form-group col-md-5">
						<label>Amount:</label>
						<input class="form-control input-sm" type="text" name="amount3" value="<?php if(isset($get_tier3)) {echo $get_tier3['amount'];} ?>" placeholder="Enter Amount..." required />
					</div>
					</div>
			</div>
		</div>
	</div>


   <div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#T4Details">
				P4.Details</a>
			</h4>
		</div>
		<div id="T4Details" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier4=selectOne('base_prices',['id'=>4]);?>
					<div class="form-group col-md-5">
						<label>Price Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T4id" value="<?php if(isset($get_tier4)) {echo $get_tier4['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="price_name4" value="<?php if(isset($get_tier4)) {echo $get_tier4['price_name'];} ?>" placeholder="Price Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>Minutes:</label>
						<input class="form-control input-sm" type="text" name="minutes4" value="<?php if(isset($get_tier4)) {echo $get_tier4['minutes'];} ?>" placeholder="Enter Course Minutes"  />
					</div>
					
                    <div class="form-group col-md-5">
						<label>Amount:</label>
						<input class="form-control input-sm" type="text" name="amount4" value="<?php if(isset($get_tier4)) {echo $get_tier4['amount'];} ?>" placeholder="Enter Amount..." required />
					</div>
					</div>
			</div>
		</div>
	</div>


    <div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#T5Details">
				P5.Details</a>
			</h4>
		</div>
		<div id="T5Details" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier5=selectOne('base_prices',['id'=>5]);?>
					<div class="form-group col-md-5">
						<label>Price Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T5id" value="<?php if(isset($get_tier5)) {echo $get_tier5['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="price_name5" value="<?php if(isset($get_tier5)) {echo $get_tier5['price_name'];} ?>" placeholder="Price Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>Minutes:</label>
						<input class="form-control input-sm" type="text" name="minutes5" value="<?php if(isset($get_tier5)) {echo $get_tier5['minutes'];} ?>" placeholder="Enter Course Minutes"  />
					</div>
			
                    <div class="form-group col-md-5">
						<label>Amount:</label>
						<input class="form-control input-sm" type="text" name="amount5" value="<?php if(isset($get_tier5)) {echo $get_tier5['amount'];} ?>" placeholder="Enter Amount..." required />
					</div>
					</div>
			</div>
		</div>
	</div>
</div>

<div class="">
<hr/>
<input type="hidden" name="do" value="add-base_course_price-tier" />
<input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number'];?>" />
		<a href="dashbaord.php" type="button" name="" class="btn btn-default btn-sm">Cancel</a>
		<?php if($can_edit==1 && $can_create==1){?>
	<button type="submit" name="set_base_course_price" class="btn btn-primary btn-sm">Save</button><?php }?>
</div>
</form>

</div>
</div>
</div>
	</section>
	<?php endif;?>
<!-- table for view all records -->

    <!-- Main content -->
    <section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">All base_prices</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" style="overflow-x:auto;">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
							
                    		<thead>
                        		<th>ID</th>
                            	<th>Affiliator</th>
								<th>Transaction</th>
								<th>Commission Percentage</th>
                                <th>Commission Amount</th>
								<th>Status</th>
                        	</thead>
							
                        	<tbody>
<?php

include_once('../controller/config.php');
 if($get_user['type'] =="Admin"){ 
$result=selectAll('base_prices');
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
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['affiliator_user']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id']; ?>"><?php echo $row['transaction_id']; ?></td>
                                    <td id="td3_<?php echo $row['id']; ?>"><?php echo $row['amount']; ?></td> 
									<td id="td4_<?php echo $row['id']; ?>"><?php echo $row['commission_amount']; ?></td>
									<td id="td5_<?php echo $row['id']; ?>"><?php echo $row['withdraw_status']; ?></td>                             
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
           			<div class="col-md-12">
                		<div class="panel">
        					<div class="panel-heading">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Edit base_prices</h4>
   							</div>
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="form-group" id="divNameUpdate">
                                    <label for="">Name</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off">
                                </div> 
								<div class="form-group" id="divbase_course_pricesAddressUpdate">
                                    <label for="">base_prices Address</label>
                                    <input class="form-control " type="text" id="base_course_prices_address1" name="base_course_prices_address" autocomplete="off">
                                </div>
                                <div class="form-group" id="divSCountUpdate">
                                    <label for="">Student Count</label>
                                    <input class="form-control " type="text" id="student_count1" name="student_count" autocomplete="off">
                                </div>

								<div class="form-group" id="divPriceUpdate">
                                    <label for="">base_prices Price-day/hr</label>
                                    <input class="form-control " type="text" id="total_amount1" name="total_amount" autocomplete="off">
                                </div>
								<div class="form-group" id="divStatusUpdate">
                                    <label for="">base_prices Status</label>
                                    <input class="form-control " type="text" id="base_course_prices_status1" name="base_course_prices_status" autocomplete="off">
                                </div>
								
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="id" id="id" value="">
                                <button type="button" onClick="Updatebase_course_prices(this)" id="btnSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>
                            </div><!--/.panel-footer-->  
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
				document.getElementById("base_course_prices_address1").value =myArray1[2];
				document.getElementById("student_count1").value =myArray1[3];
				document.getElementById("base_course_prices_status1").value =myArray1[4];
				document.getElementById("total_amount").value =myArray1[5];

    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_base_course_prices.php?id=" + Id , true);												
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
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_base_course_prices.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
	 
};

$("form1").submit(function (e) {
//MSK-000098-form submit
	
	//var name = $('#name').val();	
	//var student_count = $('#student_count').val();
	///var base_course_prices_address = $('#base_course_prices_address').val();	
	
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
  
function Updatebase_course_prices(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var base_course_prices_address1= document.getElementById('base_course_prices_address1').value;
	var student_count1 = document.getElementById('student_count1').value;
	var base_course_prices_status1 = document.getElementById('total_amount1').value;
	var base_course_prices_status1 = document.getElementById('base_course_prices_status1').value;

	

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

	if(base_course_prices_address1 == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divbase_course_pricesAddressUpdate').addClass('has-error has-feedback');
		$('#divbase_course_pricesAddressUpdate').append('<span id="spanbase_course_pricesAddress" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The address is required" ></span>');	
		
		$("#base_course_prices_address1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divbase_course_pricesAddressUpdate').removeClass('has-error has-feedback');
			$('#spanbase_course_pricesAddress').remove();
			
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
			 		
	if(name1 == '' || base_course_prices_address1 == '' || student_count1==''){
		//MSK-000098-validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		$("#btnSubmit1").attr("disabled", false);
		var do1 = "update_base_course_prices";	
		
		var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
  			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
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
			
  			xhttp.open("GET", "../model/update_base_course_prices.php?id=" + Id1 + "&name="+name1 + "&base_course_prices_address="+base_course_prices_address1 +"&status="+base_course_prices_status1+ "&student_count="+ student_count1+ "&do="+do1, true);												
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
		
    	var myModal = $('#base_course_prices_Duplicated');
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
	var table_name= "base_prices";//give data table name
		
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
						
						xhttp1.open("GET", "base_prices.php" , true);												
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


  	 
</div><!-- /.content-wrapper -->  
<?php //include_once('payments_cdn.php');?>                
<?php include_once('footer.php');?>
