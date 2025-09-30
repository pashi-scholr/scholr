<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_admin.php'); ?>
<?php include_once('sidebar.php'); ?>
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
    animation-duration: 0.5s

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
	
	.container{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	[class*="col-"] {
        width: 100%;
    }
	
	
	
	.panel-body{
		overflow-x:auto !important; 
	}
	
	

}

@media only screen and (max-width: 768px) {
    /* For mobile phones: */
  .container{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	[class*="col-"] {
        width: 100%;
    }
	
	
	
	.panel-body{
		overflow-x:auto !important; 
	}
	
}

@media only screen and (max-width: 1200px) {
    /* For mobile phones: */
 
	
	.container{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	[class*="col-"] {
        width: 100%;
    }
	
	
	
	.panel-body{
		overflow-x:auto !important; 
	}
	
	
}




/* #modalINV1 css  */

@media print{

	body{
		
		visibility: hidden;
	
	}

	#modalINV1{
		
	   visibility: visible;
	
	}

	#divPhoto{
		display:none;	
	}

}

#modalINV1 .div-logo {
	float: left;
	height: 130px;
}

/*#modalINV1 .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}*/

#modalINV1 .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalINV1 h1,#modalINV1 h2,#modalINV1 h3{
	margin-top:0;
	color:#0c807f;

}

#modalINV1 .class-address {
	float: left;
			
}

#modalINV1 .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#1ed7bd;
}

#modalINV1 th{			
	background-color:#e93981;
	color:white;
}
#modalINV1 .std-name{
	color:#1ed7bd;
	font-size:16px;
}
#modalINV1 #h1{
display:none;	
}

#modalINV1 .pdetail1 {
	padding:0;
	float:right;
	margin-right:35px; 
	
}

#modalINV1 .pdetail2 {
	float: right;
	
}

@media print{

#modalINV1 .logo{
		background-color:#8860a7 !important;	
	}

#modalINV1 h1,#modalINV1 h2,#modalINV1 h3,#modalINV1 .std-name{
		color:#8860a7 !important;	
	}
	
	
#modalINV1 .table-bordered th{
			
		color:white!important;
		background-color:#8860a7 !important;		
				
	}
#modalINV1 .class-email {
		color:white!important;
		background-color:#8860a7 !important;
		
} 
	
#modalINV1 .panel{
		border:hidden!important;
}
#modalINV1 #btn1,#modalINV1 .panel-footer ,#modalINV1 .msk-heading {
		display:none;
			
}
	
#modalINV1 #h1{
		display:inline;	
}

#modalINV1 .close{
		display:none;	
}
	
@-moz-document url-prefix() {
		
	.panel{
		
		margin:0;
		padding:0;
	}
	#modalINV1{
		
		margin:0!important;
		padding:0!important;
		position:absolute;
		left:-150px;
	}
	@page{
		margin:0;
		padding:0;	
	}

}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Payment
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">All Payables</a></li>
    	</ol>
	</section>
    
	<!-- table for view all records -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
<?php
include_once('../controller/config.php');
$index=$_SESSION["index_number"];

/*$sql="select * from student where index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name*/
?>                    
                  		<h3 class="box-title">Payments Payable</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!-- MSK-00093-->
                		<table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th class="col-md-1">ID</th>
								<th class="col-md-1">Request Reference</th>
                                <th class="col-md-1">Requested By</th>
								<th class="col-md-1">Account Number</th>
								<th class="col-md-1">Account Email</th>
								<th class="col-md-1">Amount($)</th>
                                <th class="col-md-1">Date</th>
                                <th class="col-md-2">Action</th>
                            </thead>
                        	<tbody>
<?php
include_once('../controller/config.php');
$sql="select * from main_notifications inner join payment_notifications on main_notifications.notification_id=payment_notifications.id join billing_details on billing_details.index_number=payment_notifications.index_number  where main_notifications.notification_type='Payout-Request' and payment_notifications._status=0";
$result=mysqli_query($conn,$sql);
$count = 0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
		$index=$row['index_number'];
		$request_type=$row['request_type'];
		$get_rester=selectOne($request_type,['index_number'=>$index]);
		$requested_by=$get_rester['full_name'];
