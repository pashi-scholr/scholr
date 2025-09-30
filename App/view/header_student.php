<?php
 include_once('../controller/config.php'); 
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
//dd($get_user);
if($get_user['type']=="Admin"){
   $get_student=selectOne('Admin',['index_number'=>$_SESSION['index_number']]);
   $country=$get_student['country']; 
}
elseif($get_user['type']=="Teacher"){
$get_student=selectOne('Teacher',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}elseif($get_user['type']=="Student"){
  $get_student=selectOne('student',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}elseif($get_user['type']=="Parents"){
   $get_student=selectOne('Parents',['index_number'=>$_SESSION['index_number']]);
   $country=$get_student['country']; 
}elseif($get_user['type']=="Institution"){
  $get_student=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}
$_SESSION['country']=$country;
if (isset($_SESSION['country']) && !empty($_SESSION['country'])) {
    $_SESSION['ip_data']=
[
      'country' => $_SESSION['country'],
            'region' => $_SESSION['country'],
            'city' => $_SESSION['country']
      ]
    ;
}
	?>
<body class="hold-transition skin-blue sidebar-mini" >
<div class="wrapper">
  <header class="main-header" >
    <!-- Logo -->
	<a href="" class="logo" style="background-color:#fff;">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini" style="background-color:#3a576c;"><strong>Scholr</strong></span>
      <!-- logo for regular state and mobile devices
      <span class="logo-lg"><strong>im</strong></span> -->
	  <img src="../uploads/scholr_logo.png" style="max-width: 100px;"/>
    </a>
	
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top" style="background: rgb(255,255,255);
background: -moz-linear-gradient(90deg, rgba(255,255,255,1) 3%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: -webkit-linear-gradient(90deg, rgba(255,255,255,1) 3%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: linear-gradient(90deg, rgba(255,255,255,1) 3%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff',endColorstr='#1c4463',GradientType=1);
"> 
      <!-- Sidebar toggle button-->
	   <?php if(!isset($_GET['exam_in_progress'])):?>
		<a href="#" class="sidebar-toggle" style="color:#1c4463;" data-toggle="offcanvas" role="button">
       		<span class="sr-only">Toggle navigation</span>
       	</a>
		<ul class="nav navbar-nav quick-nav-tabs" style="margin-left: 15px;">
  <!-- Create Dropdown -->
  <li class="dropdown">
    <a href="#" class="dropdown-toggle nav-pill" data-toggle="dropdown">
        <span class="all-main"><i class="fa fa-plus-circle"></i>Create<span class="caret"></span></span>
    </a>
    <ul class="dropdown-menu">
      <li><a href="venue.php"><i class="fa fa-university"></i> Create Venue</a></li>
<li><a href="tenders.php"><i class="fa fa-gavel"></i> Create Tender</a></li>
    </ul>
  </li>

  <!-- Explore Dropdown -->
  <li class="dropdown">
    <a href="#" class="dropdown-toggle nav-pill" data-toggle="dropdown">
       <span class="all-main"><i class="fa fa-search"></i> Explore <span class="caret"></span></span>
    </a>
    <ul class="dropdown-menu">
      <li><a href="all_explorer.php"><i class="fa fa-graduation-cap"></i>Browse Courses</a></li>
	  <li><a href="all_consultations.php"><i class="fa fa-user-md"></i> Browse Consultations</a></li>
	   <li><a href="venue2.php"><i class="fa fa-university"></i>Satelite Campuses</a></li>
<li><a href="groups.php"><i class="fa fa-users"></i> Groups</a></li>

      <li><a href="product.php"><i class="fa fa-cubes"></i>Find Products</a></li>

    </ul>
  </li>
</ul>
		<div class="navbar-custom-menu">
			<ul class="nav navbar-nav">
            
              <!-- Notifications: style can be found in dropdown.less -->
              <li class="dropdown notifications-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" id="step-notifications">
                  <i class="fa fa-bell-o"></i>
<?php
include_once('../controller/config.php');
$my_type=$_SESSION["type"];
$my_index=$_SESSION["index_number"];

if($my_type == 'Student'){
	
	$sql1="SELECT COUNT(id) FROM main_notifications WHERE notification_target='$my_index' AND _isread='0'";
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$notfi_count=$row1['COUNT(id)'];
	
?>
                  <span class="label label-warning"><?php echo $notfi_count; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <li class="header">You have <?php echo $notfi_count; ?> notifications</li>
                  <li>
                    <!-- inner menu: contains the actual data -->
                    <ul class="menu">
<?php
include_once('../controller/config.php');

$sql="SELECT COUNT(id) FROM main_notifications WHERE _isread='0' and notification_target='$my_index'";
$result=mysqli_query($conn,$sql);
while($row=mysqli_fetch_assoc($result)){
	
	$notification_id=$row['notification_id'];
	
	
		$sql1="SELECT * FROM events WHERE id='$notification_id'";
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		$title1="ZERO";
		
		
		/*echo '<li>
              	<a href="#" onClick="showNotifyEvent('.$notification_id.')">
                    <i class="fa fa-users text-aqua"></i> You have new event - '.$title1.'
                </a>
              </li>
                      
              ';*/


}

?>
					</ul>
                  </li>
                  <li class="footer"><a href="#" onClick="viewAllNotifi()" data-id="<?php echo $_SESSION['index_number'];?>">View all</a></li>
                </ul>
              </li>
<?php }  ?>           
           
<script>
var count = 0;

function viewAllNotifi(){
	var Id = <?php echo $my_index;?>;
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('viewAllNotification').innerHTML = this.responseText;
				$('#modalviewAllNotifications').modal('show');
				count++;
				
    		}
			
  		};	
		
    	xhttp.open("GET", "all_notifications.php?index="+Id+"&type=Student", true);												
  		xhttp.send();
}

function updateNotification(main_notification){
	notifiRead(main_notification);
}

function viewNotifications(std_index,due_month,due_year,notifications_id){
	
	$("#modalviewAllNotifications").modal('hide');
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('viewDuePayment').innerHTML = this.responseText;
				$('#modalviewDuePayment').modal('show');
				
				notifiRead(notifications_id);
    		}
			
  		};	
		
    	xhttp.open("GET", "student_due_payment.php?std_index=" + std_index +"&due_month="+due_month +"&due_year="+due_year, true);												
  		xhttp.send();
	
}

function showNotifyEvent(event_id){
	
	$("#modalviewAllNotifications").modal('hide');
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
		xhttp.onreadystatechange = function() {
				
			if (this.readyState == 4 && this.status == 200) {
				document.getElementById('showEvent2').innerHTML = this.responseText;//MSK-000132
				$('#modalviewEvent5').modal('show');
				notifiRead(event_id);
			}
				
		};	
		
		xhttp.open("GET", "show_events2.php?event_id="+event_id , true);												
		xhttp.send();//MSK-00105-Ajax End
};

function showAllNotfi1(){
	
	if(count > 0){
		viewAllNotifi();
	}
	
}

function countEquel0(){
	
	count = count-count;
	
}
 
</script>           
                   
<!-- Notifications -->              
<?php 
include_once('../controller/config.php');

$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];

