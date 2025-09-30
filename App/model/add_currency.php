<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_currency")){

	$name=$_POST["currency_type"];
	$rate=$_POST['currency_rate'];
    $get_coiuntry=selectOne('countries',['currency'=>$name]);
	$country=$get_coiuntry['name'];
	$sql1="SELECT * FROM currency WHERE currency_code='$name'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$country1=$row1['country'];
	$name1=$row1['currency_code'];
	$msg=0;//for alerts
	$grade_id="";
	$sign=$_POST['sign'];
	$image="";
	$index_number=$_POST['index_number'];
     
	if($name == $name1 && $country=$country1){
		$msg+=1; 
		//MSK-000143-1 The Currency name is duplicated.;
       // $msg+=3;
	}else{
		//MSK-000143-2
		$sql="INSERT INTO currency (currency_code,country,currency_rate,sign,image,created_at,created_by) 
      		  VALUES ( '".$name."','".$country."','".$rate."','".$sign."','".$image."','".$timestamp."','".$index_number."')";
	  
	 	if(mysqli_query($conn,$sql)){
			
	  		$msg+=2;  
			//MSK-000143-3 The record has been successfully inserted into the database.
			$sql2="SELECT * FROM currency WHERE currency_code='$name'";
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);
			$grade_id=$row2['id'];
			
	  	}else{
		  $msg+=3;  
		  //MSK-000143-4 Connection problem. 
	  	}
	
	}
	
header("Location: view/currency.php?do=alert_from_insert&msg=$msg&grade=$grade_id");//MSK-000143-5

}
?>

