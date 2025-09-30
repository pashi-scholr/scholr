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
    }
	elseif($get_user['type']=="Affiliator"){
        include_once('header_affiliator.php'); 
        include_once('sidebar4.php'); 
    }elseif($get_user['type']=="Institution"){
        include_once('header_institution.php'); 
        include_once('sidebar5.php'); 
    }elseif($get_user['type']=="Parents"){
        include_once('header_parents.php'); 
        include_once('sidebar3.php'); 
    }?>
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
.modal-content3 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: -31%; 
}
#modalINV1 .pdetail1 {
	padding:0;
	float:right;
	margin-right:35px; 
	
}

#modalINV1 .pdetail2 {
	float: right;
	
}

@media only screen and (max-width: 500px) {
	
	.modal-content3{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	#salaryDetails, #salary_details, #salary_details2{
		width:100%;
	}
	
	 #tableSdetails, #tableSdetails1, #tableSdetails2 , #tableSdetails3{
		
		width:100%;
		
	}
	
	.panel-body, .table1-responsive, .table2-responsive {
		overflow-x:auto !important; 
	}
	
	

}

@media only screen and (max-width: 768px) {
    /* For mobile phones: */
    [class*="col-"] {
        width: 100%;
    }
	
	.panel-body, .table1-responsive, .table2-responsive  {
		overflow-x:auto !important; 
	}
	
	
	.modal-content3{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	#salaryDetails, #salary_details, #salary_details2{
		width:100%;
	}
	
	 #tableSdetails, #tableSdetails1, tableSdetails2{
		
		width:100%;
		
	}
	
	
	
}

@media only screen and (max-width: 1200px) {
    /* For mobile phones: */
 
	
	.modal-content3{
		
	 	width:100%;
	  	position: static;
		
		
	}
	
	[class*="col-"] {
        width: 100%;
    }
	
	#salaryDetails, #salary_details, #salary_details2{
		width:100%;
	}
	
	 #tableSdetails, #tableSdetails1, tableSdetails2{
		
		width:100%;
		
	}
	
	.panel-body, .table1-responsive, .table2-responsive  {
		overflow-x:auto !important; 
	}
	
	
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
	color:#8860a7;

}

#modalINV1 .class-address {
	float: left;
			
}

#modalINV1 .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#8860a7;
}

#modalINV1 th{			
	background-color:#8860a7;
	color:white;
}
#modalINV1 .std-name{
	color:#8860a7;
	font-size:16px;
}
#modalINV1 #h1{
display:none;	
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
<!-- Educator Earnings Tour Modal -->
<div class="modal fade" id="educatorEarningsTourModal" tabindex="-1" role="dialog" aria-labelledby="educatorEarningsTourLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="educatorEarningsTourLabel">💰 Affiliator Earnings Tour</h4>
      </div>
      <div class="modal-body">
        Learn how to view your earnings, request payouts, and manage your income on the platform.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startEducatorEarningsTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Earnings
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">My Earnings</a></li>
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

$index = $_SESSION["index_number"];
$selected_currency = $_SESSION['currency_type'] ?? 'ZAR'; // Session currency (ZAR as default)

// Fetch exchange rates
$exchange_rates = [];
$sql_currencies = "SELECT currency_code, currency_rate FROM currency"; // Assuming currency table exists with rates
$result_currencies = mysqli_query($conn, $sql_currencies);

while ($row = mysqli_fetch_assoc($result_currencies)) {
    $exchange_rates[$row['currency_code']] = $row['currency_rate'];
}

// Query to fetch total commission per currency
$total_sql = "SELECT SUM(commission_amount) AS total, currency
              FROM affiliations
              WHERE affiliator_user = '$index' AND withdraw_status = 'open'
              GROUP BY currency";

$result_total = mysqli_query($conn, $total_sql);
$data = [];
$total_earnings_converted = 0;

while ($row_total = mysqli_fetch_assoc($result_total)) {
    $commission_amount = $row_total['total'];
    $currency = $row_total['currency'];

    // Convert to selected session currency
    if ($currency !== $selected_currency && isset($exchange_rates[$currency], $exchange_rates[$selected_currency])) {
        $total_converted = ($commission_amount / $exchange_rates[$currency]) * $exchange_rates[$selected_currency];
    } else {
        $total_converted = $commission_amount;
    }

    // Add the converted value to the total earnings
    $total_earnings_converted += $total_converted;

    // Add the data for display (converted total earnings per currency)
    $data[] = $total_converted . " - " . $selected_currency;
}
?>

<h3 class="box-title">My Earnings History - Current Amount: 
    <strong><?php echo number_format($total_earnings_converted, 2) . " " . $selected_currency; ?></strong>
</h3>

