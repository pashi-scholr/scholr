<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<style>
	.panel-title {
  padding: 10px;
}

.profile-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

.image-container {
  position: relative;
  width: 50px;
  height: 50px;
  margin-right: 10px;
}

.friend-image {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #ddd;
}

.status-dot {
  width: 12px;
  height: 12px;
  background-color: #28a745;
  border-radius: 50%;
  position: absolute;
  bottom: 2px;
  right: 2px;
  border: 2px solid white;
  display: block; /* or toggle with JS */
}

.panel-title-text {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
  color:#d91d8e;
}

/*#minimizedChatIcon {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-size: cover;
  background-position: center;
  border: 2px solid #ddd;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
  display: none;
  cursor: pointer;
  z-index: 9999;
}*/
#minimizedChatsContainer {
  position: fixed;
  bottom: 20px;
  right: 20px;
  display: flex;
  flex-direction: row-reverse;
  gap: 10px;
  z-index: 9999;
}

.minimized-chat-icon {
  position: relative;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-size: cover;
  background-position: center;
  border: 2px solid #ddd;
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
  cursor: pointer;
}

.minimized-chat-icon:hover::after {
  content: attr(data-name);
  position: absolute;
  bottom: 110%;
  left: 50%;
  transform: translateX(-50%);
  background: #333;
  color: #fff;
  font-size: 12px;
  padding: 4px 8px;
  border-radius: 5px;
  white-space: nowrap;
  pointer-events: none;
  opacity: 0.9;
}

.minimized-close-btn {
  position: absolute;
  top: -5px;
  right: -5px;
  background: red;
  color: white;
  font-size: 12px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  line-height: 16px;
  text-align: center;
  cursor: pointer;
  font-weight: bold;
}
/* Ensures fixed height chat panel */
#conversation-panel {
  height: 600px; /* adjust as needed */
  display: flex;
  flex-direction: column;
}

/* Fixed panel title */
.fixed-header {
  position: sticky;
  top: 0;
  padding: 10px;
}

/* Fixed chat input */
.fixed-footer {
  position: sticky;
  bottom: 0;
  padding: 10px;
}

/* Chat message area scrollable */
.scrollable-chat {
  overflow-y: auto;
  /*padding: 60px 10px 127px 10px; /* top, right, bottom, left */
  flex: 1;
  
}
.chat-input-wrapper {
  display: flex;
  align-items: stretch;
  width: 100%;
  border: 1px solid #ccc;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
}

.chat-textarea {
  flex-grow: 1;
  border: none;
  padding: 12px;
  resize: none;
  outline: none;
  font-size: 14px;
  border-top-left-radius: 12px;
  border-bottom-left-radius: 12px;
}

.chat-actions {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 4px 6px;
  background: #f8f9fa;
  border-left: 1px solid #ccc;
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
}

.btn-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 14px;
  height: 100%;
  font-size: 18px;
  border-radius: 8px;
}

</style>
<div class="row" style="margin: 0;">
	<div class="col-lg-12" style="padding: 0;">
    	  <div class="panel" id="conversation-panel" style="width: 100%; height: 100%; display: flex; flex-direction: column;"><!--panel bg-maroon--> 
     	        	<div class="panel-heading fixed-header text-right rounded-heading"
     style="z-index:1; background:#fff; border-radius:25px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
                            
<?php
include_once("../controller/config.php");

$my_index=$_GET['my_index'];
$friend_index="group";
$conversation_id=$_GET['conversation_id'];
//dd($_GET);
$name="";
$language="en";
$language1="en";
$lang="select * from community_chat_group_messages where  group_id like '$conversation_id'";
	
			$result1_user_in_chat=mysqli_query($conn,$lang);
			$user_in_chat=mysqli_fetch_assoc($result1_user_in_chat);
			//dd($result1_user_in_chat);
			$user_index2=$user_in_chat['user_index'];
	$userLanguage=selectOne('user',['index_number'=>$user_index2]);
		
	if(!empty($userLanguage)){
		$table=$userLanguage['type'];
		$get_user_language=selectOne($table,['index_number'=>$user_index2]);
		$language=$get_user_language['language'];
		//dd($get_user);
	}
	$userLanguage2=selectOne('user',['index_number'=>$my_index]);
	//dd($userLanguage2);
	if(!empty($userLanguage2)){
		$table2=$userLanguage2['type'];
		$get_user_language2=selectOne($table2,['index_number'=>$my_index]);
		$language1=$get_user_language2['language'];
		//dd($get_user);
	}

	
$sql="select * from group_members where group_id='$conversation_id'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$total_participants=mysqli_num_rows($result);
$friend_type=$row['user_type'];

	if($friend_type == "Admin"){
			
		$sql1="select * from admin where index_number='$friend_index'";
		
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
	
		$name=$row1['full_name'];
			
	}
		
	if($friend_type == "Teacher"){
			
		$sql1="select * from teacher where index_number='$friend_index'";
		
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
	
		$name=$row1['full_name'];
			
	}
		
	if($friend_type == "Affiliator"){
			
		$sql1="select * from student where index_number='$friend_index'";
		
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
	
		$name=$row1['full_name'];
			
	}
    $name="Community Group";
	$get_group=selectOne('community_group',['id'=>$conversation_id]);
    $friend_image=$get_group['image'];
