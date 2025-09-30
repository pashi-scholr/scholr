<?php
include_once('../controller/config.php');

if(isset($_GET["do"])&&($_GET["do"]=="update_commission")){
//dd($_GET);
	$id=$_GET['id'];
	$commission_type=$_GET['commission_type'];
	$percentage_commission=$_GET['percentage_commission']; 
	$base_price=$_GET['base_price'];
    $minutes=$_GET['minutes'];  
    $index=$_GET['index'];
	
	$sql="SELECT * FROM commission_settings where commission_type='$commission_type'";	
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	
	$id1=$row['id'];
	$commission_type1=$row['commission_type'];
	$percentage_commission1=$row['percentage_commission']; 
	$base_price1=$row['base_price']; 
    $minutes1=$row['minutes']; 
	
	$msg=0;//for alerts
	$id2="";
	$commission_type2="";
	$percentage_commission2="";
	$base_price2="";
	$currency2="";
	if($commission_type == $commission_type1){
		//if($id == $id1){
			if($percentage_commission == $percentage_commission1 && $base_price == $base_price1 && $minutes==$minutes1){
				$msg+=3;
				//MSK-000143-U-1 You didn't make any changes.:D
			}else{
				$sql1 = "update commission_settings set percentage_commission='".$percentage_commission."',base_price='".$base_price."',minutes='".$minutes."',created_by='".$index."',created_at='".$timestamp."' where id='$id'";
		
				if(mysqli_query($conn,$sql1)){
					
					$msg+=1;
					//MSK-000143-U-4 The record has been successfully updated in the database.
						
					$sql2="SELECT * FROM commission_settings where id='$id'";	
					$result2=mysqli_query($conn,$sql2);
					$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
						
					$id2=$row2['id'];
					$commission_type2=$row2['commission_type'];
					$percentage_commission2=$row2['percentage_commission'];
					$base_price2=$row2['base_price'];
                    $minutes2=$row2['minutes'];
									
				}else{
					$msg+=2;
					//MSK-000143-U-6 Connection problem	
				}
				
			}	
	/*	}else{
			$msg+=4;
			//MSK-000143-U-2 The commission_settings is duplicated
		}*/
	
	}else{//MSK-000143-U-3
				
		$sql1 = "update commission_settings set percentage_commission='".$percentage_commission."',base_price='".$base_price."',minutes='".$minutes."',created_by='".$index."',created_at='".$timestamp."' where id='$id'";
		
		
		if(mysqli_query($conn,$sql1)){
			
			$msg+=1;
			//MSK-000143-U-4 The record has been successfully updated in the database.
				
			$sql2="SELECT * FROM commission_settings where id='$id'";	
			$result2=mysqli_query($conn,$sql2);
			$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-5
				
			$id2=$row2['id'];
			$commission_type2=$row2['commission_type'];
			$percentage_commission2=$row2['percentage_commission'];
			$base_price2=$row2['base_price'];
            $minutes2=$row2['minutes'];
			$currency2=$row2['currency'];
							
		}else{
			$msg+=2;
			//MSK-000143-U-6 Connection problem	
		}
	
	}

$res=array($id2,$commission_type2,$percentage_commission2,$base_price2,$minutes2,$index,$msg,$currency2);
//dd($res);
echo json_encode($res);//MSK-000143-U-7

}
