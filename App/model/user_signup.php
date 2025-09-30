<?php
ob_start();
session_start();
include_once('controller/config.php');

$date=date('Y-m-d');
if(isset($_POST["do"])&&($_POST["do"]=="user_signup")){
        $recaptcha_secret = '6LeXlP4qAAAAAJXjkAoQXU7_QOt8ejnhaz2vyMeT';
        $recaptcha_response = $_POST['g-recaptcha-response'];
    
        // Verify reCAPTCHA with Google
        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptcha_secret&response=$recaptcha_response");
        $response_data = json_decode($verify, true);
$response_data["success"]="test";
       if ($response_data["success"]) {
            //echo "Signup successful!";
            if(isset($_POST['educator_type']) && !empty($_POST['educator_type'])){
                $type="Teacher";
            }else{
              $type=$_POST['account_type'];
            }
//dd($_POST);
//dd($_POST);
$_POST['reg_date']=$date;
$educator_type=$_POST['educator_type'];
$_POST['full_name']=$_POST['name'].' '.$_POST['surname'];
$password_post=$_POST['password'];
$preference=$_POST['subject_sub_category'];
$g_full_name=$_POST['guardianName']." ".$_POST['guardianSurname'];
$g_email=$_POST['guardianEmail'];
$g_b_date=$_POST['guardianDob'];
$g_phone=$_POST['guardianPhone'];
$g_address=$_POST['guardianAddress'];
$g_gender=$_POST['guardianGender'];
$g_i_name=$g_full_name;
$_POST['b_date']=$_POST['dob'];
$bio=$_POST['biography'];
if($_POST['account_type']=="Institution"){
$_POST['full_name']=$_POST['institution_full_name'];
$_POST['i_name']=$_POST['institution_full_name'];
$_POST['email']=$_POST['institutionEmail'];
$_POST['status']="Inactive";
unset($_POST['b_date']);
//unset($_POST['phone1']);
}
unset($_POST['institutionEmail']);
//unset($_POST['customRadio']);
unset($_POST['name']);
unset($_POST['g-recaptcha-response']);
unset($_POST['dob']);
unset($_POST['educator_type']);
unset($_POST['biography']);
unset($_POST['surname']);
unset($_POST['account_type']);
unset($_POST['do']);
unset($_POST['Vpassword']);
unset($_POST['password']);
unset($_POST['guardianName']);
unset($_POST['guardianSurname']);
unset($_POST['guardianEmail']);
unset($_POST['guardianAddress']);
unset($_POST['guardianGender']);
unset($_POST['guardianDob']);
unset($_POST['guardianPhone']);
unset($_POST['institution_full_name']);
unset($_POST['terms_and_conditions']);
	$_POST['i_name']=$_POST['full_name'];
	$month1=date('F');
	$year=date('Y');
	$date=date("Y-m-d");
	$msg=0;
  
    $_POST['email'] = $conn->real_escape_string($_POST['email']);
	$password_post = $conn->real_escape_string($password_post);
	$_POST['email'] = trim($_POST['email']);
    $password_post = trim($password_post);
	$_POST['email'] = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
//dd($_POST['country']);
if($_POST['country']=="South"){
    $_POST['country']="South Africa";
}
$check_existing_email1=selectOne('Student',['email'=>$_POST['email']]);
$check_existing_email2=selectOne('Teacher',['email'=>$_POST['email']]);
$check_existing_email3=selectOne('Institution',['email'=>$_POST['email']]);
$check_existing_email4=selectOne('Affiliator',['email'=>$_POST['email']]);

    if(empty($check_existing_email1) && empty($check_existing_email2) && empty($check_existing_email3) && empty($check_existing_email4)){
		if($type == "Student"){
            $_POST['reg_year']=date('Y');
            $_POST['reg_month']=date('m');
            $_POST['reg_month']=date("F", mktime(0, 0, 0, $_POST['reg_month'], 10));
            $reg_date=$date;
            $reg_month=$_POST['reg_month'];
            $reg_year=$_POST['reg_year'];
            if(!empty($preference)){
 $preference=implode(',',$preference);
            }else{
 $preference="";
            }
           
            $_POST['subject_sub_category']=$preference;
			
			$index_number=rand(1000,9999);
            $check_existing_index=selectOne('Student',['index_number'=>$index_number]);
            $_POST['index_number']=$index_number;
            $std_index=$index_number;
           // dd($_POST);
          /* $array_guardian=array('index_number'=>$g_index_number,'my_son_index'=>$index_number,'full_name'=>$g_full_name,'i_name'=>$g_full_name,'gender'=>$g_gender,'address'=>$g_address,'phone'=>$g_phone,'email'=>$g_email,'b_date'=>$g_dob,'reg_date'=>$date,'reg_year'=>$_POST['reg_year'],'reg_month'=>$_POST['reg_month'],'country'=>$_POST['country']);
         //  dd($array_guardian);*/
            if(empty($check_existing_index)){
              //  $done=create('Student',$_POST);
                $message="New approval request with index-".$index_number;
                $done=create('Student',$_POST);
               
          
                $last_id = $conn->insert_id;
                $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','New-Registration',0,'Student',0,'".$year."','".$month1."','".$date."')";
                mysqli_query($conn,$sql1);

                 //now activate the account for the student
                 $email=$_POST['email'];
                 $student_password=$password_post;
                 $student_password=password_hash($student_password, PASSWORD_DEFAULT);
                 $sqlll= "INSERT INTO user (index_number,email,password,type,status)
                 VALUES ('".$index_number."','".$email."','".$student_password."','Student','Active')";
                 mysqli_query($conn,$sqlll);
                //Now check if student is above or below i=18
                // Function to calculate age from Date of Birth
function calculateAge($dob) {
    // Convert the DOB to a DateTime object
    $dobDate = new DateTime($dob);

    // Get the current date
    $currentDate = new DateTime();

    // Calculate the difference between the current date and DOB
    $age = $currentDate->diff($dobDate);

    // Return the age in years
    return $age->y;
}

// Date of Birth (This would typically come from a form submission)
$dob = $_POST['b_date']; // Example DOB (Format: YYYY-MM-DD)

// Call the function to calculate age
$age = calculateAge($dob);
//dd($age);
// Check if the person is above 18 years
                if($age < 18){
                    $parent_lookup=selectOne('parents',['email'=>$g_email]);
                    if(!empty($parent_lookup)){
                        $students=$parent_lookup['my_son_index'];
                        $check_student=explode(",",$students);
                        if(in_array($std_index,$check_student)){
                                $sql1 = "update parents set full_name='".$g_full_name."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
                                
                                if(mysqli_query($conn,$sql1)){
                                       
                                   $msg+=1; 
                                   //MSK-000143-U-8 The record has been successfully updated into the database
                               }else{
                                   $msg+=2; 
                                   //MSK-000143-U-9 Connection problem
                               }
                           
                        }else{
                            //student not available but parent already exist with other students
                                $students_string=$students.",".$std_index;
                                $sql1 = "update parents set full_name='".$g_full_name."',my_son_index='".$students_string."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
                                
                                if(mysqli_query($conn,$sql1)){
                                       
                                   $msg+=1; 
                                   //MSK-000143-U-8 The record has been successfully updated into the database
                               }else{
                                   $msg+=2; 
                                   //MSK-000143-U-9 Connection problem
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
                                //MSK-000143-5	
                                $g_image_path="";
                                $sql6 = "INSERT INTO parents (index_number,my_son_index,full_name,i_name,gender,address,phone,email,image_name,reg_year,reg_month,reg_date,b_date)
                                         VALUES ('".$g_index_number."','".$index_number."','".$g_full_name."','".$g_i_name."','".$g_gender."','".$g_address."','".$g_phone."','".$g_email."','".$g_image_path."','".$reg_year."','".$reg_month."','".$reg_date."','".$g_b_date."')";
                                if(mysqli_query($conn,$sql6)){
                                    $msg+=1; 
                                    $type="Parent-Password";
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
                     $generated_code=$password1;
                    // $email=$g_email;
                     $sendmail= sendMail($username,$generated_code,$g_email,$type);
                                    //MSK-000143-6 The record has been successfully inserted into the database.
                                    $sql7= "INSERT INTO user (index_number,email,password,type,status)
                                            VALUES ('".$g_index_number."','".$g_email."','".$password."','Parents','Active')";
                                    mysqli_query($conn,$sql7);
                                }else{
                                    $g_msg+=3;  
                                    //MSK-000143-7 Connection problem.
                                }
                    
                    }
                    }
                }
            }
            else{
                $index_number=rand(1000,9999);
                $check_existing_index=selectOne('Student',['index_number'=>$index_number]);
                if(empty($check_existing_index)){
			
                    $_POST['index_number']=$index_number;
                    $std_index=$index_number;
                    $message="New approval request with index-".$index_number;
                    $done=create('Student',$_POST);
                    $last_id = $conn->insert_id;
                    $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                            VALUES ('".$last_id."','".$message."','New-Registration',0,'Student',0,'".$year."','".$month1."','".$date."')";
                    mysqli_query($conn,$sql1);
                                    //Now check if student is above or below i=18
                // Function to calculate age from Date of Birth
function calculateAge($dob) {
    // Convert the DOB to a DateTime object
    $dobDate = new DateTime($dob);

    // Get the current date
    $currentDate = new DateTime();

    // Calculate the difference between the current date and DOB
    $age = $currentDate->diff($dobDate);

    // Return the age in years
    return $age->y;
}

// Date of Birth (This would typically come from a form submission)
$dob = $_POST['b_date']; // Example DOB (Format: YYYY-MM-DD)

// Call the function to calculate age
$age = calculateAge($dob);
//dd($age);
// Check if the person is above 18 years
                if($age < 18){
                    $parent_lookup=selectOne('parents',['email'=>$g_email]);
                    if(!empty($parent_lookup)){
                        $students=$parent_lookup['my_son_index'];
                        $check_student=explode(",",$students);
                        if(in_array($std_index,$check_student)){
                                $sql1 = "update parents set full_name='".$g_full_name."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
                                
                                if(mysqli_query($conn,$sql1)){
                                       
                                   $msg+=1; 
                                   //MSK-000143-U-8 The record has been successfully updated into the database
                               }else{
                                   $msg+=2; 
                                   //MSK-000143-U-9 Connection problem
                               }
                           
                        }else{
                            //student not available but parent already exist with other students
                                $students_string=$students.",".$std_index;
                                $sql1 = "update parents set full_name='".$g_full_name."',my_son_index='".$students_string."',i_name='".$g_i_name."',address='".$g_address."',gender='".$g_gender."',phone='".$g_phone."' ,email='".$g_email."',b_date='".$g_b_date."' where my_son_index = '".$students."'";
                                
                                if(mysqli_query($conn,$sql1)){
                                       
                                   $msg+=1; 
                                   //MSK-000143-U-8 The record has been successfully updated into the database
                               }else{
                                   $msg+=2; 
                                   //MSK-000143-U-9 Connection problem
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
                                //MSK-000143-5	
                                $g_image_path="";
                                $sql6 = "INSERT INTO parents (index_number,my_son_index,full_name,i_name,gender,address,phone,email,image_name,reg_year,reg_month,reg_date,b_date)
                                         VALUES ('".$g_index_number."','".$index_number."','".$g_full_name."','".$g_i_name."','".$g_gender."','".$g_address."','".$g_phone."','".$g_email."','".$g_image_path."','".$reg_year."','".$reg_month."','".$reg_date."','".$g_b_date."')";
                                if(mysqli_query($conn,$sql6)){
                                    $msg+=1; 
                                    $type="Parent-Password";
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
                     $generated_code=$password1;
                    // $email=$g_email;
                     $sendmail= sendMail($username,$generated_code,$g_email,$type);
                                    //MSK-000143-6 The record has been successfully inserted into the database.
                                    $sql7= "INSERT INTO user (index_number,email,password,type,status)
                                            VALUES ('".$g_index_number."','".$g_email."','".$password."','Parents','Active')";
                                    mysqli_query($conn,$sql7);
                                }else{
                                    $g_msg+=3;  
                                    //MSK-000143-7 Connection problem.
                                }
                    
                    }
                    }
                }
                } 
            }
            if($done){
                $msg = 1;
                $_POST['user_signup']="True";
                $_POST['account_type']="Student";
                    $email=$_POST['email'];
		    $username=$_POST['full_name'];
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
		    $generated_code= $baseUrl."/scholr/app/view/login.php";
            $student_type="Student-Account-Created";
            $sendmail= sendMail($username,$generated_code,$email,$student_type);
            
			$index_number=$row1['index_number'];
			$_SESSION["index_number"]=$index_number;
			    $_SESSION['currency_type']="USD";
            $_SESSION["type"]="Student";
            //dd($_SESSION);
			header("Location: view/dashboard1.php");
            }else{
                $msg =2;
                header("Location: view/login.php?alert_message=$msg");
            }
			
		}
		
		if($type == "Teacher"){
           // dd($_POST);
          /*  if(isset($_POST['customRadio']) && $_POST['customRadio']==1){*/
         /*       unset($_POST['customRadio']);
            $target_dir = "uploads/cvs/";
	$name = basename($_FILES["cv_upload"]["name"]);
	$size = $_FILES["cv_upload"]["size"];
	$type = $_FILES["cv_upload"]["type"];
	$tmpname = $_FILES["cv_upload"]["tmp_name"];
	
	$max = 31457280;
	//$extention = strtolower(substr($name, strpos($name, ".")+ 1));
    $extention = strtolower(pathinfo($name,PATHINFO_EXTENSION));
	$filename = date("Ymjhis");*/
    $cv_path = ""; $target_dir.$filename.".".$extention;
//dd($extention);
   // if($extention == "pdf"){//This line is not needed, bcz we checked it before.    																					

			$index_number=rand(10000,99999);
            $check_existing_index=selectOne('Teacher',['index_number'=>$index_number]);
            $_POST['index_number']=$index_number;
			   $_POST['biography']= $bio;
           // dd($_POST);
           $_POST['cv_upload']=$cv_path;
           $_POST['educator_type']=$educator_type;
           $email=$_POST['email'];
            if(empty($check_existing_index)){
                
               // if(move_uploaded_file($tmpname, $cv_path)){
                $done=create('Teacher',$_POST);
                $message="New approval request with index-".$index_number;
                $last_id = $conn->insert_id;
                $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','New-Registration',0,'Teacher',0,'".$year."','".$month1."','".$date."')";
                $ok=mysqli_query($conn,$sql1);
              //  }
               // dd($ok);
                                  $password=password_hash($password_post, PASSWORD_DEFAULT);
	 $username=$full_name;
	 //$generated_code=$password_post;

     $user_array=array('index_number'=>$index_number,'email'=>$email,'type'=>'Teacher','status'=>'Active','password'=>$password);
     $done=create('user',$user_array);
	 $last_id=$done;
               
            }
            else{
                $index_number=rand(10000,99990);
                $check_existing_index=selectOne('Teacher',['index_number'=>$index_number]);
                if(empty($check_existing_index)){
                    $_POST['index_number']=$index_number;
                    //if(move_uploaded_file($tmpname, $cv_path)){
                    $done=create('Teacher',$_POST);
                    $message="New approval request with index-".$index_number;
                    $last_id = $conn->insert_id;
                    $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                            VALUES ('".$last_id."','".$message."','New-Registration',0,'Teacher',0,'".$year."','".$month1."','".$date."')";
                    $ok=mysqli_query($conn,$sql1);
                   // dd($ok);
                   // }
                   $password=password_hash($password_post, PASSWORD_DEFAULT);
	 $username=$full_name;
	 //$generated_code=$password_post;
     $user_array=array('index_number'=>$index_number,'email'=>$email,'type'=>'Teacher','status'=>'Active','password'=>$password);
     $done=create('user',$user_array);
	 $last_id=$done;
                } 
            }
            if($done){
                $msg = 1;
                $_POST['user_signup']="True";
                $_POST['account_type']="Teacher";
                    $email=$_POST['email'];
		    $username=$_POST['full_name'];
		    $generated_code=$index_number." and username: ".$email;
		    $type="Teacher";
            $sendmail= sendMail($username,$generated_code,$email,$type);
            $reg_notification="Educator-Account-Created";
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
            $generated_code2= $baseUrl."/scholr/app/view/login.php";
            $sendmail2= sendMail($username,$generated_code2,$email,$reg_notification);
            }else{
                $msg = 2;
            }
            	$_SESSION["index_number"]=$index_number;
			    $_SESSION['currency_type']="USD";
                $_SESSION["type"]="Teacher";
			header("Location: view/dashboard2.php");
/*		}
    else{
        $msg=4;//pdf is needed error
        header("Location: view/signup.php?alert_message=$msg");
    }
}else{
    $msg=3;//degree is needed error
        header("Location: view/signup.php?alert_message=$msg");
}*/
}
    
		
		if($type == "Institution" ){
			//dd($_POST);
				$index_number=rand(100000,999999);
            $check_existing_index=selectOne('Institution',['index_number'=>$index_number]);
            $_POST['index_number']=$index_number;
           // dd($_POST);
            if(empty($check_existing_index)){
                $done=create('Institution',$_POST);
            }
            else{
                	$index_number=rand(100000,999999);
                $check_existing_index=selectOne('Institution',['index_number'=>$index_number]);
                if(empty($check_existing_index)){
                    $_POST['index_number']=$index_number;
                    $done=create('Institution',$_POST);
                } 
            }
                $last_id = $conn->insert_id;
            if($done){
                	$index_number=rand(1000000,9999999);
	$full_name = $_POST["full_name"];
	$i_name= $_POST["i_name"];
	$address = $_POST["address"];
	$phone = $_POST["phone"];
	$email = $_POST["email"];
    $institution=$last_id;
	//dd($_POST);
	$current_date=date("Y-m-d");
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
 				//MSK-000143-5	
			$image_path="";	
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

    
	$password=password_hash($password_post, PASSWORD_DEFAULT);
	 $username=$full_name;
	 $generated_code=$password_post;
     $user_array=array('index_number'=>$index_number,'email'=>$email,'type'=>'Institution','status'=>'Active','password'=>$password);
     $done=create('user',$user_array);
	 $last_id=$done;
	 $sql66 = "INSERT INTO user_permissions (user_id,permission_id,can_create,can_edit,can_view,can_approve)
			            VALUES ('".$last_id."','1','1','1','1','1')";
                    mysqli_query($conn,$sql66);
					$type="Institution-Password";
	 $sendmail= sendMail($username,$generated_code,$email,$type);
					$msg+=2;  
                    
                            $_SESSION["index_number"]=$index_number;
			    $_SESSION['currency_type']="USD";
            $_SESSION["type"]="Institution";
            header("Location: view/dashboard5.php"); 
					//MSK-000143-6 The record has been successfully inserted into the database.
				}else{
					$msg+=3;  
					//MSK-000143-7 Connection problem.
                    header("Location: view/login.php?alert_message=$msg");
				}
    }
            }else{
			header("Location: view/login.php?alert_message=$msg");
            }

		}
        if($type == "Affiliator" ){
			
			$index_number=rand(1000000,9999999);
            $check_existing_index=selectOne('Affiliator',['index_number'=>$index_number]);
            $_POST['index_number']=$index_number;
           // dd($_POST);
            if(empty($check_existing_index)){
                $password=$password_post;
                $password=password_hash($password, PASSWORD_DEFAULT);
                $user_array=array('index_number'=>$_POST['index_number'],'email'=>$_POST['email'],'type'=>'Affiliator','status'=>'Active','password'=>$password);
                create('user',$user_array);
                $done=create('Affiliator',$_POST);
            }
            else{
                $index_number=rand(1000000,9999999);
                $check_existing_index=selectOne('Affiliator',['index_number'=>$index_number]);
                if(empty($check_existing_index)){
                    $_POST['index_number']=$index_number;
                    $done=create('Affiliator',$_POST);
                } 
            }
            if($done){
                $msg = 1;
                $_POST['user_signup']="True";
                $_POST['account_type']="Afilliator";
                    $email=$_POST['email'];
		    $username=$_POST['full_name'];
		    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
		    $generated_code= $baseUrl."/scholr/app/view/login.php";
            $Affill_type="Affiliator-Account-Created";
            $sendmail= sendMail($username,$generated_code,$email,$Affill_type);

            $email=$_POST['email'];
			$sql1="SELECT * FROM affiliator WHERE email='$email'";	
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$index_number=$row1['index_number'];
			$_SESSION["index_number"]=$index_number;
			    $_SESSION['currency_type']="USD";
            $_SESSION["type"]="Affiliator";
            //dd($_SESSION);
			header("Location: view/dashboard4.php");
            }else{
                $msg = 2;
                header("Location: view/login.php?alert_message=$msg");
            }
		}
		
		if($type == "Parents"){
			
			$_SESSION["index_number"]=$index_number;
			    $_SESSION['currency_type']="USD";
            $_SESSION["type"]="Parents";
			header("Location: view/dashboard3.php");
		}
//header("Location:view/attendents.php?do=alert_from_insert&msg=$msg&msg1=$monthly_fee&student_late=$student_late&teacher_late=$teacher_late&intime=$intime&outtime=$outtime&alert=$alert");//MSK-000143-5

}
else{
    $msg=5;
    header("Location: view/signup.php?alert_message=$msg");
}
} else {
    $msg=7;
    header("Location: view/signup.php?alert_message=$msg");
 //   echo "CAPTCHA validation failed!";
}
}

ob_end_flush();
?>