?>              
                        
            	
                			<div class="panel-title fixed-header" data-user-id="<?php echo $friend_id; ?>" style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
  <div class="profile-wrapper" style="display: flex; align-items: center;">
    <div class="image-container" style="position: relative; margin-right: 10px;">
      <img src="../<?php echo $friend_image; ?>" class="friend-image" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd;">
      <span class="status-dot" style="width: 12px; height: 12px; background-color: #28a745; border-radius: 50%; position: absolute; bottom: 2px; right: 2px; border: 2px solid white;"></span>
    </div>
    <h4 class="panel-title-text" id="hname"><?php echo $name."(".$total_participants.")"; ?></h4>
  </div>

  <!-- Minimize button on the right -->
  <button 
  class="btn btn-sm btn-primary minimize-chat" 
  title="Minimize"
  data-user-id="<?php echo $friend_id; ?>"
  data-name="<?php echo $name; ?>"
  data-image="../<?php echo $friend_image; ?>"
  data-my-index="<?php echo $my_index; ?>"
  data-friend-index="<?php echo $friend_index; ?>"
  data-convo-id="<?php echo $conversation_id; ?>"
  data-my-type="<?php echo $my_type; ?>"
>
  <i class="fa fa-minus"></i>
</button>
</div>
            </div>
           <div class="panel-body scrollable-chat" id="conversation-panel-body1" style="flex: 1; overflow-y: auto;"><!--panel-body -->
            	<div class="row">
                	<div class=" col-md-12"> 
                    	<table class="table" id="chatRoom1">
                        	<tbody >
<?php
include_once("../controller/config.php");
$my_index=$_GET['my_index'];
$my_type=$_GET['my_type'];
$conversation_id=$_GET['conversation_id'];

$sql="select * from community_chat_group_messages where group_id='$conversation_id'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result)){
	
	$user_index=$row['user_index'];
	$msg=$row['msg'];
	$user_type=$row['user_type'];
	$msg_type=$row['media'];
		$is_read = $row['_isread'];
$user_index = $row['user_index'];
$date = $row['date'];  // e.g. '2025-07-02'
$time = $row['time'];  // e.g. '14:25:30'
if (!$unread_marker_shown && $is_read == 0 && $user_index != $my_index) {
    echo '<tr><td style="border:none;"><div class="unread-marker1">Unread</div></td></tr>';
    $unread_marker_shown = true;
}
$message_date = new DateTime($date);
$today = new DateTime();
$yesterday = (new DateTime())->modify('-1 day');

$formatted_date = "";

if ($message_date->format('Y-m-d') == $today->format('Y-m-d')) {
    $formatted_date = "Today";
} elseif ($message_date->format('Y-m-d') == $yesterday->format('Y-m-d')) {
    $formatted_date = "Yesterday";
} elseif ($message_date->format('W') == $today->format('W')) {
    // This week
    $formatted_date = $message_date->format('l'); // e.g. Monday, Tuesday
} else {
    $formatted_date = $message_date->format('Y-m-d'); // e.g. 2025-07-07
}
if (!isset($last_date) || $last_date !== $date) {
    echo '<tr><td style="text-align:center; color:#888; font-size:12px; padding:6px 0;">' . $formatted_date . '</td></tr>';
    $last_date = $date;
}
	//$sender_index=
	if($user_index==$my_index){
		if($msg_type==''){
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"> '.$msg.'<span class="msg-time">'.$time.'</span> </p></td></tr>';
		}elseif($msg_type=='picture'){
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"><a target="_blank" href="../'.$msg.'"><div style="height: 200px; overflow: hidden;" class="col-8">
					  <img id="output1187" src="../'.$msg.'" style="width:100%;height:100%;" />
					     </a></div> </p></td></tr>';	
		}else{
			echo '<tr class="msg-tr"><td style="border:none;"><p class="msg-p1"><a target="_blank" href="../'.$msg.'">'.$msg_type.'</a></p></td></tr>';
		}
		
		
	}else{
		
		if($user_type == "Admin"){
			
			$sql1="select * from admin where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
			
		}
		
		if($user_type == "Teacher"){
			
			$sql1="select * from teacher where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
			
		}
		
		if($user_type == "Student"){
			
			$sql1="select * from student where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
           // dd($image);
			
		}
        		if($user_type == "Affiliator"){
			
			$sql1="select * from Affiliator where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
           // dd($image);
			
		}
        		if($user_type == "Parents"){
			
			$sql1="select * from Parents where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
           // dd($image);
			
		}
        		if($user_type == "Institution"){
			
			$sql1="select * from Institution where index_number='$user_index'";
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
	
			$image=$row1['image_name'];
            $full_name=$row1['full_name'];
           // dd($image);
			
		}

		if(empty($image)){
            $image="uploads/empty_profile_picture.webp";
        }

		if($msg_type==''){
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" ><p class="msg-p2"><a href="#">'.$full_name.'</a>  '.$msg.'<span class="msg-time">'.$time.'</span> </p></td></tr>';
		}elseif($msg_type=='picture'){
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" ><p class="msg-p2"><a href="#">'.$full_name.'</a> <a target="_blank" href="../'.$msg.'" ><div style="height: 200px; overflow: hidden;" class="col-8">
					  <img id="output1187" src="../'.$msg.'" style="width:100%;height:100%;" />
					     </a></div><span class="msg-time">'.$time.'</span> </p></td></tr>';	
		}else{
			echo '<tr><td style="border:none;"><img class="logo1" src="../'.$image.'" ><p class="msg-p2"><a href="#">'.$full_name.'</a> <a target="_blank" href="../'.$msg.'" >'.$msg_type.'</a><span class="msg-time">'.$time.'</span></p></td></tr>';
		}
	}
	
}