?>   
                                <tr>
                                    <td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td_year_<?php echo $count; ?>"><?php echo $row['request_reference']; ?></td>
               <!--MSK-000115-td2--><td id="td_month_<?php echo $count; ?>"><?php echo $requested_by; ?></td>
			   <!--MSK-000115-td2--><td id="td_account_<?php echo $count; ?>"><?php echo $row['card_number']; ?></td>
			   <!--MSK-000115-td2--><td id="td_account_<?php echo $count; ?>"><?php echo $row['email']; ?></td>
               <!--MSK-000115-td3--><td id="td_status_<?php echo $count; ?>"><?php echo $row['request_amount']; ?></td>
									   <td id="td_date_<?php echo $count; ?>"><?php echo $row['date']; ?></td>
                                    <td> 
<!--MSK-00102-->                                                
<a href="#" onClick="insertInvoice(this)" data-id="<?php echo $index; ?>,<?php echo $row['notification_type']; ?>,<?php echo $row['request_amount']; ?>,<?php echo $row['request_type']; ?>,<?php echo $row['currency']; ?>,<?php echo $row['date']; ?>,<?php echo $row['request_reference'];?>" class="btn btn-success btn-xs">Confirm Payout</a>
                               		</td>
                            	</tr>
<?php } } ?>
                        	</tbody>
                    	</table>
                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
 
        </div>



		<div class="modal msk-fade" id="modalInsertform" tabindex="-1" role="dialog" aria-labelledby="modalInsertform" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Invoice-Transaction</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form2">
                                <div class="panel-body"> <!-- Start of modal body--> 
                                     <div class="form-group" id="divMarkRange2">
									 <label for="transactionid"></label>
                                      <input type="text" value="" name="transaction_id" class="form-control rounded-input" placeholder="Enter Invoice-Transaction" required>
                                    </div>        
                                </div><!--/.modal body-->
                                <div class="panel-footer bg-blue-active">
                                    <input type="hidden" name="current_page" value="" id="current_page"  />
									<input type="hidden" name="request_type" value="" id="request_type"  />
									<input type="hidden" name="request_reference" value="" id="request_reference"  />
									<input type="hidden" name="index_number" value="" id="index_number"  />
									<input type="hidden" name="requested_amount" value="" id="requested_amount"  />
									<input type="hidden" name="requested_by" value="" id="requested_by"  />
									<input type="hidden" name="requested_date" value="" id="requested_date"  />
									<input type="hidden" name="currency" value="" id="currency"  />
                                    <input type="hidden" name="do" value="update_confirmed_payout"  />
                                    <button type="submit" class="btn btn-info btnS" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->
     </section>   
      
<script>
function insertInvoice(viewINV){
	$('#modalInsertform').modal('show');
	var myArray = $(viewINV).data("id").split(',');
	console.log(myArray);
	document.getElementById('index_number').value=myArray['0'];
	document.getElementById('request_type').value=myArray['1'];
	document.getElementById('requested_amount').value=myArray['2'];
	document.getElementById('requested_by').value=myArray['3'];
	document.getElementById('currency').value=myArray['4'];
	document.getElementById('requested_date').value=myArray['5'];
	document.getElementById('request_reference').value=myArray['6'];
	
};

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
function scrollDown(){
	
	window.scrollTo(0,document.body.scrollHeight);
}

</script>

<!--redirect your own url when clicking browser back button -->

<?php
// MSK-000143-24-PHP-JS-UPDATE
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_payment_insert")){
  
$msg=$_GET['msg'];
	if($msg==1){
		
		echo"
				<script>
				
				var myModal = $('#insert_Success');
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
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	if($msg==3){
	
		echo"
				<script>
				
				var myModal = $('#duplicate_reference');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
}
?>
</div><!-- /.content-wrapper -->  
              
<?php include_once('footer.php');?>