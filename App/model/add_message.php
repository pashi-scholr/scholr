<?php
//require '../../vendor/autoload.php';
//use Google\Cloud\Translate\V2\TranslateClient;
if(isset($_GET["do"])&&($_GET["do"]=="add_message")){
	include_once('../controller/config.php');
	$conversation_id = $_GET['conversation_id'];
	$user_index = $_GET['user_index'];
	$msg = $_GET['msg'];
	$user_type = $_GET['user_type'];
	$current_date=date("Y-m-d");
	$current_time=date("H:i:s");
	
	$alert=0;
	$msg_count=0;
	
	//Transalation
	$language='en';
	$lang="select * from online_chat where user_index not like '$user_index' and conversation_id like '$conversation_id' ORDER BY id DESC  LIMIT 1 ";
		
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
	$sql="INSERT INTO online_chat (	conversation_id, user_index,msg,user_type,date,time) 
     	  VALUES ( '".$conversation_id."','".$user_index."','".$msg."','".$user_type."','".$current_date."','".$current_time."')";
	if(mysqli_query($conn,$sql)){
		$alert+=1;
		//MSK-000143-U-4 The record has been successfully updated in the database.
		
		$sql1="SELECT count(id)
		 	   FROM online_chat
		       WHERE user_index='$user_index' AND conversation_id='$conversation_id'";
			   
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		$msg_count=$row1['count(id)'];
		
		
	}else{
		$alert+=2;
		//MSK-000143-U-6 Connection problem	
	}
				
$res=array($alert,$conversation_id,$msg_count,$sql);
echo json_encode($res);//MSK-000143-U-7

}

if(isset($_POST["do"])&&($_POST["do"]=="upload_media")){
	include_once('controller/config.php');
//dd($_FILES);
	$conversation_id = $_POST['conversation_id'];
	//dd($conversation_id);
	$user_index = $_POST['user_index'];
	//$msg = $_POST['msg'];
	$user_type = $_POST['user_type'];
	$current_date=date("Y-m-d");
	$current_time=date("H:i:s");
	
	$alert=0;
	$msg_count=0;
	$lang="select * from online_chat where user_index not like '$user_index' and conversation_id like '$conversation_id' ORDER BY id DESC  LIMIT 1 ";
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
			$sql="INSERT INTO online_chat (	conversation_id, user_index,msg,user_type,_isread,date,time,media) 
     	  VALUES ( '".$conversation_id."','".$user_index."','".$file_path."','".$user_type."',0,'".$current_date."','".$current_time."','picture')";
		}
		else{
			$sql="INSERT INTO online_chat (	conversation_id, user_index,msg,user_type,_isread,date,time,media) 
     	  VALUES ( '".$conversation_id."','".$user_index."','".$file_path."','".$user_type."','0','".$current_date."','".$current_time."','".$name."')";
		}
	if(mysqli_query($conn,$sql)){
		$alert+=1;
		//MSK-000143-U-4 The record has been successfully updated in the database.
		
		$sql1="SELECT count(id)
		 	   FROM online_chat
		       WHERE user_index='$user_index' AND conversation_id='$conversation_id'";
			   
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
//$res=array($alert,$conversation_id,$msg_count,$sql);	
if($user_type=="Teacher"){
	header("Location: view/my_friends2.php");//MSK-000143-5
}elseif($user_type=="Student"){
	header("Location: view/my_friends1.php");//MSK-000143-5
}elseif($user_type=="Admin"){
	header("Location: view/my_friends.php");//MSK-000143-5
}


}
