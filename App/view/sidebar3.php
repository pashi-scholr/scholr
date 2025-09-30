<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION["index_number"];

$sql="SELECT * FROM parents WHERE index_number='$index'";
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
          <a href="dashboard3.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user"></i>
            <span>Profile</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="parents_profile.php"><i class="fa fa-circle-o"></i> My Profile</a></li>
            <li><a href="my_sons_profile.php"><i class="fa fa-circle-o"></i> My Child's Profile</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user"></i>
            <span>Teacher</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_sons_teacher.php"><i class="fa fa-circle-o"></i> My Child's Teacher</a></li>
            <li><a href="all_teacher3.php"><i class="fa fa-circle-o"></i> All Teacher</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-book"></i>
            <span>Browse Courses</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_sons_subject.php"><i class="fa fa-circle-o"></i> My Child's Subject</a></li>
            <li><a href="all_explorer.php"><i class="fa fa-circle-o"></i> All Subject</a></li>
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
            <li><a href="my_sons_timetable.php"><i class="fa fa-circle-o"></i> My Child's Timetable</a></li>
        <!--    <li><a href="all_timetable3.php"><i class="fa fa-circle-o"></i>All Timetable</a></li>-->
          </ul>
        </li>
        <!-- <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar-check-o"></i>
            <span>Attendance</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_sons_attendance.php"><i class="fa fa-circle-o"></i> My Child's Attendance</a></li>
            <li><a href="my_sons_attendance_history.php"><i class="fa fa-circle-o"></i> My Child's Attendance History</a></li>
          </ul>
        </li>-->
         <li>
          <a href="my_sons_payments.php">
            <i class="fa fa-money"></i> <span>My Child's Payments</span>
          </a>
        </li>
        <!--<li class="treeview">
          <a href="#">
            <i class="fa fa-certificate"></i>
            <span>Exam</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_sons_exam_marks.php"><i class="fa fa-circle-o"></i> My Child's Exam Marks</a></li>
            <li><a href="my_sons_exam_marks_history.php"><i class="fa fa-circle-o"></i> My Child's  Exam Marks History</a></li>
            <li><a href="my_sons_exam_timetable.php"><i class="fa fa-circle-o"></i>My Child's Exam Timetable</a></li>
          </ul>
        </li>-->
      </ul>
      <li>
        <a href="FAQs.php">
            <i class="fa fa-question"></i> <span>FAQs</span>
          </a>
        </li>
    </section>
    <!-- /.sidebar -->
  </aside>