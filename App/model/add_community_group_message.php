<?php
include_once('../controller/config.php');

//require '../../vendor/autoload.php';
//use Google\Cloud\Translate\V2\TranslateClient;
if(isset($_GET["do"])&&($_GET["do"]=="add_message")){
	include_once('../controller/config.php');
	$group_id = $_GET['group_id'];
	$user_index = $_GET['user_index'];
	$msg = $_GET['msg'];
	$user_type = $_GET['user_type'];
	$current_date=date("Y-m-d");
	$current_time=date("H:i:s");
	
	$alert=0;
	$msg_count=0;
	//dd($_GET);
	//Transalation
	$language='en';
	$lang="select * from community_chat_group_messages where group_id like '$group_id' ORDER BY id DESC  LIMIT 1 ";
		
			$result1_user_in_chat=mysqli_query($conn,$lang);
			$user_in_chat=mysqli_fetch_assoc($result1_user_in_chat);
			$user_index2=$user_in_chat['user_index'];
	$userLanguage=selectOne('user',['index_number'=>$user_index2]);
	if(!empty($userLanguage)){
		$table=$userLanguage['type'];
		$get_user_language=selectOne($table,['index_number'=>$user_index2]);
		$language=$get_user_language['language'];
	}
	
	$result['text']="";
	/*
	$translate = new TranslateClient([    
		'key' => 'AIzaSyCtBjE9D1o30yI_Ygn3ZCmN5lg30HIGjnE'
	]);
	
	// Translate text from english to french.
	$result = $translate->translate($msg, [
		'target' => $language
	]);
	
	echo $result['text'] . "\n";*/
	
	// Detect the language of a string.
	/*$result = $translate->detectLanguage('Greetings from Michigan!');
	
	echo $result['languageCode'] . "\n";
	
	// Get the languages supported for translation specifically for your target language.
	$languages = $translate->localizedLanguages([
		'target' => 'en'
	]);
	
	foreach ($languages as $language) {
		echo $language['name'] . "\n";
		echo $language['code'] . "\n";
	}
	
	// Get all languages supported for translation.
	$languages = $translate->languages();
	
	foreach ($languages as $language) {
		echo $language . "\n";
	}*/
	if(!empty($result['text'])){
		$msg=$result['text'];
	}
	//end of Transalation
	$sql="INSERT INTO community_chat_group_messages (	group_id, user_index,msg,user_type,date,time) 
     	  VALUES ( '".$group_id."','".$user_index."','".$msg."','".$user_type."','".$current_date."','".$current_time."')";
        //  dd($sql);
	if(mysqli_query($conn,$sql)){
		$alert+=1;
		//MSK-000143-U-4 The record has been successfully updated in the database.
		
		$sql1="SELECT count(id)
		 	   FROM community_chat_group_messages
		       WHERE user_index='$user_index' AND group_id='$group_id'";
			   
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		$msg_count=$row1['count(id)'];
		
		
	}else{
		$alert+=2;
		//MSK-000143-U-6 Connection problem	
	}
				
$res=array($alert,$group_id,$msg_count,$sql);
echo json_encode($res);//MSK-000143-U-7

}

