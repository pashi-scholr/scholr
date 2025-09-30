<?php
include_once('../controller/config.php');

if(isset($_GET["do"])&&($_GET["do"]=="update_venue")){

	$id=$_GET['id'];
	$name=$_GET['name']; 
	$address=$_GET['venue_address'];
    $student_count=$_GET['student_count'];
    $status=$_GET['status'];
	$currency="ZAR";
	if($_GET['currency'] != ''){
		$currency=$_GET['currency'];
	}
	 
	$price=0.00;
	if(!empty($_GET['price'])){
		$price=$_GET['price'];
	}
	//$price=$_GET['price'];
    $index_number=$_GET['index_number'];
	$approved_status=$_GET['approved_status'];
	
	$row=selectOne('venue',['id'=>$id]);
	
	$id1=$row['id'];
	$name1=$row['name'];
	$adrress1=$row['venue_address'];
	$student_count1=$row['student_count'];

	$msg=0;//for alerts
	$id2="";
	$name2="";
	$address2="";
	$student_count2="";

	if($id == $id1){//MSK-000143-U-1
if(isset($_GET['facilities'])){
    $facilities = json_decode($_GET['facilities'], true);
    $_POST['facilities'] = json_encode(array_map('intval', $facilities));
}

//if($student_count != $student_count1 ){//MSK-000143-U-2
             $array=array('name'=>$name,'venue_address'=>$address,'student_count'=>$student_count,'status'=>$status,'created_at'=>$timestamp,'index_number'=>$index_number,'price'=>$price,'currency'=>$currency,'approved_status'=>$approved_status,'facilities'=>$_GET['facilities']);
             
			$sql1 = update('venue',$id,$array);
			
			if($sql1){
				
				$msg+=1;
				//MSK-000143-U-3 The record has been successfully updated in the database
	
				$sql2="SELECT * FROM venue where id='$id'";	
				$result2=mysqli_query($conn,$sql2);
				$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-4
				
				$id2=$row2['id'];
                $name2=$row2['name'];
                $address2=$row2['venue_address'];
                $student_count2=$row2['student_count'];
				$status2=$row2['status'];

	
			}else{
				$msg+=2;
				//MSK-000143-U-5 Connection problem
			}
			
	/*	}else{	
			$msg+=3;
			//MSK-000143-U-6 You didn't make any changes.:D
		}*/
	
	}	

$res=array($id2,$name2,$address2,$student_count2,$msg);
echo json_encode($res);//MSK-000143-U-13

}
?>