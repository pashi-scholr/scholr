<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
include_once('../controller/config.php');
include_once('head.php'); 
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
 $owner="";
 $pref="";
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php');
 $owner=0; 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php');
	$owner=$_SESSION['index_number'];
  $get_subjects_teacher=selectAll('subject',['index_number'=>$_SESSION['index_number']]);
  //dd($get_subjects_teacher);
  if(!empty($get_subjects_teacher)){
      $data=[];
   foreach($get_subjects_teacher as $subs){
      $sub_cat=$subs['subject_sub_category'];
      if(!empty($sub_cat)){
        $data[]="'$sub_cat'";
      }   
   }
  $pref=implode(',',$data);
  }
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}elseif($get_user['type']=="Parents"){
  $user_type="Parents";
	include_once('header_parents.php'); 
	include_once('sidebar3.php'); 
}elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
	$get_institution=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_institution['institution'];
}
//dd($pref);
?>
<style>
body { 
  
	overflow-y:scroll;
}

.modal-content1 {
   position: absolute;
   left: 125px; 
}
.checked {
  color: orange;
}
    /* Styling the arrow */
    .arrow {
      font-size: 3rem; /* Adjust size as needed */
      color: #333; /* Arrow color */
      animation: bounce 1s infinite; /* Bounce animation */
      cursor: pointer; /* Indicate it's clickable */
    }

    /* Bounce animation */
    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(10px);
      }
    }
.category-list {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      padding: 10px;
      scroll-behavior: smooth;
      scrollbar-width: none; /* For Firefox */
    }

.category-list::-webkit-scrollbar { 
	display: none;
}
    .category-item {
      
      position: relative;
      margin: 10px;
      padding: 10px;
      background-color: #1c4463;
      border: 1px solid #ddd;
      border-radius: 5px;
      text-align: center;
      flex: 0 0 auto;
      min-width: 250px;
      cursor: pointer;
    }





  .category-item {
    position: relative; /* Ensure dropdown aligns properly */
  }
  .category-container {
      display: flex;
      align-items: start;
      overflow-x: hidden;
      position: relative;
    }
  .sub-category-container {
  display: none;
  position: absolute; /* Ensures it overrides */
  top: 100%; /* Places the dropdown below the category */
  left: 0px;
  width: 100%;
  background: #f8f9fa;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
  padding: 15px;
  z-index: 9999; /* High z-index to appear above all elements */
}
.sub-category-container .sub-category-item {
  padding: 5px 10px;
  margin: 5px 0;
  background: #fff;
  color: dark;
  border-radius: 3px;
}

.sub-category-container .sub-category-item:hover {
  background: #495057;
}
  /* Ensure the sub-category is displayed on hover */
.category-item:hover + .sub-category-container,
.sub-category-container:hover {
  display: block;
  position: fixed; /* Overrides the normal flow and pins it on the page */
  top: 24%; /* Adjust as needed for vertical alignment */
  left:27%;
  width: 50%; /* Stretches across the page */
  height: auto; /* Adjust to fit the content */
  color:#fff;
  background-color: #fff;
  padding: 10px 20px;
  margin: 0 5px;
}

  .scroll-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1;
      background: #1c4463;
      color: white;
      border: none;
      padding: 10px;
      cursor: pointer;
    }

    .scroll-left {
      margin-top: -10px;
      left: 0;
    }
    .scroll-right {
      margin-top: -10px;
      right: 0;
    }

     /* Style for currency selection wrapper */
     .currency-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .currency-wrapper img {
            width: 30px;
            height: 20px;
            border-radius: 3px;
        }

        select {
            padding: 5px;
            font-size: 16px;
        }
@media only screen and (max-width: 500px) {

	.modal-content1 {
   		
		position:static;
   
	}
}

.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
}
.set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.msk-fade{  
      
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

.cut-off-1line {
  overflow: hidden;
  max-width: 100%;
  text-overflow: ellipsis;
  width: fit-content;
  white-space: nowrap;
}
/*
.cut-off-2lines {
  -webkit-box-orient: vertical;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  overflow: hidden;
}*/
.cut-off-2lines {
      display: -webkit-box; /* Enables the multi-line ellipsis behavior */
      -webkit-box-orient: vertical; /* Specifies vertical text orientation */
      overflow: hidden; /* Hides overflowing text */
      text-overflow: ellipsis; /* Adds the ellipsis for overflowed text */
      -webkit-line-clamp: 2; /* Limits text to 2 lines */
      height: 3em; /* Ensures proper height for 2 lines */
      line-height: 1.5em; /* Matches the line height for correct spacing */
    }

    .cut-off-2lines p, #output ul, #output h1 {
      margin: 0; /* Prevent overlapping caused by margins */
    }
