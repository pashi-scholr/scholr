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
        
    .category-item {
  transition: all 0.3s ease;
  background-color: #1c4463;
  color: white;
}
.category-item:hover {
  transform: scale(1.05);
  background-color: #1c4463;
  font-weight: bold;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
  cursor: pointer;
}

.sub-category-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.6);
}

.modal-content {
  background-color: #fff;
  margin: 8% auto;
  padding: 20px;
  border-radius: 8px;
  width: 60%;
  max-height: 70%;
  overflow-y: auto;
  color: #1c4463;
  box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

.modal-content .sub-category-item {
  background: #1c4463;
  padding: 10px;
  margin: 10px 0;
  border-radius: 5px;
  text-align: center;
  color: white;
  font-weight: bold;
}

.close-modal {
  float: right;
  color:red;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}
.close-modal:hover {
  color: white;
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
.category-item:hosver + .sub-category-container,
.sub-category-container:hosver {
  display: block;
  position: fixed; /* Overrides the normal flow and pins it on the page */
  top: 24%; /* Adjust as needed for vertical alignment */
  left:40%;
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


</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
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

    <section class="container" style="width:100%;">
  <div class="category-container" id="step-tabs">
    <div class="category-list">
      <button class="scroll-btn scroll-left">&lt;</button>

      <!-- Rating static tab -->
<div class="category-wrapper">
  <div class="category-item" data-category="ratings"  style="background:lightgrey; color: black;">Filters</div>
</div>

<!-- Manually create hidden content for the Ratings category -->
<div class="sub-category-template" id="ratings" style="display: none;">
   <a href="all_practitioners.php?category_filter=title">
    <div class="sub-category-item">A to Z</div>
  </a>
   <a href="all_practitioners.php?category_filter=order">
    <div class="sub-category-item">Newest to Oldest</div>
  </a>
  <a href="all_practitioners.php?category_filter=ratings">
    <div class="sub-category-item">Star Rating</div>
  </a>
 
</div>


      <!-- Dynamic categories -->
      <?php $categories=selectAllCategoriesASC('subject_categories');
       foreach ($categories as $cate): ?>
        <div class="category-wrapper">
          <div class="category-item" data-category="cat-<?php echo $cate['id']; ?>">
            <?php echo $cate['category_name']; ?>
          </div>

          <!-- Hidden sub-category markup for modal injection -->
          <div class="sub-category-template" id="cat-<?php echo $cate['id']; ?>" style="display:none;">
            <?php
            $sub_categories = selectAllSubCategoriesASC('subject_sub_categories', ['category_id' => $cate['id']]);
            foreach ($sub_categories as $sub): ?>
              <a href="all_subject1.php?category_filter=<?php echo $sub['id']; ?>">
                <div class="sub-category-item"><?php echo $sub['sub_category_name']; ?></div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

      <button class="scroll-btn scroll-right">&gt;</button>
    </div>
  </div>
</section>

<!-- Modal Structure -->
<div id="subCategoryModal" class="sub-category-modal">
  <div class="modal-content">
    <span class="close-modal">&times;</span>
    <div id="modal-sub-category-content"></div>
  </div>
</div>
    <section class="content" style="padding-left: 0;">
        <div class="row">
        <div class="tabs col-md-10">
        <?php
        if(isset($_GET['category_filter'])){
            $filter=$_GET['category_filter'];
            if($filter=='ratings'){
                $get_query=	mysqli_query($conn,"SELECT teacher.introduction_video as t_video,teacher.full_name as t_name,teacher.education as t_education,teacher.ratings as t_ratings,teacher.rate_contribution as t_contribution,teacher.index_number as t_index,teacher.biography as t_biography FROM teacher join user  on teacher.index_number=user.index_number join subject on teacher.index_number=subject.index_number WHERE user.status='Active' and class_size=5 ORDER BY (introduction_video = '' OR introduction_video IS NULL) ASC, teacher.ratings DESC");
            } elseif($filter=='title'){
               $get_query=	mysqli_query($conn,"SELECT teacher.introduction_video as t_video,teacher.full_name as t_name,teacher.education as t_education,teacher.ratings as t_ratings,teacher.rate_contribution as t_contribution,teacher.index_number as t_index,teacher.biography as t_biography FROM teacher join user  on teacher.index_number=user.index_number join subject on teacher.index_number=subject.index_number WHERE user.status='Active' and class_size=5 ORDER BY (introduction_video = '' OR introduction_video IS NULL) ASC, teacher.full_name DESC");
  }elseif($filter=='order'){
               $get_query=	mysqli_query($conn,"SELECT teacher.introduction_video as t_video,teacher.full_name as t_name,teacher.education as t_education,teacher.ratings as t_ratings,teacher.rate_contribution as t_contribution,teacher.index_number as t_index,teacher.biography as t_biography, teacher.reg_date as reg_d FROM teacher join user  on teacher.index_number=user.index_number join subject on teacher.index_number=subject.index_number WHERE user.status='Active' and class_size=5 ORDER BY (introduction_video = '' OR introduction_video IS NULL) ASC, teacher.reg_date DESC");
  }else{
              $get_query=	mysqli_query($conn,"SELECT distinct (subject.index_number),teacher.introduction_video as t_video,teacher.full_name as t_name,teacher.education as t_education,teacher.ratings as t_ratings,teacher.rate_contribution as t_contribution,teacher.index_number as t_index,teacher.biography as t_biography FROM teacher join subject on teacher.index_number=subject.index_number WHERE subject_sub_category IN ($filter)  and subject.status='1'and class_size=5 ");
            }
          }else{
            $get_query=	mysqli_query($conn,"SELECT teacher.introduction_video as t_video,teacher.full_name as t_name,teacher.education as t_education,teacher.ratings as t_ratings,teacher.rate_contribution as t_contribution,teacher.index_number as t_index,teacher.biography as t_biography FROM teacher join user on teacher.index_number=user.index_number join subject on teacher.index_number=subject.index_number WHERE user.status='Active' and class_size=5 ORDER BY (introduction_video = '' OR introduction_video IS NULL) ASC, teacher.ratings DESC");
          }
        while($row=mysqli_fetch_array($get_query)){ ?>
				     <div class="col-xs-12 col-sm-6 col-md-3 tab" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius: 25px;">
                      <!--<div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="" alt="no image" class="img-fluid">
                      </div>-->
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                        <?php if(empty($row['t_video'])){
                          $video="../uploads/replace_video.mp4";
                          }else{
                            $video=$row['t_video'];
                          }?>
                      <video width="100%" height="100%" style="width: 100%; height:100%; object-fit:cover; border-radius:25px 25px 0 0;" controls><source src="<?php echo $video;?>" type="video/mp4"></video>
                          </div>

				<div style="width: 100%; padding-right: 20px;">
               <h5 class="cut-off-1line" style="margin: 10px 7px;"><small><?php echo $row['t_name'];?></small></h5>
                </div>

                <p class="cut-off-1line" style="margin: 10px 5px;"> <small><?php if(!empty($row['t_education'])){echo $row['t_education'];}else{ echo "N/A";}?></small></p>
                  <?php   
                  
       $stars1=$row['t_ratings'];
       $reviews1=$row['t_contribution'];
       if($stars1 >=1 && $reviews1 >= 1){
        $rating1=$stars1/$reviews1;
        $roundback1=floor($rating1);
       }else{
        $roundback1=0;
       }
      
       if($roundback1==1){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 

      }
      elseif($roundback1==2){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==3){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==4){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==5){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star checked" id="star15"></span>';            
      }else{
        echo '<span class="fa fa-star " id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
       ?>
				<p class="cut-off-2lines" style="margin: 10px 5px;"><?php if(!empty($row['t_biography'])){echo $row['t_biography'];}else{ echo "N/A";}?></p>
                <p></p>
                <div class="text-center">
              <a href="all_subject1.php?educator_filter=<?php $row['t_index'];?>&category_filter=educator"><button type="button" style="
              border-radius: 50px; 
              background-color: #1c4463 !important; 
              color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;
          " class="btn btn-success btn-lg">Explore</button></a>
              </div>
						</div>
					</div>	
    <?php }?>
		</div>
   <div class="adverts col-lg-2 col-md-2 col-sm-12 col-xs-12" style="padding:0px 0px 0px 0px;">
            <!-- Banners -->
      <div class="panel panel-default" style="background-color:rgba(236,240,245,255) !important;">
        <div class="panel-heading"><strong>Sponsorship</strong></div>
        <div class="panel-body" style="padding:0px 0px 0px 0px;">
           <?php $banners = selectAll('banner',['status'=>1]);
        
        // Shuffle the array to randomize order
        shuffle($banners);
        
        foreach($banners as $banner):
       ?>
       
       <img src="<?php  echo "../".$banner['image'];?>" alt="no image" width="225.19" height="240px">
          <p></p>
       <?php endforeach;?>
        </div>
      </div>
     </div>
     </div>
    </section>
<script>


//Filter courses
function filter(){
			inp = $('#inputdata').val()
			// This should ignore first row with th inside
		$(".tab").each(function() {
					if (~$(this).text().toLowerCase().indexOf( inp.toLowerCase() ) ) {
							// Show the row (in case it was previously hidden)
							$(this).show();
					} else {
							$(this).hide();
					}
			});
	};

  $("#formfilter").submit(function (e) {
//MSK-000098-form submit
	var sub_category_name = $('#sub_category_name').val();

	if(sub_category_name == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#SearchFilter').addClass('has-error has-feedback');	
		$('#SearchFilter').append('<span id="spanAdmissionFee" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="Ypu have not selected any filter" ></span>');	
			
		$("#sub_category_name").keydown(function() {
			//MSK-00100-name  
			$("#btnSubmit").attr("disabled", false);	
			$('#SearchFilter').removeClass('has-error has-feedback');
			$('#spanAdmissionFee').remove();
			
		});
			
	}else{
		
	}
	

	if(sub_category_name == ''){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
    var do1="get_filtered_subject";
  var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
			xhttp.onreadystatechange = function() {
				
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
          console.log(sub_category_name);
					//var myArray2 = eval(xhttp.responseText);
				}
					
			};
			xhttp.open("GET", "../model/get_subject.php?id=" + sub_category_name + "&do="+do1, true);												
			xhttp.send();//MSK-00111-Ajax End
	}

});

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
  	 <script>
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("subCategoryModal");
  const modalContent = document.getElementById("modal-sub-category-content");
  const closeModal = document.querySelector(".close-modal");

  // Handle click on category items
  document.querySelectorAll(".category-item").forEach(item => {
    item.addEventListener("click", function () {
      const catId = this.getAttribute("data-category");
      const template = document.getElementById(catId);

      if (template) {
        modalContent.innerHTML = template.innerHTML;
        modal.style.display = "block";
      }
    });
  });

  // Close modal on 'X' click
  closeModal.onclick = function () {
    modal.style.display = "none";
  };

  // Close modal on outside click
  window.onclick = function (event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
});
</script>	
</div><!-- /.content-wrapper -->  
<?php //include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>