if(isset($_POST["do"])&&($_POST["do"]=="upload_group_media")){
	include_once('controller/config.php');
//dd($_FILES);
	$group_id = $_POST['group_id'];
	$user_index = $_POST['user_index'];
	//$msg = $_POST['msg'];
	$user_type = $_POST['user_type'];
	$current_date=date("Y-m-d");
	$current_time=date("H:i:s");
	
	$alert=0;
	$msg_count=0;
	$lang="select * from community_chat_group_messages where group_id like '$group_id' ORDER BY id DESC  LIMIT 1 ";
	$result1_user_in_chat=mysqli_query($conn,$lang);
			$user_in_chat=mysqli_fetch_assoc($result1_user_in_chat);
			$user_index2=$user_in_chat['user_index'];
	$target_dir = "uploads/chat_media/";
	$name = basename($_FILES["msg"]["name"]);
	$size = $_FILES["msg"]["size"];
	$type = $_FILES["msg"]["type"];
	$tmpname = $_FILES["msg"]["tmp_name"];
	
	$max = 31457280;
	$extention = strtoupper(substr($name, strpos($name, ".")+ 1));
	$filename = date("Ymjhis");
//check the type of file 1for image 2 for pdf 3 for video 
	$file_path =  $target_dir.$filename.".".$extention;
	//dd($extention);
	$array=array("MP3","MP4","MOV","WMV","AVI","AVCHD","MKV","MPEG-2","WEBM","F4V");
	if(!in_array($extention,$array)){//
	//dd($name);
	if(move_uploaded_file($tmpname, $file_path)){
		$array2=array("JPEG","JPG","PNG","GIF","TIFF","AI","RAW");
		if(in_array($extention,$array2)){
			$sql="INSERT INTO community_chat_group_messages (	group_id, user_index,msg,user_type,_isread,date,time,media) 
     	  VALUES ( '".$group_id."','".$user_index."','".$file_path."','".$user_type."',0,'".$current_date."','".$current_time."','picture')";
		}
		else{
			$sql="INSERT INTO community_chat_group_messages (	group_id, user_index,msg,user_type,_isread,date,time,media) 
     	  VALUES ( '".$group_id."','".$user_index."','".$file_path."','".$user_type."','0','".$current_date."','".$current_time."','".$name."')";
		}
	if(mysqli_query($conn,$sql)){
		$alert+=1;
		//MSK-000143-U-4 The record has been successfully updated in the database.
		
		$sql1="SELECT count(id)
		 	   FROM community_chat_group_messages
		       WHERE user_index='$user_index' AND group_id='$group_id'";
			   
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		$msg_count=$row1['count(id)'];
		
		
	}else{
		$alert+=2;
		//MSK-000143-U-6 Connection problem	
	}
}else{
	$alert+=2;
		//MSK-000143-U-6 Connection problem	
}
}else{
	//dd($alert);
	$alert+=3;
		//MSK-000143-U-6 Videos not allowed
}	
//$res=array($alert,$group_id,$msg_count,$sql);	
if($user_type=="Teacher"){
	header("Location: view/my_friends2.php?do=alert_from_insert&msg=$alert&group_id=$group_id&msg_count=$msg_count&my_index=$user_index&my_type=$user_type&friend_index=$user_index2");//MSK-000143-5
}elseif($user_type=="Student"){
	header("Location: view/my_friends1.php?do=alert_from_insert&msg=$alert&group_id=$group_id&msg_count=$msg_count&my_index=$user_index&my_type=$user_type&friend_index=$user_index2");//MSK-000143-5
}else{
	header("Location: view/groups.php?do=alert_from_insert&msg=$alert&group_id=$group_id&msg_count=$msg_count&my_index=$user_index&my_type=$user_type&friend_index=$user_index2");//MSK-000143-5
}


}


