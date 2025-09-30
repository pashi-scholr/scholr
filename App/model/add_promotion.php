<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_promotion")){

	$name=$_POST["name"]; 
	$description=$_POST["description"];
	$price=$_POST["price"];
    $index=$_POST['index_number'];
	
	$sql1="SELECT * FROM promotion_type WHERE name='$name'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	
	$name1=$row1['name'];
	$msg=0;//for alerts
	$promotion_type_id="";

	if($name == $name1){
		$msg+=1;
		//MSK-000143-1 The Classroom name is duplicated.;
	}else{
		//MSK-000143-2
		$sql="INSERT INTO promotion_type (name,description,price,created_by,created_at) 
      		  VALUES ( '".$name."','".$description."','".$price."','".$index."','".$timestamp."')";
	  
	 	if(mysqli_query($conn,$sql)){
			
	  		$msg+=2;  
			//MSK-000143-3 The record has been successfully inserted into the database.
			$sql2="SELECT * FROM promotion_type WHERE name='$name'";
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);
			$promotion_type_id=$row2['id'];
			
	  	}else{
		  $msg+=3;  
		  //MSK-000143-4 Connection problem. 
	  	}
	
	}
	
header("Location: view/promotions.php?do=alert_from_insert&msg=$msg&promotion_type=$promotion_type_id");//MSK-000143-5

}
?>

