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
        	Advertisements
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Advertisements</a></li>
        </ol>
	</section>
    
<!-- table for view all records -->
<?php if($get_user['type'] =="Admin"){ ?>
    <!-- Main content -->
    <section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">All advertisements</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive" style="overflow-x:auto;">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
							
                    		<thead>
                        		<th>ID</th>
                            	<th>Course Name</th>
                                <th>Promotion Category</th>
                                <th>Start date</th>
                                <th>#Days</th>
                                <th>Invoice Number</th>
                            	<th>Status</th>
                        	</thead>
							
                        	<tbody>
<?php

include_once('../controller/config.php');
$sql="select advertisements.name as a_name,advertisements.start_date as t_date,advertisements.days as day,advertisements.transaction_id as trans_id,advertisements.id as id2, promotion_type.name as p_type ,advertisements.status as t_status from advertisements join promotion_type on advertisements.promotion_type=promotion_type.id";

$query=mysqli_query($conn,$sql);//selectAll('advertisements');
//$row=mysqli_fetch_array($query);
//dd($result);
$count = 0;
$cant_remove=0;
$cant_remove1=0;
if(mysqli_num_rows($query) > 0){
	while($row=mysqli_fetch_array($query)){	
	$count++;
	$id=$row['id2'];
?>   
                        		<tr>
                            		<td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id2']; ?>"><?php echo $row['a_name']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['id2']; ?>"><?php echo $row['p_type']; ?></td>
                                    <td id="td3_<?php echo $row['id2']; ?>"><?php echo $row['t_date']; ?></td>
                                    <td id="td4_<?php echo $row['id2']; ?>"><?php echo $row['day']; ?></td>
                                    <td id="td5_<?php echo $row['id2']; ?>"><?php echo $row['trans_id']; ?></td>    
                                    <td id="td6_<?php echo $row['id2']; ?>"><?php 
                                    if($row['t_status']==1){
                                      echo "Running";
                                    }elseif($row['t_status']==2){
                                        echo "Stopped";
                                    }
                                    elseif($row['t_status']==0){
                                        echo "Not Started";
                                    }
                                    ?></td>                   
                            	</tr>
<?php } } ?>
                        	</tbody>
                    	</table>	                
               		</div>
              	</div>
            </div>
		</div>
	</section> <!-- End of table section -->
    <?php } ?>    


  	 
</div><!-- /.content-wrapper -->  
<?php //include_once('payments_cdn.php');?>                
<?php include_once('footer.php');?>