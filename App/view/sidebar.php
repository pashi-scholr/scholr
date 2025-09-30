<!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION["index_number"];

$sql="SELECT * FROM admin WHERE index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$image=$row['image_name'];
$get_user_id=selectOne('user',['index_number'=>$index]);
$user_id=$get_user_id['id'];
$get_all_permissions=selectOne('user_permissions',['user_id'=>$user_id]);
$can_create=$get_all_permissions['can_create'];
$can_edit=$get_all_permissions['can_edit'];
$can_view=$get_all_permissions['can_view'];
$can_delete=$get_all_permissions['can_delete'];
$can_approve=$get_all_permissions['can_approve'];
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
          <a href="dashboard.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
         <li>
          <a href="admin_profile.php">
            <i class="fa fa-flag"></i> <span>My Profile</span>
          </a>
        </li>
        <li>
          <a href="all_subject1.php">
            <i class="fa fa-money"></i> <span>Browse Courses</span>
          </a>
        </li>
        <?php if($can_view==1){?>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-building" aria-hidden="true"></i>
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
        <li>
          <a href="categories.php">
            <i class="fa fa-database"></i> <span>Categories</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user" aria-hidden="true"></i>
            <span>Teacher</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="teacher.php"><i class="fa fa-circle-o"></i> Add Teacher</a></li>
            <li><a href="all_teacher.php"><i class="fa fa-circle-o"></i> All Teacher</a></li>
            <li><a href="subject2.php"><i class="fa fa-circle-o"></i><span>All Courses</span></a></li>
          </ul>
        </li>
       <!-- <li>
          <a href="timetable.php">
            <i class="fa fa-calendar-plus-o"></i> <span>Timetable</span>
          </a>
        </li>-->
        <li class="treeview">
          <a href="#">
            <i class="fa fa-graduation-cap"></i>
            <span>Student</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <!--<li><a href="student.php"><i class="fa fa-circle-o"></i> Add Student</a></li>-->
            <li><a href="all_student.php"><i class="fa fa-circle-o"></i> All Student</a></li>
            <li><a href="student_leave.php"><i class="fa fa-circle-o"></i> Leave Student</a></li>
            <li>
          <a href="student_payment.php">
            <i class="fa fa-money"></i> <span>Student Payments
            </span>
          </a>
          <a href="all_payments.php">
            <i class="fa fa-money"></i> <span>All Payments
            </span>
          </a>
        </li>
          </ul>
        </li> 
        <li class="treeview">
          <a href="#">
          <i class="fa fa-building"></i>
            <span>Institution Management</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="institution.php"><i class="fa fa-circle-o"></i> Add Institution</a></li>
            <li><a href="all_institution.php"><i class="fa fa-circle-o"></i> All Institution</a></li>
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-building"></i>
            <span>Scholr</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="subject.php"><i class="fa fa-circle-o"></i><span>Courses</span></a></li>
            <li><a href="banners.php"><i class="fa fa-circle-o"></i><span>Banners</span></a></li>
            <li>
          <a href="subject_routing.php">
            <i class="fa fa-th"></i> <span>Course Routing</span>
          </a>
        </li>
           
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-money"></i>
            <span>Payments</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li>
          <a href="all_payments_payables.php">
            <i class="fa fa-money"></i> <span>Payables
            </span>
          </a>
          <a href="all_payments.php">
            <i class="fa fa-money"></i> <span>Receivables
            </span>
          </a>
        </li>
          </ul>
        </li> 
        <li class="treeview">
          <a href="#">
            <i class="fa fa-certificate"></i>
            <span>Advertisments</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="affiliations.php"><i class="fa fa-circle-o"></i> Affiliates</a></li>
            <li><a href="advertise.php"><i class="fa fa-circle-o"></i>Advertisments</a></li>            
          </ul>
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
            <li><a href="exam_timetable.php"><i class="fa fa-circle-o"></i> Exam Timetable</a></li>
            <li><a href="student_exam_marks.php"><i class="fa fa-circle-o"></i>Student Exam Marks</a></li>
            <li><a href="student_exam_marks_history.php"><i class="fa fa-circle-o"></i>Student Exam Marks History</a></li>
          </ul>
        </li>--->

        <li class="treeview">
          <a href="#">
            <i class="fa fa-user"></i>
            <span>Users</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="users.php"><i class="fa fa-circle-o"></i><span>View All</span></a></li>
             <li><a href="who_is_online.php"><i class="fa fa-circle-o"></i><span>Activity Log</span></a></li>
                <!--<li>
        <a href="roles.php">
            <i class="fa fa-th"></i> <span>Roles</span>
          </a>
        </li>-->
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
          <li><a href="affiliations.php"><i class="fa fa-circle-o"></i>Affiliate Tiers</a></li>
          <li><a href="Agent.php"><i class="fa fa-circle-o"></i>Agent Tiers</a></li>
          <li><a href="price_controllers.php"><i class="fa fa-circle-o"></i>Price Controllers</a></li>
            <li><a href="commissions.php"><i class="fa fa-circle-o"></i>Course Commisions</a></li>
            <li><a href="my_company.php"><i class="fa fa-circle-o"></i>Company Information</a></li>
            <li><a href="currency.php"><i class="fa fa-circle-o"></i>Currency</a></li>
            <li><a href="Incentives.php"><i class="fa fa-circle-o"></i>Incentives</a></li>
            <li><a href="promotions.php"><i class="fa fa-circle-o"></i>Promotion Setting</a></li>
     <li><a href="group_message.php"><i class="fa fa-circle-o"></i>Groups Dev</a></li>
           
          </ul>
        </li>
        <?php }?>
        <li>
        <a href="FAQs.php">
            <i class="fa fa-question"></i> <span>FAQs</span>
          </a>
        </li>
      <!--  <li>
          <a href="petty_cash.php">
            <i class="fa fa-yen"></i> <span>Petty Cash</span>
          </a>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-facebook"></i>
            <span>Friends</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          	<li><a href="add_friends.php"><i class="fa fa-circle-o"></i> Add Friends</a></li>
            <li><a href="my_friends.php"><i class="fa fa-circle-o"></i> My Friends</a>
            <li><a href="add_friends.php"><i class="fa fa-circle-o"></i> Add Friends</a></li>
           
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar"></i>
            <span>Event</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="my_events.php"><i class="fa fa-circle-o"></i> My Events</a></li>
            <li><a href="all_events.php"><i class="fa fa-circle-o"></i> All Events</a></li>
          </ul>
        </li>-->
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>