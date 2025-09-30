<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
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
/* Flex wrapper */
/* Flex wrapper for all nav items */
.nav-icons {
  display: flex;
  flex-wrap: wrap;
  gap: 0px; /* space between each item container */
  margin: 0;
  padding-left: 20px;
}

/* Each category item container: fixed width so icons align */
.category-component-item {
  display: inline-flex;       /* icon + text inline together */
  align-items: center;        /* vertical alignment */
  text-decoration: none;
  color: #1c4463;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;

  width: 140px;               /* fixed width for alignment */
  justify-content: flex-start; /* keep icon + text together */
}

/* Icon + text container */
.category-component-item .icon-box {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 60px;
  height: 60px;
  border-radius: 25px;
  margin-right: 7px; /* text stays close to icon */
  margin-bottom: 10px;
  transition: transform 0.3s ease;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

/* Span text inside item */
.category-component-item span {
  font-size: 1.2rem;
  white-space: nowrap;
}
/* SVG inside */
.icon-img {
  width: 30px;
  height: 30px;
}
/* Icon hover effect */
.category-component-item:hover .icon-box {
  transform: scale(1.15);
}

/* Icon colors 
.bg-color-1 .icon-box { background: grey; }
.bg-color-2 .icon-box { background: yellow; }
.bg-color-3 .icon-box { background: #00BFFF; }
.bg-color-4 .icon-box { background: hotpink; }
.bg-color-5 .icon-box { background: #FF4500; }
.bg-color-6 .icon-box { background: #8A2BE2; }
.bg-color-7 .icon-box { background: #FF8C00; }
.bg-color-8 .icon-box { background: #20B2AA; }
.bg-color-9 .icon-box { background: #DC143C; }
.bg-color-10 .icon-box { background: #4682B4; }
.bg-color-11 .icon-box { background:rgb(178, 180, 70); }
*/

.bg-color-1 .icon-box { background: white; }
.bg-color-2 .icon-box { background: white; }
.bg-color-3 .icon-box { background: white; }
.bg-color-4 .icon-box { background: white; }
.bg-color-5 .icon-box { background: white; }
.bg-color-6 .icon-box { background: white; }
.bg-color-7 .icon-box { background: white; }
.bg-color-8 .icon-box { background: white; }
.bg-color-9 .icon-box { background: white; }
.bg-color-10 .icon-box { background:  white; }

.category-component-item:hover .icon-box {
  transform: scale(1.15);
  background-color:hotpink;
  
}

/* Responsive */
@media (max-width: 768px) {
  .category-component-item {
    width: 45%; /* two per row */
    justify-content: flex-start;
  }
  .nav-icons {
    gap: 30px;
  }
}

@media (max-width: 480px) {
  .category-component-item {
    width: 100%; /* full width on small screens */
    justify-content: flex-start;
  }
}


.search-wrapper {
  position: relative;
}

.search-wrapper .form-control {
  padding-left: 40px; /* add space for the icon */
}

.search-wrapper .search-icon {
  position: absolute;
  left: 12px;  /* space from right edge */
  top: 50%;
  transform: translateY(-50%);
  width: 20px;   /* adjust size as needed */
  height: 20px;
  pointer-events: none; /* allows clicks to pass through */
}

.image-wrapper {
  position: relative;
  height: 200px;
  overflow: hidden;
  border-radius: 25px 25px 0 0;
}

/* Main background image */
.image-wrapper {
  position: relative;
  height: 200px;
  overflow: hidden;
  border-radius: 25px 25px 0 0;
}

/* Background image */
.image-wrapper .main-bg {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: inherit;
}

/* Elliptical image in the center */
.image-wrapper .ellipse-img {
  position: absolute;
  top: 50%;       /* vertical center */
  left: 50%;      /* horizontal center */
  transform: translate(-50%, -50%); /* perfect centering */

  width: 140px;   /* ellipse width */
  height: 180px;  /* ellipse height */
  object-fit: cover;

  border-radius: 50% ; /* elliptical shape (vertical ellipse) */

  /*border: 4px solid #fff;  optional border for contrast */
  box-shadow: 0 4px 12px rgba(0,0,0,0.25); /* subtle shadow */
}
</style>
<div class="content-wrapper"> 
 <section class="content-header">
  <div class="row">

    <!-- Left side: Explorer title + Search + Currency -->
    <div class="col-md-3 col-sm-12" id="step-search">
      <h3>Explorer Page</h3>

      <!-- Search filter -->
  <div class="form-group search-wrapper">
  <input type="text" class="form-control rounded-input" 
         name="inputdata" id="inputdata" onkeyup="filter()" 
         placeholder="Search By... COURSE NAME, TEACHER, PRICE...">

  <!-- search icon -->
  <img src="../assets/icons/SVG/1 - Light/Categories (Light)/01-General/search.svg" 
       class="search-icon" alt="Search">
</div>


      <!-- Currency selector -->
      <div class="form-group">
        <label><b>Prices:</b></label>
        <div class="currency-wrapper">
          <img id="currencyFlag" src="https://flagcdn.com/w40/us.png" alt="Currency Flag">
          <select id="currencySelect" class="form-control rounded-select">
            <option value="USD">USD - US Dollar</option>
            <option value="EUR">EUR - Euro</option>
            <option value="ZAR">ZAR - South African Rand</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Right side: Navigation bar -->
    <div class="col-md-9 col-sm-12" id="step-category-list">
      <div class="nav-icons">
        <!-- Standalone Navigation heading row -->
        <div class="nav-heading-row">
          <h3>Navigation Tabs</h3>
        </div>

        <!-- Category items row -->
        <div class="nav-items-row">
          <!-- 1. All -->
          <a class="category-component-item bg-color-1" href="all_explorer.php" title="All">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/globe-earth.svg" class="icon-img" alt="All">
            </div>
            <span>All</span>
          </a>
          <!-- 2. Educators -->
          <a class="category-component-item bg-color-9" href="all_student2.php" title="Students">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/graduation-cap.svg" class="icon-img" alt="Educators">
            </div>
            <span>Students</span>
          </a>

          <!-- 2. Educators -->
          <a class="category-component-item bg-color-2" href="all_teacher5.php" title="Educators">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/book-open-reader.svg" class="icon-img" alt="Educators">
            </div>
            <span>Educators</span>
          </a>

          <!-- 3. Practitioners -->
          <a class="category-component-item bg-color-3" href="all_practitioners.php" title="Practitioners">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/13-Medical & Health/heart-pulse.svg" class="icon-img" alt="Practitioners">
            </div>
            <span>Practitioners</span>
          </a>

          <!-- 4. Jobs -->
          <?php if($get_user['type']=='Student'){?>
            <a class="category-component-item bg-color-4" href="tenders.php" title="Jobs">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/02-Money & Payment/hand-holding-dollar-circle.svg" class="icon-img" alt="Jobs">
              </div>
              <span>Jobs</span>
            </a>
          <?php } elseif($get_user['type']=='Teacher'){?>
            <a class="category-component-item bg-color-4" href="explorer_jobs.php" title="Jobs">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/02-Money & Payment/hand-holding-dollar-circle.svg" class="icon-img" alt="Jobs">
              </div>
              <span>Jobs</span>
            </a>
          <?php }?>

          <!-- 5. Porudcts -->
          <a class="category-component-item bg-color-11" href="all_product.php" title="Products">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/layer-group.svg" class="icon-img" alt="Consults">
            </div>
            <span>Products</span>
          </a>

          <!-- 5. Consults -->
          <a class="category-component-item bg-color-5" href="all_consultations.php" title="Consults">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/01-General/edit.svg" class="icon-img" alt="Consults">
            </div>
            <span>Consults</span>
          </a>


          <!-- 7. Groups -->
          <a class="category-component-item bg-color-7" href="groups.php" title="Groups">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/10-Users & People/users-group.svg" class="icon-img" alt="Groups">
            </div>
            <span>Groups</span>
          </a>
<!-- 9. Profiles -->
 <!--
<div class="dropdown-hover">
  <a href="#" 
     class="category-component-item dropdown-toggle bg-color-9" 
     title="Profiles">
    <div class="icon-box">
      <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/10-Users & People/user.svg" 
           class="icon-img" alt="Profiles">
    </div>
    <span>Profiles</span>
  </a>-->

  <!-- Dropdown menu stays inside wrapper -->
  <!--<ul class="dropdown-menu" role="menu">
    <li>
      <a href="all_student2.php?friend_type=Student&my_index=<?php //echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>">All Students</a>
    </li>
    <li>
      <a href="all_teacher5.php?friend_type=Teacher&my_index=<?php //echo $_SESSION['index_number'];?>&my_type=<?php echo $get_user['type'];?>">All Creators</a>
    </li>
  </ul>
</div>-->


          <!-- 8. Courses -->
          <a class="category-component-item bg-color-8" href="all_subject1.php" title="Courses">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/26-Education/books.svg" class="icon-img" alt="Courses">
            </div>
            <span>Courses</span>
          </a>

          <!-- 9. Institutions -->
          <?php if($get_user['type']!='Admin22'){?>
            <a class="category-component-item bg-color-9" href="all_institution1.php" title="Institutions">
              <div class="icon-box">
                <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/bank.svg" class="icon-img" alt="Institutions">
              </div>
              <span>Institutions</span>
            </a>
          <?php }?>

          <!-- 10. Venues -->
          <a class="category-component-item bg-color-10" href="venue2.php" title="Venues">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/building-coins.svg" class="icon-img" alt="Venues">
            </div>
            <span>Venues</span>
          </a>

            <!-- 6. Home -->
          <a class="category-component-item bg-color-1" href="dashboard2.php" title="Home">
            <div class="icon-box">
              <img src="../assets/icons/SVG/3 - Filled/Categories (Filled)/11-Buildings/home.svg" class="icon-img" alt="Home">
            </div>
            <span>Home</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Breadcrumb -->
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="#">Explorer</a></li>
  </ol>
</section>
<section class="content">
  <div class="row">
    <?php
    // 1. Get all subject sub-categories for this educator
    $subject_subs = selectAll('subject', ['index_number' => $_SESSION['index_number']]);
    $sub_ids = [];
$main_image="uploads/main_background_user.png";
    foreach ($subject_subs as $subj) {
        if (!empty($subj['subject_sub_category'])) {
            $sub_ids[] = $subj['subject_sub_category'];
        }
    }

    // 2. Build a query to fetch only matching jobs
    if (!empty($sub_ids)) {
        $sub_id_list = implode(',', array_map('intval', $sub_ids));
        $query = "SELECT * FROM job_enquiries WHERE category IN ($sub_id_list) ORDER BY created_at DESC";
        $jobs = mysqli_query($conn, $query);

        if (mysqli_num_rows($jobs) > 0) {
            while ($job = mysqli_fetch_assoc($jobs)) {
              $student=$job['student_index'];
              $get_student=selectOne('student',['index_number'=>$student]);
              $image=$get_student['image_name'];
              if(empty($image)){
                 $image="uploads/empty_profile_picture.webp";
              }
    ?>
    <div class="col-xs-12 col-sm-6 col-md-3 tab" style="margin-bottom: 15px;">
      <div class="card" style="box-shadow: 1px 3px 5px; padding:0 0 10px 0; background-color: #f8f9fa;border-radius:25px;">
                             <div class="image-wrapper col-12 px-0">
  <!-- Main background image -->
  <img src="../<?php echo $main_image;?>" alt="no image" class="main-bg">

  <!-- Centered elliptical image -->
  <img src="../<?php echo $image;?>" alt="inner image" class="ellipse-img">
</div>
        <h5  style="padding:0 0 0 10px;" class="cut-off-1line"><b><?= htmlspecialchars($job['title']) ?></b></h5>
        <p  style="padding:0 0 0 10px;" class="cut-off-2lines"><?= htmlspecialchars($job['description']) ?></p>
        <p style="padding:0 0 0 10px;" ><b>Budget:</b> <?= htmlspecialchars($job['currency']." ".$job['proposed_price']) ?></p>
        <p style="padding:0 0 0 10px;" ><b>Deadline:</b> <?= htmlspecialchars(date("F j, Y", strtotime($job['deadline']))) ?></p>
      <a href="tender_view.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-primary" style="border-radius:50px;background-color: #1c4463 !important;margin:0 0 0 10px;">View Job Details</a>
      <!--<button class="btn btn-sm btn-success" data-toggle="modal" data-target="#respondModal$job['id'] ?>">Respond</button>-->

      </div>
    </div>
    <?php
            } // end while ?>
            <!-- Respond Modal -->
<div class="modal fade" id="respondModal<?= $job['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="respondModalLabel<?= $job['id'] ?>" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="POST" action="../model/submit_response.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="respondModalLabel<?= $job['id'] ?>">Respond to: <?= htmlspecialchars($job['title']) ?></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
          <div class="form-group">
            <label for="message<?= $job['id'] ?>">Message to Client</label>
            <textarea name="message" id="message<?= $job['id'] ?>" class="form-control rounded-input" rows="4" required></textarea>
          </div>
          <div class="form-group">
            <label for="quote<?= $job['id'] ?>">Your Price (USD)</label>
            <input type="number" name="quote" id="quote<?= $job['id'] ?>" class="form-control rounded-input" required>
          </div>
          <div class="form-group">
            <label for="delivery<?= $job['id'] ?>">Estimated Delivery Date</label>
            <input type="date" name="delivery_date" id="delivery<?= $job['id'] ?>" class="form-control rounded-input" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="submit_response" class="btn btn-success">Send Proposal</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php
        } else {
            echo "<div class='col-md-12'><p>No matching jobs available for your subjects.</p></div>";
        }
    } else {
        echo "<div class='col-md-12'><p>You do not have any subjects assigned yet.</p></div>";
    }
    ?>
  </div>
</section>

<div class="col-md-12">
	<div class="box">
    	<div class="box-header">
        	<h3 class="box-title">My Jobs</h3>
        </div><!-- /.box-header -->
        <div class="box-body table-responsive">
        	<table id="example1" class="table table-bordered table-striped">
            	<thead>
                	<th class="col-md-1">ID</th>
                    <th class="col-md-3">Course</th>
                    <th class="col-md-7">Action</th>
                </thead>
                <tbody>
<?php
include_once('../controller/config.php');
$grade_id=$_GET['grade'];
$exam_id=$_GET['exam'];
$my_index=$_GET['my_index'];
$year=$_GET['year'];
	
$sql="SELECT * FROM teacher WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);	  	  
$teacher_id=$row['id'];	

$sql1="SELECT * FROM subject_routing WHERE teacher_id='$teacher_id' AND grade_id='$grade_id'";
$result1=mysqli_query($conn,$sql1);

while($row1=mysqli_fetch_assoc($result1)){
	$sr_id=$row1['id'];
	
	$sql2="select student.i_name as std_name,student.id as std_id,student.index_number as std_index
           from student_subject
	       inner join student
	       on student_subject.index_number=student.index_number
	       where student_subject.year='$year' and student_subject.sr_id='$sr_id'";	
	   		  
	$result2=mysqli_query($conn,$sql2);
	$count=0;
	if(mysqli_num_rows($result2) > 0){
		while($row2=mysqli_fetch_assoc($result2)){
			$count++;
			$std_index=$row2["std_index"];
					
?>   
          			<tr>
                		<td><?php echo $count; ?></td>
                    	<td id="td1_<?php echo $row2['std_id']; ?>">
                    		<a href="#modalviewform" onClick="studentProfile('<?php echo $row2["std_index"]; ?>')" class="" data-toggle="modal"><?php echo $row2['std_name']; ?></a>
                    	</td>
                    	<td> 

<?php
$sql3="SELECT * FROM student_exam WHERE index_number='$std_index' AND exam_id='$exam_id' AND year='$year'";
$result3=mysqli_query($conn,$sql3);
			
if(mysqli_num_rows($result3) > 0){
	
	echo '<a href="#" class="btn btn-primary btn-xs " onClick="showModalViewExam('.$exam_id.','.$year.','.$std_index.')" >View Exam Marks</a>';

}else{
	
	echo '<a href="#" class="btn btn-primary btn-xs disabled" onClick="showModalViewExam('.$exam_id.','.$year.','.$std_index.')" >View Exam Marks</a>';
	
}

?>			

                   		</td>
                	</tr>
<?php } } } ?>
           		</tbody>
        	</table>	
     	</div><!-- /.box-body -->           
	</div><!-- /.box-->
</div>

</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
  const categoryItems = document.querySelectorAll('.category-item');
  const subCategoryContainers = document.querySelectorAll('.sub-category-container');
  const scrollLeftBtn = document.querySelector('.scroll-left');
      const scrollRightBtn = document.querySelector('.scroll-right');
      const categoryList = document.querySelector('.category-list');

      // Scroll left
      scrollLeftBtn.addEventListener('click', () => {
        categoryList.scrollBy({ left: -200, behavior: 'smooth' });
      });

      // Scroll right
      scrollRightBtn.addEventListener('click', () => {
        categoryList.scrollBy({ left: 200, behavior: 'smooth' });
      });

  categoryItems.forEach(item => {
    const targetId = item.getAttribute('data-target');
    const subCategory = document.getElementById(targetId);

    // Show sub-category when hovering over the category
    item.addEventListener('mouseenter', () => {
      subCategory.style.display = 'block';
    });

    // Keep the sub-category visible when hovering over it
    subCategory.addEventListener('mouseenter', () => {
      subCategory.style.display = 'block';
    });

    // Hide sub-category when mouse leaves both category and container
    item.addEventListener('mouseleave', () => {
      setTimeout(() => {
        if (!subCategory.matches(':hover')) {
          subCategory.style.display = 'none';
        }
      }, 100); // Small delay to ensure smooth experience
    });

    subCategory.addEventListener('mouseleave', () => {
      setTimeout(() => {
        if (!item.matches(':hover')) {
          subCategory.style.display = 'none';
        }
      }, 100);
    });
  });
});

</script>
<?php include_once('footer.php');?>
