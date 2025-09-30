<?php
ob_start();
include_once('controller/config.php');

if(isset($_POST["do"])&&($_POST["do"]=="update_affiliator")){

	$id=$_POST['id'];
	$full_name=$_POST['full_name']; 
	$i_name=$_POST['i_name']; 
	$address=$_POST['address']; 
	$gender=$_POST['gender']; 
	$phone=$_POST['phone']; 
	$email=$_POST['email'];
	$status=$_POST['status'];
	$index_number="";
	$c_page=$_POST['c_page'];//current table page
	
	$sql1="SELECT * FROM affiliator where email='$email'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	
	$id1=$row1['id'];
	$full_name1=$row1['full_name']; 
	$i_name1=$row1['i_name']; 
	$address1=$row1['address']; 
	$gender1=$row1['gender']; 
	$phone1=$row1['phone']; 
	$email1=$row1['email'];
	$index_affiliator=$row1['index_number'];
	$status1=$row1['agent'];

 
	if($email == $email1 && $id == $id1){//MSK-000143-U-1
		
		if($full_name != $full_name1 || $i_name != $i_name1 || $address != $address1 || $gender != $gender1 ||$phone != $phone1 || $name || $status != $status1){//MSK-000143-U-2		
			
				$sql = "update affiliator set full_name='".$full_name."',i_name='".$i_name."',address='".$address."',gender='".$gender."',phone='".$phone."' ,email='".$email."' ,agent='".$status."' where id='$id'";
	
				if(mysqli_query($conn,$sql)){
					$get_user=selectOne('user',['index_number'=>$index_number]);
					if(!empty($get_user)){
						$user_id=$get_user['id'];
						update('user',$user_id,['status'=>$status]);
					}else{
						$get_affiliator=selectOne('affiliator',['index_number'=>$index_affiliator]);
                                                $email=$get_affiliator['email'];
	                                        $name=$get_affiliator['full_name'];
	                                        $type="Agent-Status";
	                            $_POST['email']=$email;
                                                $_POST['full_name']=$name;
                                                $_POST['account_type']=$type;
						$email=$email;
	                                        $username=$name;
	                                        $generated_code=00000;
											$sendmail= sendMail($username,$generated_code,$email,$type);
					}		
					$msg+=1; 
					//MSK-000143-U-4 The record has been successfully updated in the database
				}else{
					$msg+=2; 
					//MSK-000143-U-5 Connection problem
				}

			
		}else{
			//MSK-000143-U-11 You didn't make any changes.:D
			$msg+=4;
		}
	
	}else if($id != $id1){//MSK-000143-U-12
	
		if($email == $email1){
		
			//MSK-000143-U-13 The email address is duplicated
			$msg+=5;
				
		}
	}else{	
		
	}		

	header("Location: view/users.php?do=alert_from_update_affil&msg=$msg&page=$c_page");//MSK-000143-U-23		

}
?>