</style>
<style>


body{
	overflow-y:scroll;
}

.friend-image{
	float: left;
	width: 80px;
	height: 80px;	
	text-align: center;
	
}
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

 <script>
      $(function () {
        
        $('#tableAddFriend').DataTable({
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
        	Explorer Page <!--<span><i class="fa fa-arrow-down arrow" ></i></span>-->
          <div class="row seachAndFilter">
          <div class="form-group col-md-12">
          <input type="text" class="form-control rounded-input" name="inputdata" id="inputdata" onkeyup="filter()" value="" placeholder="Search By... COURSE NAME, TEACHER, PRICE...">
          </div>
          <form action="../index.php" id="formfilter" method="post">
          <div class="SearchFilter" id="SearchFilter">
          </form>
        </div>
          <div class="row">
		  <div class="col-md-10 col-sm-12" id="step-category-list">
           <a class="category-component-item" href="all_explorer.php"  id="step-courses-link"><small>All</small></a>
 <a class="category-component-item" href="all_consultations.php"  id="step-courses-link"><small>Consults</small></a>
            <a class="category-component-item" href="all_subject1.php"><small>Courses</small></a>
           <a class="category-component-item" href="all_product.php" id="step-satellite-link"><small>Products</small></a>
<a class="category-component-item" href="venue2.php" id="step-satellite-link"><small>Satellite Campuses</small></a>
            <a class="category-component-item" href="all_teacher2.php"><small>Educators</small></a>
            <a class="category-component-item" href="all_practitioners.php?friend_type=Student&pref=<?php echo $pref;?>&my_index=<?php echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>"><small>Practitioners</small></a>
            <a class="category-component-item" href="all_student1.php?friend_type=Student&my_index=<?php echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>" style=" background-color: #1c4463;border: 1px solid #ddd;border-radius: 5px;"><small>Students</small></a>
                       <?php if($get_user['type']=='Student'){?>
                <a class="category-component-item" href="tenders.php" id="step-students-link"><small>Jobs</small></a>
                <?php }elseif($get_user['type']=='Teacher'){?>
                    <a class="category-component-item" href="explorer_jobs.php" id="step-students-link"><small>Jobs</small></a>
                    <?php }?>
            <a class="category-component-item" href="groups.php" id="step-students-link"><small>Community</small></a>

           <?php if($get_user['type']=='Admin2'){?>
            <a class="category-component-item" href="all_institution.php" id="step-institutions-link"><small>Institutions</small></a>
           <?php }?>
          </div>
          <div class="col-md-2 col-sm-12">
            <div class="form-group">
            <div class="currency-wrapper">
        <label><b>Prices:</b></label>
        <img id="currencyFlag" src="https://flagcdn.com/w40/us.png" alt="Currency Flag">
        <select id="currencySelect" class="form-control rounded-input">
            <option value="USD">USD - US Dollar</option>
            <option value="EUR">EUR - Euro</option>
            <option value="ZAR">ZAR - South African Rand</option>
        </select>
    </div>
            </div>
          </div>
          </div>


        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Student Routing</a></li>
        </ol>
        
	</section>
    <!-- table for view all records //MSK-00112 -->
    <section class="content" style="width:100%;"> <!-- Main content -->
        <div class="row" id="table1"><!-- after delete methanata thamay overite karanne view_classroom table -->
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header">
                        
                    </div><!-- /.box-header -->
                    <div class="box-body table-responsive">
                    	
<?php 
$my_index=$_SESSION["index_number"]; 
$my_type=$_SESSION["type"];
?>         
<a href="#" onClick="showFriends('<?php echo $my_type; ?>','Student','<?php echo $my_index; ?>')" class="btn btn-md bg-navy-active"  data-id=""><i class="fa fa-user-plus" aria-hidden="true">Students</i></a>
<!--<a href="#" onClick="showFriends('<?php echo $my_type; ?>','Teacher','<?php echo $my_index; ?>')" class="btn btn-md bg-orange-active"  data-id=""><i class="fa fa-user-plus" aria-hidden="true">Creators</i></a> -->
                               
                            <table id="tableAddFriend" class="table">
                                <thead>
                                    <th class="col-md-1"></th>
                                    <th class="col-md-5"></th>
                                    <th class="col-md-6"></th>
                                </thead>
                                <tbody id="tBodyFriends">
<?php
include_once('../controller/config.php');
$my_index=$_SESSION["index_number"];
$current_year=date('Y');

$sql="select  student.full_name as std_name,student.image_name as std_image ,student.index_number as std_index
	  from student where student.index_number != '$my_index'";

$result=mysqli_query($conn,$sql);

$action='';
if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
		
		$name=$row['std_name'];
		$image=$row['std_image'];
		if(empty($image)){
			$image="uploads/empty_profile_picture.webp";
		}
		$grade=$row['s_name'];
		$friend_index=$row['std_index'];
    $get_friend_id=selectOne('user',['index_number'=>$friend_index]);
$friend_id=$get_friend_id['id'];
		
		$sql1="SELECT * FROM my_friends WHERE my_index='$my_index' and friend_index='$friend_index'";
		$result1=mysqli_query($conn,$sql1);
		$row1=mysqli_fetch_assoc($result1);
		$status=$row1['_status'];
		
?>   
                                    <tr>
                                        <td>
  <div data-user-id="<?php echo $friend_id; ?>" style="position: relative; display: inline-block;">
    <img src="../<?php echo $image;?>" class="friend-image"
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
                                           				<!--<a href="#"onClick="friendProfile('Student','<?php //echo $friend_index; ?>')"><?php// echo $name; ?></a>-->
          <a href="public_share.php?ppb_id=<?php echo $friend_index;?>" target="_blank"><?php echo $name; ?> </a><br><br>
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
					
if($status == ""){
	echo '<a href="#" onClick="addFriends(this)" data-id="'.$my_type.','.$my_index.',Student,'.$friend_index.'" class="btn btn-xs bg-blue">'.'<i class="fa fa-user-plus" aria-hidden="true">'. ' Add Friend'.'</i>'.'</a>';
}
				 	
if($status == "Friend"){
	echo '<span class="label label-lg bg-maroon">' .'Friend'.'</span>'; 
}								
?>
                                        </td>
                                     </tr>
<?php } }?>
                        		</tbody>   
                        	</table>
                	</div><!-- /.box-body -->	
                </div>
            </div>
        </div>
    </section> <!-- End of table section --> 
    
    <div id="fProfile">
    
    </div>
    
<script>
//MSK-00147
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


function showFriends(my_type,friend_type,my_index){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				document.getElementById('tBodyFriends').innerHTML = this.responseText;
				
    		}
			
  		};	
		
    	xhttp.open("GET", "find_friends2.php?my_type=" + my_type + "&friend_type="+friend_type + "&my_index="+my_index, true);												
  		xhttp.send();//MSK-00149--End Ajax
	 
};