if(isset($_POST["do"])&&($_POST["do"]=="add_group_message")){

	$my_index=$_POST["my_index"]; 
	$my_type=$_POST["my_type"];  
	$group_id=$_POST["group"];
	$message=$_POST["gmessage"]; 

	$date=date("Y-m-d");
	$time=date("h:i:s");
	$year=date("Y");
	
	$sql6="SELECT group_id FROM my_friends ORDER BY id DESC LIMIT 1;";
	$result6=mysqli_query($conn,$sql6);
	$row6=mysqli_fetch_assoc($result6);
	$group_id = $row6['group_id'];
	$group_id1 = $group_id + 1;
	
	$prefix="";
	$grade_id="";
	
	if(isset($_POST["checkbox"])){
		for($i=0;$i<count(($_POST["checkbox"]));$i++){
		
			$grade=$_POST["checkbox"][$i];
			
			$grade_id.=$prefix.$grade;
			$prefix=',';
	
		}
	}
	
	$msg=0;//for alerts
	
	
	
	$sql7="INSERT INTO group_message (group_id,message,sender_index,sender_type,group_id,grade,date,time) 
		   VALUES ('".$group_id1."','".$message."','".$my_index."','".$my_type."','".$group_id."','".$grade_id."','".$date."','".$time."')";
	
	if(mysqli_query($conn,$sql7)){
		$msg+=1;
	}else{
		$msg+=2;
	}		  
	

	if($group_id == 1){//All
		
		include_once('../controller/config.php');
		
		$sql="SELECT * FROM student";
		$result=mysqli_query($conn,$sql);
		if(mysqli_num_rows($result) > 0){
			while($row=mysqli_fetch_assoc($result)){
				$index_number=$row['index_number'];
				
				$sql1="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number."','Student','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql1);
				
			}
			
		}
	
		$sql2="SELECT * FROM teacher";
		$result2=mysqli_query($conn,$sql2);
		if(mysqli_num_rows($result2) > 0){
			while($row2=mysqli_fetch_assoc($result2)){
				$index_number2=$row2['index_number'];
				
				$sql3="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number2."','Teacher','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql3);
				
			}
			
		}
	
		$sql4="SELECT * FROM parents";
		$result4=mysqli_query($conn,$sql4);
		if(mysqli_num_rows($result4) > 0){
			while($row4=mysqli_fetch_assoc($result4)){
				$index_number4=$row4['index_number'];
				
				$sql5="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number4."','Parents','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql5);
				
			}
			
		}
	
	}

	if($group_id == 2){//All Teachers & Student
	
	include_once('../controller/config.php');
		
		$sql="SELECT * FROM student";
		$result=mysqli_query($conn,$sql);
		if(mysqli_num_rows($result) > 0){
			while($row=mysqli_fetch_assoc($result)){
				$index_number=$row['index_number'];
				
				$sql1="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number."','Student','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql1);
				
			}
			
		}
	
		$sql2="SELECT * FROM teacher";
		$result2=mysqli_query($conn,$sql2);
		if(mysqli_num_rows($result2) > 0){
			while($row2=mysqli_fetch_assoc($result2)){
				$index_number2=$row2['index_number'];
				
				$sql3="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number2."','Teacher','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql3);
				
			}
			
		}
	
	}	
		
	if($group_id == 3){//All Teachers & Specific Grades
	
		if(isset($_POST["checkbox"])){
			for($i=0;$i<count(($_POST["checkbox"]));$i++){
			
				$grade1=$_POST["checkbox"][$i];
				
				//grades tika wena wenama ganne ethakota for loop ekak athule meeka run wenna oone
				$sql="select student.index_number as std_index 
					  from student
					  inner join student_grade
					  on student.index_number=student_grade.index_number
					  where student_grade.year='$year' and student_grade.grade_id='$grade1'";
					  
				$result=mysqli_query($conn,$sql);
				if(mysqli_num_rows($result) > 0){
					while($row=mysqli_fetch_assoc($result)){
						$index_number=$row['std_index'];
						
						$sql1="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
							   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number."','Student','".$message."','".$date."','".$time."',0)";
					  
						mysqli_query($conn,$sql1);
						
					}
					
				}	
				
			}//end of the for loop
		
		}//if isset
		
		
		$sql2="SELECT * FROM teacher";
		$result2=mysqli_query($conn,$sql2);
		if(mysqli_num_rows($result2) > 0){
			while($row2=mysqli_fetch_assoc($result2)){
				$index_number2=$row2['index_number'];
				
				$sql3="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number2."','Teacher','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql3);
				
			}
			
		}
		
	}//All Teachers & Specific Grades		

	if($group_id == 4){//Only Specific Grades
	
		if(isset($_POST["checkbox"])){
			for($i=0;$i<count(($_POST["checkbox"]));$i++){
			
				$grade1=$_POST["checkbox"][$i];
				
				//grades tika wena wenama ganne ethakota for loop ekak athule meeka run wenna oone
				$sql="select student.index_number as std_index 
					  from student
					  inner join student_grade
					  on student.index_number=student_grade.index_number
					  where student_grade.year='$year' and student_grade.grade_id='$grade1'";
					  
				$result=mysqli_query($conn,$sql);
				if(mysqli_num_rows($result) > 0){
					while($row=mysqli_fetch_assoc($result)){
						$index_number=$row['std_index'];
						
						$sql1="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
							   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number."','Student','".$message."','".$date."','".$time."',0)";
					  
						mysqli_query($conn,$sql1);
						
					}
					
				}	
				
			}
		
		}
		
	}//Only Specific Grades	
	
	if($group_id == 5){//Only Teachers
		
		$sql2="SELECT * FROM teacher";
		$result2=mysqli_query($conn,$sql2);
		if(mysqli_num_rows($result2) > 0){
			while($row2=mysqli_fetch_assoc($result2)){
				$index_number2=$row2['index_number'];
				
				$sql3="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number2."','Teacher','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql3);
				
			}
			
		}
		
	}

	if($group_id == 6){//Only Students
	
		$sql="SELECT * FROM student";
		$result=mysqli_query($conn,$sql);
		if(mysqli_num_rows($result) > 0){
			while($row=mysqli_fetch_assoc($result)){
				$index_number=$row['index_number'];
				
				$sql1="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number."','Student','".$message."','".$date."','".$time."',0)";
			  
				mysqli_query($conn,$sql1);
				
			}
			
		}	
			
	}

	if($group_id == 7){//Only Parents
		
		$sql4="SELECT * FROM parents";
		$result4=mysqli_query($conn,$sql4);
		if(mysqli_num_rows($result4) > 0){
			while($row4=mysqli_fetch_assoc($result4)){
				$index_number4=$row4['index_number'];
				
				$sql5="INSERT INTO chat (group_id,sender_index,sender_type,receiver_index,receiver_type,msg,date,time,_isread) 
					   VALUES ('".$group_id1."','".$my_index."','".$my_type."','".$index_number4."','Parents','".$message."','".$date."','".$time."',0)";;
			  
				mysqli_query($conn,$sql5);
				
			}
			
		}
		
		
	}

	if($my_type == "Admin"){
		header("Location: view/group_message.php?do=alert_from_insert&msg=$msg");//MSK-000143-5	
	}
	
	if($my_type == "Teacher"){
		//header("Location: view/my_events2.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
	}

}

?>