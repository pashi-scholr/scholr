<?php
ob_start();
session_start();
include_once('controller/config.php');
//dd($_POST);
if(isset($_POST["do"])&&($_POST["do"]=="password_request_email")){

	$email = $conn->real_escape_string($_POST['email']);
	$email = trim($email);
	$email = filter_var($email, FILTER_SANITIZE_EMAIL);
	$sql="SELECT * FROM user WHERE email='$email'";	
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	$user_id=$row['id'];
	$email1=$row['email'];
    $username=$email1;
	$msg=0;
	//$p=password_verify($password,$password1);
	//dd($p);
	if($email==$email1){
        $email=$_POST['email'];
        
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
        $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
        $generated_code= $baseUrl."/scholr/app/view/password_change.php?email=".$email;
        $Affill_type="Forgot-Password";
        $sendmail= sendMail($username,$generated_code,$email,$Affill_type);
        $msg+=1;
        header("Location: view/forgot_password.php?alert_message=$msg");
	}else{
		$msg+=1;//Email or Password is incorrect
		header("Location: view/forgot_password.php?do=login_error&msg=$msg");
		
	}
	
	echo $_SESSION["index_number"];
	echo $_SESSION["type"];

//header("Location:view/attendents.php?do=alert_from_insert&msg=$msg&msg1=$monthly_fee&student_late=$student_late&teacher_late=$teacher_late&intime=$intime&outtime=$outtime&alert=$alert");//MSK-000143-5

}
?>

