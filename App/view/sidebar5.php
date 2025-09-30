<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION['index_number'];

$sql="SELECT * FROM institution_user WHERE index_number='$index'";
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
          <a href="dashboard5.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="institution_profile.php">
            <i class="fa fa-flag"></i> <span>My Profile</span>
          </a>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-building" aria-hidden="true"></i>
            <span>Classrooms and Venue</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="venue.php"><i class="fa fa-circle-o"></i>Venue</a></li>
          </ul>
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

        <li class="treeview">
          <a href="#">
            <i class="fa fa-book"></i>
            <span>Create/Browse Courses</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="subject.php"><i class="fa fa-circle-o"></i>Courses</a></li>
            <li><a href="product.php"><i class="fa fa-circle-o"></i>Products</a></li>
            <li><a href="all_explorer.php"><i class="fa fa-circle-o"></i>Browse Courses</a></li>
            <li>
          <a href="subject_routing.php">
            <i class="fa fa-th"></i> <span>Course Routing</span>
          </a>
        </li>
          </ul>
        </li>
       <!-- <li class="treeview">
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
        </li>-->
        <li>
          <a href="my_earnings.php">
            <i class="fa fa-money"></i> <span>My Payments</span>
          </a>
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
          <li><a href="billing.php"><i class="fa fa-circle-o"></i>My Account</a></li>
          </ul>
        </li>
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