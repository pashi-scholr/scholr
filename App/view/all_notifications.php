<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<div class="modal msk-fade" id="modalviewAllNotifications" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog"><!--modal-dialog -->  
		<div class="container"><!--modal-content --> 
      		<div class="row">
            	<div class="col-md-6">
                    <div class="panel"><!--panel --> 
                        <div class="panel-heading bg-orange">
                            <button type="button" class="close" onClick="countEquel0()" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                            <h4 class="panel-title">All Notifications</h4>
                        </div>
                        <div class="panel-body"><!--panel-body -->
                            <div class="row">
                                <div class=" col-md-12"> 
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <th class="col-md-1">ID</th>
                                            <th class="col-md-3">Type</th>
                                            <th class="col-md-4">Message</th>
                                            <th class="col-md-2">Date</th>
                                            <th class="col-md-1">Action</th>
                                        </thead>
                                        <tbody id="tBody">
<?php
include_once('../controller/config.php');
/*
$sql="select student.index_number as std_index,student.i_name as std_name,payment_notifications.year as due_year,payment_notifications.month as due_month,payment_notifications.date as due_date
	  from payment_notifications
	  inner join student
	  on payment_notifications.index_number=student.index_number
	  where payment_notifications._status='1'";

$result=mysqli_query($conn,$sql);
$count = 0;

while($row=mysqli_fetch_assoc($result)){
	$count++;
	$std_index=$row['std_index'];
	$std_name=$row['std_name'];
	$due_year=$row['due_year'];
	$due_month=$row['due_month'];
	$due_date=$row['due_date'];
	
*/
$get_user=selectOne('user',['index_number'=>$_GET['index']]);
if(!empty($get_user) && $get_user['type']=='Admin'){
	$index='0';
}else{
	$index=$_GET['index'];
}
$user_type=$_GET['type'];
$sql="SELECT * FROM main_notifications where notification_target='".$index."' and _isread='0' ORDER BY main_notifications.id DESC";
$result=mysqli_query($conn,$sql);
$count=0;
while($row=mysqli_fetch_assoc($result)){
	$notification_id=$row['notification_id'];
	$_status=$row['notification_type'];
	$msg=$row['notification_msg'];
	$main_notification=$row['id'];
	$table=$row['_status'];
	$year=$row['year'];
	$month=$row['month'];
	$date=$row['date'];
	$count++;
	
	
	
	
	
?> 
    
                                            <tr>
                                                <td><?php echo $count; ?></td>
                                                <td><?php echo $_status; ?></td>
                                                <td><?php echo $msg; ?></td>
                                                <td><?php echo $date; ?></td>
                                                <td>
                                   
 
<?php
 
 if($_status=="Payments"){
		
		$sql1="select student.index_number as std_index,student.i_name as std_name,payment_notifications.month as due_month,payment_notifications.year as due_year,payment_notifications.id as notifi_id
               from payment_notifications
	           inner join student
	           on payment_notifications.index_number=student.index_number
			    where payment_notifications.id='$notification_id'";
	    
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		
		$std_name=$row1['std_name'];
		$due_month=$row1['due_month'];
		$due_year=$row1['due_year'];
		$std_index=$row1['std_index'];
		$notifi_id=$row1['notifi_id'];
		
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-info">Payment Details</a>';     
              
	}
	if($_status=="Payout-Request"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-success">Payout Details</a>';     	
	}
	if($_status=="New-Registration"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-warning">Registration Details</a>';     	
	}
	if($_status=="Payment-Confirmation"){
	    	/*if($get_user['type']=='Affiliator'){
             $get_payment=selectOne('payment_notifications',['id'=>$notification_id]);
			 $reference=$get_payment['request_reference'];
			 $get_transaction=selectOne('payment_logs',['category'=>$reference]);
             $date=$get_transaction['created_at'];
			// echo '<a href="#" onClick="showModal3(this)" class="btn btn-success btn-xs" data-id="'.$index.', '.$date.', '.$count.', .'$get_user['type'].'">Confirmation Details</a>';  
			}*/
			echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-info">Confirm Details</a>';  
	}
	if($_status=="Course_Cancellations"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-danger">Cancellation Details</a>';     	
	}
	if($_status=="Course-Report"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-info">Report Details</a>';     	
	}
	if($_status=="Meeting"){
		$get_meeting=selectOne('timetable',['id'=>$notification_id]);
		$url=$get_meeting['url'];	
		echo '<a href="'.$url.'" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-success">Meeting Details</a>';     	
	}
	if($_status=="Venue-Subscription"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-warning">Venue Details</a>';     	
	}
	if($_status=="Promotion-Subscription"){	
		echo '<a href="#" onClick="updateNotification('.$main_notification.')" class="btn btn-xs btn-info">Promotion Details</a>';     	
	}
	if($_status=="Events"){
		echo '<a href="#"  class="btn btn-xs btn-info" onClick="showNotifyEvent('.$notification_id.')">View Details</a>';
	}

	/*
	if($table=="course_logs"){
		echo '<a href="#"  class="btn btn-xs btn-info" onClick="showNotifyEvent('.$notification_id.')">View Details</a>';
	}
	if(($table=="Teacher" || $table=="Student" || $table=="Institution" || $table=="Parent") && $_status=='New-Registration'){
		$get_inserted_row=selectOne($table,['id'=>$notification_id]);
		$registration_index_number=$get_inserted_row['index_number']; 
	//	echo '<a href="#"  class="btn btn-xs btn-info" onClick="showNotifyRegistration('.$notification_id.',\''.$registration_index_number.'\',\''.$table.'\')">View Details</a>';
	}
	*/
 
?> 
 
                                                </td>
                                            </tr>
<?php } 

 // Manual update query
$sql = "UPDATE main_notifications 
        SET _isread = 1 
        WHERE notification_target = '$index' 
          AND _isread = 0";

if ($conn->query($sql) === TRUE) {
    //echo "Notifications marked as read.";
} else {
   // echo "Error updating notifications: " . $conn->error;
}
?>                                        
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><!--/.panel-body -->
                    </div><!--/. panel--> 
            	</div>        
			</div><!--/.row --> 
    	</div><!--/.modal-content -->
	</div><!--/.modal-dialog -->
</div><!--/.modal --> 

