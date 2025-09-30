<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_booking")){

	$name=$_POST["type"]; 
	$student_count=$_POST["type_id"]; 
    $start_date=$_POST["start_date"];
    $_POST['created_at']=$timestamp;
    $_POST['index_number']= $_SESSION['index_number'];//$_SESSION["index_number"]; to change with nemunhu ari logged in
    $_POST['status']=0;
	$get_value=selectOne('venue',['name'=>$_POST["type"],'venue_address'=>$_POST['type_id']]);
	if(!empty($get_value)){
		$_POST['type']=1;
		$_POST["type_id"]=$get_value['id'];
	}
	else{
		$get_value=selectOne('class_room',['name'=>$_POST["type"],]);
	}
    unset($_POST['do']);
	
	$msg=0;//for alerts
      //dd($_POST);
		//MSK-000143-2
		$sql=create('booking_logs',$_POST);
	  
			  if($sql){
				//$array=array('start_date'=>$start_date,'end_date'=>$_POST["end_date"],'type_id'=>$_POST["type_id"],'created_at'=>$timestamp,'index_number'=>$_POST['index_number'],'type'=>1,'status'=>0);//status to check weather the slot has been used by the owner or not
				//$sql1 = create('booking_slots',$array);
				$msg+=2;  
				//MSK-000143-3 The record has been successfully inserted into the database.
			  }else{
				$msg+=3;  
				//MSK-000143-4 Connection problem.	
			  }

header("Location: view/booking_logs.php?do=alert_from_insert&msg=$msg");//MSK-000143-5

}
?>