?>
                                          
                        	</tbody>
                    	</table>
                	</div>
            	</div>
            </div><!--/.panel-body -->
             <div class="Divchat fixed-footer" style="z-index: 1;"><!--panel-footer -->
			<div class="col-lg-12" style="padding: 0; margin-left: -2px;">
				<div class="chat-input-wrapper">
  <textarea 
    id="msg" 
    name="msg" 
    class="chat-textarea" 
    rows="2" 
    placeholder="Type a message..."></textarea>

  <div class="chat-actions">
    <button 
      onclick="sendMessage()" 
      class="btn btn-primary btn-icon" 
      type="button"
      title="Send">
      <i class="ion-paper-airplane"></i>
    </button>

    <a 
      href="#modalInsertMedia"
      onClick="showModal2222('<?php echo $my_index; ?>','<?php echo $conversation_id; ?>','<?php echo $friend_index; ?>','<?php echo $my_type; ?>')"
      class="btn btn-success btn-icon" 
      data-toggle="modal"
      title="Attach file">
      <i class="ion-link"></i>
    </a>
  </div>
</div>
				</div><!-- /.col-lg-6 -->
			</div>
                <input type="hidden" name="conversation_id" id="conversation_id" value="<?php echo $conversation_id; ?>">
                <input type="hidden" name="my_index" id="my_index" value="<?php echo $my_index; ?>">
                <input type="hidden" name="friend_index" id="friend_index" value="group">
				<input type="hidden" name="language" id="language" value="<?php echo $language; ?>">
				<input type="hidden" name="language1" id="language1" value="<?php echo $language1; ?>">
                <input type="hidden" name="my_type" id="my_type" value="<?php echo $my_type; ?>">
        	</div><!--/.panel-footer-->
    	</div><!--/. panel--> 
	</div>
</div><!--/.row --> 
<script>
  const minimizedContainer = document.getElementById('minimizedChatsContainer');

  function minimizeChat(friendId, friendName, friendImage, myIndex, conversationId, friendIndex, myType) 
{
    // Hide the modal (assuming one is open at a time)
    $('#chatModal1').modal('hide');

    // Avoid duplicates
    if (document.querySelector(`#minimized-${friendId}`)) return;

    // Create icon
    const icon = document.createElement('div');
    icon.classList.add('minimized-chat-icon');
    icon.id = `minimized-${friendId}`;
    icon.style.backgroundImage = `url(${friendImage})`;
    icon.setAttribute('data-name', friendName);
	icon.setAttribute('data-my-index', myIndex);
icon.setAttribute('data-convo-id', conversationId);
icon.setAttribute('data-friend-index', friendIndex);
icon.setAttribute('data-my-type', myType);


    // Close button
    const closeBtn = document.createElement('div');
    closeBtn.classList.add('minimized-close-btn');
    closeBtn.innerHTML = '&times;';
    closeBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      icon.remove();
    });

    // Restore chat on click
icon.addEventListener('click', function () {
  const myIndex = this.getAttribute('data-my-index');
  const convoId = this.getAttribute('data-convo-id');
  const friendIndex = this.getAttribute('data-friend-index');
  const myType = this.getAttribute('data-my-type');

  // Reopen the correct chat
  showModal333(myIndex, convoId, friendIndex, myType);

  $('#chatModal1').modal('show');
  icon.remove();
});

    icon.appendChild(closeBtn);
    minimizedContainer.appendChild(icon);
  }

  // Attach minimize button
document.querySelectorAll('.minimize-chat').forEach(button => {
  button.addEventListener('click', function () {
    const friendId = this.getAttribute('data-user-id');
    const friendName = this.getAttribute('data-name');
    const friendImage = this.getAttribute('data-image');
    const myIndex = this.getAttribute('data-my-index');
    const conversationId = this.getAttribute('data-convo-id');
    const friendIndex = this.getAttribute('data-friend-index');
    const myType = this.getAttribute('data-my-type');

    $('#chatModal').modal('hide');

    // ✅ Now all variables are defined
    minimizeChat(friendId, friendName, friendImage, myIndex, conversationId, friendIndex, myType);
  });
});


</script>