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
        	Bookings
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Bookings</a></li>
        </ol>
	</section>

    
<!-- table for view all records -->
       
    <!-- Main content -->
    <section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">All Logs</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" style="overflow-x:auto;">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
                    		<thead>
                        		<th>ID</th>
                            	<th>Booking Type</th>
                                <th>Location</th>
                            	<th>Current Occupants</th>
                                <th>Status</th>
                            	<th>Actions</th>
                        	</thead>
                        	<tbody>
<?php

include_once('../controller/config.php');
$check_if_admin=selectOne('user',['index_number'=>$_SESSION['index_number']]);
$user=$_SESSION['index_number'];
if(!empty($check_if_admin) && $check_if_admin['type']=="Admin"){
	$result=selectAll('booking_logs');
}
else{
	$result=selectAll('booking_logs',['index_number'=>$_SESSION['index_number']]);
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
               
			                        <?php if($row['type']==1){
										$the_type=selectOne('venue',['id'=>$row['type_id']]);
									    $row['name']=$the_type['name'];
									    $row['venue_address']=$the_type['venue_address'];
										
										                                    //get all current valid bookings
										$getAllBookings=selectAll('booking_slots',['type_id'=>$row['type_id'],'status'=>1]);//Active in venue
										$bookings=count($getAllBookings);
									}elseif($row['type']==2){
										$the_type=selectOne('class_room',['id'=>$row['type_id']]);
									    $row['name']=$the_type['name'];
									    $row['venue_address']=$the_type['name'];
										             //get all current valid bookings
													 $getAllBookings=selectAll('booking_logs',['type_id'=>$row['type_id'],'type'=>2]);
													 $bookings=count($getAllBookings);
									}
									
									?>
									<!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id']; ?>"><?php echo $row['venue_address']; ?></td>
                                    <?php
 
                                    ?>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id']; ?>"><?php echo $bookings."/".$the_type['student_count']; ?></td>
                                    <td id="td1_<?php echo $row['id']; ?>"><?php 
									if($row['status']==0){
										echo "<a class='btn btn-xs btn-danger ' href=''>Closed</a>";
									}else{
										echo "<a class='btn btn-xs btn-warning ' href=''>Open</a>";
									}
									 ?></td>
                                	<td>  
                                    
<?php
$sql1="SELECT * FROM timetable WHERE classroom_id='$id'";	
   
$result1=mysqli_query($conn,$sql1);

if(mysqli_num_rows($result1) > 0){
	$cant_remove=1;
}else{
	$cant_remove=0;
}
$check_if_booked=selectOne('booking_slots',['index_number'=>$_SESSION['index_number'],'type_id'=>$row['type_id']]);
$sql2="SELECT * FROM exam_timetable WHERE classroom_id='$id'";	   
$result2=mysqli_query($conn,$sql2);

if(mysqli_num_rows($result2) > 0){
	$cant_remove1=1;
}else{
	$cant_remove1=0;
}


if($cant_remove > 0 ||  $cant_remove1 > 0){
	
	
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
	
}else{
	

	//echo ' <a href="#" class="confirm-delete btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';
	if(!empty($check_if_booked) && $check_if_booked['status'] < 1 && $check_if_booked['status'] < 1){
		echo '<a href="#modalQR" onClick="showModalQR(this)" class="btn btn-primary btn-xs" data-id="'.$id.'" data-toggle="modal">QR CODE</a>';
	    echo ' <a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$id.'">Cancel</a>';
}
elseif(!empty($check_if_booked) && $check_if_booked['status'] ==4 ){
	echo ' <a href="#" class=" btn btn-warning btn-xs" >Cancelled</a>';
}
elseif(!empty($check_if_booked) && $check_if_booked['status'] ==1 ){
	echo ' <a href="#" class=" btn btn-success btn-xs" >Logged</a>';
}
elseif(empty($check_if_booked) || (!empty($check_if_booked) && $check_if_booked['status'] ==2 ) || (!empty($check_if_booked) && $check_if_booked['status'] ==4 )){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal">Book Slot</a>';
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
          						<h4 class="modal-title custom_align" id="Heading">Book Slot</h4>
   							</div>
                            <div class="panel-body"> <!-- Start of modal body--> 
                                <div class="form-group" id="divNameUpdate">
                                    <label for="">Booking Type</label>
									<input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off" readonly>
                                
                                </div> 
							
                                <div class="form-group" id="divTypeIdUpdate">
                                    <label for="">Location</label>
                                    <input class="form-control " type="text" id="type_id1" name="type_id" autocomplete="off" readonly>
                                
                                </div> 
                                <div class="form-group" id="divStartUpdate">
                                    <label for="">Starting</label>
                                    <input class="form-control " type="datetime" id="start1" name="start_date" autocomplete="off">
                                </div>

                                <div class="form-group" id="divEndUpdate">
                                    <label for="">Ending</label>
                                    <input class="form-control " type="datetime" id="end1" name="end_date" autocomplete="off">
                                </div>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="id" id="id" value="">
								<input type="hidden" name="index_number" id="index_number1" value="">
								<input type="hidden" name="transaction_id" id="transaction_id1" value="">
                                <button type="button" onClick="UpdateBooking(this)" id="btnSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>
                            </div><!--/.panel-footer-->  
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form --> 
    
<!-- //MSK-00103 Modal-Update form -->  
<div class="modal msk-fade" id="modalQR" tabindex="-1" role="dialog" aria-labelledby="modalQR" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">QR CODE</h4>
   							</div>
							
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="qr-code" style="margin:0 auto;text-align:center;">
							<?php $student_detail=selectOne('student',['index_number'=>$user]);?>
								<h3>Student: <?php echo $student_detail['full_name'];
								$user=$user.'-'.$student_detail['id'];
								?></h3>
                            <img  alt="No Code" id="qr">
	</div>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="id" id="id" value="">
								<input type="hidden" name="index_number" id="index_number12" value="">
								<input type="hidden" name="transaction_id" id="transaction_id1" value="">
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
				//console.log(myArray1);
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("type_id1").value =myArray1[2];
				document.getElementById("start1").value =myArray1[3];
                document.getElementById("end1").value =myArray1[4];
				document.getElementById("index_number1").value =myArray1[6];
				//document.getElementById("transaction_id").value =myArray1[5];
    		} 
			
  		};	
		
    xhttp.open("GET", "../model/get_booking.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
	 
};

function showModalQR(modalQR){
//MSK-00104
	
	var Id = $(modalQR).data("id");  
		
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("type_id1").value =myArray1[2];
				document.getElementById("start1").value =myArray1[3];
				document.getElementById("qr").src =myArray1[8];
                document.getElementById("end1").value =myArray1[4];
				document.getElementById("index_number12").value =myArray1[6];
				//document.getElementById("transaction_id").value =myArray1[5];

    		} 
			
  		};	
		
    xhttp.open("GET", "../model/get_booking.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
	 
};
  
