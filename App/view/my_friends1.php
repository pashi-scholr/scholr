<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_student.php'); ?>
<?php include_once('sidebar1.php'); ?>
<?php include_once('alert.php'); ?>

<style>
    .unread-marker {
    text-align: center;
    font-size: 12px;
    color: gray;
    padding: 4px 0;
    font-style: italic;
}
    .unread-marker1 {
    text-align: center;
    font-size: 12px;
    color: gray;
    padding: 4px 0;
    font-style: italic;
}
.msg-time {
    display: block;
    font-size: 11px;
    color: #fff;
    margin-top: 4px;
    text-align: right;
}

    .badge-danger {
    background-color: red;
    color: white;
    padding: 3px 7px;
    border-radius: 12px;
    font-size: 12px;
}
    .msg-preview {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
    max-width: 100%;
}
#tableMyFriend1 tr,
#tableMyFriend2 tr {
    transition: background-color 0.3s ease;
    cursor: pointer;
}

#tableMyFriend1 tr:hover,
#tableMyFriend2 tr:hover {
    background-color: #f5f5f5;
}
#chatModalBody {
    max-height: 80vh;
    overflow-y: auto;
}
.msg-p1{
	
	max-width:250px !important;
	word-break: break-all;
	float:right;
	text-align:left;
	font-size:11px;  
	font-weight:700;
	
	background-color:#5bc0de;
	color:white;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}

.msg-p2{
	
	max-width:250px !important;
	word-break: break-all;
	float:left;
	text-align:left;
	font-size:11px;  
	font-weight:600;
	
	background-color:#dbdada;
	color:black;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}


body{
	overflow-y:scroll;
	
}

.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}

.friend-image{
	float: left;
	width: 80px;
	height: 80px;
	
	
	text-align: center;
	
}

/* Hide scrollbar but keep scroll functionality */
/* Hide scrollbar but keep scroll functionality 
#chatModal .modal-dialog {
    overflow: hidden;
}*/
#conversation-panel-body {
   /* height: 60vh;*/
    overflow-y: auto;
    -ms-overflow-style: none;  /* IE/Edge */
    scrollbar-width: none;     /* Firefox */
}
/*
#conversation-panel-body::-webkit-scrollbar {
    display: none;             /* Chrome, Safari */
/*}
*/

.div-logo {
	float: left;
	height: 130px;
}

.logo1{
	float: left;
	width: 35px;
	height: 35px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
	margin-bottom:5px;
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
.preview-img {
  width: 225px;
  height: 220px;
  border: 1px solid #ccc;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  overflow: hidden;
  font-family: monospace;
  font-size: 12px;
  padding: 5px;
  white-space: pre-wrap;
}
</style>
 <script>
      $(function () {
        
        $('#tableMyFriend').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": true,
          "ordering": false,
          "info": true,
		  "pageLength": 4,
          "autoWidth": false
        });
      });
    </script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
Inbox        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Inbox</a></li>
            <li><a href="#">My Chats</a></li>
    	</ol>
	</section>
    
    <!-- table for view all records //MSK-00112 -->
    <section class="content" > <!-- Main content -->
        <div class="row" id="table1">
           
            <div class="col-md-12">
                <div class="box">
                   
                    <div class="box-body table-responsive">
                        <div class="container">
                         <a href="#" 
   onClick="cNewMessage('<?php echo $my_index; ?>','<?php echo $my_type; ?>')" 
   class="btn btn-sm bg-orange-active" 
   data-id="" 
   data-toggle="modal">
   <span class="glyphicon glyphicon-plus"></span> Create Group
</a>
</div>
          <div class="container">
            <div class="row">
                <div class="col-md-6">
                        <table id="tableMyFriend1" class="table ">
                            <thead>
                                <th class="col-md-1"></th>
                                <th class="col-md-5"></th>
                                <th class="col-md-6"></th>
                            </thead>
                            
                            <tbody>
                                 <h4>Chats</h4>
<?php
include_once('../controller/config.php');
$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];

