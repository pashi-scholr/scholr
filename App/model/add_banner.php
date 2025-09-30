<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_banner")){
	$name=$_POST["name"]; 
	unset($_POST['do']);
	//dd($_FILES);
	$sql1="SELECT * FROM banner where name='$name'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$get_banner_creator_type=selectOne('user',['index_number'=>$_POST['index_number']]);

	$name1=$row1['name'];
	$msg=0;//for alerts
	
	if($name == $name1){
		$msg+=1;
		//MSK-000143-1 The Subject name is duplicated.;	
	}else{
         
		//image file
		$target_dir = "uploads/";
		$name = basename($_FILES["image"]["name"]);
		$size = $_FILES["image"]["size"];
		$type = $_FILES["image"]["type"];
		$tmpname = $_FILES["image"]["tmp_name"];
	
		$max = 31457280;
		$extention = strtolower(substr($name, strpos($name, ".")+ 1));
		$filename = date("Ymjhis")."_".$name."_".random_int(1000,9999);

			
	/*video file
	$name1 = basename($_FILES["video"]["name"]);
	$size1 = $_FILES["video"]["size"];
	$type1 = $_FILES["video"]["type"];
	$tmpname1 = $_FILES["video"]["tmp_name"];

	$max1 = 31457280;
	$extention1 = strtolower(substr($name1, strpos($name1, ".")+ 1));
	$filename1 = date("Ymjhis")."_".$name1."_".random_int(1000,9999);
	*/
	$msg=0;//for alerts 
	$v_msg=0;//for alerts
	$b_msg=0;//for alerts
	$image_path =  $target_dir.$filename.".".$extention;
	$video_path = 0;
//dd($image_path);
$one[]='';
	if(($extention!="jpg" || $extention!="jpeg" || $extention!="png") && $size > $max && !empty($_FILES['image'])){
         $one[]="image_error";
	}
 
	 //if($_POST['course_type']=="Instant"){
	 if($one){
		if(move_uploaded_file($tmpname, $image_path)){				
			//MSK-000143-5	
           // dd($one);
                 $array=array('name'=>$_POST['name'],'created_by'=>$_POST['index_number'],'video'=>$video_path,'image'=>$image_path,'status'=>0,'created_at'=>$timestamp,'hyper_link'=>$_POST['hyper_link']);
				 		//MSK-000143-2
                       // dd($array);
		$sql=create('banner',$array);
	  
		if($sql){
		   $msg+=2;  
		   //MSK-000143-3 The record has been successfully inserted into the database.
		 }else{
		   $msg+=3;  
			 //MSK-000143-4 Connection problem.	
		 }
			
	 }

	
	}else{
		$image_path = "";
		$video_path = "";
			//MSK-000143-5	
            $array=array('name'=>$_POST['name'],'created_by'=>$_POST['index_number'],'video'=>$video_path,'image'=>$image_path,'status'=>0,'created_at'=>$timestamp,'hyper_link'=>$_POST['hyper_link']);
            //MSK-000143-2
         //   dd($_POST);
$sql=create('banner',$array);
if($sql){
$msg+=2;  
//MSK-000143-3 The record has been successfully inserted into the database.
}else{
$msg+=3;  
//MSK-000143-4 Connection problem.	
}
	}
	header("Location: view/banners.php?do=alert_from_insert&msg=$msg&c=$sql");//MSK-000143-5
//}
//else{
//	header("Location: view/preview.php?do=course_creation&name=".$_POST['name']."&index_number=".$_SESSION['index_number']."&description=".$_POST['description']."&video=".$video_path."&image=".$image_path."&book=".$e_book_path."&status=0&price=".$_POST['price']."&course_type=".$_POST['course_type']."&created_at=".$timestamp);//MSK-000143-5
//}

}
}
