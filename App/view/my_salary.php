<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_teacher.php'); ?>
<?php include_once('sidebar2.php'); ?>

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
$selected_currency = $_SESSION['currency_type'] ?? 'ZAR';

// Fetch exchange rates
$exchange_rates = [];
$sql_currencies = "SELECT currency_code, currency_rate FROM currency";
$result_currencies = mysqli_query($conn, $sql_currencies);

while ($row = mysqli_fetch_assoc($result_currencies)) {
    $exchange_rates[$row['currency_code']] = $row['currency_rate'];
}

// Fetch total earnings grouped by currency, now including VAT and Affiliate Commission
$total_sql = "SELECT 
                    SUM(commission_logs.commission_amount) AS total_commission, 
                    SUM(commission_logs.commission_vat) AS total_vat, 
                    SUM(commission_logs.affiliate_commission) AS total_affiliate, 
                    payment_logs.currency AS paid_currency, 
                    ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
                    ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
              FROM commission_logs 
              JOIN payment_logs ON commission_logs.transaction_id = payment_logs.transaction_id 
              JOIN subject ON payment_logs.sub_category_type = subject.id 
              WHERE subject.index_number = '$index' 
                AND commission_logs.stakeholder = '1' 
                AND commission_logs.payment_status = '0' 
              GROUP BY payment_logs.currency";

$result_total = mysqli_query($conn, $total_sql);
$total_earnings_converted = 0;