$sql="SELECT count(id)
      FROM my_friends
      WHERE my_index='$my_index' AND _status='Pending' AND ( _isread='0' OR _isread IS NULL)";
	  
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$unread_count=$row['count(id)'];

?>              
            	<!-- Messages: style can be found in dropdown.less-->
              <li class="dropdown messages-menu"  id="friend_request" >
              	<a href="#" class="dropdown-toggle" data-toggle="dropdown" onClick="showFriendRequest('<?php echo $my_index; ?>','<?php echo $my_type; ?>')">
                  <i class="fa fa-user-plus"></i>
                  <span class="label label-success"><?php echo $unread_count; ?></span>
                </a>
              </li> 
              	
<script>
//MSK-00147
var intervalID1;
var count3 = 0;
function showFriendRequest(my_index,my_type){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('friend_request').innerHTML = this.responseText;
				//$('#dropdown_menu_frequest').toggle(1);
    		}
			
  		};	
		
    	xhttp.open("GET", "show_friend_request.php?my_index=" + my_index +"&my_type="+my_type , true);												
  		xhttp.send();
	
};

function friendProfile(friend_type,friend_index){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp.onreadystatechange = function() {
																	
			if (this.readyState == 4 && this.status == 200) {
																		
				document.getElementById('fProfile').innerHTML = this.responseText;
				$('#modalviewFriend').modal('show');														
			}
		};
																
		xhttp.open("GET", "friend_profile.php?friend_type=" + friend_type + "&friend_index="+friend_index, true);												
		xhttp.send();	
	
};