setInterval(function() {
	
	var my_type = "Student";
	var my_index = 5;
	var friend_type = "Student";
	
}, 1000);

function addFriends(aFriend){
	
	var myArray = $(aFriend).data("id").split(',');
	
	var my_type = myArray[0];
	var my_index = myArray[1];
	var friend_type = myArray[2];
	var friend_index = myArray[3];
	
	var do1 = "add_friends";
		
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				var myArray = eval(xhttp.responseText);
				var msg = myArray[0];
				
				if(msg == 1){
					showFriends(my_type,friend_type,my_index);
           alert("Friend request sent successfully!");
    location.reload(); // Reloads the current page

				}
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/add_friends.php?my_type=" + my_type +"&my_index="+my_index +"&friend_type="+friend_type +"&friend_index="+friend_index + "&do="+do1, true);												
  		xhttp.send();//MSK-00149--End Ajax
	 
};


function confirmFriend1(cFriend){
	
	var myArray = $(cFriend).data("id").split(',');
	
	var my_type = myArray[0];
	var my_index = myArray[1];
	var friend_type = myArray[2];
	var friend_index = myArray[3];
		
	var do1 = "confirm_friends";
		
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				var myArray = eval(xhttp.responseText);
				var msg = myArray[0];
				
				if(msg==1){
					    alert("Friend request confirmed successfully!");
    location.reload(); // Reloads the current page
  
					//showFriends(my_type,friend_type,my_index);
				}
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_friends.php?my_index=" + my_index +"&friend_index="+friend_index +"&do="+do1, true);												
  		xhttp.send();
	
};
  
</script>


</div><!-- /.content-wrapper -->  
            
<?php include_once('footer.php');?>
