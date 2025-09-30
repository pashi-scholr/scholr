<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION["index_number"];

$sql="SELECT * FROM student WHERE index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$image=$row['image_name'];
$can_create="";
$can_edit="";
$can_view="";
$can_delete="";
$can_approve="";
if(empty($image)){
  $image="uploads/empty_profile_picture.webp";
}
?>      
      
      <div class="user-panel">
      	<div class="pull-left image">
         <img src="../<?php echo $image; ?>" style="height:45px !important;" class="img-circle" alt="User Image">
        </div>
         <div class="pull-left info" style="padding:0px 0 0 20px !important;">
        	<p><?php echo $name; ?></p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li class="active treeview">
          <a href="dashboard1.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
         <a class="text-warning" style="color:#ffef00; cursor:pointer;" data-toggle="modal" data-target="#check_compatibility" > 
         <i class="fa fa-wifi" aria-hidden="true"></i><span>Device Check  &nbsp;&nbsp;</span><i class="fa fa-check" aria-hidden="true"></i></a>
        </li>
      
        <li>
          <a href="my_profile.php">
            <i class="fa fa-flag"></i> <span>My Profile</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user" aria-hidden="true"></i>
            <span>Classrooms and Venue</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          <li>
          <a href="class_room.php">
            <i class="fa fa-list-ul"></i> <span>Classroom</span>
          </a>
        </li>
            <li><a href="venue.php"><i class="fa fa-circle-o"></i>Venue</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-book"></i>
            <span>Courses</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="all_explorer.php"><i class="fa fa-search"></i>Browse Courses</a></li>
            <li><a href="my_subject.php"><i class="fa fa-circle-o"></i> My Courses</a></li>
         <li>
        <a href="tenders.php">
            <i class="fa fa-tasks"></i> <span>Tenders</span>
          </a>
        </li>
          </ul>
        </li>
         
         <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar-plus-o"></i>
            <span>Timetable</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_timetable.php"><i class="fa fa-circle-o"></i> My Timetable</a></li>
           
          </ul>
        </li>
         <!--<li class="treeview">
          <a href="#">
            <i class="fa fa-calendar-check-o"></i>
            <span>Attendance</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_attendance.php"><i class="fa fa-circle-o"></i> My Attendance</a></li>
            <li><a href="my_attendance_history.php"><i class="fa fa-circle-o"></i> My Attendance History</a></li>
          </ul>
        </li>-->
         <li>
          <a href="my_payments.php">
            <i class="fa fa-money"></i> <span>My Payments</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-certificate"></i>
            <span>Exams</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <!--<li><a href="my_exam_marks.php"><i class="fa fa-circle-o"></i> My Exam Marks</a></li>
            <li><a href="my_exam_marks_history.php"><i class="fa fa-circle-o"></i> My Exam Marks History</a></li>-->
            <li><a href="ex_timetable.php"><i class="fa fa-circle-o"></i>Exams/Practice Tests</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-facebook"></i>
            <span>Chat</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          	<li><a href="add_friends1.php"><i class="fa fa-circle-o"></i> Add Friends</a></li>
            <li><a href="my_friends1.php"><i class="fa fa-circle-o"></i> Inbox</a></li>
              <li><a href="groups.php"><i class="fa fa-circle-o"></i> Groups</a></li>
            <!--<li><a href="meetings/videosdk2/joinMeeting.html"><i class="fa fa-circle-o"></i>Meetings</a>-->
          </ul>
        </li>

        <li class="treeview">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Affiliate</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          	<li><a href="affiliations.php"><i class="fa fa-circle-o"></i>Affiliations</a></li>
            <li><a href="billing.php"><i class="fa fa-circle-o"></i>My Account</a></li>
          </ul>
        </li>
        <li>
        <a href="FAQs.php">
            <i class="fa fa-question"></i> <span>FAQs</span>
          </a>
        </li>
      </ul>  


    </section>
    <!-- /.sidebar -->
  </aside>