function studentProfile(std_index){
	
	$("#modalviewAllDPayment").modal('hide');
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp.onreadystatechange = function() {
																	
			if (this.readyState == 4 && this.status == 200) {
																		
				document.getElementById('stdProfile').innerHTML = this.responseText;
				$('#modalviewStudent').modal('show');														
			}
		};
																
		xhttp.open("GET", "student_profile1.php?std_index=" + std_index , true);												
		xhttp.send();
	
	
	
};

function confirmFriend(my_index,my_type,friend_index){
	
	var do1 = "confirm_friends";
	//$('#dropdown_menu_frequest').toggle('hide');	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				var myArray = eval(xhttp.responseText);
				var msg = myArray[0];
				
				if(msg==1){
					
					showFriendRequest(my_index,my_type);
					
				}
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_friends.php?my_index=" + my_index +"&friend_index="+friend_index +"&do="+do1, true);												
  		xhttp.send();
	
};

</script>          
            
<?php 
include_once('../controller/config.php');
$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];
$unread_msg_count=0;
$sql="SELECT * FROM my_friends WHERE my_index='$my_index'";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
	
	$friend_index=$row['friend_index'];
	$conversation_id=$row['conversation_id'];
	$sql1="SELECT count(id)
		  FROM online_chat
		  WHERE user_index='$friend_index' AND _isread='0' AND conversation_id='$conversation_id'";
		  
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$unread_msg_count+=$row1['count(id)'];
	
}

?> 

              <!-- Messages: style can be found in dropdown.less-->
              <li class="dropdown messages-menu" id="unread_msg">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" >
                  <i class="fa fa-envelope-o"></i>
                  <span class="label label-success"><?php echo $unread_msg_count; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <li class="header">You have <?php echo $unread_msg_count; ?> messages</li>
                  
                  <li>
                    <!-- inner menu: contains the actual data -->
                    <ul class="menu">
<?php

include_once('../controller/config.php');

$index=$_SESSION["index_number"];
$type=$_SESSION["type"];