$current_year=date('Y');
$sql="select * from my_friends where my_index='$my_index' and _status='Friend'";
$result=mysqli_query($conn,$sql);
//dd($result);
if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
    	//dd($row);
		$friend_type=$row['friend_type'];
		$friend_index=$row['friend_index'];
		$conversation_id=$row['conversation_id'];
        $row_count=0;
        $unread_count="";
        $mssg="";
        $friend_image="uploads/empty_profile_picture.webp";
$sql = "SELECT msg FROM online_chat WHERE conversation_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$stmt->bind_result($mssg);
$stmt->fetch();
$stmt->close();
$is_read="0";

$stmts = mysqli_query($conn,"SELECT COUNT(*) as unread_count FROM online_chat WHERE conversation_id = '$conversation_id' AND _isread = '0' AND user_index != '$my_index'");
$row_count=mysqli_fetch_assoc($stmts);


$unread_count = $row_count['unread_count'];
$get_friend_id=selectOne('user',['index_number'=>$friend_index]);
$friend_id=$get_friend_id['id'];
//dd($_SESSION);
		if($friend_type=="Student"){
			$sql1="SELECT * FROM student WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
		}
		
		if($friend_type=="Teacher"){
			$sql1="SELECT * FROM teacher WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
            //dd($friend_name);
		}
		
		if($friend_type=="Admin"){
			$sql1="SELECT * FROM admin WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
			
		}
		if(empty($friend_image)){
			$friend_image="uploads/empty_profile_picture.webp";
		}	
		
?>   
                               <tr onclick="showModal('<?php echo $my_index; ?>','<?php echo $conversation_id; ?>','<?php echo $friend_index; ?>','<?php echo $my_type; ?>')" style="cursor: pointer;">
                                    <td>
  <div data-user-id="<?php echo $friend_id; ?>" style="position: relative; display: inline-block;">
    <img src="../<?php echo $friend_image; ?>" class="friend-image"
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

                                    <td id="td1_<?php echo $row['id']; ?>">
									<a href="#"onClick="friendProfileX('<?php echo $friend_type; ?>','<?php echo $friend_index; ?>')"><?php echo $friend_name; ?> </a><br>
                                        
                                        <?php 
											if($friend_type == "Student"){
												
												$sql2="select * 
													   from course_logs
													   inner join subject
													   on course_logs.course_id=subject.id
													   where course_logs.index_number='$friend_index'";
												$result2=mysqli_query($conn,$sql2);
												$row2=mysqli_fetch_assoc($result2);
												
												echo "<small> Student - ".$row2['name']."</small><br>";
												
											}
										
											if($friend_type == "Teacher"){
												echo "<small> Teacher </small><br>";
											}
											
											if($friend_type == "Admin"){
												echo "<small> Admin </small><br>";
											}
										?>  
                                        <p class="msg-preview"><?php echo $mssg; ?>  <?php if ($unread_count > 0) echo '<span class="badge badge-danger">'.$unread_count.' </span>'; ?></p>  
                                    </td>  
                                     
                                    <td>
                                         
<!--MSK-00146 
<a href="#" onClick="showModal('<?php// echo $my_index; ?>','<?php //echo $conversation_id; ?>','<?php// echo $friend_index; ?>','<?php //echo $my_type; ?>')" class="btn btn-primary btn-xs"  >Send Messege</a>--> 
                                    </td>
                                    
                                </tr>
<?php } } ?>
                            </tbody>
                        </table>
                </div>
                <div class="col-md-6">
                                            <table id="tableMyFriend2" class="table ">
                                              
                            <thead>
                                <th class="col-md-1"></th>
                                <th class="col-md-5"></th>
                                <th class="col-md-6"></th>
                            </thead>
                            <tbody>
                                  <h4>Groups</h4>
<?php
include_once('../controller/config.php');
$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];

$current_year=date('Y');
$my_index = $_SESSION["index_number"];

// Step 1: Get all course_ids for the student
$course_sql = "SELECT course_id FROM course_logs WHERE index_number='$my_index'";
$course_result = mysqli_query($conn, $course_sql);

$course_ids = [];
while ($course_row = mysqli_fetch_assoc($course_result)) {
    $course_ids[] = $course_row['course_id'];
}

