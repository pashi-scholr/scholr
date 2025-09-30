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
	background-color:#979045;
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
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Dashboard
        	<small>Summary</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Dashboard</a></li>
    	</ol>
	</section>
    
<?php
include_once('../controller/config.php');

$my_index= $_SESSION["index_number"];

$sql="SELECT * FROM admin WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name

?>  
    
    <!-- Main content -->
    <section class="content">
		<!-- Tour Modal -->
<div class="modal fade" id="startTourModal" tabindex="-1" role="dialog" aria-labelledby="tourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="tourModalLabel">🎓 Admin Tour</h4>
      </div>
      <div class="modal-body">
        Welcome <?php echo $name; ?>, would you like a quick tour of your Admin dashboard?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
      <!-- Info boxes -->
      <div class="row" id="step-dashboard">
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#90adc6;"><i class="fa fa-graduation-cap"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Students</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM student WHERE _status=''";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="fa fa-book"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Courses</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM student WHERE _status=''";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>

        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#e93981;"><i class="ion ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Teachers</span>
<?php
include_once('../controller/config.php');

$sql2="SELECT count(id) FROM teacher";
$total_count2=0;

$result2=mysqli_query($conn,$sql2);
$row2=mysqli_fetch_assoc($result2);
$total_count2=$row2['count(id)'];

?> 
              <span class="info-box-number"><?php echo $total_count2; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:grey;"><i class="fa fa-home"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">All Venue</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM venue";
$total_count1=0;

$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$total_count1=$row1['count(id)'];

?>               
              <span class="info-box-number"><?php echo $total_count1; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
		<div class="col-md-3 col-sm-6 col-xs-12">
        <a href="subscriptions2.php"><div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:##1ed7bd;"><i class="ion-ios-bell"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Subscriptions</span>
<?php
include_once('../controller/config.php');
//For Course Promotions
$sql221="SELECT count(id) FROM subject WHERE promotion_type != '0'";
$total_count221=0;

$result221=mysqli_query($conn,$sql221);
$row221=mysqli_fetch_assoc($result221);
$total_count221=$row221['count(id)'];
//For venues
$sql222="SELECT count(id) FROM booking_logs WHERE status != '4' ";
$total_count222=0;

$result222=mysqli_query($conn,$sql222);
$row222=mysqli_fetch_assoc($result222);
$total_count222=$row222['count(id)'];
$actual_total=$total_count222+$total_count221;
?>             
        
              <span class="info-box-number"><small></small><?php echo $actual_total; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.infobox -->
           </a>
        </div>
        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>
		        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:##1ed7bd;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Income</span>
<?php
include_once('../controller/config.php');

$usd4_sql="SELECT SUM(amount) as total FROM  payment_logs join commission_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='USD'";
$eur4_sql="SELECT SUM(amount) as total FROM  payment_logs join commission_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='EUR'";
$zar4_sql="SELECT SUM(amount) as total FROM  payment_logs join commission_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='ZAR'";
$usd4_total_income=0;
$eur4_total_income=0;
$zar4_total_income=0;


$usd4_result=mysqli_query($conn,$usd4_sql);
$usd4_row=mysqli_fetch_assoc($usd4_result);
$usd4_total_income=number_format($usd4_row['total'],2);

$eur4_result=mysqli_query($conn,$eur4_sql);
$eur4_row=mysqli_fetch_assoc($eur4_result);
$eur4_total_income=number_format($eur4_row['total'],2);

$zar4_result=mysqli_query($conn,$zar4_sql);
$zar4_row=mysqli_fetch_assoc($zar4_result);
$zar4_total_income=number_format($zar4_row['total'],2);
?>             
        
		<span class="info-box-number"><small>USD</small><?php echo " ".$usd4_total_income; ?></span>
			  <span class="info-box-number"><small>EUR</small><?php echo " ".$eur4_total_income; ?></span>
			  <span class="info-box-number"><small>ZAR</small><?php echo " ".$zar4_total_income; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#fad02c;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Monthly Income</span>
<?php
include_once('../controller/config.php');
$current_year=date("Y");
$current_month=date("F");
$current_m=date('Y-m');
$usd_sql="SELECT SUM(amount) FROM payment_logs WHERE created_at like '$current_m%' and currency='USD'";
$eur_sql="SELECT SUM(amount) FROM payment_logs WHERE created_at like '$current_m%' and currency='EUR'";
$zar_sql="SELECT SUM(amount) FROM payment_logs WHERE created_at like '$current_m%' and currency='ZAR'";
$usd_monthly_income=0;
$eur_monthly_income=0;
$zar_monthly_income=0;

