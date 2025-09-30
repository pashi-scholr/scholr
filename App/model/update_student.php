<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="update_student")){

	$std_index=$_POST['std_index'];
	$grade_id=$_POST['grade_id'];
	$reg_year=date("Y");
	$reg_month=date("F");
	$reg_date=date("Y-m-d");
	
	$full_name=$_POST['full_name']; 
	$i_name=$_POST['i_name']; 
	$address=$_POST['address']; 
	$gender=$_POST['gender']; 
	$phone=$_POST['phone']; 
	$email=$_POST['email'];
	$b_date = $_POST["b_date"];
	
	$g_full_name = $_POST["g_full_name"];
	$g_i_name= $_POST["g_i_name"];
	$g_gender = $_POST["g_gender"];
	$g_address = $_POST["g_address"];
	$g_phone = $_POST["g_phone"];
	$g_email = $_POST["g_email"];
	$g_b_date = $_POST["g_b_date"];
		
	$target_dir = "uploads/";
	
	$name = basename($_FILES["fileToUpload"]["name"]);
	$size = $_FILES["fileToUpload"]["size"];
	$type = $_FILES["fileToUpload"]["type"];
	$tmpname = $_FILES["fileToUpload"]["tmp_name"];

	$max = 31457280;
	$extention = strtolower(substr($name, strpos($name, ".")+ 1));
	$filename = date("Ymjhis");
	
	//Guardian Details
	$name1 = basename($_FILES["g_fileToUpload"]["name"]);
	$size1 = $_FILES["g_fileToUpload"]["size"];
	$type1 = $_FILES["g_fileToUpload"]["type"];
	$tmpname1 = $_FILES["g_fileToUpload"]["tmp_name"];

	$max1 = 31457280;
	$extention1 = strtolower(substr($name1, strpos($name1, ".")+ 1));
	$filename1 = date("Ymjhis")+1;
 
	$msg=0;//for alerts
	$g_msg=0;
	$image_path = $target_dir.$filename.".".$extention; 
	$g_image_path =  $target_dir.$filename1.".".$extention1;
	
	if(!$name){
		
		$sql = "update student set full_name='".$full_name."',i_name='".$i_name."',address='".$address."',gender='".$gender."',phone='".$phone."' ,email='".$email."',b_date='".$b_date."' where index_number='$std_index'";
	
		if(mysqli_query($conn,$sql)){
			$msg+=1; 
			//MSK-000143-U-8 The record has been successfully updated into the database
		}else{
			$msg+=2; 
			//MSK-000143-U-9 Connection problem
		}
	}else{
		if(move_uploaded_file($tmpname, $image_path)){
			$sql = "update student set full_name='".$full_name."',i_name='".$i_name."',address='".$address."',gender='".$gender."',phone='".$phone."' ,email='".$email."',image_name='".$image_path."',b_date='".$b_date."' where index_number='$std_index'";
	
			if(mysqli_query($conn,$sql)){
				
				$msg+=1; 
				//MSK-000143-U-8 The record has been successfully updated into the database
			}else{
				$msg+=2; 
				//MSK-000143-U-9 Connection problem
			}
		}
		
	}
	$parent_lookup=selectOne('parents',['email'=>$g_email]);
	if(!empty($parent_lookup)){
		$students=$parent_lookup['my_son_index'];
		$check_student=explode(",",$students);
	    if(in_array($std_index,$check_student)){
			if(!$name1){
				$sql1 = "update parents set full_name='".$g_full_name."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
				
				if(mysqli_query($conn,$sql1)){
					   
				   $msg+=1; 
				   //MSK-000143-U-8 The record has been successfully updated into the database
			   }else{
				   $msg+=2; 
				   //MSK-000143-U-9 Connection problem
			   }
		   
		   }else{
			   if(move_uploaded_file($tmpname1, $g_image_path)){
				   
					$sql1 = "update parents set full_name='".$g_full_name."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',image_name='".$g_image_path."',b_date='".$g_b_date."' where my_son_index ='".$students."'";
					
					if(mysqli_query($conn,$sql1)){
					   
				   $msg+=1; 
				   //MSK-000143-U-8 The record has been successfully updated into the database
			   }else{
				   $msg+=2; 
				   //MSK-000143-U-9 Connection problem
			   }
					
			   }
		   }
		}else{
			//student not available but parent already exist with other students
			if(!$name1){
				$students_string=$students.",".$std_index;
				$sql1 = "update parents set full_name='".$g_full_name."',my_son_index='".$students_string."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
				
				if(mysqli_query($conn,$sql1)){
					   
				   $msg+=1; 
				   //MSK-000143-U-8 The record has been successfully updated into the database
			   }else{
				   $msg+=2; 
				   //MSK-000143-U-9 Connection problem
			   }
		   
		   }else{
			   if(move_uploaded_file($tmpname1, $g_image_path)){
				   
					$sql1 = "update parents set full_name='".$g_full_name."',my_son_index='".$students_string."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',image_name='".$g_image_path."',b_date='".$g_b_date."' where my_son_index ='".$students."'";
					
					if(mysqli_query($conn,$sql1)){
					   
				   $msg+=1; 
				   //MSK-000143-U-8 The record has been successfully updated into the database
			   }else{
				   $msg+=2; 
				   //MSK-000143-U-9 Connection problem
			   }
					
			   }
		   } 
		}
	}else{
		//Insert Parents-------------------------------------------------------------------------------------------------------------
		$index_number=$std_index;
		$index_number4="";
		$email5="";
	$g_index_number=rand(10000000,99999999);
	$sql4="SELECT * FROM parents where index_number='$g_index_number'";	
	$result4=mysqli_query($conn,$sql4);
	$row4=mysqli_fetch_assoc($result4);
	$index_number4=$row4['index_number'];
	
	$sql5="SELECT * FROM parents where email='$g_email'";	
	$result5=mysqli_query($conn,$sql5);
	$row5=mysqli_fetch_assoc($result5);
	$email5=$row5['email'];
	
	if($g_index_number == $index_number4 ){
		//MSK-000143-1 The index number is duplicated.
		$g_index_number=rand(10000000,99999999);
		
		if($g_email == $email5){
			//MSK-000143-2 Both index number and email duplicate.
			$g_msg+=3; //(Note: msg value is not equel to 3, its value is 1+=3 -> 1+3 = 4 :D)
		}

	}else if($g_email == $email5){
		//MSK-000143-3 Only email address duplicates.
		$g_msg+=5;
		
	}else{
		//MSK-000143-4
		if(($extention1 == "jpg" || $extention1 == "jpeg" || $extention1 == "png") && $size1 < $max1){//This line is not needed, bcz we checked it before.
			if(move_uploaded_file($tmpname1, $g_image_path)){				
				//MSK-000143-5	

				$sql6 = "INSERT INTO parents (index_number,my_son_index,full_name,i_name,gender,address,phone,email,image_name,reg_year,reg_month,reg_date,b_date)
			             VALUES ('".$g_index_number."','".$index_number."','".$g_full_name."','".$g_i_name."','".$g_gender."','".$g_address."','".$g_phone."','".$g_email."','".$g_image_path."','".$reg_year."','".$reg_month."','".$reg_date."','".$g_b_date."')";
				if(mysqli_query($conn,$sql6)){
					$msg+=1; 
					$type="Password";
	function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
	
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[random_int(0, $charactersLength - 1)];
		}
	
		return $randomString;
	}
	//$type="Parent";
	$password1=generateRandomString(8);
	$password=password_hash($password1, PASSWORD_DEFAULT);
	 $g_email=$g_email;
	 $username=$g_full_name;
	 $generated_code=$password;
	 $email=$g_email;
	 $sendmail= sendMail($username,$generated_code,$g_email,$type);
					//MSK-000143-6 The record has been successfully inserted into the database.
					$sql7= "INSERT INTO user (index_number,email,password,type,status)
			                VALUES ('".$g_index_number."','".$g_email."','".$password."','Parents','Active')";
					mysqli_query($conn,$sql7);
				}else{
					$g_msg+=3;  
					//MSK-000143-7 Connection problem.
				}
				
			}else{
				//MSK-000143-8 If there aren't any folder - "uploads"
				$g_msg+=6; 
			}
		}else{
			//you can do anything when image type or size have a problem, but we have checked it before submit the form. 
			//And you need to know, how to check that using PHP
		}
	
	}
	}


	
	if(isset($_POST["showPage"])&&($_POST["showPage"]=="all_student")){
	
		header("Location: view/all_student.php?do=alert_from_update&msg=$msg&grade=$grade_id");//MSK-000143-U-23			
	}
	
	if(isset($_POST["showPage"])&&($_POST["showPage"]=="my_student")){
	
		header("Location: view/my_student.php?do=alert_from_update&msg=$msg&grade=$grade_id");//MSK-000143-U-23			
		
	}


		
}
if(isset($_GET['update_staty456us'])){
$index_student=$_GET['index'];
$page=$_GET['page'];
$status=$_GET['update_status'];
$msg=0;

$get_user=selectOne('user',['index_number'=>$index_student]);
if(!empty($get_user)){
	$user_id=$get_user['id'];
	$done=update('user',$user_id,['status'=>$status]);
	if($done){

		$msg+=1;
		
	}else{
		$msg+=2; 
	}
}else{
	$get_student=selectOne('student',['index_number'=>$index_student]);
     $email=$get_student['email'];
	 $name=$get_student['full_name'];
	 $type="Password";
	function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
	
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[random_int(0, $charactersLength - 1)];
		}
	
		return $randomString;
	}
	$password1=generateRandomString(8);
	$password=password_hash($password1, PASSWORD_DEFAULT);
	 $email=$email;
	 $username=$name;
	 $generated_code=$password;
	 $sendmail= sendMail($username,$generated_code,$email,$type);
	//dd($sendmail);
	$array=array('index_number'=>$index_student,'email'=>$email,'password'=>$password,'type'=>'Student','status'=>$status);
	$done=create('user',$array);
	$_POST['user_password']="true";
	$_POST['email']=$email;
    $_POST['full_name']=$name;
     $_POST['account_type']=$type;
	 if($done){
		$msg+=1;
		
	}else{
		$msg+=2; 
	}
	 
	
}		
//MSK-000143-U-4 The record has been successfully updated in the database

	$res=array($msg,$page,$done);
	echo json_encode($res);//MSK-000128-Del
}