$all_groups_result = null;

if (!empty($course_ids)) {
    $course_ids_str = implode("','", $course_ids);

    // Step 2: Unified SQL query with UNION
    $group_sql = "
        (
            SELECT 
                cg.id AS group_id, 
                cg.group_name, 
                gm.student_index, 
                gm.user_type,
                'member' AS membership_status
            FROM chat_groups cg
            JOIN chat_group_members gm ON cg.id = gm.group_id
            WHERE gm.student_index = '$my_index'
        )
        UNION
        (
            SELECT 
                cg.id AS group_id, 
                cg.group_name, 
                NULL AS student_index, 
                NULL AS user_type,
                'eligible_to_join' AS membership_status
            FROM chat_groups cg
            WHERE cg.created_by != '$my_index'
              AND cg.id NOT IN (
                  SELECT group_id FROM chat_group_members WHERE student_index = '$my_index'
              )
              AND EXISTS (
                  SELECT 1 
                  FROM chat_group_members gm
                  JOIN course_logs cl ON gm.student_index = cl.index_number
                  WHERE cl.course_id IN ('$course_ids_str') 
                    AND gm.group_id = cg.id
              )
        )
    ";

    $all_groups_result = mysqli_query($conn, $group_sql);
    //dd($all_groups_result);
}

//dd($result11);
if ($all_groups_result && mysqli_num_rows($all_groups_result) > 0) {
    while ($row = mysqli_fetch_assoc($all_groups_result)) {
    	$group_name=$row['group_name'];
		$friend_type=$row['user_type'];
		$friend_index=$row['student_index'];
		$conversation_id=$row['group_id'];
        $mssg1="";
        $row_count="";
       // dd($group_name);
		$sql = "SELECT msg FROM chat_group_messages WHERE group_id = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $conversation_id);
$stmt->execute();
$stmt->bind_result($mssg1);
$stmt->fetch();
$stmt->close();

$stmtss = mysqli_query($conn,"SELECT COUNT(*) as unread_count FROM chat_group_messages WHERE group_id = '$conversation_id' AND _isread = '0' AND _readBy != 'my_index'");
$row_count1=mysqli_fetch_assoc($stmtss);
 
/*$stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM chat_group_messages WHERE group_id = ? AND _isread = 0 AND _readBy != ?");
$stmt->bind_param("ss", $conversation_id, $my_index);
$stmt->execute();
$result = $stmt->get_result();
$row_count1 = $result->fetch_assoc();*/

$unread_count1 = $row_count1['unread_count'];
		if($friend_type=="Student"){
			$sql1="SELECT * FROM student WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
		}
		
		if($friend_type=="Teacher"){
			$sql1="SELECT * FROM teacher WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
		}
		
		if($friend_type=="Admin"){
			$sql1="SELECT * FROM admin WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['full_name'];
			$friend_image=$row1['image_name'];
			
		}
		
			$friend_image="uploads/empty_profile_picture.webp";
	
$sql222="select * from chat_group_members where group_id='$conversation_id'";
$result222=mysqli_query($conn,$sql222);
$row222=mysqli_fetch_assoc($result222);
$total_participants=mysqli_num_rows($result222);
 $membership_status = $row['membership_status'];
 if($membership_status == 'member'){?>
  <tr onClick="showModal333('<?php echo $my_index; ?>','<?php echo $conversation_id; ?>','<?php echo $my_type; ?>')" style="cursor: pointer;">
    <?php } else{ ?>
  
<tr>
<?php } ?>  
                               
                                    <td><img src="../<?php echo $friend_image; ?>" class="friend-image"></td>
                                    <td id="td1_<?php echo $row1['id']; ?>">
									<a href="#"><?php echo $group_name; ?></a><br>
                                    <?php echo "Participants(".$total_participants.")";?><br>
                                     <p class="msg-preview"><?php if($membership_status != 'member'){ }?>  <?php if ($unread_count1 > 0) echo '<span class="badge badge-danger">'.$unread_count1.' </span>'; ?></p> 
                                    </td>
                                    <td>
<!--MSK-00146 -->
<?php // Get course

//dd($result11);
if($membership_status != 'member'){
    echo "<a href='../model/join_group.php?group_id={$row['group_id']}&student={$my_index}' class='btn btn-sm btn-primary float-right'>Join</a>";
}else{?>
<!--<a href="#" onClick="showModal333('<?php //echo $my_index; ?>','<?php //echo $conversation_id; ?>','<?php //echo $my_type; ?>')" class="btn btn-primary btn-xs"  >Send Messege</a>-->
<?php }

?>

                                    </td>
                                    
                                </tr>
<?php } } ?>
                            </tbody>
                        </table>
                </div>
            </div>
          </div>

                	</div><!-- /.box-body -->	
                </div>
            </div>
            <!--<div class="col-md-6" id="showMsg" style=" height:520px;">
        
    		</div>
            <div class="col-md-6" id="showMsg1" style=" height:520px;">
        
    		</div>-->
                        <!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 800px;">
    <div class="modal-content">
      <div class="modal-body" id="chatModalBody">
        <!-- AJAX content will be loaded here -->
      </div>
    </div>
  </div>
