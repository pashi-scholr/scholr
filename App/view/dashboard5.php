<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_institution.php'); ?>
<?php include_once('sidebar5.php'); ?>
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
<div class="content-wrapper">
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

$sql="SELECT * FROM institution_user WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$id=$row['id'];

$get_user=selectOne('institution_user',['index_number'=>$my_index]);
$institution=$get_user['institution'];
?>    
  <!-- Tour Modal -->
<div class="modal fade" id="startTourModal" tabindex="-1" role="dialog" aria-labelledby="tourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="tourModalLabel">🎓 Institution Admin Tour</h4>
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
    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row" id="step-dashboard">
      <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#e93981;"><i class="fa fa-home"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">All Venue</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT count(id) FROM venue WHERE institution='$institution'";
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
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#fad02c;"><i class="ion-ios-people"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Signed Affiliates</span>
<?php
include_once('../controller/config.php');

$sql1="SELECT * FROM institution_user WHERE index_number='$my_index'";
$total_count2=0;
$my_student=0;
$current_year=date("Y");
$my_institution=0;
$my_student=0;
$my_teacher=0;
$result1=mysqli_query($conn,$sql1);
while($row1=mysqli_fetch_assoc($result1)){
	
	$sql2="SELECT count(id) FROM student WHERE affiliate='$my_index'";
	$result2=mysqli_query($conn,$sql2);
	$row2=mysqli_fetch_assoc($result2);
	$total_count2=$row2['count(id)'];
	$my_student+=$total_count2;

    $sql3="SELECT count(id) FROM Teacher WHERE affiliate='$my_index'";
	$result3=mysqli_query($conn,$sql3);
	$row3=mysqli_fetch_assoc($result3);
	$total_count3=$row3['count(id)'];
    $my_teacher+=$total_count3;

    $sql4="SELECT count(id) FROM institution WHERE affiliate='$my_index'";
	$result4=mysqli_query($conn,$sql4);
	$row4=mysqli_fetch_assoc($result4);
	$total_count4=$row4['count(id)'];
    $my_institution+=$total_count4;
    $total_affiliates=$my_student+$my_teacher+$my_institution;

}

?>   
              <span class="info-box-number"><?php echo $total_affiliates; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#1ed7bd;"><i class="ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Active Affiliates</span>
<?php
include_once('../controller/config.php');
$my_active_student=0;
$my_active_teacher=0;
$total_active_affiliates=0;
$my_active_institution=0;
$sql2="SELECT count(affiliations.id)  as num FROM student join affiliations on student.affiliate=affiliations.affiliator_user WHERE affiliations.affiliator_user='$my_index'";
	$result2=mysqli_query($conn,$sql2);
	$row2=mysqli_fetch_assoc($result2);
	$total_count2=$row2['num'];
	$my_active_student+=$total_count2;

    $sql3="SELECT count(affiliations.id)  as num FROM Teacher join affiliations on teacher.affiliate=affiliations.affiliator_user WHERE affiliations.affiliator_user='$my_index'";
	$result3=mysqli_query($conn,$sql3);
	$row3=mysqli_fetch_assoc($result3);
	$total_count3=$row3['num'];
    $my_active_teacher+=$total_count3;

    $sql4="SELECT count(affiliations.id)  as num FROM Institution join affiliations on institution.affiliate=affiliations.affiliator_user WHERE affiliations.affiliator_user='$my_index'";
	$result4=mysqli_query($conn,$sql4);
	$row4=mysqli_fetch_assoc($result4);
	$total_count4=$row4['num'];
    $my_active_institution+=$total_count4;
    $total_active_affiliates=$my_active_student+$my_active_teacher+$my_active_institution;

?>             
             
              <span class="info-box-number"><?php echo $total_active_affiliates; ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#90adc6;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Earned Income</span>
<?php
include_once('../controller/config.php');
    

$current_year=date('Y'); 
$current_month=date('F'); 
$current_total = 0;
$current_total1=0;  
$current_total_salary=0;

$sql="select sum(commission_amount) as sum_amount from affiliations where affiliator_user='$my_index' and withdraw_status='open'";

$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
		$current_total=$row['sum_amount'];
	
	}
	
}

$current_total = number_format($current_total, 2, '.', '');

?>   
              <span class="info-box-number"><small>$</small><?php echo $current_total;?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon" style="background-color:#0c807f;"><i class="ion-social-usd"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Withdrawals</span>
<?php
include_once('../controller/config.php');
    

$current_year=date('Y'); 
$current_month=date('F'); 
$current_total = 0;
$current_total1=0;  
$current_total_salary=0;

$sql="select sum(commission_amount) as sum_amount from affiliations where affiliator_user='$my_index' and withdraw_status='closed'";

$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result) > 0){
    while($row=mysqli_fetch_assoc($result)){
		$current_total=$row['sum_amount'];
	
	}
	
}

$current_total = number_format($current_total, 2, '.', '');

?>   
              <span class="info-box-number"><small>$</small><?php echo $current_total;?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <h3><?php echo $name; ?>,<strong><span style="color:#cf4ed4;"> Welcome back! </span></strong></h3>

<!--redirect your own url when clicking browser back button -->

	    
</div><!-- /.content-wrapper -->  
 
<?php include_once('footer.php'); ?>