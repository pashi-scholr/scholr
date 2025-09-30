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
<?php include_once('alert.php'); ?>
<?php include_once('graphs.php'); ?>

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
    animation-duration: 0.5s;
	

}

.modal-content1 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: 25%; 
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


.cal-table{
	
width:100%;
padding:0;
margin:0;	
}

#calendar_dates{
	padding:10px;
	margin-left:10px;
	width:95%;	
	
}

.tHead{
	
	height:40px;
	background-color:#8e1c82;
	color:#FFF;
	text-align:center;
	border:1px solid #FFF;
	width:70px;
}

.cal-tr{
	height:50px;
	
}

.td_no_number{
	border:1px solid white;
	width:70px;
	background-color:#979045 ;
	padding:0;
}



.cal-number-td{
	border:1px solid white;
	width:70px;
	background-color:#677be2;
	color:white;
	
		
}


.h5{
	color:#FFF;
	display: inline-block;
	background:#636;
	width:15px;
	height:15px;	
	font-size:11px;
	font-weight:bold;
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
	text-align:center;
	float:right;
	padding-top:1px;
	margin-bottom:50%;
	
}
.div-event-c{
	margin-top:65%;
	height:17px;
	
}

#cal_month{
	width:20%;
	border-radius:5%;
	
	padding:0;
}
#cal_year{
	width:15%;
	border-radius:5%;
	margin-left:5px;
	padding:0;
}

#btnShow{
	
	margin-left:5px;
	
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" >
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Dashboard
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Dashboard</a></li>
    	</ol>

	</section>
     
<?php
include_once('../controller/config.php');

$my_index= $_SESSION["index_number"];

$sql="SELECT * FROM teacher WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$id=$row['id'];

?>    
    
    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
	  <div class="row" id="step-dashboard">
        <div class="col-md-3 col-sm-6 col-xs-12">
          <a href="my_student.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#90adc6;"><i class="fa fa-graduation-cap"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">My Students</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(course_logs.id) FROM  course_logs 
join subject on course_logs.course_id=subject.id  
WHERE subject.index_number='$my_index' and course_logs.progress_status='0'";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(course_logs.id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <a href="subject.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="fa fa-book"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">My Courses</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM subject WHERE index_number='$my_index'";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div></a>
          <!-- /.info-box -->
        </div>

        <!-- /.col -->

        <div class="col-md-3 col-sm-6 col-xs-12">
          <a href="venue.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:grey;"><i class="fa fa-home"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">My Venue</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM venue where index_number='$my_index'";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div></a>
          <!-- /.info-box -->
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
        <a href="subscriptions1.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:##1ed7bd;"><i class="ion-ios-bell"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Subscription Ads</span>
<?php
include_once('../controller/config.php');
$sql221="SELECT count(id) FROM subject WHERE promotion_type != '0' and index_number='$my_index'";
$total_count1=0;

$result221=mysqli_query($conn,$sql221);
$row221=mysqli_fetch_assoc($result221);
$total_count221=$row221['count(id)'];

?>             
        
              <span class="info-box-number"><small></small><?php echo $total_count221; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.infobox -->
           </a>
        </div>
        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>
		<div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#e93981;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Monthly Course Income</span>
<?php
include_once('../controller/config.php');
$current_year=date("Y");
$current_month=date("F");
$current_m = date('Y-m');

// Get the user's selected currency from session
$selected_currency = $_SESSION['currency_type'] ?? 'ZAR';

// Get all available exchange rates from the database
$exchange_rates = [];

// Fetch latest exchange rates
$sql_currencies = "SELECT currency_code, currency_rate FROM currency";
$result_currencies = mysqli_query($conn, $sql_currencies);

while ($row = mysqli_fetch_assoc($result_currencies)) {
    $exchange_rates[$row['currency_code']] = $row['currency_rate'];
}

$monthly_commissions = [];

