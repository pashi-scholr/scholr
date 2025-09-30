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
     <li><a href="subject.php"><i class="fa fa-book"></i>Create Course</a></li>
      <li><a href="consultations.php"><i class="fa fa-stethoscope"></i> Create Consult</a></li>
	  <li><a href="venue.php"><i class="fa fa-university"></i> Create Venue</a></li>
<li><a href="product.php"><i class="fa fa-cubes"></i>Create Products</a></li>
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
		
		  xhttp.open("GET", "all_notifications.php?index="+Id+"&type=Institution", true);													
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
$type=$my_type;
$index=$my_index;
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
if($type=="Affiliator"){
	$sql="SELECT * FROM affiliator where index_number='$index'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);	
}
if($type=="Institution"){
	$sql="SELECT * FROM institution_user where index_number='$index'";
	$result=mysqli_query($conn,$sql);
	$row=mysqli_fetch_assoc($result);	
}
if(empty($row['image_name'])){
  $row['image_name']="uploads/empty_profile_picture.webp";
}
?> 

                <!-- User Account: style can be found in dropdown.less -->
                <li class=" user user-menu">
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
                          <a href="institution_profile.php" class="btn btn-default btn-flat">Profile</a>
                        </div>
                        <div class="pull-right">
                           <a href="../model/signout.php" class="btn btn-default btn-flat">Sign out</a>
                        </div>
                      </li>
                    </ul>
              </li>
            </ul> 
        </div>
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