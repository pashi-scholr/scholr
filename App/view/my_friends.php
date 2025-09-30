<?php include_once('head.php'); ?>
<?php include_once('header_admin.php'); ?>
<?php include_once('sidebar.php'); ?>
<?php include_once('alert.php'); ?>



<style>

.msg-p1{
	
	max-width:352px !important;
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
	
	max-width:352px !important;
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
	max-width: 80px;;
	text-align: center;	
}

#conversation-panel-body{
	height:430px!important;
	overflow:auto !important;
}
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
        	My Friends
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Friends</a></li>
            <li><a href="#">My Friends</a></li>
    	</ol>
	</section>
    
    <!-- table for view all records //MSK-00112 -->
    <section class="content" > <!-- Main content -->
        <div class="row" id="table1">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body table-responsive">
                        <table id="tableMyFriend" class="table ">
                            <thead>
                                <th class="col-md-1"></th>
                                <th class="col-md-5"></th>
                                <th class="col-md-6"></th>
                            </thead>
                            <tbody>
<?php
include_once('../controller/config.php');
$my_index=$_SESSION["index_number"];
$my_type=$_SESSION["type"];


$current_year=date('Y');
$sql="select * from my_friends where my_index='$my_index' and _status='Friend'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
    	
		$friend_type=$row['friend_type'];
		$friend_index=$row['friend_index'];
		$conversation_id=$row['conversation_id'];
		
		if($friend_type=="Student"){
			$sql1="SELECT * FROM student WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
		}
		
		if($friend_type=="Teacher"){
			$sql1="SELECT * FROM teacher WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
		}
		
		if($friend_type=="Admin"){
			$sql1="SELECT * FROM admin WHERE index_number='$friend_index'";
			$result1=mysqli_query($conn,$sql1);
			$row1=mysqli_fetch_assoc($result1);
			$friend_name=$row1['i_name'];
			$friend_image=$row1['image_name'];
		}
				
		
?>   
                                <tr>
                                    <td><img src="../<?php echo $friend_image; ?>" class="friend-image"></td>
                                    <td id="td1_<?php echo $row['id']; ?>">
									<a href="#"onClick="friendProfile('<?php echo $friend_type; ?>','<?php echo $friend_index; ?>')"><?php echo $friend_name; ?> </a><br>
                                        
                                        <?php 
											if($friend_type == "Student"){
												
												$sql2="select grade.name as g_name 
													   from student_grade
													   inner join grade
													   on student_grade.grade_id=grade.id
													   where index_number='$friend_index' and year='$current_year'";
												$result2=mysqli_query($conn,$sql2);
												$row2=mysqli_fetch_assoc($result2);
												
												echo "<small> Student - ".$row2['g_name']."</small>";
												
											}
										
											if($friend_type == "Teacher"){
												echo "<small> Teacher </small>";
											}
											
											if($friend_type == "Admin"){
												echo "<small> Admin </small>";
											}
										?>
                                        
                                        
                                    </td>
                                    <td>
<!--MSK-00146 --> 
<a href="#" onClick="showModal('<?php echo $my_index; ?>','<?php echo $conversation_id; ?>','<?php echo $friend_index; ?>','<?php echo $my_type; ?>')" class="btn btn-primary btn-xs"  >Send Messege</a>
                                    </td>
                                    
                                </tr>
<?php } } ?>
                            </tbody>
                        </table>
                	</div><!-- /.box-body -->	
                </div>
            </div>
            <div class="col-md-12" id="showMsg" style=" height:520px;">
        
    		</div>
        </div>
    </section> <!-- End of table section --> 

    <div class="row" id="fProfile">
        
    </div>
    
	<div class="modal msk-fade" id="modalInsertMedia" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<input class="form-control rounded-input" type="file" id="file-input" name="msg" />
                                <label for="file-input">
                                 </label>
                                </div><!--/.modal body-->
                                <div class="panel-footer bg-blue-active">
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
	
<script>
//MSK-00147
function showModal222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id1").value =1;//conversation_id;
		document.getElementById("my_index1").value =my_index;
		document.getElementById("friend_index1").value =friend_index;
		document.getElementById("my_type1").value =my_type;
        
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

function showModal(my_index,conversation_id,friend_index,my_type){
	
	timer1-=timer1;
	clearInterval(intervalID);
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('showMsg').innerHTML = this.responseText;
				$('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
				 
    		}
			
  		};	
		
    	xhttp.open("GET", "conversation_history_admin.php?my_index=" + my_index + "&my_type="+my_type + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
  		xhttp.send();//MSK-00149--End Ajax
								
};
 		
document.onkeydown=function(evt){//start press Enter Key
		
	var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
									
		if(keyCode == 13){
			var mom = $('.Divchat');
			var msg = document.getElementById('msg').value;
			var my_index = document.getElementById('my_index').value;
			var conversation_id = document.getElementById('conversation_id').value;
			var friend_index = document.getElementById('friend_index').value;
			var my_type = document.getElementById('my_type').value;
			
			var user_type = "Admin";
			var do1 = "add_message";
			var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
			var mailformat =/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
			var urlRegex =/(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
         //text alterations

const options = {
  method: 'POST',
  headers: {
    accept: 'application/json',
    'content-type': 'application/json',
    authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNDU0MjBiZTMtZGFjMS00ZTcxLWFjNjktMjIwNmY5MWQyMjVjIiwidHlwZSI6ImFwaV90b2tlbiJ9.M6nfzGdjm-DnbLVe59zQFUWgw470NmJC5uWOMOcd9Wk'
  },
  body: JSON.stringify({
    response_as_dict: true,
    attributes_as_list: false,
    show_base_64: true,
    show_original_response: false,
	providers: "openai",
    language: "en",
    text: msg,
  })
};

fetch('https://api.edenai.run/v2/text/moderation', options)
  .then(response => response.json())
  .then((response)=>{
	console.log(response.openai.nsfw_likelihood_score
);

if(response.openai.nsfw_likelihood_score<0.05){

	if(msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false){
				
				var xhttp1 = new XMLHttpRequest();//MSK-00149-Start Ajax  
					xhttp1.onreadystatechange = function() {
																				
						if (this.readyState == 4 && this.status == 200) {
							document.getElementById('msg').value = '';
									console.log(xhttp1.responseText)
							var myArray = eval( xhttp1.responseText );
							showCurrentmsg(my_index,conversation_id,friend_index);
							$('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
							timer1++;
							
							msgRead(conversation_id,friend_index,my_index,my_type);
							unreadMsgCount(my_index,my_type);
							
						}
										
					};
																				
					xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+my_index  + "&msg="+msg + "&user_type="+user_type + "&do="+do1, true);												
					xhttp1.send();
						
						if(timer1 == 0){
							intervalID = setInterval(function(){
					 			
								$('#chatRoom').load("conversation_history_admin1.php?my_index="+my_index+"&conversation_id="+conversation_id+"&friend_index="+friend_index+"");
								
													   
							}, 1000); // 1000 milliseconds = 1 second.
						}
											
			}
			else{
							mom.removeClass('has-success has-feedback');
							mom.children("span").remove();
							mom.addClass('has-error has-feedback');
							mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');	
			}
		}else{
			mom.removeClass('has-success has-feedback');
							mom.children("span").remove();
							mom.addClass('has-error has-feedback');
							mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Offensive text detected!" ></span>');	
		}
  })
  .catch(err => console.error(err));
			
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
														
		xhttp2.open("GET", "conversation_history_admin1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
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

<!--redirect your own url when clicking browser back button -->


</div><!-- /.content-wrapper -->  
       
<?php include_once('footer.php');?>