$usd_result=mysqli_query($conn,$usd_sql);
$usd_row=mysqli_fetch_assoc($usd_result);
$usd_monthly_income=number_format($usd_row['SUM(amount)'],2);

$eur_result=mysqli_query($conn,$eur_sql);
$eur_row=mysqli_fetch_assoc($eur_result);
$eur_monthly_income=number_format($eur_row['SUM(amount)'],2);

$zar_result=mysqli_query($conn,$zar_sql);
$zar_row=mysqli_fetch_assoc($zar_result);
$zar_monthly_income=number_format($zar_row['SUM(amount)'],2);
?>             
        
              <span class="info-box-number"><small>USD</small><?php echo " ".$usd_monthly_income; ?></span>
			  <span class="info-box-number"><small>EUR</small><?php echo " ".$eur_monthly_income; ?></span>
			  <span class="info-box-number"><small>ZAR</small><?php echo " ".$zar_monthly_income; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
		<div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#90adc6;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Monthly Commission</span>
<?php
include_once('../controller/config.php');
$current_year=date("Y");
$current_month=date("F");
$current_m=date('Y-m');
$usd3_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='0' and payment_logs.currency='USD'";
$eur3_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='0' and payment_logs.currency='EUR'";
$zar3_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='0' and payment_logs.currency='ZAR'";
$usd3_monthly_commission=0;
$eur3_monthly_commission=0;
$zar3_monthly_commission=0;


$usd3_result=mysqli_query($conn,$usd3_sql);
$usd3_row=mysqli_fetch_assoc($usd3_result);
$usd3_monthly_commission=number_format($usd3_row['total'],2);

$eur3_result=mysqli_query($conn,$eur3_sql);
$eur3_row=mysqli_fetch_assoc($eur3_result);
$eur3_monthly_commission=number_format($eur3_row['total'],2);

$zar3_result=mysqli_query($conn,$zar3_sql);
$zar3_row=mysqli_fetch_assoc($zar3_result);
$zar3_monthly_commission=number_format($zar3_row['total'],2);


?>             
        
              
		<span class="info-box-number"><small>USD</small><?php echo " ".$usd3_monthly_commission; ?></span>
			  <span class="info-box-number"><small>EUR</small><?php echo " ".$eur3_monthly_commission; ?></span>
			  <span class="info-box-number"><small>ZAR</small><?php echo " ".$zar3_monthly_commission; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
		<div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Commission Income</span>
<?php
include_once('../controller/config.php');

$usd6_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='USD'";
$eur6_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='EUR'";
$zar6_sql="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE  payment_logs.currency='ZAR'";
$usd6_total_commission=0;
$eur6_total_commission=0;
$zar6_total_commission=0;


$usd6_result=mysqli_query($conn,$usd6_sql);
$usd6_row=mysqli_fetch_assoc($usd6_result);
$usd6_total_commission=number_format($usd6_row['total'],2);

$eur6_result=mysqli_query($conn,$eur6_sql);
$eur6_row=mysqli_fetch_assoc($eur6_result);
$eur6_total_commission=number_format($eur6_row['total'],2);

$zar6_result=mysqli_query($conn,$zar6_sql);
$zar6_row=mysqli_fetch_assoc($zar6_result);
$zar6_total_commission=number_format($zar6_row['total'],2);


?>             
        
		<span class="info-box-number"><small>USD</small><?php echo " ".$usd6_total_commission; ?></span>
			  <span class="info-box-number"><small>EUR</small><?php echo " ".$eur6_total_commission; ?></span>
			  <span class="info-box-number"><small>ZAR</small><?php echo " ".$zar6_total_commission; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

		<div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box" style='cursor: pointer;'>
            <span class="info-box-icon" style="background-color:#0c807f;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Monthly Payables</span>
<?php
include_once('../controller/config.php');

$usd_sql5="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='1' and payment_logs.currency='USD' and commission_logs.payment_status='0'";

$usd_affil_sql5="SELECT SUM(commission_amount) as affil_total FROM affiliations join payment_logs on affiliations.transaction_id=payment_logs.transaction_id  WHERE affiliations.created_at like '$current_m%' and affiliations.withdraw_status='open' and payment_logs.currency='USD'";

$usd_monthly_payables_main=0;
$usd_affil_monthly_payables=0;

$usd_result5=mysqli_query($conn,$usd_sql5);
$usd_row5=mysqli_fetch_assoc($usd_result5);
$usd_monthly_payables_main=$usd_row5['total'];