// Fetch commissions and their actual exchange rates from payment_logs
$sql3 = "SELECT 
            SUM(commission_logs.commission_amount + commission_logs.commission_vat) AS total_commission, 
            payment_logs.currency AS paid_currency, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
         FROM commission_logs 
         JOIN payment_logs ON commission_logs.transaction_id = payment_logs.transaction_id 
         JOIN subject ON payment_logs.sub_category_type = subject.id
         WHERE payment_logs.created_at LIKE '$current_m%' 
         AND stakeholder = '1' 
         AND payment_logs.type_of_payment = 'Course' 
         AND commission_logs.payment_status = '0' 
         AND subject.index_number = '$my_index'
         GROUP BY payment_logs.currency";

$result3 = mysqli_query($conn, $sql3);
$total_converted=0;
while ($row3 = mysqli_fetch_assoc($result3)) {
    $commission_amount = $row3['total_commission'] ?? 0;
    $paid_currency = $row3['paid_currency'];
    $original_currency = $row3['original_currency'];
    $historical_rate = $row3['historical_rate'] ?? 1;

    // Step 1: Convert commission back to the original currency (if applicable)
    if ($paid_currency !== $original_currency && $historical_rate > 0) {
        $commission_in_original = $commission_amount * $historical_rate;
    } else {
        $commission_in_original = $commission_amount;
    }

    // Step 2: Convert from original currency to the user's selected currency
    if ($original_currency !== $selected_currency) {
        // Ensure both original currency & selected currency exist in exchange rates
        if (isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
            $commission_converted = $commission_in_original * ($exchange_rates[$selected_currency] / $exchange_rates[$original_currency]);
        } else {
            // Fallback: If no exchange rate available, keep the amount as-is
            $commission_converted = $commission_in_original;
        }
    } else {
        $commission_converted = $commission_in_original;
    }

    // Store commission details
    $monthly_commissions[$paid_currency] = [
        "original_amount" => $commission_amount,
        "converted_amount" => $commission_converted,
        "converted_to" => $selected_currency,
        "exchange_rate_used" => $historical_rate,
        "original_currency" => $original_currency,
        "paid_currency" => $paid_currency
    ];

    $total_converted+=$commission_converted;
}

// Print the results (for debugging)
/*echo "<pre>";
print_r($monthly_commissions);
echo "</pre>";*/

/*
//we first need to see the available currecies
$sql3="SELECT SUM(commission_amount) FROM commission_logs 
join payment_logs 
on commission_logs.transaction_id=payment_logs.transaction_id 
join subject 
on payment_logs.sub_category_type=subject.id
 WHERE payment_logs.created_at like '$current_m%' 
 and stakeholder='1' 
 and payment_logs.type_of_payment='Course' 
 and payment_logs.currency='$currency'
 and commission_logs.payment_status='0'
 and  subject.index_number='$my_index'";
$monthly_commission=0;

$result3=mysqli_query($conn,$sql3);
$row3=mysqli_fetch_assoc($result3);
$monthly_commission=$row3['SUM(commission_amount)'];
*/
?>             
        
              <span class="info-box-number"><small><?php echo $selected_currency." ";?></small><?php echo round($total_converted,2); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
		<div class="col-md-3 col-sm-6 col-xs-12">
          <a href="affiliations.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Monthly Affiliate Income</span>
<?php
include_once('../controller/config.php');
$affiliate_commissions = [];
$total_converted_affil_commission=0;
// Fetch total affiliate commissions with exchange rates
$sql4 = "SELECT 
            SUM(affiliations.commission_amount) AS total_affiliate_commission,
            payment_logs.currency AS paid_currency, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
         FROM affiliations
         JOIN payment_logs ON affiliations.transaction_id = payment_logs.transaction_id
         WHERE affiliations.affiliator_user = '$my_index'
         AND affiliations.withdraw_status = 'open'
         GROUP BY payment_logs.currency";

$result4 = mysqli_query($conn, $sql4);

