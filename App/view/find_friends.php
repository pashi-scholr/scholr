<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php
include_once('../controller/config.php');
if(isset($_GET["friend_type"])&&($_GET["friend_type"]=="Student")){
	$my_index=$_GET["my_index"];
	$my_type=$_GET["my_type"];
	$current_year=date('Y');
		
	$sql="select student.full_name as std_name,student.image_name as std_image,course_logs.course_name as course_n,student.index_number as std_index
	      from student 
	      inner join course_logs
	      on student.index_number=course_logs.index_number
	      where student.index_number != '$my_index' ";
	
	$result=mysqli_query($conn,$sql);
	$count = 0;
	if(mysqli_num_rows($result) > 0){
		while($row=mysqli_fetch_assoc($result)){
			
			$name=$row['std_name'];
			$image=$row['std_image'];
			if(empty($image)){
				$image="uploads/empty_profile_picture.webp";
			}
			$grade=$row['course_n'];
			$friend_index=$row['std_index'];
			$get_friend_id=selectOne('user',['index_number'=>$friend_index]);
$friend_id=$get_friend_id['id'];
			$status="";
			$sql1="SELECT * FROM my_friends WHERE my_index='$my_index' and friend_index='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			if(!empty($row1)){
				$status=$row1['_status'];
			}
			
			
?>   
			<tr>
				  <td>
  <div data-user-id="<?php echo $friend_id; ?>" style="position: relative; display: inline-block;">
    <img src="../<?php echo $name;?>" class="friend-image"
         style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd;">
    <span class="status-dot" style="
      width: 12px;
      height: 12px;
      background-color: #28a745;
      border-radius: 50%;
      position: absolute;
      bottom: 2px;
      right: 2px;
      display: none;
      border: 2px solid white;"></span>
  </div>
</td>
				<td>
					<a href="#"onClick="friendProfile('Student','<?php echo $friend_index; ?>')"><?php echo $name; ?> </a><br>
					<small>Student - <?php echo $grade; ?></small>
                </td>
				<td>
	 				
                    <?php 
					
						if($status == "Pending"){
							echo '<a href="#" onClick="confirmFriend1(this)" data-id="'.$my_type.','.$my_index.',Student,'.$friend_index.'" class="btn btn-xs bg-green-active">'.'<i class="fa fa-user-plus" aria-hidden="true">'. ' Confirm Friend Request'.'</i>'.'</a>'; 
						}
						if($status == "Friend_Request_Sent"){
							echo '<span class="label label-info label-lg">' .'Friend Request Sent'.'</span>'; 
						}
						
						if($status == "Friend"){
							echo '<span class="label label-lg bg-maroon">' .'Friend'.'</span>';  
						}
						
						if($status == ""){
							 
							echo '<a href="#" onClick="addFriends(this)" data-id="'.$my_type.','.$my_index.',Student,'.$friend_index.'" class="btn btn-xs bg-blue">'.'<i class="fa fa-user-plus" aria-hidden="true">'. ' Add Friend'.'</i>'.'</a>';
						}
									
					?>
	
	
				</td>
		   </tr>
<?php } } }?>

<?php

if(isset($_GET["friend_type"])&&($_GET["friend_type"]=="Teacher")){
	$my_index=$_GET["my_index"];
	$my_type=$_GET["my_type"];
	
	$sql="SELECT teacher.full_name as i_name,teacher.image_name as i_image,teacher.index_number as index_n FROM course_logs 
	inner join 
	subject on course_logs.course_id=subject.id
	inner join
	teacher on subject.index_number=teacher.index_number
	WHERE teacher.index_number != '$my_index'";
	$result=mysqli_query($conn,$sql);

	if(mysqli_num_rows($result) > 0){
		while($row=mysqli_fetch_assoc($result)){
			
			$name=$row['full_name'];//changed from i name
			$image=$row['i_image'];
			if(empty($image)){
                $image="uploads/empty_profile_picture.webp";
            }
			$friend_index=$row['index_n'];
			$get_friend_id=selectOne('user',['index_number'=>$friend_index]);
$friend_id=$get_friend_id['id'];
			$sql1="SELECT * FROM my_friends WHERE my_index='$my_index' and friend_index='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			if(!empty($row1)){
				$status=$row1['_status'];
			}else{
				$status="";
			}
			
?>   
			<tr>
				  <td>
  <div data-user-id="<?php echo $friend_id; ?>" style="position: relative; display: inline-block;">
    <img src="../<?php echo $name;?>" class="friend-image"
         style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd;">
    <span class="status-dot" style="
      width: 12px;
      height: 12px;
      background-color: #28a745;
      border-radius: 50%;
      position: absolute;
      bottom: 2px;
      right: 2px;
      display: none;
      border: 2px solid white;"></span>
  </div>
</td>
				<td>
					<a href="#"onClick="friendProfile('Teacher','<?php echo $friend_index; ?>')"><?php echo $name; ?> </a><br>
					<small>Teacher</small>
                </td>
				<td>
	 
					<?php 
					
						if($status == "Pending"){
							echo '<a href="#" onClick="confirmFriend1(this)" data-id="'.$my_type.','.$my_index.',Teacher,'.$friend_index.'" class="btn btn-xs bg-green-active">'.'<i class="fa fa-user-plus" aria-hidden="true">'. ' Confirm Friend Request'.'</i>'.'</a>'; 
						}
					
						if($status == "Friend_Request_Sent"){
							echo '<span class="label label-info label-lg">' .'Friend Request Sent'.'</span>'; 
						}
											
						if($status == ""){
							echo '<a href="#" onClick="addFriends(this)" data-id="'.$my_type.','.$my_index.',Teacher,'.$friend_index.'" class="btn btn-xs bg-blue">'.'<i class="fa fa-user-plus" aria-hidden="true">'. ' Add Friend'.'</i>'.'</a>';
						}
											
						if($status == "Friend"){
							echo '<span class="label label-lg bg-maroon">' .'Friend'.'</span>'; 
						}
									
					
					?>
	
				</td>
		   </tr>
<?php } } }?>

