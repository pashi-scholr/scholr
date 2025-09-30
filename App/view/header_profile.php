<header class="main-header">
<a href="" class="logo" style="background-color:#fff;">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <!-- logo for regular state and mobile devices
      <span class="logo-lg"><strong>im</strong></span> -->
	  <img src="../uploads/scholr_logo.png" style="max-width: 100px;"/>
    </a>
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
      <li><a href="venue.php"><i class="fa fa-university"></i> Create Venue</a></li>
<li><a href="tenders.php"><i class="fa fa-gavel"></i> Create Tender</a></li>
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
                          <a href="affiliator_profile.php" class="btn btn-default btn-flat">Profile</a>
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