while ($row4 = mysqli_fetch_assoc($result4)) {
    $commission_affil_amount = $row4['total_affiliate_commission'] ?? 0;
    $paid_affil_currency = $row4['paid_currency'];
    $original_affil_currency = $row4['original_currency'];
    $historical_rate = $row4['historical_rate'] ?? 1;

    // Step 1: Convert commission back to the original currency (if applicable)
    if ($paid_affil_currency !== $original_affil_currency && $historical_rate > 0) {
        $commission_affil_in_original = $commission_affil_amount * $historical_rate;
    } else {
        $commission_affil_in_original = $commission_affil_amount;
    }

    // Step 2: Convert from original currency to the user's selected currency
    if ($original_affil_currency !== $selected_currency) {
        if (isset($exchange_rates[$original_affil_currency], $exchange_rates[$selected_currency])) {
            $commission_affil_converted = $commission_affil_in_original * ($exchange_rates[$selected_currency] / $exchange_rates[$original_affil_currency]);
        } else {
            // Fallback: If no exchange rate available, keep the amount as-is
            $commission_affil_converted = $commission_affil_in_original;
        }
    } else {
        $commission_affil_converted = $commission_affil_in_original;
    }

    // Store affiliate commission details
    $affiliate_commissions[$paid_affil_currency] = [
        "original_amount" => $commission_affil_amount,
        "converted_amount" => $commission_affil_converted,
        "converted_to" => $selected_currency,
        "exchange_rate_used" => $historical_rate,
        "original_currency" => $original_affil_currency,
        "paid_currency" => $paid_affil_currency
    ];
    $total_converted_affil_commission+=$commission_affil_converted;
}

// Print the results (for debugging)
/*echo "<pre>";
print_r($affiliate_commissions);
echo "</pre>";*/
/*$sql4="SELECT SUM(commission_amount) FROM affiliations where affiliator_user='$my_index' and withdraw_status='0'";
$affliliate_commission=0;

$result4=mysqli_query($conn,$sql4);
$row4=mysqli_fetch_assoc($result4);
$affliliate_commission=$row4['SUM(commission_amount)'];
*/
?>             
        
              <span class="info-box-number"><small><?php echo $selected_currency." ";?></small><?php echo round( $total_converted_affil_commission,2); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div></a>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

		<div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box" >
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Venue Income</span>
<?php
include_once('../controller/config.php');

$venue_income_data = [];
$total_converted_venue_commission=0;
// Fetch total venue commissions with exchange rates
$sql4 = "SELECT 
            SUM(commission_logs.commission_amount) AS total_commission,
            payment_logs.currency AS paid_currency, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
         FROM commission_logs 
         JOIN payment_logs ON commission_logs.transaction_id = payment_logs.transaction_id 
         JOIN venue ON payment_logs.sub_category_type = venue.id
         WHERE payment_logs.created_at LIKE '$current_m%' 
         AND stakeholder = '1' 
         AND payment_logs.type_of_payment = 'Venue' 
         AND commission_logs.payment_status = '0'
         AND venue.index_number = '$my_index'
         GROUP BY payment_logs.currency";

$result4 = mysqli_query($conn, $sql4);

