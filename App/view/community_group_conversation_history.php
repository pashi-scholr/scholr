<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<tbody>

<?php
include_once("../controller/config.php");
$my_index=$_GET['my_index'];
$conversation_id=$_GET['conversation_id'];
	
$sql="select * from community_chat_group_messages where group_id='$conversation_id'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result)){
	
	$user_index=$row['user_index'];
	$msg=$row['msg'];
	$user_type=$row['user_type'];
	$msg_type=$row['media'];
	if($user_index==$my_index){
		
		if($msg_type==''){
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"> '.$msg.' </p></td></tr>';
		}elseif($msg_type=='picture'){
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"><a href="../'.$msg.'"><div style="height: 200px; overflow: hidden;" class="col-8">
					  <img id="output1187" src="../'.$msg.'" style="width:100%;height:100%;" />
					     </a></div> </p></td></tr>';	
		}else{
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"><a href="../'.$msg.'">'.$msg_type.'</a></p></td></tr>';
		}
		
	}else{
		
		if($user_type == "Admin"){
			
			$sql1="select * from admin where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
		
		if($user_type == "Teacher"){
			
			$sql1="select * from teacher where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
		
		if($user_type == "Student"){
			
			$sql1="select * from student where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
		if($user_type == "Affiliator"){
			
			$sql1="select * from Affiliator where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
        		if($user_type == "Parents"){
			
			$sql1="select * from Parents where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
        		if($user_type == "Institution"){
			
			$sql1="select * from Institution where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
			
		}
		$image=$row1['image_name'];

        		if(empty($image)){
            $image="uploads/empty_profile_picture.webp";
        }
		

		if($msg_type==''){
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" > <p class="msg-p2">  '.$msg.' </p></td></tr>';
		}elseif($msg_type=='picture'){
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" ><p class="msg-p2"><a href="../'.$msg.'"><div style="height: 200px; overflow: hidden;" class="col-8">
					  <img id="output1187" src="../'.$msg.'" style="width:100%;height:100%;" />
					     </a></div> </p></td></tr>';	
		}else{
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" ><p class="msg-p2"><a href="../'.$msg.'">'.$msg_type.'</a></p></td></tr>';
		}

		
	}
	
}

?>
                                          
</tbody>
                                 