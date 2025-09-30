<?php
ob_start();
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_institution")){

	$index_number=rand(100000,999999);
	$full_name = $_POST["full_name"];
	$i_name= $_POST["i_name"];
	$address = $_POST["address"];
	$phone = $_POST["phone"];
	$email = $_POST["email"];
	
	$current_date=date("Y-m-d");
	
	$target_dir = "uploads/intitution/";
	$name = basename($_FILES["fileToUpload"]["name"]);
	$size = $_FILES["fileToUpload"]["size"];
	$type = $_FILES["fileToUpload"]["type"];
	$tmpname = $_FILES["fileToUpload"]["tmp_name"];
	
	$max = 31457280;
	$extention = strtolower(substr($name, strpos($name, ".")+ 1));
	$filename = date("Ymjhis");
	
	$sql1="SELECT * FROM institution where index_number='$index_number'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$index_number1=$row1['index_number'];
	
	$sql2="SELECT * FROM institution where email='$email'";	
	$result2=mysqli_query($conn,$sql2);
	$row2=mysqli_fetch_assoc($result2);
	$email2=$row2['email'];
	
	$msg=0;//for alerts
	$image_path =  $target_dir.$filename.".".$extention;

	if($index_number == $index_number1 ){
		//MSK-000143-1 The index number is duplicated.
		$msg+=1;
		
		if($email == $email2){
			//MSK-000143-2 Both index number and email duplicate. 
			$msg+=3; //(Note: msg value is not equel to 3, its value is 1+=3 -> 1+3 = 4 :D)
		}

	}else if($email == $email2){
		
		//MSK-000143-3 Only email address duplicates.
		$msg+=5;
		
	}else{
		//MSK-000143-4
	 	if(($extention == "jpg" || $extention == "jpeg" || $extention == "png" || $extention == "jfif" || $extention == "webp") && $size < $max){//This line is not needed, bcz we checked it before.    																					
		 	if(move_uploaded_file($tmpname, $image_path)){
				//MSK-000143-5	
				
				$sql = "INSERT INTO institution (index_number,full_name,i_name,address,phone,email,image_name,reg_date,status)
			            VALUES ('".$index_number."','".$full_name."','".$i_name."','".$address."','".$phone."','".$email."','".$image_path.                        "','".$current_date."','Active')";
				if(mysqli_query($conn,$sql)){
					$msg+=2;  
					//MSK-000143-6 The record has been successfully inserted into the database.
				}else{
					$msg+=3;  
					//MSK-000143-7 Connection problem.
				}
	
			}else{
				//MSK-000143-8 If there aren't any folder - "uploads"
				$msg+=6;  
			}

		}else{
			//you can do anything when image type or size have a problem, but we have checked it before submit the form. 
			//And you need to know, how to check that using PHP
			$msg+=3;  
					//MSK-000143-7 Connection problem.
		}
	}
	header("Location: view/institution.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}



if(isset($_POST["do"])&&($_POST["do"]=="add_institution_user")){

	$index_number=rand(1000000,9999999);
	$full_name = $_POST["full_name"];
	$i_name= $_POST["i_name"];
	$address = $_POST["address"];
	$phone = $_POST["phone"];
	$email = $_POST["email"];
    $institution=$_POST['institution'];
	//dd($_POST);
	$current_date=date("Y-m-d");
	
	$target_dir = "uploads/";
	$name = basename($_FILES["fileToUpload"]["name"]);
	$size = $_FILES["fileToUpload"]["size"];
	$type = $_FILES["fileToUpload"]["type"];
	$tmpname = $_FILES["fileToUpload"]["tmp_name"];
	
	$max = 31457280;
	$extention = strtolower(substr($name, strpos($name, ".")+ 1));
	$filename = date("Ymjhis");
	
	$sql1="SELECT * FROM institution_user where index_number='$index_number'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$index_number1=$row1['index_number'];
	
	$sql2="SELECT * FROM institution_user where email='$email'";	
	$result2=mysqli_query($conn,$sql2);
	$row2=mysqli_fetch_assoc($result2);
	$email2=$row2['email'];

	$sql3="SELECT * FROM user where email='$email'";	
	$result3=mysqli_query($conn,$sql3);
	$row3=mysqli_fetch_assoc($result3);
	$email3=$row3['email'];
	
	$msg=0;//for alerts
	$image_path =  $target_dir.$filename.".".$extention;

	if($index_number == $index_number1 ){
		//MSK-000143-1 The index number is duplicated.
		$msg+=1;
		
		if($email == $email2){
			//MSK-000143-2 Both index number and email duplicate. 
			$msg+=3; //(Note: msg value is not equel to 3, its value is 1+=3 -> 1+3 = 4 :D)
		}

	}else if($email == $email2){
		
		//MSK-000143-3 Only email address duplicates.
		$msg+=5;
		
	}else if(!empty($email3)){
		
		//MSK-000143-3 Only email address duplicates.
		$msg+=5;
		
	}else{
		//MSK-000143-4
	 	if(($extention == "jpg" || $extention == "jpeg" || $extention == "png") && $size < $max){//This line is not needed, bcz we checked it before.    																					
		 	if(move_uploaded_file($tmpname, $image_path)){
				//MSK-000143-5	
				
				$sql = "INSERT INTO institution_user (index_number,full_name,i_name,address,phone,email,image_name,reg_date,status,institution)
			            VALUES ('".$index_number."','".$full_name."','".$i_name."','".$address."','".$phone."','".$email."','".$image_path.                        "','".$current_date."','Active','".$institution."')";
				if(mysqli_query($conn,$sql)){
    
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
	 $username=$full_name;
	 $generated_code=$password1;
     $user_array=array('index_number'=>$index_number,'email'=>$email,'type'=>'Institution','status'=>'Active','password'=>$password);
     $done=create('user',$user_array);
	 $last_id=$done;
	 $sql66 = "INSERT INTO user_permissions (user_id,permission_id,can_create,can_edit,can_view,can_approve)
			            VALUES ('".$last_id."','1','1','1','1','1')";
                    mysqli_query($conn,$sql66);
					$type="Institution-Password";
	 $sendmail= sendMail($username,$generated_code,$email,$type);
					$msg+=2;  
					//MSK-000143-6 The record has been successfully inserted into the database.
				}else{
					$msg+=3;  
					//MSK-000143-7 Connection problem.
				}
	
			}else{
				//MSK-000143-8 If there aren't any folder - "uploads"
				$msg+=6;  
			}

		}else{
			//you can do anything when image type or size have a problem, but we have checked it before submit the form. 
			//And you need to know, how to check that using PHP
		}
	}
	header("Location: view/all_institution.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}
ob_end_flush();
?>