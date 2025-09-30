<?php
include_once('../controller/config.php');

if(isset($_GET["do"])&&($_GET["do"]=="update_promotion")){

	$id=$_GET['id'];
	$name=$_GET['name'];
	$description=$_GET['description']; 
	$price=$_GET['price'];
    $index=$_GET['index']; 
	
	$sql="SELECT * FROM promotion_type where name='$name'";	
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	
	$id1=$row['id'];
	$name1=$row['name'];
	$admission_fee1=$row['description']; 
	$hall_charge1=$row['price']; 
	
	$msg=0;//for alerts
	$id2="";
	$name2="";
	$description2="";
	$price2="";
	
	if($name == $name1){
		if($id == $id1){
			if($description == $admission_fee1 && $price == $hall_charge1){
				$msg+=3;
				//MSK-000143-U-1 You didn't make any changes.:D
			}else{
				$sql1 = "update promotion_type set description='".$description."',price='".$price."',created_by='".$index."',created_at='".$timestamp."' where id='$id'";
		
				if(mysqli_query($conn,$sql1)){
					
					$msg+=1;
					//MSK-000143-U-4 The record has been successfully updated in the database.
						
					$sql2="SELECT * FROM promotion_type where id='$id'";	
					$result2=mysqli_query($conn,$sql2);
					$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
						
					$id2=$row2['id'];
					$name2=$row2['name'];
					$description2=$row2['description'];
					$price2=$row2['price'];
									
				}else{
					$msg+=2;
					//MSK-000143-U-6 Connection problem	
				}
				
			}	
		}else{
			$msg+=4;
			//MSK-000143-U-2 The promotion_type is duplicated
		}
	
	}else{//MSK-000143-U-3
				
		$sql1 = "update promotion_type set name='".$name."',description='".$description."',price='".$price."',created_by='".$index."',created_at='".$timestamp."' where id='$id'";
		
		if(mysqli_query($conn,$sql1)){
			
			$msg+=1;
			//MSK-000143-U-4 The record has been successfully updated in the database.
				
			$sql2="SELECT * FROM promotion_type where id='$id'";	
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
				
			$id2=$row2['id'];
			$name2=$row2['name'];
			$description2=$row2['description'];
			$price2=$row2['price'];
							
		}else{
			$msg+=2;
			//MSK-000143-U-6 Connection problem	
		}
	
	}

$res=array($id2,$name2,$description2,$price2,$msg);
echo json_encode($res);//MSK-000143-U-7

}
?>