function UpdateBooking(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var type_id= document.getElementById('type_id1').value;
	var start_date = document.getElementById('start1').value;
	var end_date = document.getElementById('end1').value;
	var index_number = document.getElementById('index_number1').value;
	var transaction_id = document.getElementById('transaction_id1').value;
	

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
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		$("#btnSubmit1").attr("disabled", false);
		var do1 = "slot_booking";	
		
		var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
  			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
					console.log(xhttp.responseText);
					var myArray2 = eval(xhttp.responseText);
					var msg = myArray2[3];
					
					if(msg==1){//MSK-000113
						
						//MSK-000114
						document.getElementById("td1_"+Id1 ).innerHTML =myArray2[1];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[2];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[3];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[4];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[5];
						document.getElementById("td2_"+Id1 ).innerHTML =myArray2[6];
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
			
  			xhttp.open("GET", "../model/update_booking.php?id=" + Id1 + "&name="+name1 + "&start_date="+start_date+ "&t="+ transaction_id + "&end_date="+ end_date+"&tpye_id="+type_id+"&index_number="+index_number+ "&do="+do1, true);												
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


	<!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade " id="cancelConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Cancel Request</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to Cancel this Request
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYesConfirm" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000125 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>

   
<script>
//delete com=nfirmation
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
	var table_name= "class_room";//give data table name
		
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
						
						xhttp1.open("GET", "show_classroom_table.php" , true);												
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

//cancel confirmation
$('body').on('click', '.confirm-cancel', function (e){
//MSK-000122		
    e.preventDefault();
    var id = $(this).data('id');
	$('#cancelConfirm').data('id1', id).modal('show');//MSK-000123
 	
});

$('#btnYesConfirm').click(function() {
//MSK-000126
    
    var id = $('#cancelConfirm').data('id1');	
	var do1 = "cancel_booking";	
	var table_name= "booking_logs";//give data table name
		
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000130
				
					$("#cancelConfirm").modal('hide');	        		
					var page = myArray[1];
				
								cTablePage(page);//MSK-000133
								cancel_alert(myArray[0]);//MSK-000134		
					}
		
					if(myArray[0]==2){//MSK-000137
			
						$("#cancelConfirm").modal('hide');
						Delete_alert(myArray[0]);//MSK-000138
				
					}
    		}
			
  		};	
    xhttp.open("GET", "../model/update_booking.php?id=" + id + "&do="+do1 + "&table_name="+table_name + "&page="+currentPage , true);												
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
function cancel_alert(msg){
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
                             
<?php include_once('footer.php');?>