while ($row4 = mysqli_fetch_assoc($result4)) {
    $commission_venue_amount = $row4['total_commission'] ?? 0;
    $paid_venue_currency = $row4['paid_currency'];
    $original_venue_currency = $row4['original_currency'];
    $historical_rate = $row4['historical_rate'] ?? 1;

    // Step 1: Convert commission back to the original currency (if applicable)
    if ($paid_venue_currency !== $original_venue_currency && $historical_rate > 0) {
        $commission_venue_in_original = $commission_venue_amount * $historical_rate;
    } else {
        $commission_venue_in_original = $commission_venue_amount;
    }

    // Step 2: Convert from original currency to the user's selected currency
    if ($original_venue_currency !== $selected_currency) {
        if (isset($exchange_rates[$original_venue_currency], $exchange_rates[$selected_currency])) {
            $commission_venue_converted = $commission_venue_in_original * ($exchange_rates[$selected_currency] / $exchange_rates[$original_venue_currency]);
        } else {
            // Fallback: If no exchange rate available, keep the amount as-is
            $commission_venue_converted = $commission_venue_in_original;
        }
    } else {
        $commission_venue_converted = $commission_venue_in_original;
    }

    // Store venue income details
    $venue_income_data[$paid_venue_currency] = [
        "original_amount" => $commission_venue_amount,
        "converted_amount" => $commission_venue_converted,
        "converted_to" => $selected_currency,
        "exchange_rate_used" => $historical_rate,
        "original_currency" => $original_venue_currency,
        "paid_currency" => $paid_venue_currency
    ];
    $total_converted_venue_commission+=$commission_venue_converted;
}

// Print the results (for debugging)
/*echo "<pre>";
print_r($venue_income_data);
echo "</pre>";
/*$sql4="SELECT SUM(commission_amount) FROM commission_logs 
join payment_logs 
on commission_logs.transaction_id=payment_logs.transaction_id 
join venue 
on payment_logs.sub_category_type=venue.id
 WHERE payment_logs.created_at like '$current_m%' 
 and stakeholder='1' 
 and payment_logs.type_of_payment='Venue' 
 and commission_logs.payment_status='0'
 and  venue.index_number='$my_index'";
$venue_income=0;

$result4=mysqli_query($conn,$sql4);
$row4=mysqli_fetch_assoc($result4);
$venue_income=$row4['SUM(commission_amount)'];*/

?>             
        
              <span class="info-box-number"><small><?php echo $selected_currency." ";?></small><?php echo round($total_converted_venue_commission,2); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

		<div class="col-md-3 col-sm-6 col-xs-12">
         <div class="info-box" >
            <span class="info-box-icon" style="background-color:##1ed7bd;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Income</span>
<?php
include_once('../controller/config.php');
$total_income=0;

$total_income= $total_converted_venue_commission+$commission_converted+$total_converted_affil_commission;

?>             
        
              <span class="info-box-number"><small><?php echo $selected_currency." ";?></small><?php echo number_format($total_income,2); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.infobox -->
        </div>
        <!-- /.col -->
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <h4><?php echo $name; ?>,<strong><span style="color:#cf4ed4;"> Welcome back!</span></strong></h4>
      <!-- Tour Modal -->
<div class="modal fade" id="startTourModal" tabindex="-1" role="dialog" aria-labelledby="tourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="tourModalLabel">🎓 Creator Tour</h4>
      </div>
      <div class="modal-body">
        Welcome <?php echo $name; ?>, would you like a quick tour of your educator dashboard?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	  			<!--Begin International Remittances Tables-->
				  <div class="row" id="step-dashboard2">
		  <div class="panel panel-info">
				<div class="panel-heading " style="background-color:#90adc6 !important;">
          <h4 class="panel-title" ><span class="fa fa-globe"></span>Analytic Metrics</h4>
				</div>
				<div class="panel-body">
		  <div class="col-md-6">
          <h4 class="sub-header">Students Payments<a href="my_salary.php"><span class="badge pull-right">More</span></a></h4>
          <div class="table-responsive">
            <table id="wr" class="table table-condensed table-striped table-hover table-bordered">
				<?php
        /*
				$tableQuery=mysqli_query($conn,"select * from payment_logs join subject on payment_logs.sub_category_type=subject.id where payment_logs.type_of_payment='Course' and subject.index_number='$my_index'  order by payment_logs.id desc limit 10");*/
        $current_m = date('Y-m');

// Get the user's selected currency from session
$selected_currency = $_SESSION['currency_type'] ?? 'ZAR';

// Fetch exchange rates from the database
$exchange_rates = [];

