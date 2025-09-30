<?php
include_once('../controller/config.php');
/*$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
$email=$get_user['email'];*/
$username="";
if(isset($_GET["do"])&&($_GET["do"]=="update_booking")){

	$id=$_GET['id'];
	$name=$_GET['name']; 
	$start_date=$_GET['start_date'];
    $end_date=$_GET['end_date'];
	$type_id=$_GET['type_id'];

	$row=selectOne('booking_logs',['id'=>$id]);
	
	$id1=$row['id'];
	$name1=$row['name'];
	$start_date1=$row['start_date'];
	$end_date1=$row['end_date'];
	$type_id=$row['type_id'];

	
	$msg=0;//for alerts
	$id2="";
	$name2="";
	$start_date2="";
	$end_date2="";
	$type_id2="";

	if($id == $id1){//MSK-000143-U-1
//if($student_count != $student_count1 ){//MSK-000143-U-2

          $array=array('start_date'=>$start_date,'end_date'=>$end_date,'type_id'=>$type_id,'created_at'=>$timestamp,'index_number'=>$_GET['index_number']);
             
          $sql1 = update('booking_logs',$id,$array);
			if($sql1){
				$msg+=1;
				//MSK-000143-U-3 The record has been successfully updated in the database
	
				$sql2="SELECT * FROM booking_logs where id='$id'";	
				$result2=mysqli_query($conn,$sql2);
				$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-4
				
				$id2=$row2['id'];
				$name2=$row2['type'];
				$start_date2=$row2['start_date'];
				$end_date2=$row2['end_date'];
				$type_id2=$row2['type_id'];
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


$res=array($id2,$name2,$student_count2,$msg);
echo json_encode($res);//MSK-000143-U-13

}

if(isset($_GET["do"])&&($_GET["do"]=="slot_booking")){

	$id=$_GET['id']; 
	$start_date=$_GET['start_date'];
    $end_date=$_GET['end_date'];

	$row=selectOne('booking_logs',['id'=>$id]);
	
	$id1=$row['id'];
	
	$start_date1=$row['start_date'];
	$end_date1=$row['end_date'];
	$type_id=$row['type_id'];

	
	$msg=0;//for alerts
	$id2="";
	$name2="";
	$start_date2="";
	$end_date2="";
	$type_id2="";

	if($id == $id1){//MSK-000143-U-1
//if($student_count != $student_count1 ){//MSK-000143-U-2

          $array=array('start_date'=>$start_date,'end_date'=>$end_date,'type_id'=>$type_id,'created_at'=>$timestamp,'index_number'=>$_GET['index_number'],'type'=>1,'status'=>0);//status to check weather the slot has been used by the owner or not
             
          $sql1 = create('booking_slots',$array);
			if($sql1){
				
				$msg+=1;
				//MSK-000143-U-3 The record has been successfully updated in the database
	
				$sql2="SELECT * FROM booking_logs where id='$id'";	
				$result2=mysqli_query($conn,$sql2);
				$row2=mysqli_fetch_assoc($result2);//MSK-000143-U-4
				
				$id2=$row2['id'];
				$name2=$row2['type'];
				$start_date2=$row2['start_date'];
				$end_date2=$row2['end_date'];
				$type_id2=$row2['type_id'];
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


$res=array($id2,$name2,$msg);
echo json_encode($res);//MSK-000143-U-13

}
if(isset($_GET['do']) && $_GET['do']=="cancel_booking"){
	$id=$_GET['id'];
	$table_name=$_GET['table_name'];
	$page=$_GET["page"]; 
	$msg=0;//for alerts
$array=array('status'=>4);
	$sql=update('booking_logs',$id,$array);
	$sql=update('booking_slots',$id,$array);
	if($sql){
		$msg+=1; 
	}else{
		$msg+=2; 
	}
	
	if(isset($_GET['dashboard_booking'])){
		header('location:../view/subscriptions.php');
	  }else{
		$res=array($msg,$page);
		echo json_encode($res);//MSK-000128-Del
	  }


}
?>