$time='';
$file_path='';

	$sql="SELECT 
           DISTINCT conversation_id,friend_index 
           FROM
              my_friends
           WHERE
              	my_index='$index'  
           ORDER BY
              conversation_id";
	
	$result=mysqli_query($conn,$sql);
	while($row=mysqli_fetch_assoc($result)){
		
		$conversation_id=$row['conversation_id'];
		$friend_index=$row['friend_index'];
		
		
		$sql3="SELECT * FROM my_friends WHERE conversation_id='$conversation_id' and friend_index='$friend_index'";	
		$result3=mysqli_query($conn,$sql3);
		$row3=mysqli_fetch_assoc($result3);
		$friend_type=$row3['friend_type'];
		
		if($friend_type == "Admin"){
			
			$sql1="SELECT * FROM admin WHERE index_number='$friend_index'";	
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
			
		}
		
		if($friend_type == "Teacher"){
			
			$sql1="SELECT * FROM teacher WHERE index_number='$friend_index'";	
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
			
		}
		
		if($friend_type == "Student"){
			
			$sql1="SELECT * FROM student WHERE index_number='$friend_index'";	
		
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
			
		}
		
		$sql2="SELECT * FROM online_chat WHERE conversation_id='$conversation_id' ORDER BY id DESC LIMIT 1";	
		$result2=mysqli_query($conn,$sql2);
		while($row2=mysqli_fetch_assoc($result2)){
		
			$last_msg=$row2['msg'];
			$msg_time=$row2['time'];
			
			$datetime1 = new DateTime($msg_time);
			$datetime2 = new DateTime();
			
			$interval = $datetime1->diff($datetime2);
			$year = $interval->format('%y y ');
			$month = $interval->format('%m m ');
			$days = $interval->format('%a d');
			$hours = $interval->format('%h h');
			$minutes = $interval->format('%i mins');
			$seconds = $interval->format('%s sec');
			
			if($year>0){
				$time=$year;
			}else if($month>0){
				$time=$month;
			}else if($days>0){
				$time=$days;
			}else if($hours>0){
				$time=$hours;
			}else if($minutes>0){
				$time=$minutes;
			}else{
				$time=$seconds;
			}
			
			
			if($type=="Admin"){
				$file_path="my_friends.php?do=showChatBox&my_index=$index&conversation_id=$conversation_id&friend_index=$friend_index&my_type=$type";
			}
			
			
			if($type=="Teacher"){
				$file_path="my_friends2.php?do=showChatBox&my_index=$index&conversation_id=$conversation_id&friend_index=$friend_index&my_type=$type";
			}
			
			if($type=="Student"){
				$file_path="my_friends1.php?do=showChatBox&my_index=$index&conversation_id=$conversation_id&friend_index=$friend_index&my_type=$type";
			}
			
			
?>                      
                      
                      <li><!-- start message -->
                        <a href="<?php echo $file_path; ?>" onClick="msgRead('<?php echo $index; ?>','<?php echo $conversation_id; ?>','<?php echo $friend_index; ?>','<?php echo $type; ?>')">
                          <div class="pull-left">
                            <img src="../<?php echo $friend_image; ?>" class="img-circle" alt="User Image">
                          </div>
                          <h4>
                            <?php echo $friend_name; ?>
                            <small><i class="fa fa-clock-o"></i> <?php echo $time; ?></small>
                          </h4>
                          <p><?php echo $last_msg; ?></p>
                        </a>
                      </li><!-- end message -->
                      
 <?php } } ?>    
 
                    </ul>
                  </li>
                  <li class="footer"><a href="my_friends1.php">See All Messages</a></li>
                </ul>
              </li> 
<script>

$('body').on('click', '.dropdown-toggle', function (e){
//MSK-000122	
	
    //e.preventDefault();
   clearInterval(intervalID1);
  
 	
});
              
function unreadMsg(my_index,my_type){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('unread_msg').innerHTML = this.responseText;
				
    		}
			
  		};	
		
    	xhttp.open("GET", "unread_msg.php?my_index=" + my_index +"&my_type="+my_type , true);												
  		xhttp.send();
	
};     

function notifiRead(id){
	
	var do1 = "confirm_notifications_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_notifications_read.php?id=" + id + "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
			
}; 


function msgRead(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index + "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
			
};   
function unreadMsgCount1(my_index,my_type){
	
	intervalID1 = setInterval(function(){
		
		count3++;		
					
		$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
			
					
		if(count3 == 10){
			clearInterval(intervalID1);
			count3 = 0;
					
		}	
																	   
	}, 1000); // 1000 milliseconds = 1 second.
	
	
};

function unreadMsgCount(my_index,my_type){
	
	intervalID1 = setInterval(function(){
		
		count3++;		
					
		$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
			
					
		if(count3 == 10){
			clearInterval(intervalID1);
			count3 = 0;
					
		}	
																	   
	}, 1000); // 1000 milliseconds = 1 second.
	
	
};      
              
</script>

<?php 

$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];

?>

<?php
include_once('../controller/config.php');

if($type=="Student"){
	$sql="SELECT * FROM student where index_number='$index'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);
}

if($type=="Teacher"){
	$sql="SELECT * FROM teacher where index_number='$index'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);	
}

