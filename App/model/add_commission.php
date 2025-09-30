<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_commission")){

	$commission_type=$_POST["commission_type"]; 
	$percentage_commission=$_POST["percentage_commission"];
	$base_price=$_POST["base_price"];
    $minutes=$_POST['minutes'];
    $index=$_POST['index_number'];
	$currency=$_POST['currency'];
	$sql1="SELECT * FROM commission_settings WHERE commission_type='$commission_type' and currency='$currency'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	
	$commission_type1=$row1['commission_type'];
	$currency1=$row1['currency'];
	$msg=0;//for alerts
	$grade_id="";

	if($commission_type == $commission_type1 && $currency==$currency1){
		$msg+=1;
		//MSK-000143-1 The Classroom commission_type is duplicated.;
	}else{
		//MSK-000143-2
		$sql="INSERT INTO commission_settings (commission_type,percentage_commission,base_price,minutes,created_by,created_at,currency) 
      		  VALUES ( '".$commission_type."','".$percentage_commission."','".$base_price."','".$minutes."','".$index."','".$timestamp."','".$currency."')";
	  
	 	if(mysqli_query($conn,$sql)){
			
	  		$msg+=2;  
			//MSK-000143-3 The record has been successfully inserted into the database.
			$sql2="SELECT * FROM commission_settings WHERE commission_type='$commission_type'";
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);
			$grade_id=$row2['id'];
			
	  	}else{
		  $msg+=3;  
		  //MSK-000143-4 Connection problem. 
	  	}
	
	}
	
header("Location: view/commissions.php?do=alert_from_insert&msg=$msg");//MSK-000143-5

}
?>