while ($row = mysqli_fetch_assoc($result_total)) {
    $commission_amount = $row['total_commission'];
    $vat_amount = $row['total_vat'];
    $affiliate_amount = $row['total_affiliate'];
    $paid_currency = $row['paid_currency'];
    $original_currency = $row['original_currency'];
    $historical_rate = $row['historical_rate'] ?? 1;

    // Total amount including VAT & Affiliate Commission
    $total_before_conversion = $commission_amount  + $affiliate_amount;

    // Convert to original currency if needed
    if ($paid_currency !== $original_currency && $historical_rate > 0) {
        $total_in_original = $total_before_conversion * $historical_rate;
    } else {
        $total_in_original = $total_before_conversion;
    }

    // Convert to selected session currency
    if ($original_currency !== $selected_currency && isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
        $total_converted = ($total_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
    } else {
        $total_converted = $total_in_original;
    }

    // Add to total earnings
    $total_earnings_converted += $total_converted;
}

// Fetch user details
$get_user = selectOne('user', ['index_number' => $index]);
$user_type = $get_user['type'];
$actual_user_id = selectOne($user_type, ['index_number' => $index]);
$profile_id = $actual_user_id['id'];

// Check if there's a pending payout request
$check_payout_requests = selectOne('payment_notifications', [
    'currency' => $selected_currency,
    'index_number' => $index,
    '_status' => 0
]);

?>

<h3 class="box-title">My Earnings History - Current Amount: 
    <strong><?php echo number_format($total_earnings_converted, 2) . " " . $selected_currency; ?></strong>&nbsp;

    <?php
    if (!empty($check_payout_requests)) {
        if ($check_payout_requests['_status'] == 1) {
          //  echo '<a href="#" class="confirm-request btn btn-info btn-xs" data-id="' . $index . ',' . $selected_currency . '" id="request-payment">Request "' . $selected_currency . '" Payout</a>';
        } else {
            echo '<a href="#" class="btn btn-warning btn-xs">Request Pending, Please wait!..</a>';
        }
    } else {
       // echo '<a href="#" class="confirm-request btn btn-info btn-xs" data-id="' . $index . ',' . $selected_currency . '" id="request-payment">Request "' . $selected_currency . '" Payout</a>';
    }
    ?>
</h3>
<p style="padding: 5px 5px 0px 10px;color:red" id="payment-instuction"><strong>NOTE:</strong> Payment cycles occur twice a month: on the 15th and the last day of each month.
Earnings accrued between the 1st and 15th will be paid on the 15th. Earnings accrued between the 16th and the end of the month will be paid on the last day.
Payments are processed via Scholr's integrated payment gateway. Users must provide accurate payment details and ensure they meet any eligibility requirements for receiving payments under their local regulations.Tcs and Cs Apply.</p>

<!-- Educator Earnings Tour Modal -->
<div class="modal fade" id="educatorEarningsTourModal" tabindex="-1" role="dialog" aria-labelledby="educatorEarningsTourLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="educatorEarningsTourLabel">💰 Educator Earnings Tour</h4>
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
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" id="view-payments">
                    	<!-- MSK-00093-->
						<table id="example1" class="table table-bordered table-striped">
    <thead>
        <th class="col-md-1">ID</th>
        <th class="col-md-1">Student</th>
        <th class="col-md-1">Course</th>
        <th class="col-md-1">Commission Percentage</th>
		<th class="col-md-1">Coupon%</th>
        <th class="col-md-1">Affiliation Commission (Converted)</th>
        <th class="col-md-1">Total Commission (Converted)</th>
        <th class="col-md-1">Currency</th>
        <th class="col-md-1">Invoice Number</th>
        <th class="col-md-1">Status</th>
        <th class="col-md-1">Date</th>
        <th class="col-md-2">Action</th>
    </thead>
    <tbody>
        <?php
        include_once('../controller/config.php');
        $index = $_SESSION["index_number"];
        $selected_currency = $_SESSION['currency_type'] ?? 'ZAR';

        // Fetch exchange rates
        $exchange_rates = [];
        $sql_currencies = "SELECT currency_code, currency_rate FROM currency";
        $result_currencies = mysqli_query($conn, $sql_currencies);

        while ($row = mysqli_fetch_assoc($result_currencies)) {
            $exchange_rates[$row['currency_code']] = $row['currency_rate'];
        }

        // Fetch commission details with payment logs
$sql = "SELECT  
            subject.name AS title, 
            student.full_name AS student, 
            commission_logs.commission_rate AS rate, 
            commission_logs.commission_amount AS amount, 
            commission_logs.affiliate_commission AS affil_commission, 
            commission_logs.commission_vat AS vat, 
            commission_logs.transaction_id AS invoice, 
            payment_logs.transaction_status AS status, 
            payment_logs.created_at AS date, 
            payment_logs.currency AS paid_currency, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate,
            commission_logs.payment_status AS payment_status,
            coupons.coupon_code AS coupon_code,
            coupon_usage.coupon_percentage AS coupon_discount
        FROM commission_logs 
        JOIN payment_logs ON commission_logs.transaction_id = payment_logs.transaction_id 
        JOIN subject ON payment_logs.sub_category_type = subject.id 
        JOIN student ON payment_logs.index_number = student.index_number 
        LEFT JOIN coupon_usage ON coupon_usage.transaction_id = commission_logs.transaction_id
		JOIN coupons ON coupons.id = coupon_usage.coupon_id
        WHERE subject.index_number = '$index' 
          AND commission_logs.stakeholder = '1'";


        $result = mysqli_query($conn, $sql);
        $count = 0;

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $count++;
                $commission_amount = $row['amount'] +$row['affil_commission'];
                $affil_commission = $row['affil_commission'];
                $paid_currency = $row['paid_currency'];
                $original_currency = $row['original_currency'];
                $historical_rate = $row['historical_rate'] ?? 1;

                // Convert Commission Amount to original currency
                if ($paid_currency !== $original_currency && $historical_rate > 0) {
                    $commission_in_original = $commission_amount * $historical_rate;
                    $affil_commission_in_original = $affil_commission * $historical_rate;
                } else {
                    $commission_in_original = $commission_amount;
                    $affil_commission_in_original = $affil_commission;
                }

                // Convert to selected currency
                if ($original_currency !== $selected_currency && isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
                    $commission_converted = ($commission_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
                    $affil_commission_converted = ($affil_commission_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
                } else {
                    $commission_converted = $commission_in_original;
                    $affil_commission_converted = $affil_commission_in_original;
                }

                ?>
                <tr>
                    <td><?php echo $count; ?></td>
                    <td><?php echo htmlspecialchars($row['student']); ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['rate']) . "%"; ?></td>
					<td>
    <?php 
    if (!empty($row['coupon_code'])) {
        echo "<span class='label label-success'>" . htmlspecialchars($row['coupon_code']) . "</span> (" 
             . number_format($row['coupon_discount'], 2) . ")";
    } else {
        echo "<span class='text-muted'>No Coupon</span>";
    }
    ?>
</td>
                    <td><?php echo ($affil_commission_converted == 0) ? "-" : number_format($affil_commission_converted, 2) . " " . $selected_currency; ?></td>
                    <td><?php echo number_format($commission_converted, 2) . " " . $selected_currency; ?></td>
                    <td><?php echo htmlspecialchars($row['original_currency']); ?></td>
                    <td><?php echo htmlspecialchars($row['invoice']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td>
                        <?php if (!empty($row['payment_status'] == 1)) : ?>
                            <!--<a href="#" onClick="showModal2(this)" class="btn btn-info btn-xs" data-id="<?php echo $index; ?>,<?php echo $row['date']; ?>,<?php echo $count; ?>,<?php echo $get_user['type']; ?>">View Details</a>-->
                           <!-- <a href="#" onClick="showModal3(this)" class="btn btn-success btn-xs" data-id="<?php echo $index; ?>,<?php echo $row['date']; ?>,<?php echo $count; ?>,<?php echo $get_user['type']; ?>">View Invoice</a> -->
						     <p class="text-success">PAID</p>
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



						<!--THIS WAS THE TABLE_ WITHOUT CURRENCY CONVERSION-->
                	<!---	<table id="example1" class="table table-bordered table-striped">
                            <thead>
							<th class="col-md-1">ID</th>
                                <th class="col-md-1">Student</th>
								<th class="col-md-1">Course</th>
								<th class="col-md-1">Commission Percentage</th>
								<th class="col-md-1">Affiliation Commission(%)</th>
								<th class="col-md-1">Total Commission($) incl Tax</th>
								<th class="col-md-1">Currency</th>
								<th class="col-md-1">Invoice Number</th>
                                <th class="col-md-1">Status</th>
                                <th class="col-md-1">Date</th>
                                <th class="col-md-2">Action</th>
                            </thead>
                        	<tbody>-->
<?php 
include_once('../controller/config.php');
$index=$_SESSION["index_number"];
/*
$sql="select  subject.name as title,student.full_name as student,commission_logs.commission_rate as rate,commission_logs.commission_amount as amount,commission_logs.affiliate_commission as affil_commission,commission_logs.transaction_id as invoice,payment_logs.transaction_status as status,payment_logs.created_at as date,payment_logs.currency as c_type,commission_logs.payment_status as payment_status,commission_logs.commission_vat as vat
from commission_logs 
join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id 
join subject on payment_logs.sub_category_type=subject.id 
join student on payment_logs.index_number=student.index_number 
where subject.index_number='$index' and commission_logs.stakeholder='1' ";
$result=mysqli_query($conn,$sql);
$count = 0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
?>   
                                <tr>
								<td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td_year_<?php echo $count; ?>"><?php echo $row['student']; ?></td>
               <!--MSK-000115-td2--><td id="td_month_<?php echo $count; ?>"><?php echo $row['title']; ?></td>
			   <!--MSK-000115-td3--><td id="td_rate_<?php echo $count; ?>"><?php echo $row['rate']."%"; ?></td>
			                        <td id="td_invoice_<?php echo $count; ?>"><?php 
									   if($row['affil_commission']==0){
                                         echo "-";
									   }else{
										echo $row['affil_commission'];
									   }
									 ?></td>
               <!--MSK-000115-td3--><td id="td_amount_<?php echo $count; ?>"><?php echo $row['amount']+$row['vat']+$row['affil_commission']; ?></td>
               						<td id="td_invoice_<?php echo $count; ?>"><?php echo $row['invoice']; ?></td>
									   <td id="td_invoice_<?php echo $count; ?>"><?php echo $row['c_type']; ?></td>
									   <td id="td_status_<?php echo $count; ?>"><?php echo $row['status']; ?></td>
									   <td id="td_date_<?php echo $count; ?>"><?php echo $row['date']; ?></td>
                                    <td> 
<!--MSK-00102-->     
<?php if(!empty($row['payment_status']==1)):?>                                          
<a href="#" onClick="showModal2(this)" class="btn btn-info btn-xs" data-id="<?php echo $index; ?>,<?php echo $row['date']; ?>,<?php echo $count; ?>,<?php echo $get_user['type'];?>">View Details</a>
<a href="#" onClick="showModal3(this)" class="btn btn-success btn-xs" data-id="<?php echo $index; ?>,<?php echo $row['date']; ?>,<?php echo $count; ?>,<?php echo $get_user['type'];?>" >View Invoice</a>	
<?php endif;?>
                               		</td>
                            	</tr>
<?php } } */?><!--
                        	</tbody>
                    	</table>-->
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
	var month = myArray[2];
	var count = myArray[3];
	var invoice_number = myArray[5];
	var year =$('#td_year_'+count).text();
	var month =$('#td_month_'+count).text();
	var desc =$('#td_status_'+count).text();
	var paid =$('#td_paid_'+count).text();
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
		
    	xhttp.open("GET", "teacher_salary_invoice1.php?index=" + index  + "&desc="+desc +"&invoice_number="+invoice_number +"&type=Teacher" + "&paid="+paid + "&year="+year  + "&month="+month  + "&date="+date   , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};


$('body').on('click', '.confirm-request', function (e){	
//MSK-000129
    e.preventDefault();
   var myArray11= $(this).data('id').split(','); 
	var index = myArray11[0];
	var currency =myArray11[1];
	$('#RequestPaymentConfirmation').data('currency', currency);
	$('#RequestPaymentConfirmation').data('id', index).modal('show');//MSK-000130
 	
});

$('#btnYes1').click(function() {
//MSK-000133 
     
	var Id=$('#RequestPaymentConfirmation').data('id');
	var currency=$('#RequestPaymentConfirmation').data('currency');

	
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
    	xhttp.open("GET", "../model/add_payment_notifications.php?index=" + Id + "&type=Teacher"+"&request_payment=true"+"&page="+currentPage+"&currency="+currency, true);												
  		xhttp.send();//MSK-000134-Ajax End
	
});

function scrollDown(){
	
	window.scrollTo(0,document.body.scrollHeight);
}

</script>

</div><!-- /.content-wrapper -->  
          
<?php include_once('footer.php');?>