if($type=="Admin"){
	$sql="SELECT * FROM admin where index_number='$index'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);	
}
if(empty($row['image_name'])){
  $row['image_name']="uploads/empty_profile_picture.webp";
}
?> 

                <!-- User Account: style can be found in dropdown.less -->
            	<li class="dropdown user user-menu" id="step-profile">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                      <img src="../<?php echo $row['image_name']; ?>" class="user-image" alt="User Image">
                      <span class="hidden-xs"><?php echo $row['i_name']; ?></span>
                    </a>
                    <ul class="dropdown-menu">
                      <!-- User image -->
                      <li class="user-header" style="background-color:#1c4463;">
                        <img src="../<?php echo $row['image_name']; ?>" class="img-circle" alt="User Image">
        
                        <p>
                          <?php echo $row['i_name']; ?> - <?php echo $type; ?>
                          <?php
                          		$date = strtotime($row['reg_date']);
                                echo '<small>'."Member since ".date('M'.'.'.' Y', $date).'</small>';
                           ?>
                        </p>
                      </li>
                      <!-- Menu Body -->
                      
                      <!-- Menu Footer-->
                      <li class="user-footer">
                        <div class="pull-left">
                          <a href="my_profile.php" class="btn btn-default btn-flat">Profile</a>
                        </div>
                        <div class="pull-right">
                           <a href="../model/signout.php" class="btn btn-default btn-flat">Sign out</a>
                        </div>
                      </li>
                    </ul>
              </li>
            </ul> 
        </div>
		<?php endif; ?>
	</nav>
	
  </header>
  <div class="row" id="fProfile">
        
  </div>
  <div id="viewDuePayment">
    
  </div>
  <div id="viewAllNotification">
    
  </div>
  <div id="stdProfile">
    
  </div>
  <div id="showEvent2">
  
  </div>
  
   <!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade" id="deleteConfirmReq" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to Delete this Friend Request.
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYesReq" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000125 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>
    
    <script>

$('body').on('click', '.confirm-delete-friend-req', function (e){
//MSK-000122		
    e.preventDefault();
    var id = $(this).data('id');
	$('#deleteConfirmReq').data('id1', id).modal('show');//MSK-000123
	

});

$('#btnYesReq').click(function() {
//MSK-000126
    var myArray = $('#deleteConfirmReq').data('id1').split(',');	
	var my_index = myArray[0];
	var friend_index = myArray[1];

	var do1 = "delete_friend_request";	
		
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
			
				if(myArray[0]==1){//MSK-000130
				
					$("#deleteConfirmReq").modal('hide');	
					 Delete_alert(myArray[0])
				
				 }
		
				 if(myArray[0]==2){//MSK-000137
			
					$("#deleteConfirmReq").modal('hide');
					 Delete_alert(myArray[0])
					
				 }

    		}
			
  		};	
    	
		xhttp.open("GET", "../model/delete_friend_request.php?my_index=" + my_index + "&friend_index="+friend_index + "&do="+do1  , true);												
  		xhttp.send();//MSK-000127-Ajax End
	 			   		
});

function Delete_alert(msg){
//MSK-000136	
	if(msg==1){
		
    	var myModal = $('#delete_Success');
		myModal.modal('show');
		
		clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
			
    	}, 3000));
			
	}
	
	if(msg==2){
		
    	var myModal = $('#connection_Problem');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}

};	

</script>
    
<style>
	
.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}  
  /* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

</style>
<div id="check_compatibility" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" style="color: white!important;" ><span class="fa fa-search"></span>Device Compatibility Check</h4>
		<p class="text-white">Please ensure that you have passed this compatibility test so that you won't face any disruptions.</p>
      </div>
	  <div class="modal-body" style="color: black!important;">
		<div class="row">
			<div class="col-md-12">
			  <p id="progress" style="font-family:sans-serif">Your browser is really slow!..</p>
			</div>
			<div id="output" style="margin-left:10px;"></div>
		</div>
      </div>
      <div class="modal-footer">
	  <a href="dashboard1.php"><button class="btn btn-success pull-left">Reload and Try Again</Button></a>
      </div>
    </div>
  </div>
</div>
<script>
	/*
function DeviceCheck(check_compatibility){
	const connection =
  navigator.connection ||
  navigator.mozConnection ||
  navigator.webkitConnection;
const effectiveType = connection.effectiveType;
const downlink = connection.downlink;
document.getElementById('network_speed').innerTextL=downlink;
console.log('connection: ', connection);
console.log('Effective connection type:', effectiveType);
console.log('Downlink speed:', downlink);

fetch('https://whatismyip.com/api/ipinfo')
  .then(response => response.json())
  .then(data => console.log(data));	
}
const FastSpeedtest = require("fast-speedtest-api");
 
let speedtest = new FastSpeedtest({
    token: "your-app-token", // required
    verbose: false, // default: false
    timeout: 10000, // default: 5000
    https: true, // default: true
    urlCount: 5, // default: 5
    bufferSize: 8, // default: 8
    unit: FastSpeedtest.UNITS.Mbps // default: Bps
});
 
speedtest.getSpeed().then(s => {
    console.log(`Speed: ${s} Mbps`);
}).catch(e => {
    console.error(e.message);
});*///JUST AN EXAMPLE, PLEASE USE YOUR OWN PICTURE!
var imageAddr = "https://app.scholrs.com/app/uploads/internet_image.png"; 
var downloadSize = 7300000; //bytes