</div>

                        <!-- Chat Modal -->
<div class="modal fade" id="chatModal1" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 800px;">
    <div class="modal-content">
      <div class="modal-headers">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body" id="chatModalBody1">
        <!-- AJAX content will be loaded here -->
      </div>
    </div>
  </div>
</div>
        </div>
    </section> <!-- End of table section --> 

    <div class="row" id="fProfile">
        
    </div>

    <div id="cGMsg"></div>
    
	<div class="modal msk-fade" id="modalInsertMedia" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<!--<input class="form-control rounded-input" type="file" id="file-input" name="msg" />-->
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
      <div class="file-upload-box" data-index="0">
        <div id="output0" class="preview-img"></div>
		<div class="row">
			<div class="col-md-4">
        <div class="upload-instruction">
          <p>Drag & drop or<button type="button" class="upload-btn"><h5>Browse</h5></button></p>
          <input type="file" class="file-input" id="file-input" name="msg"   accept="
        image/png,
        image/jpeg,
        image/webp,
        application/pdf,
        application/msword,
        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
        application/vnd.ms-excel,
        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
        application/vnd.ms-powerpoint,
        application/vnd.openxmlformats-officedocument.presentationml.presentation,
        text/plain,
        application/zip,
        application/x-zip-compressed,
        .csv
       " hidden />
        </div>
		</div>
		<div class="col-md-4">
        <div class="error-text text-danger mt-1"></div>
		</div>
		  <small class="form-text text-muted"></small>
      </div>
	  </div>
    </div>
                                </div><!--/.modal body-->
                                <div class="panel-footer ">
								<input type="hidden" name="conversation_id" id="conversation_id1" >
                                <input type="hidden" name="user_index" id="my_index1">
                               <input type="hidden" name="friend_index" id="friend_index1" v>
                                <input type="hidden" name="user_type" id="my_type1" >
                                    <button type="submit" class="btn btn-info" name="do" value="upload_media" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->


    	<div class="modal msk-fade" id="modalInsertMedia1" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia1" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<!--<input class="form-control rounded-input" type="file" id="file-input" name="msg" />-->
                                <div class="col-md-2"></div>
                                <div class="col-md-8">
      <div class="file-upload-box" data-index="0">
        <div id="output0" class="preview-img"></div>
		<div class="row">
			<div class="col-md-4">
        <div class="upload-instruction">
          <p>Drag & drop or<button type="button" class="upload-btn"><h5>Browse</h5></button></p>
          <input type="file" class="file-input" id="file-input" name="msg"   accept="
        image/png,
        image/jpeg,
        image/webp,
        application/pdf,
        application/msword,
        application/vnd.openxmlformats-officedocument.wordprocessingml.document,
        application/vnd.ms-excel,
        application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,
        application/vnd.ms-powerpoint,
        application/vnd.openxmlformats-officedocument.presentationml.presentation,
        text/plain,
        application/zip,
        application/x-zip-compressed,
        .csv
       " hidden />
        </div>
		</div>
		<div class="col-md-4">
        <div class="error-text text-danger mt-1"></div>
		</div>
		  <small class="form-text text-muted"></small>
      </div>
	  </div>
    </div>
                                </div><!--/.modal body-->
                                <div class="panel-footer ">
								<input type="hidden" name="conversation_id" id="conversation_id1" >
                                <input type="hidden" name="user_index" id="my_index11">
                               <input type="hidden" name="friend_index" id="friend_index11" v>
                                <input type="hidden" name="user_type" id="my_type11" >
                                    <button type="submit" class="btn btn-info" name="do" value="upload_group_media" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->