$usd_affil_result5=mysqli_query($conn,$usd_affil_sql5);
$usd_affil_row5=mysqli_fetch_assoc($usd_affil_result5);
$usd_affil_monthly_payables=$usd_affil_row5['affil_total'];


$eur_sql5="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='1' and payment_logs.currency='EUR' and commission_logs.payment_status='0'";

$eur_affil_sql5="SELECT SUM(commission_amount) as affil_total FROM affiliations join payment_logs on affiliations.transaction_id=payment_logs.transaction_id  WHERE affiliations.created_at like '$current_m%' and affiliations.withdraw_status='open' and payment_logs.currency='EUR'";

$eur_monthly_payables_main=0;
$eur_affil_monthly_payables=0;

$eur_result5=mysqli_query($conn,$eur_sql5);
$eur_row5=mysqli_fetch_assoc($eur_result5);
$eur_monthly_payables_main=$eur_row5['total'];

$eur_affil_result5=mysqli_query($conn,$eur_affil_sql5);
$eur_affil_row5=mysqli_fetch_assoc($eur_affil_result5);
$eur_affil_monthly_payables=$eur_affil_row5['affil_total'];


$zar_sql5="SELECT SUM(commission_amount+commission_vat) as total FROM commission_logs join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id  WHERE commission_logs.created_at like '$current_m%' and commission_logs.stakeholder='1' and payment_logs.currency='ZAR' and commission_logs.payment_status='0'";

$zar_affil_sql5="SELECT SUM(commission_amount) as affil_total FROM affiliations join payment_logs on affiliations.transaction_id=payment_logs.transaction_id  WHERE affiliations.created_at like '$current_m%' and affiliations.withdraw_status='open' and payment_logs.currency='ZAR'";

$zar_monthly_payables_main=0;
$zar_affil_monthly_payables=0;

$zar_result5=mysqli_query($conn,$zar_sql5);
$zar_row5=mysqli_fetch_assoc($zar_result5);
$zar_monthly_payables_main=$zar_row5['total'];

$zar_affil_result5=mysqli_query($conn,$zar_affil_sql5);
$zar_affil_row5=mysqli_fetch_assoc($zar_affil_result5);
$zar_affil_monthly_payables=$zar_affil_row5['affil_total'];

$usd_monthly_total_payables=number_format($usd_monthly_payables_main+$usd_affil_monthly_payables,2);
$zar_monthly_total_payables=number_format($zar_monthly_payables_main+$zar_affil_monthly_payables,2);
$eur_monthly_total_payables=number_format($eur_monthly_payables_main+$eur_affil_monthly_payables,2);
?>             
        
              <span class="info-box-number"><small>USD</small><?php echo  " ".$usd_monthly_total_payables; ?></span>
			  <span class="info-box-number"><small>EUR</small><?php echo  " ".$eur_monthly_total_payables; ?></span>
			  <span class="info-box-number"><small>ZAR</small><?php echo  " ".$zar_monthly_total_payables; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <h6><?php echo $name; ?>,<strong><span style="color:#cf4ed4;"> Welcome back! </span></strong></h6>
	  			<!--Begin International Remittances Tables-->
				  <div class="row" id="step-dashboard2">
		  <div class="panel panel-info">
				<div class="panel-heading " style="background-color:#90adc6 !important;">
          <h4 class="panel-title" ><span class="fa fa-globe"></span>Analytic Metrics</h4>
				</div>
				<div class="panel-body">
		  <div class="col-md-6">
          <h4 class="sub-header">Transactions<a href="all_payments.php"><span class="badge pull-right">Recent</span></a></h4>
          <div class="table-responsive">
            <table id="wr" class="table table-condensed table-striped table-hover table-bordered">
				<?php
				$tableQuery=mysqli_query($conn,"select * from payment_logs order by id desc limit 10");
					if(mysqli_num_rows($tableQuery)>0){ ?>
					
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
                            $remittance_amount = '$'.$row['amount'];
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
					}else echo $noRecords;
				?>
              </tbody>
            </table>
          </div>
          </div>
		  <div id="chartContainer1" style="height: 370px; width: 50%;"></div><br>
          </div>
          </div>
          </div>
		  <!--End of International Remittances Tables-->

		  			<!--Begin International Remittances Tables-->
					  <div class="row">
		  <div class="panel panel-info">
				<div class="panel-heading" style="background-color:#e93981 !important;">
          <h4 class="panel-title" style="color:ff #FFF;"><span class="fa fa-globe"></span>Analytic Metrics</h4>
				</div>
				<div class="panel-body">
		  <div class="col-md-6">
		  <div class="row" id="table1"><!--MSK-000132-1-->    
        	<div class="col-md-12">
           		<center><h4 class="box-title">Monthly Commission Income</h4></center>
                <canvas id="barChart" width="800" height="438"></canvas>
  			</div>