function ShowProgressMessage(msg) {
    if (console) {
        if (typeof msg == "string") {
           // console.log(msg);
        } else {
            for (var i = 0; i < msg.length; i++) {
               // console.log(msg[i]);
            }
        }
    }
    
    var oProgress = document.getElementById("progress");
    if (oProgress) {
        var actualHTML = (typeof msg == "string") ? msg : msg.join("<br />");
        oProgress.innerHTML = actualHTML;
    }
}

function InitiateSpeedDetection() {
    ShowProgressMessage("Calculating, please wait...");
    window.setTimeout(MeasureConnectionSpeed, 1);
};    

if (window.addEventListener) {
    window.addEventListener('load', InitiateSpeedDetection, false);
} else if (window.attachEvent) {
    window.attachEvent('onload', InitiateSpeedDetection);
}

function MeasureConnectionSpeed() {
    var startTime, endTime;
    var download = new Image();
    download.onload = function () {
        endTime = (new Date()).getTime();
        showResults();
    }
    
    download.onerror = function (err, msg) {
        ShowProgressMessage("Invalid image, or error downloading");
    }
    
    startTime = (new Date()).getTime();
    var cacheBuster = "?nnn=" + startTime;
    download.src = imageAddr + cacheBuster;
    
    function showResults() {
        var duration = (endTime - startTime) / 1000;
        var bitsLoaded = downloadSize * 8;
        var speedBps = (bitsLoaded / duration).toFixed(2);
        var speedKbps = (speedBps / 1024).toFixed(2);
        var speedMbps = (speedKbps / 1024).toFixed(2);
        ShowProgressMessage([
            "Your connection speed is: "+speedMbps + " Mbps "
        ]);
    }
}
// Function to check for audio and camera
async function checkDevices() {
      try {
        const devices = await navigator.mediaDevices.enumerateDevices();
        const output = document.getElementById("output");

        // Check for audio input devices (microphones)
        const hasMicrophone = devices.some(device => device.kind === 'audioinput');

        // Check for video input devices (cameras)
        const hasCamera = devices.some(device => device.kind === 'videoinput');

        // Display results
        output.innerHTML = `
         <div style="font-family: sans-serif; line-height: 1.8;">
    <p><i class="fa fa-microphone" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;<strong>Microphone Available:</strong> ${hasMicrophone ? 'Yes' : 'No'}</p>
    <p><i class="fa fa-camera" aria-hidden="true"></i>&nbsp;&nbsp;<strong>Camera Available:</strong> ${hasCamera ? 'Yes' : 'No'}</p>
  </div>
        `;
      } catch (error) {
        console.error("Error accessing devices:", error);
        document.getElementById("output").innerText = "Unable to access media devices.";
      }
    }

    // Run the check when the page loads
    checkDevices();
</script>
<script>
// This function sends a silent AJAX request to update_status.php
function updateUserStatus() {
  fetch('../model/update_status.php')
    .then(response => {
      if (!response.ok) throw new Error("Network response was not ok");
      return response.text();
	 
    })
    .then(data => {
      //console.log("User status updated");
    })
    .catch(error => {
      //console.error("Error updating user status:", error);
    });
}

// Run once immediately
updateUserStatus();

// Run every 30 seconds
setInterval(updateUserStatus, 60000); // 30,000 milliseconds = 30 seconds
</script>