<script>



function cNewMessage(my_index, my_type){
   // console.log("WORKING");
    var xhttp = new XMLHttpRequest();  
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
           // console.log(this.responseText);
            document.getElementById('cGMsg').innerHTML = this.responseText;
            $('#modalcNewMessage').modal('show');
        }
    };	
    xhttp.open("GET", "create_group.php?my_index=" + my_index + "&my_type=" + my_type, true);													
    xhttp.send();
}
//MSK-00147
function showModal222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id1").value =conversation_id;
		document.getElementById("my_index1").value =my_index;
		document.getElementById("friend_index1").value =friend_index;
		document.getElementById("my_type1").value =my_type;  
};

function showModal2222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id11").value =conversation_id;
		document.getElementById("my_index11").value =my_index;
		document.getElementById("friend_index11").value =friend_index;
		document.getElementById("my_type11").value =my_type;  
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

var timer1=0;
var myVar;
var intervalID;
var intervalID1;

function showModal(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal').modal('show');
    msgRead(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "conversation_history_student.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread();
                //scrollToBottom();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}

function showModal333(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal1').modal('show');
    msgRead1(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody1').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "group_conversation_history_student.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody1').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread1();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody1').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}
/*
function showModal333(my_index,conversation_id,my_type){
	
	timer1-=timer1;
	clearInterval(intervalID);
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('showMsg1').innerHTML = this.responseText;
				$('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
				 
    		}
			
  		};	
		
    	xhttp.open("GET", "group_conversation_history_student.php?my_index=" + my_index + "&my_type="+my_type + "&conversation_id="+conversation_id, true);												
  		xhttp.send();//MSK-00149--End Ajax
								
};*/
 		
function sendMessage() {
    var mom = $('.Divchat');
    var msg = document.getElementById('msg').value;
    var language = document.getElementById('language').value;
    var language1 = document.getElementById('language1').value;
    var my_index = document.getElementById('my_index').value;
    var conversation_id = document.getElementById('conversation_id').value;
    var friend_index = document.getElementById('friend_index').value;
    var my_type = document.getElementById('my_type').value;
 // console.log(friend_index,my_type);
    var user_type = "Student";
    var do1 = "add_message";
    var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
    var mailformat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var urlRegex = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
    if(language==language1){
                 if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                     if(friend_index=="group"){
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                    timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                         showCurrentmsg(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                    timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }
                            

                            if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } 
					
	else{
 const options1 = {
        method: 'POST',
        headers: {
            accept: 'application/json',
            'content-type': 'application/json',
            authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
        },
        body: JSON.stringify({
            response_as_dict: true,
            attributes_as_list: false,
            show_base_64: true,
            show_original_response: false,
            providers: 'google',
            text: msg,
            source_language: language1,
            target_language: language
        })
    };

	//console.log(options1);

    fetch('https://api.edenai.run/v2/translation/automatic_translation', options1)
        .then(res => res.json())
        .then((res) => {
            var msg = res.google.text;

            const options = {
                method: 'POST',
                headers: {
                    accept: 'application/json',
                    'content-type': 'application/json',
                    authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
                },
                body: JSON.stringify({
                    response_as_dict: true,
                    attributes_as_list: false,
                    show_base_64: true,
                    show_original_response: false,
                    providers: "google",
                    language: language1,
                    text: msg,
                })
            };

            fetch('https://api.edenai.run/v2/text/moderation', options)
                .then(response => response.json())
                .then((response) => {
                    if (response.google.nsfw_likelihood_score < 0.5) {
                        if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                     if(friend_index=="group"){
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                     $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                     timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                        showCurrentmsg(my_index, conversation_id, friend_index);
                                         $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                         timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                   
                                    
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();


                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom1').load("group_conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();

                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }

                       
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } else {
                        mom.removeClass('has-success has-feedback');
                        mom.children("span").remove();
                        mom.addClass('has-error has-feedback');
                        mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Offensive text detected!" ></span>');
                    }
                })
                .catch(err => console.error(err));
        })
        .catch(err => console.error(err));
	}
   
}

document.onkeydown = function (evt) {
    var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
    if (keyCode == 13 && !evt.shiftKey) { // allow Shift+Enter for newline
        evt.preventDefault(); // prevent default form submission or newlines
        sendMessage();
    }
};

    
function showCurrentmsg(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom').innerHTML = this.responseText;
				$("#msg").focus();	
				$('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "conversation_history_student1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

};

function showCurrentmsg1(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom1').innerHTML = this.responseText;
				$("#msg1").focus();	
				$('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "group_conversation_history_student1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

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
		
		intervalID1 = setInterval(function(){
										
			$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.
		
};

function msgRead1(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			  
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
                // console.log(xhttp.responseText);
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
xhttp.open("GET", "../model/confirm_group_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index +"&my_index="+my_index+ "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
        intervalID1 = setInterval(function(){
										
			$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.	
		
};
function scrollToBottom() {
    const chatBody = document.getElementById("conversation-panel-body");
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}
function scrollToBottom1() {
    const chatBody = document.getElementById("conversation-panel-body1");
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

// Wait until document is fully loaded
function scrollToFirstUnread() {
    const unreadMessage = document.querySelector('#conversation-panel-body .unread-marker');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

function scrollToFirstUnread1() {
    const unreadMessage = document.querySelector('#conversation-panel-body1 .unread-marker1');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body1");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}


</script>

<?php
if(isset($_GET["do"])&&($_GET["do"]=="showChatBox")){///meeka mokadda
	
	$my_index=$_GET['my_index'];
	$my_type=$_GET['my_type'];
	$conversation_id=$_GET['conversation_id'];
	$friend_index=$_GET['friend_index'];

	echo '<script>','showModal('.$my_index.','.$conversation_id.','.$friend_index.',"'.$my_type.'");','</script>';
	echo '<script>','msgRead('.$conversation_id.','.$friend_index.','.$my_index.',"'.$my_type.'");','</script>';

	
}

if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
  
	$msg=$_GET['msg'];
	
		if($msg==1){
	$my_index=$_GET['my_index'];
	$my_type=$_GET['my_type'];
	$conversation_id=$_GET['conversation_id'];
	$friend_index=$_GET['friend_index'];
//dd($_GET);
	echo '<script>','showModal('.$my_index.','.$conversation_id.','.$friend_index.',"'.$my_type.'");','</script>';
	echo '<script>','msgRead('.$conversation_id.','.$friend_index.','.$my_index.',"'.$my_type.'");','</script>';
			 
		}
		
		if($msg==2){
			echo"
					<script>
					
					var myModal = $('#connection_Problem');
					myModal.modal('show');
					
					myModal.data('hideInterval', setTimeout(function(){
						myModal.modal('hide');
					}, 3000));
								
					</script>
				";
			 
		}
		if($msg==3){
			echo"
					<script>
					
					var myModal = $('#FileTypeError');
					myModal.modal('show');
					
					myModal.data('hideInterval', setTimeout(function(){
						myModal.modal('hide');
					}, 3000));
								
					</script>
				";
			 
		}
	}
?>

<!--run Insert alert using PHP & JS/jQuery  -->     
<?php
if(isset($_GET["do"])&&($_GET["do"]=="msg")){
//MSK-000143-6-PHP-JS-INSERT
  
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#subject_Duplicated  ');
			myModal.modal('show');
    		
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
				
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
}
?><!--./Insert alert -->  

<!--redirect your own url when clicking browser back button -->

<div id="minimizedChatsContainer"></div>
</div><!-- /.content-wrapper -->  
       
<?php include_once('footer.php');?>