$sql_currencies = "SELECT currency_code, currency_rate FROM currency";
$result_currencies = mysqli_query($conn, $sql_currencies);
?>
        <thead>
                <tr>
                  <th>#</th>
                  <th>Txn Type</th>
                  <th>Amount</th>
				          <th>Currency</th>
                  <th>Date</th>
                </tr>
              </thead>
<?php
while ($row = mysqli_fetch_assoc($result_currencies)) {
    $exchange_rates[$row['currency_code']] = $row['currency_rate'];
}

// Store all income data (both subject & venue)
$total_income_data = [];

// Query to fetch both Subject and Venue Payments
$sql = "(SELECT 
            'Subject' AS category,
            subject.id AS item_id,
            subject.name AS item_name,
            subject.index_number AS creator,
            payment_logs.currency AS paid_currency, 
            ANY_VALUE(payment_logs.created_at) AS c_date, 
            SUM(payment_logs.amount) AS total_income, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
         FROM payment_logs
         JOIN subject ON payment_logs.sub_category_type = subject.id
         WHERE payment_logs.created_at LIKE '$current_m%'
         AND payment_logs.type_of_payment = 'Course'
         and subject.index_number='$my_index'
         GROUP BY payment_logs.currency, subject.id)

        UNION

        (SELECT 
            'Venue' AS category,
            venue.id AS item_id,
            venue.name AS item_name,
            venue.index_number AS creator,
            payment_logs.currency AS paid_currency,
            ANY_VALUE(payment_logs.created_at) AS c_date, 
            SUM(payment_logs.amount) AS total_income, 
            ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
            ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
         FROM payment_logs
         JOIN venue ON payment_logs.sub_category_type = venue.id
         WHERE payment_logs.created_at LIKE '$current_m%'
         AND payment_logs.type_of_payment = 'Venue'
         and venue.index_number='$my_index'
         GROUP BY payment_logs.currency, venue.id)";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $total_income = $row['total_income'] ?? 0;
    $paid_currency = $row['paid_currency'];
    $original_currency = $row['original_currency'];
    $historical_rate = $row['historical_rate'] ?? 1;
    $category = $row['category'];
    $item_name = $row['item_name'];
    $creator = $row['creator'];
$date=$row['c_date'];
    // Step 1: Convert income back to the original currency (if applicable)
    if ($paid_currency !== $original_currency && $historical_rate > 0) {
        $income_in_original = $total_income * $historical_rate;
    } else {
        $income_in_original = $total_income;
    }

    // Step 2: Convert from original currency to the user's selected currency
    if ($original_currency !== $selected_currency) {
        if (isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
            $income_converted = $income_in_original * ($exchange_rates[$selected_currency] / $exchange_rates[$original_currency]);
        } else {
            // Fallback: If no exchange rate available, keep the amount as-is
            $income_converted = $income_in_original;
        }
    } else {
        $income_converted = $income_in_original;
    }
  $i=1;
    $date = date('M d, Y',strtotime($date));
      echo "
        <tr style='cursor: pointer;' data-href='mta_rec.php?print={$date}'>
          <td width=5%>{$i}</td>
          <td>{$category}</td>
          <td class='text-right'>{$income_converted}</td>
          <td class='text-right'>{$selected_currency}</td>
          <td>{$date}</td>
        </tr>
      ";
      $i++;
  

    // Store the final income details
    $total_income_data[] = [
        "category" => $category,
        "item_name" => $item_name,
        "creator" => $creator,
        "original_amount" => $total_income,
        "converted_amount" => $income_converted,
        "converted_to" => $selected_currency,
        "exchange_rate_used" => $historical_rate,
        "original_currency" => $original_currency,
        "paid_currency" => $paid_currency
    ];
}