<?php
$one = 0;
foreach ($data as $d):
?>
    <strong><?php echo number_format($d, 2); ?></strong>&nbsp;
    <?php 
        $currency = substr($d, -3, 3);
        // Check if there are any pending payment requests
        $get_user = selectOne('user', ['index_number' => $index]);
        $user_type = $get_user['type'];
        $actual_user_id = selectOne($user_type, ['index_number' => $index]);
        $profile_id = $actual_user_id['id'];

        $check_payout_requests = selectOne('payment_notifications', ['currency' => $currency, 'index_number' => $index, '_status' => 0]);
        if (!empty($check_payout_requests)) {
            // If the payment request was not paid, show pending
            if ($check_payout_requests['_status'] == 1) {
                echo '<a href="#"  class=" confirm-request btn btn-info btn-xs" data-id="' . $index . ',' . $currency . ',' . $user_type . '">Request "' . $currency . '" Payout</a>';
            } else {
                echo '<a href="#"  class="btn btn-warning btn-xs">Request Pending, Please wait!..</a>';
            }
        } else {
            echo '<a href="#"  class=" confirm-request btn btn-info btn-xs" data-id="' . $index . ',' . $currency . ',' . $user_type . '">Request "' . $currency . '" Payout</a>';
        }
    ?>
<?php 
    $one++;
endforeach;
?>

						  </h3>
						  <p style="padding: 5px 5px 0px 10px;color:red" id="payment-instuction"><strong>NOTE:</strong> Payment cycles occur twice a month: on the 15th and the last day of each month.
Earnings accrued between the 1st and 15th will be paid on the 15th. Earnings accrued between the 16th and the end of the month will be paid on the last day.
Payments are processed via Scholr's integrated payment gateway. Users must provide accurate payment details and ensure they meet any eligibility requirements for receiving payments under their local regulations.Tcs and Cs Apply.</p>

                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" id="view-payments">
                    	<!-- MSK-00093-->
						<table id="example1" class="table table-bordered table-striped">
    <thead>
        <th class="col-md-1">ID</th>
        <th class="col-md-1">Affiliation Commission(%)</th>
        <th class="col-md-1">T Earned Commission($)</th>
        <th class="col-md-1">Transaction Number</th>
        <th class="col-md-1">Date</th>
        <th class="col-md-2">Action</th>
    </thead>
    <tbody>
        <?php
        include_once('../controller/config.php');
        $index = $_SESSION["index_number"];
        $selected_currency = $_SESSION['currency_type'] ?? 'ZAR'; // Default to 'ZAR'

        // Fetch exchange rates
        $exchange_rates = [];
        $sql_currencies = "SELECT currency_code, currency_rate FROM currency"; // Assuming you have a table `currency` with rates
        $result_currencies = mysqli_query($conn, $sql_currencies);
        
        while ($row = mysqli_fetch_assoc($result_currencies)) {
            $exchange_rates[$row['currency_code']] = $row['currency_rate'];
        }

        // Query to get affiliations data
        $sql = "SELECT * FROM affiliations WHERE affiliator_user='$index'";
        $result = mysqli_query($conn, $sql);
        $count = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $count++;
                
                // Get commission amount and currency
                $commission_amount = $row['commission_amount'];
                $currency = $row['currency'];

                // Convert commission amount to selected currency
                if ($currency !== $selected_currency && isset($exchange_rates[$currency], $exchange_rates[$selected_currency])) {
                    $commission_amount_converted = ($commission_amount / $exchange_rates[$currency]) * $exchange_rates[$selected_currency];
                } else {
                    $commission_amount_converted = $commission_amount;
                }
        ?>   
            <tr>
                <td><?php echo $count; ?></td>
                <td id="td_affil_<?php echo $count; ?>"><?php echo $row['percentage_commission']; ?></td>
                <td id="td_paid_<?php echo $count; ?>"><?php echo number_format($commission_amount_converted, 2); ?> <?php echo $selected_currency; ?></td>
                <td id="td_invoice_<?php echo $count; ?>"><?php echo $row['transaction_id']; ?></td>
                <td id="td_date_<?php echo $count; ?>"><?php echo $row['created_at']; ?></td>
                <td> 
                    <?php if ($row['withdraw_status'] == 'closed'): ?> 
                        <?php if ($get_user['type'] == "Institution"): ?>  
							<p class="text-success">PAID</p>                                       	
                           <!-- <a href="#" onClick="showModal2(this)" class="btn btn-info btn-xs" data-id="<?php //echo $index; ?>,<?php //echo $row['created_at']; ?>,<?php// echo $count; ?>,<?php //echo $get_user['type']; ?>">View Details</a>-->
                        <?php endif; ?>
						<p class="text-success">PAID</p>   
                        <!--<a href="#" onClick="showModal3(this)" class="btn btn-success btn-xs" data-id="<?php //echo $index; ?>,<?php //echo $row['created_at']; ?>,<?php //echo $count; ?>,<?php //echo $get_user['type']; ?>">View Invoice</a>-->
						<?php else:?>
							<p class="text-warning">PENDING</p>   
                    <?php endif; ?>
                </td>
            </tr>
        <?php 
            }
        }
        ?>
    </tbody>