<script>

function showBarChart(monthly_income){	
 
	var monthly_income1 = JSON.parse("[" + monthly_income + "]");

	new Chart(document.getElementById("barChart"), {
		type: 'bar',
		data: {
			
		   labels: ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"],
		  datasets: [
			{
			  label: "Monthly Income($)",
			  backgroundColor: ["#e80a68", "#d74340","#8e3d87","#40b9d7","#26ab8d","#7e5c3e", "#3e447e","#638e3d","#766677","#f35df8","#e49e23","#f68b98"],
			  data: monthly_income1
				data: [12, 19, 3, 5, 10, 3,12, 19, 10, 5, 10, 15],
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
<script>

function showBarChart(monthly_income){	
 
	var monthly_income1 = JSON.parse("[" + monthly_income + "]");

	new Chart(document.getElementById("barChart"), {
		type: 'bar',
		data: {
			
		   labels: ["January", "February", "March", "April", "May", "June","July", "August", "September", "October", "November", "December"],
		  datasets: [
			{
			  label: "Monthly Income($)",
			  backgroundColor: ["#e80a68", "#d74340","#8e3d87","#40b9d7","#26ab8d","#7e5c3e", "#3e447e","#638e3d","#766677","#f35df8","#e49e23","#f68b98"],
			  data: monthly_income1
				//data: [12, 19, 3, 5, 10, 3,12, 19, 10, 5, 10, 15],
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
$monthly_income1="";
$monthly_income2=0;

$month=array('01','02','03','04','05','06','07','08','09','10','11','12');

for($i=0; $i<count($month); $i++){
	$true_month=$current_year."-".$month[$i]."%";
	//echo $true_month;
	$sql="SELECT SUM(commission_amount) FROM commission_logs WHERE created_at like '$true_month'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	$monthly_income1.=$prefix.'"'.$row['SUM(commission_amount)'].'"';
	$prefix=',';
	
}

echo "<script>showBarChart('$monthly_income1');</script>";

?>            
       		
        </div>
          </div>
		  
		  <div class="col-md-6" id="chartparent">
		  <div id="calendar-container">
                	<div id="calendar-header">
                    	<center><h4><span id="calendar_month_year"></span>  </h4></center>
        			</div>
                    <input type="hidden" id="my_index" value="<?php echo $my_index; ?>">  
                    <input type="hidden" id="my_type" value="<?php echo $my_type; ?>">                         
                 </div>
                 <div class="row1" id="row">
                        
                 </div>
          </div>
          </div>
          </div>
          </div>
		  <!--End of International Remittances Tables-->
	
    	<div id="cEvent">
    
    	</div>  
    
<script>

var m2 = 0;

function ShowEvents(status,my_index,my_type){
	
	var d = new Date();    //new Date('2017','08','25');
	var month_name = ['January','February','March','April','May','June','July','August','September','Octomber','November','December'];	
		
	var m1 = d.getMonth(); //0-11
	var y1 = d.getFullYear(); //2017
		
	if(status == 'K'){
		var m3 = m1;
	}
		
	if(status == 'N'){
		m2++;
		var m3 = m1 + m2;
	}
				
	if(status == 'P'){
		m2--;
		var m3 = m1 + m2;
	}
				
	if(m3 == 0){
		$('#btn1').css('pointer-events', 'none');
	}
				
	if(m3 == 11){
		$('#btn2').css('pointer-events', 'none');
	}
	
	var current_date = d.getDate();
		
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
		xhttp.onreadystatechange = function() {
				
			if (this.readyState == 4 && this.status == 200){
					//MSK-00107 
				document.getElementById('row').innerHTML = this.responseText;//MSK-000132
				
				var start_date = $('#start_date').val().split(',');
				var end_date = $('#end_date').val().split(',');
				var color = $('#color').val().split(',');
				var event_id = $('#event_id').val().split(',');
			
				var month = m3; //0-11
				var year = y1; //2017 
				var first_date = month_name[month] + " " + 1 + " " + year;
				
				var tmp = new Date(first_date).toDateString();
				// Tue Aug 01 2017...
				
				var first_day = tmp.substring(0,3); //Thu
				var day_name = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
				var day_no = day_name.indexOf(first_day);  //4
				var days = new Date(year, month+1, 0).getDate(); //31
				// Thu Aug 31 2017...
				
				var calendar = get_calendar(day_no,days);
				
				document.getElementById("calendar_month_year").innerHTML = month_name[month];
				document.getElementById("calendar_dates").appendChild(calendar);
				$("#td_"+current_date).css("background-color", "#319a5b");
				 
				var count1 = start_date.length;
				var k=0;
				for(var i=0; i<count1; i++){
					var s_date = parseInt(start_date[i], 10);
					var e_date = parseInt(end_date[i], 10);
					
					var count = e_date - s_date;
				
					for(var j=0; j<=count; j++){
					
						k = s_date+j;
						
						$("#td_"+k).append('<div class="div-event-c" style="background-color:'+color[i]+'"><a id="event_"+'+[i]+' style="color:white;" href="#" onclick="showEvent('+event_id[i]+')"><i class="fa fa-calendar" aria-hidden="true"></i></a></div>');
													
					}
					
					
				}

			}
				
		};	
		
		xhttp.open("GET", "all_events1.php?year=" + y1 + "&month="+m3 + "&my_type="+my_type + "&my_index="+my_index , true);	
		xhttp.send();//MSK-00105-Ajax End
						
};

</script>

	<div id="showEvent">
    
    </div>
    
<script>
/*
function showEvent(event_id){
	
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
		xhttp.onreadystatechange = function() {
				
			if (this.readyState == 4 && this.status == 200) {
				document.getElementById('showEvent').innerHTML = this.responseText;//MSK-000132
				$('#modalviewEvent').modal('show');
			}
				
		};	
		
		xhttp.open("GET", "show_events1.php?event_id="+event_id , true);												
		xhttp.send();//MSK-00105-Ajax End
};

function get_calendar(day_no,days){
	
	var table = document.createElement('table');
	var tr = document.createElement('tr');
	
	table.className = 'cal-table';
	
	// row for the day letters
	for(var c=0; c<=6; c++){
		var th = document.createElement('th');
		th.innerHTML =  ['S','M','T','W','T','F','S'][c];
		tr.appendChild(th);
		th.className = "tHead";
		
		
	}
	
	table.appendChild(tr);
	
	//create 2nd row
	
	tr = document.createElement('tr');
	
	var c;
	for(c=0; c<=6; c++){
		
		if(c== day_no){
			break;
		}
		var td = document.createElement('td');
		td.innerHTML = "";
		tr.appendChild(td);
		td.className = "td_no_number";
		tr.className = 'cal-tr';
	}
	
	var count = 1;
	for(; c<=6; c++){
		var td = document.createElement('td');
		td.id = "td_"+count;
		td.className = 'cal-number-td';
		tr.appendChild(td);
		tr.className = 'cal-tr';
		
		var h5 = document.createElement('h5');
		h5.className = 'h5';
		td.appendChild(h5);
		h5.innerHTML = count;
		count++;
		
		
	}
	table.appendChild(tr);
	
	//rest of the date rows
	
	for(var r=3; r<=7; r++){
		tr = document.createElement('tr');
		for(var c=0; c<=6; c++){
			
			if(count > days){
				for(; c<=6; c++){
		
					var td = document.createElement('td');
					td.innerHTML = "";
					tr.appendChild(td);
					td.className = "td_no_number";
					tr.className = 'cal-tr';
				}
				
				table.appendChild(tr);
				return table;
			}
			
			var td = document.createElement('td');
			td.id = "td_"+count;
			td.className = 'cal-number-td';
			tr.appendChild(td);
			
			var h5 = document.createElement('h5');
			h5.className = 'h5';
			td.appendChild(h5);
			h5.innerHTML = count;
			count++;
			tr.className = 'cal-tr';
			
		}
		table.appendChild(tr);
		
		
	}
		
};	
*/
</script>
    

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
$monthly_std_reg="";

$month=array("January","February","March","April","May","June","July","August","September","October","November","December");

for($i=0; $i<count($month); $i++){
	$sql="SELECT COUNT(id) FROM student WHERE reg_year='$current_year' AND reg_month='$month[$i]' AND _status=''";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	$monthly_std_reg.=$prefix.'"'.$row['COUNT(id)'].'"';
	$prefix=',';
	
}

echo "<script>showLineChart('$monthly_std_reg');</script>";

?>
<!--redirect your own url when clicking browser back button -->

<!--<div id="chartContainer" style="height: 370px; width: 100%;"></div><br>    -->       
</div><!-- /.content-wrapper --> 
    
<?php include_once('footer.php'); ?>