// Print the results (for debugging)
/*echo "<pre>";
print_r($total_income_data);
echo "</pre>";
			/*		if(mysqli_num_rows($tableQuery)>0){ ?>
					
              <thead>
                <tr>
                  <th>#</th>
                  <th>Txn Type</th>
                  <th>Amount</th>
				          <th>Currency</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
					
					<?php
						$i = 1;
						while($row=mysqli_fetch_assoc($tableQuery)){
                            $remittance_ref_code = $row['transaction_id'];
                            $receiver_name = $row['amount'];
                            $currency = $row['currency'];
                            $remittance_amount = ''.$row['amount'];
							$txn_type=$row['type_of_payment'];
                            $remittance_timestamp = date('M d, Y',strtotime($row['created_at']));
							echo "
								<tr style='cursor: pointer;' data-href='mta_rec.php?print={$row['id']}'>
									<td width=5%>{$i}</td>
									<td>{$txn_type}</td>
									<td class='text-right'>{$remittance_amount}</td>
									<td class='text-right'>{$currency}</td>
									<td>{$remittance_timestamp}</td>
								</tr>
							";
							$i++;
						}
					}else echo $noRecords;*/
				?>
              </tbody>
            </table>
          </div>
          </div>
		  <div id="chartContainer13" style="height: 370px; width: 50%;"></div> <br>
          </div>
          </div>
          </div>
		  <!--End of International Remittances Tables-->

	
	  
    
<?php 

$my_index=$_SESSION['index_number'];
$my_type=$_SESSION['type'];

echo '<script>','ShowEvents("K",'.$my_index.',"'.$my_type.'");','</script>';

?>         

	<div class="row" >
    	<div class="col-md-12" ><!-- left column -->
        	<center><h4>Monthly Student Registration</h4></center>
            
            <canvas id="lineChart" width="800" height="450"></canvas>
         </div>  
     </div>
		
<script>
                    
function showLineChart(monthly_std_reg){	
 
	var monthly_std_reg1 = JSON.parse("[" + monthly_std_reg + "]");
 
	new Chart(document.getElementById("lineChart"), {
		type: 'line',
		data: {
		  labels: ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"],
		  datasets: [
			{
			  label: "New Student Registration",
			  borderColor: "#00c0ef",
			  fill: false,
			  data: monthly_std_reg1
			 
			}
		  ]
		},
		options: {
		  legend: { display: false },
		  title: {
			display: true,
			text: ''
		  },
		  scales: {
				yAxes: [{
					ticks: {
						beginAtZero:true
					}
				}]
			}
		}
	});

};
</script>

<?php
include_once('../controller/config.php');
$current_year=date("Y");
$prefix="";
$prefix1="";
$monthly_std_reg="";
$sr_id1="";
$count5;

for($j=0; $j<12; $j++){
	$count5[$j]=0;
}

$month=array('01','02','03','04','05','06','07','08','09','10','11','12');

$sql1="SELECT course_logs.course_id as c_id FROM course_logs 
join subject 
on course_logs.course_id=subject.id WHERE subject.index_number='$my_index'";
$result1=mysqli_query($conn,$sql1);
while($row1=mysqli_fetch_assoc($result1)){
	
	$sr_id=$row1['c_id'];
	
	for($i=1; $i<count($month); $i++){
		$true_month=$current_year."-".$month[$i]."%";
		$sql="SELECT COUNT(id) FROM course_logs WHERE  registerd_at like '$true_month' AND progress_status in(0,1) AND course_id='$sr_id'";
		$result=mysqli_query($conn,$sql);
		$row=mysqli_fetch_assoc($result);
		$a=$row['COUNT(id)'];
		$a=$a*1;
		$count5[$i]+=$a;
	
	}
	
}
 
	for($k=0; $k<count($month); $k++){
		
		$monthly_std_reg.=$prefix.'"'. $count5[$k].'"'; 
		$prefix=',';
		
	}

echo "<script>showLineChart('$monthly_std_reg');</script>";

?>

<!--redirect your own url when clicking browser back button -->

	    
</div><!-- /.content-wrapper -->  
 
<?php include_once('footer.php'); ?>