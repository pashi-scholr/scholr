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
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Subscriptions & Sponsorship
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Subscriptions & Sponsorship</a></li>
        </ol>
	</section>

    <!-- Main content -->   
<!-- table for view all records -->
     <?php $sql221="SELECT * FROM subject WHERE promotion_type != '0' and index_number = '$my_index'";
     
$result221=mysqli_query($conn,$sql221);
$count=0;?>
<section class="content">
            	<div class="row ">	
   <?php   while($row=mysqli_fetch_assoc($result221)){
        $subject_id=$row['id'];
        $count++
     ?>  
		<!-- //MSK-00103 Modal-Update form -->
    		
           			<div class="col-md-4">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Ad #<?php echo $count;?></h4>
   							</div>
                            <div class="panel-body"> <!-- Start of modal body-->   
                            <div class="teacherProfile">
							<div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                            <div class="education">
                              <h5 id="educationDescription"><?php echo $row['name'];?></h5><br>
                              <p id="adtype"><?php 
                              $get_ad_details=selectOne('advertisements',['subject_id'=>$subject_id]);
                              $get_ad_type=selectOne('promotion_type',['id'=>$row['promotion_type']]);
                              echo "Ad Type: ".$get_ad_type['name'];?></p>
                              <p id="name2"><?php  if($get_ad_details['status']==1){
                                      echo "Status: Running";
                                    }elseif($get_ad_details['status']==2){
                                        echo "Status: Stopped";
                                    }
                                    elseif($get_ad_details['status']==0){
                                        echo "Status: Not Started";
                                    }?><p>
                            </div>
                          </div>
                          <hr>
                        <div id="statistics">
                            <?php
                              $get_ad_total=selectOne('payment_logs',['transaction_id'=>$get_ad_details['transaction_id']]);
                            $ad_amount=$get_ad_total['amount'];
							$ad_currency=$get_ad_total['currency'];
                            $ad_date1=$get_ad_details['start_date'];
                            $ad_date2=$get_ad_details['end_date'];
                            $p_date1= date('Y-m-d H:i:s', strtotime("$ad_date1"));
                            $p_date2= date('Y-m-d H:i:s', strtotime("$ad_date2"));
                            $get_all_payments_during_ad=selectAllBetween('payment_logs',['sub_category_type'=>$get_ad_details['subject_id'],['type_payment'=>'Course']],'created_at',$p_date1,$p_date2);
                            $get_all_courses_during_ad=[];
                            $get_all_courses_during_ad=selectAllBetween('course_logs',['course_id'=>$get_ad_details['subject_id']],'registerd_at',$ad_date1,$ad_date2);
                            $total_commission=0;
                            foreach($get_all_payments_during_ad as $adss){
                                $payment=$adss['transaction_id'];
                              $get_transaction_commission=selectOne('commission_logs',['transaction_id'=>$payment]);
							  if(!empty($get_transaction_commission)){
								$commission_amount=$get_transaction_commission['commission_amount'];
							  }else{
								$commission_amount=0;
							  }
                             
                              $total_commission += $commission_amount;

                            }
                            ?>
                      			<h3>Statistics</h3>
								  <p>Ad amount:&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $ad_currency." ".$ad_amount;?></p>
								  <p>Starting Date:&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $ad_date1;?></p>
								  <p>Number of days:&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $get_ad_details['days'];?></p>
								  <p>Total Enrollments:&nbsp;&nbsp;&nbsp;&nbsp;<?php echo count($get_all_courses_during_ad);?></p>
                                <p>Commission earned:&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $total_commission ?></p>
                    	</div>
								
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
						
                            </div><!--/.panel-footer-->  
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            			       
<?php }?>
</div><!--/.row-->                                    
</section>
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

	if(venue_address1 == ''){
		//MSK-00109-student_count
		$("#btnSubmit1").attr("disabled", true);
		$('#divVenueAddressUpdate').addClass('has-error has-feedback');
		$('#divVenueAddressUpdate').append('<span id="spanVenueAddress" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip" title="The address is required" ></span>');	
		
		$("#venue_address1").keydown(function() {
			//MSK-00110-student_count
			$("#btnSubmit1").attr("disabled", false);	
			$('#divVenueAddressUpdate').removeClass('has-error has-feedback');
			$('#spanVenueAddress').remove();
			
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
			 		
	if(name1 == '' || venue_address1 == '' || student_count1==''){
		//MSK-000098-validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		$("#btnSubmit1").attr("disabled", false);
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
			
  			xhttp.open("GET", "../model/update_venue.php?id=" + Id1 + "&name="+name1 + "&venue_address="+venue_address1 +"&status="+venue_status1+ "&student_count="+ student_count1+ "&do="+do1+"&price="+price1+"&currency="+currency+"&index_number="+index_number+"&approved_status="+approved_status, true);												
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
               
<?php include_once('footer.php');?>