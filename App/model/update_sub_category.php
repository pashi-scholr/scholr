<?php
include_once('../controller/config.php');

if(isset($_GET["do"])&&($_GET["do"]=="update_sub_category")){


//dd($_GET);
	$id=$_GET['id'];
	$name=$_GET['name'];
	$sub_category_name=$_GET['sub_category_name']; 
	$index_number=$_GET['index_number']; 
	
	$sql="SELECT * FROM subject_sub_categories where id='$id'";	
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	
	$id1=$row['id'];
	$name1=$row['category_id'];
	$sub_category_name1=$row['sub_category_name']; 
	$index_number1=$row['index_number']; 
	
	$msg=0;//for alerts
	$id2="";
	$name2="";
	$sub_category_name2="";
	$index_number2="";
	
	if($name == $name1){
		if($id == $id1){
			if($sub_category_name == $sub_category_name1 && $name == $name1){
				$msg+=3;
				//MSK-000143-U-1 You didn't make any changes.:D
			}else{
				$sql1 = "update subject_sub_categories set sub_category_name='".$sub_category_name."',index_number='".$index_number."',category_id='".$name."',created_at='".$timestamp."' where id='$id'";
		
				if(mysqli_query($conn,$sql1)){
					
					$msg+=1;
					//MSK-000143-U-4 The record has been successfully updated in the database.
						
					$sql2="SELECT * FROM subject_sub_categories where id='$id'";	
					$result2=mysqli_query($conn,$sql2);
					$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
						
					$id2=$row2['id'];
					$name2=$row2['name'];
					$sub_category_name2=$row2['sub_category_name'];
					$index_number2=$row2['index_number'];
									
				}else{
					$msg+=2;
					//MSK-000143-U-6 Connection problem	
				}
				
			}	
		}else{
			$msg+=4;
			//MSK-000143-U-2 The subject_sub_categories is duplicated
		}
	
	}else{//MSK-000143-U-3
				
		$sql1 = "update subject_sub_categories set category_id='".$name."',sub_category_name='".$sub_category_name."',index_number='".$index_number."' where id='$id'";
		
		if(mysqli_query($conn,$sql1)){
			
			$msg+=1;
			//MSK-000143-U-4 The record has been successfully updated in the database.
				
			$sql2="SELECT * FROM subject_sub_categories where id='$id'";	
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
				
			$id2=$row2['id'];
			$name2=$row2['name'];
			$sub_category_name2=$row2['sub_category_name'];
			$index_number2=$row2['index_number'];
							
		}else{
			$msg+=2;
			//MSK-000143-U-6 Connection problem	
		}
	
	}

$res=array($id2,$name2,$sub_category_name2,$index_number2,$msg);
echo json_encode($res);//MSK-000143-U-7

}
?>