<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION['index_number'];

$sql="SELECT * FROM teacher WHERE index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$image=$row['image_name'];
$owner=$row['owner'];
$can_create="";
$can_edit="";
$can_view="";
$can_delete="";
$can_approve="";
if(empty($image)){
  $image="uploads/empty_profile_picture.webp";
}
?>      
      
      <div class="user-panel" >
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
          <a href="dashboard2.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
          <a class="text-warning" style="color:#ffef00; cursor:pointer;" data-toggle="modal" data-target="#check_compatibility" > 
         <i class="fa fa-wifi" aria-hidden="true"></i><span>Device Check  &nbsp;&nbsp;</span><i class="fa fa-check" aria-hidden="true"></i></a>
        </li>
        <li>
          <a href="teacher_profile2.php">
            <i class="fa fa-flag"></i> <span>My Profile</span>
          </a>
          <!--<a href="educator_pro.php?share_id=<?php echo $_SESSION['index_number'];?>">
            <i class="fa fa-flag"></i> <span>SHARE PROF (DEV)</span>
          </a>-->
        </li>
         <li>
          <a href="my_student.php">
            <i class="fa fa-graduation-cap"></i> <span>My Students</span>
          </a>
        </li>
        <li class="treeview" >
          <a href="#">
            <i class="fa fa-book"></i>
            <span>Create/Browse Courses</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <!-- Step 3: Create Course -->
            <div id="step-create-course" class="my-4 p-3 bg-light border"></div>
            <li><a href="subject.php"><i class="fa fa-circle-o"></i> My Courses</a></li>
            <li><a href="consultations.php"><i class="fa fa-circle-o"></i> My Consultations</a></li>
             <li><a href="product.php"><i class="fa fa-circle-o"></i> My Products</a></li>
            <li><a href="all_explorer.php"><i class="fa fa-search"></i>Browse Courses</a></li>   
              <li><a href="coupons.php"><i class="fa fa-ticket"></i>Coupon Management</a></li>
             <li>
        <a href="explorer_jobs.php">
            <i class="fa fa-tasks"></i> <span> Browse Jobs</span>
          </a>
        </li>
          </ul>
        </li>
        <?php $get_user_type=selectOne('institution_user',['index_number'=>$index]);
        if(empty($get_user_type)){ ?>
          <li class="treeview">
          <a href="#">
            <i class="fa fa-building"></i>
            <span>Classrooms and Venue</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="venue.php"><i class="fa fa-circle-o"></i>Venue</a></li>
          </ul>
        </li>
<?php } ?>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar-plus-o"></i>
            <span>Timetable</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_timetable2.php"><i class="fa fa-circle-o"></i> My Timetable</a></li>
            <!--<li><a href="all_timetable2.php"><i class="fa fa-circle-o"></i>All Timetable</a></li>-->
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
            <li><a href="my_attendance2.php"><i class="fa fa-circle-o"></i> My Attendance</a></li>
            <li><a href="my_attendance_history2.php"><i class="fa fa-circle-o"></i>My Attendance History</a></li>
          </ul>
        </li>-->
        <?php if($owner=="0"){?>
        <li>
          <a href="my_salary.php">
            <i class="fa fa-money"></i> <span>My Payments</span> 
          </a>
        </li>
        <?php }?>
         <!--<li>
          <a href="my_petty_cash.php">
            <i class="fa fa-yen"></i> <span>My Petty Cash</span>
          </a>
        </li>-->
         <li class="treeview">
          <a href="#">
            <i class="fa fa-certificate"></i>
            <span>Exam</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
             <li><a href="create_exam.php"><i class="fa fa-circle-o"></i> Create</a></li>
            <li><a href="manage_exams.php"><i class="fa fa-circle-o"></i>Exams</a></li>
            <li><a href="educator_pending_attempts.php"><i class="fa fa-circle-o"></i>Exam Attempts</a></li>
           <!--<li><a href="exam.php"><i class="fa fa-circle-o"></i>Create Exam</a></li>
           <li><a href="my_student_exam_marks.php"><i class="fa fa-circle-o"></i> My Student Exam Marks</a></li>
            <li><a href="my_student_exam_marks_history.php"><i class="fa fa-circle-o"></i> My Student Exam Marks History</a></li>
            <li><a href="exam_timetable2.php"><i class="fa fa-circle-o"></i>Exam Timetable</a></li>-->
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
          	<li><a href="add_friends2.php"><i class="fa fa-circle-o"></i> Add Friends</a></li>
            <li><a href="my_friends2.php"><i class="fa fa-circle-o"></i> Inbox</a></li>
            <li><a href="groups.php"><i class="fa fa-circle-o"></i> Groups</a></li>
            <?php if($_SESSION['index_number']=="71154"):?>
            <li><a href="meetings/videosdk2/createMeeting.html"><i class="fa fa-circle-o"></i>Meetings</a>
            <?php endif;?>
          </ul>
        </li>
        <?php if($owner=="0"){ ?>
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
          </ul>
        </li>
     
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cog"></i>
            <span>Settings</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <!-- Step 2: Billing 
<div id="step-billing" class="my-4 p-3 bg-light border"></div>-->
          <li id="step-billing"><a href="billing.php"><i class="fa fa-circle-o"></i>My Account</a></li>
          </ul>
        </li>
        <?php }?>
        <li>
        <a href="FAQs.php">
            <i class="fa fa-question"></i> <span>FAQs</span>
          </a>
        </li>
        <!-- <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar"></i>
            <span>Events</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          	<li><a href="my_events2.php"><i class="fa fa-circle-o"></i> My Events</a></li>
          	<li><a href="all_events2.php"><i class="fa fa-circle-o"></i> All Events</a></li>
          </ul>
        </li>-->
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>