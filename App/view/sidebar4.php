<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar" style="background-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- Sidebar user panel -->
<?php
include_once('../controller/config.php');

$index=$_SESSION['index_number'];

$sql="SELECT * FROM affiliator WHERE index_number='$index'";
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
          <a href="dashboard4.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="affiliator_profile.php">
            <i class="fa fa-flag"></i> <span>My Profile</span>
          </a>
        </li>
      <!--  <li>
          <a href="subject.php">
            <i class="fa fa-book"></i> <span>Courses</span>
          </a>
        </li>-->
        <li class="treeview">
          <a href="#">
            <i class="fa fa-money"></i>
            <?php
					if($row['agent']=='Yes'){?>
              <span>Agent</span>
					<?php }else{ ?>
            <span>Affiliate</span>
					<?php }
					?>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          	<li><a href="affiliations.php"><i class="fa fa-circle-o"></i>Affiliations</a></li>
          </ul>
        </li>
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