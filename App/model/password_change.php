<?php
ob_start();
session_start();
include_once('controller/config.php');
//dd($_POST);
if(isset($_POST["do"])&&($_POST["do"]=="password_change")){
    $password2=$_POST['password'];
    $password=password_hash($password2, PASSWORD_DEFAULT);
    $email = $conn->real_escape_string($_POST['email']);
	$email = trim($email);
	$email = filter_var($email, FILTER_SANITIZE_EMAIL);
	$sql="SELECT * FROM user WHERE email='$email'";	
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
	$user_id=$row['id'];
	$email1=$row['email'];

    if($email == $email1){
        $sql1 = "update user set password='".$password."' where email='$email'";
        mysqli_query($conn,$sql1);
         $student_type="Student-Account-Created";
         $username=$full_name;
         $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
         $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
         $generated_code= $baseUrl."/scholr/app/view/";
         $notification_type="password-change-notification";
         $sendmail= sendMail($username,$generated_code,$email,$notification_type);
         $msg+=2;
    header("Location: view/login.php?alert_message=$msg");
    }
    //MSK-000143-U-4 The record has been successfully updated in the database.
else{
    $msg+=2;
    //MSK-000143-U-6 Connection problem	
}
}
?>