</table>

                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
 
        </div>
     </section>   
      
    
   	<div id="salaryDetails">
    
    </div>
    
    <section class="content">
        <div id="viewInvoice">
        
        </div>
    </section>
	<section class="content">
	<!-- //MSK-xxxxx Modal-RequestPaymentConfirmation Popup -->
		<div class="modal msk-fade " id="RequestPaymentConfirmation" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Payment Request</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:blue;">Click YES</strong> &nbsp;to confirm this Payment Request.
					<p><strong>Note!</strong><br>-Only the highlighted total earnings will be credited to you account.<br> -Make sure that you have the correct bank account details in your profile.<br>-Wrong bank account details will result in payments failure or fund crediting to a wrong account which you will be liable.</p>
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes1" class="deletebtn btn btn-primary col-sm-2 pull-right">Yes</a><!-- MSK-000132 -->
        			<button type="button" class="btn btn-danger col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>

	<!--warning! - request success-->
   <div class="modal fade" id="RequestSuccess" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-purple-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information...!</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:green; font-size:14px">Success!</strong>&nbsp;Payment Request Successfully.
        		</div>
			</div>
		</div>
	</div><!--/.Modal--> 
	</section>

<script>

function showModal2(sDetails){
//MSK-00104
	
	var myArray = $(sDetails).data("id").split(',');
	
	var index = myArray[0];
	var year  = myArray[1];
	var month = myArray[2]; 
	
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('salaryDetails').innerHTML = this.responseText;//MSK-000137
				$('#modalviewSalary2').modal('show');			
    		}
			
  		};	
		
    	xhttp.open("GET", "teacher_salary_details3.php?index=" + index + "&year="+year  + "&month="+month , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};

function showModal3(viewINV){
//MSK-00104
	
	var myArray = $(viewINV).data("id").split(','); 
	var index = myArray[0];
	var year  = myArray[1];
	var month = myArray[1];
	var count = myArray[2];
	var type = myArray[3];
	var invoice_number = myArray[5];
	
	var invoice_number =$('#td_invoice_'+count).text();
	var paid =$('#td_paid_'+count).text();
	var desc ="COMPLETE";
	var date =$('#td_date_'+count).text();
	
		
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('viewInvoice').innerHTML = this.responseText;//MSK-000137
				$('#modalINV1').modal('show');	
				
				
				if(desc == 'Advance'){
					
					$('#trBalance1').hide();
					document.getElementById('spanTotal').innerHTML = 'NaN';
					document.getElementById('spanBalance').innerHTML = 'NaN';
				}
				if(desc == 'Total Salary'){
					$('#trBalance1').hide();
					
				}
				if(desc == 'Balance'){
					$('#trBalance1').show();
					document.getElementById('countBalance1').innerHTML=2;
				}	
					
    		}
			
  		};	
		
    	xhttp.open("GET", "teacher_salary_invoice1.php?index=" + index  + "&desc="+desc +"&invoice_number=" +invoice_number + "&paid="+paid + "&year="+year +"&type="+ type + "&month="+month  + "&date="+date   , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};


$('body').on('click', '.confirm-request', function (e){	
//MSK-000129
    e.preventDefault();
   var myArray11= $(this).data('id').split(','); 
	var index = myArray11[0];
	var currency =myArray11[1];
	var type =myArray11[2];
	
	$('#RequestPaymentConfirmation').data('currency', currency);
	$('#RequestPaymentConfirmation').data('type', type);
	$('#RequestPaymentConfirmation').data('id', index).modal('show');//MSK-000130
 	
});

$('#btnYes1').click(function() {
//MSK-000133 
     
	var Id=$('#RequestPaymentConfirmation').data('id');
	var currency=$('#RequestPaymentConfirmation').data('currency');
	var type=$('#RequestPaymentConfirmation').data('type');

	
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);

	var xhttp = new XMLHttpRequest();//MSK-000134-Ajax Start  

  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000135
				console.log(xhttp.responseText)
				var myArray = eval( xhttp.responseText );
			
				if(myArray[0]==1){//MSK-000136
					
					var page = myArray[1];
					$("#RequestPaymentConfirmation").modal('hide');
					$('#RequestSuccess').modal('show');
				}
				if(myArray[0]==2){//MSK-000140
			
				}

    		}
			
  		};	
    	xhttp.open("GET", "../model/add_payment_notifications.php?index=" + Id + "&type="+type+"&request_payment=true"+"&page="+currentPage+"&currency="+currency, true);												
  		xhttp.send();//MSK-000134-Ajax End
	
});

function scrollDown(){
	
	window.scrollTo(0,document.body.scrollHeight);
}

</script>

</div><!-- /.content-wrapper -->  
          
<?php include_once('footer.php');?>