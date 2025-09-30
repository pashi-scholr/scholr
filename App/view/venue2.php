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
  $get_venues_teacher=selectAll('subject',['index_number'=>$_SESSION['index_number']]);
  if(!empty($get_venues_teacher)){
      $data=[];
   foreach($get_venues_teacher as $subs){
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
      margin-top: 0px;
      left: 0;
    }
    .scroll-right {
      margin-top: 0px;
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

        .sponsored-badge {
  background-color: #e4e21c;
  color: #1c4463;
  padding: 2px 4px;
  border-radius: 20px;
  font-weight: bold;
  font-size: 10px;
  align-items: center;
  gap: 6px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
}
.sponsored-badge i {
  color: #1c4463;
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

.button-row {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}

.btn-custom {
  flex: 1;
  text-align: center;
  padding: 2px 0;
  font-size: 16px;
  font-weight: bold;
  border-radius: 8px;
  color: white;
  text-decoration: none;
  transition: background 0.3s ease;
}

.btn-custom.left {
 /* background-color: #1c4463;  Dark Blue */
 color: #1c4463;
}

.btn-custom.right {
 /* background-color: #e4e21c; /* Yellow */
  color: #1c4463;
}

.btn-custom i {
  margin-right: 8px;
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

  <!--<div class="container" style="width:100%;">
    <div class="category-container">
      <div class="category-list">
      <button class="scroll-btn scroll-left">&lt;</button>
    <div class="category-wrapper">
          <div class="category-item" data-target="rating">Date</div>
          <div class="sub-category-container" id="rating">
          <a href="venue2.php?category_filter=ratings"><div class="sub-category-item">Star Rating</div></a>
          <a href="venue2.php?category_filter=order"><div class="sub-category-item">Newest to Oldest</div></a>
          </div>
           </div>
        <?php /*$categories=selectAll('venue_categories');
           foreach($categories as $cate){ ?>
        <div class="category-wrapper">
          <div class="category-item" data-target=" <?php echo $cate['category_name'];?>
"> <?php echo $cate['category_name'];?>
          </div>
          <div class="sub-category-container" id=" <?php echo $cate['category_name'];?>
">
<?php $main_cate=$cate['category_name'];
                $get_sub_categories=selectAll('venue_sub_categories',['category_id'=>$cate['id']]);
                $one=1;
                foreach($get_sub_categories as $sub_cate){
                ?>

<a href="venue2.php?category_filter=<?php echo $sub_cate['sub_category_name'];?>"><div class="sub-category-item"><?php echo $sub_cate['sub_category_name'];?></div></a>
            <?php $one++; }?>
          </div>
        </div>
        <?php }*/?>
      </div>
             <button class="scroll-btn scroll-right">&gt;</button>
    </div>
  </div>-->
    <section class="content" style="padding-left: 0;">
        <div class="row">
        <div class="tabs col-md-10">
        <?php
if(isset($_GET['category_filter'])){
  $filter=$_GET['category_filter'];
  if($filter=='ratings'){
    $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE  approved_status='1' ORDER BY ratings DESC,promotion_type DESC");
  }elseif(isset($_GET['educator_filter'])){
    $educator_indexxx=$_GET['educator_filter'];
    if($filter=='educator'){
     $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE institution='$educator_indexxx'");
  }else{
    $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE institution='$educator_indexxx' and (name like '%$filter%' || venue_address like '%$filter%)' and approved_status='1' , ratings DESC");
  }
  }
  elseif($filter=='order'){
    $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE (name like '%$filter%' || venue_address like '%$filter%)'  and approved_status='1', created_at DESC");
  }
else{
    $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE (name like '%$filter%' || venue_address like '%$filter%)'  and approved_status='1'");
  }
}else{
   if(isset($_GET['vvb_id'])){
$id=$_GET['vvb_id'];
 $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE id='$id' and approved_status='1'");
 }else{
 $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE approved_status='1'");
 }
 // $get_All_Courses=selectAllDesc('venue',['approved_status'=>1]);

}
        while($row=mysqli_fetch_array($get_query)){

$amountwithoutvat=$row['price'];
// Access the session data on the included page
if (isset($_SESSION['ip_data'])) {
  $ipData = $_SESSION['ip_data'];
 // dd($ipData);
 // echo "Country: " . $ipData['country'];
 // echo "Region: " . $ipData['region'];
 // echo "City: " . $ipData['city'];
  $country=$ipData['country'];
$region=$ipData['region'];
$city=$ipData['city'];
$get_country=selectOne('countries_vat',['country_name'=>$region]);
if(empty($get_country)){
    $get_country=selectOne('countries_vat',['country_name'=>$country]);
    if(empty($get_country)){
        $get_country=selectOne('countries_vat',['country_name'=>$city]);
    }
}
if(!empty($get_country)){
    $vat_rate=$get_country['vat_rate'];
    $NotExempted=$get_country['vat_on_digital_education'];
}else{
    $vat_rate=0;
    $NotExempted='no';
}
$amountwithoutvat=$row['price'];
if($NotExempted=='Yes'){
  $vat_amount=   ($amountwithoutvat*($vat_rate/100));
  $amountwithVat= (($amountwithoutvat*1)+$vat_amount);
  $amountwithVat=round($amountwithVat,3);
}else{
$amountwithVat = round($amountwithoutvat,3);

}
}
?>
				     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                     <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%; height:100%; object-fit:cover; border-radius:25px 25px 0 0;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                    <div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image1']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
                <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']." [ ". $row['venue_type']." ]";?></h6>
                <?php   
             $one=1;     
      /* $stars1=$row['ratings'];
       $reviews1=$row['rate_contribution'];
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
      }*/
       ?>
                </div>              
				<p class="cut-off-2lines price"  style="margin: 10px 5px;color:#1c4463;font-size:15px"><?php echo $amountwithVat." ".$row['currency'];?></p>
                 <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="venue_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
        <i class="fa fa-share-alt"></i> Share
      </a>
      <a href="#" 
   class="btn-custom right" data-toggle="modal"
   data-target="#modalEnquiryForm" 
   data-student-index="'.$studentindex.'" 
   data-educator-index="'.$teacherindex.'">
   Enquire &nbsp;&nbsp;<i class="fa fa-comments"></i>
</a>
    ';
  ?>
</div>
                <div class="text-center">
                <?php $check_subscription=selectOne('booking_logs',['type_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'status'=>2]);
                 $check_subscription1=selectOne('booking_logs',['type_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'status'=>1]);
                $check_subscription2=selectOne('booking_logs',['type_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'status'=>0]);
                $selected_currency = isset($_COOKIE['selected_currency']) ? $_COOKIE['selected_currency'] : 'USD';
                if(!empty($check_subscription)){
                  if($_COOKIE['selected_currency']=="ZAR"){
                ?>
              <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
              <button type="button" style="
              border-radius: 50px; 
              background-color: #1c4463 !important; 
              color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;
          " class="btn btn-lg enroll-btn">Explore</button></a>
                <?php }else{ ?>
                  <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="
              border-radius: 50px; 
              background-color: #1c4463 !important; 
              color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;
          " class="btn btn-lg enroll-btn">Explore</button></a>
                  <?php }?>
              
              <?php }elseif(!empty($check_subscription1)){?>
                <a href="venue.php" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                <button type="button" style="border-radius: 50px; color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg">Subscribed</button></a>                       
               <?php }
               elseif(!empty($check_subscription2)){?>
               <a href="venue.php" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
               <button type="button" style="border-radius: 50px; color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg">Subscribed</button></a>  
               <?php }else{        
                if($_COOKIE['selected_currency']=="ZAR"){
                ?>
              <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
              <button type="button" style="
              border-radius: 50px; 
              background-color: #1c4463 !important; 
              color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;
          " class="btn btn-lg enroll-btn">Explore</button></a>
                <?php }else{ ?>
                  <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="
              border-radius: 50px; 
              background-color: #1c4463 !important; 
              color: white !important; 
              margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;
          " class="btn btn-lg enroll-btn">Explore</button></a>
                  <?php }?>
                <?php }?>
              </div>
						</div>
					</div>        
    <?php }?>
		</div>
         <div class="adverts col-lg-2 col-md-2 col-sm-12 col-xs-12" style="padding:0px 0px 0px 0px;">
            <!-- Banners -->
      <div class="panel panel-default" style="background-color:rgba(236,240,245,255) !important;">
        <div class="panel-heading"><strong>Sponsorship</strong></div>
        <div class="panel-body" style="padding:0px 0px 0px 0px;" >
           <?php $banners = selectAll('banner',['status'=>1]);
        
        // Shuffle the array to randomize order
        shuffle($banners);
        
        foreach($banners as $banner):
       ?>
       
<a href="<?php echo $banner['hyper_link']; ?>" <?php if(!empty($banner['hyper_link'])){ echo 'target="_blank"';}?>>
    <img src="<?php echo "../" . $banner['image']; ?>" alt="no image" width="225.19" height="220px">
</a>
      <p></p>
       <?php endforeach;?>
        </div>
      </div>
     </div>
    </section>

	<!-- table for view all records -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                 		
                  		<h3 class="box-title">My Course</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!-- MSK-00093-->
                		<table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th class="col-md-1">ID</th>
                                <th class="col-md-1">Grade</th>
                                <th class="col-md-1">Subject</th>
                                <th class="col-md-1">Teacher</th>
                                <th class="col-md-1">Fee($)</th>
                            </thead>
                        	<tbody>
<?php
include_once('../controller/config.php');
$index=$_SESSION["index_number"];
$current_year=date('Y');

$sql1="SELECT * FROM student_grade WHERE index_number='$index' and year='$current_year'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$grade=0;

$sql="select subject_routing.id as sr_id,subject_routing.fee as s_fee,grade.name as g_name,subject.name as s_name,teacher.i_name as t_name
	  from subject_routing
      inner join grade
      on subject_routing.grade_id=grade.id 
      inner join subject
      on subject_routing.subject_id=subject.id 
      inner join teacher
      on subject_routing.teacher_id=teacher.id
	  where subject_routing.grade_id='$grade'";
$result=mysqli_query($conn,$sql);
$count = 0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
?>   
                                <tr>
                                    <td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['sr_id']; ?>"><?php echo $row['g_name']; ?></td>
               <!--MSK-000115-td2--><td id="td2_<?php echo $row['sr_id']; ?>"><?php echo $row['s_name']; ?></td>
               <!--MSK-000115-td3--><td id="td3_<?php echo $row['sr_id']; ?>"><?php echo $row['t_name']; ?></td>
               <!--MSK-000115-td4--><td id="td4_<?php echo $row['sr_id']; ?>"><?php echo $row['s_fee']; ?></td>
                            	</tr>
<?php } } ?>
                        	</tbody>
                    	</table>
                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
    	</div><!-- ./row -->
	</section> <!-- End of table section --> 
  
<!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalUpdateform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Checkout:</h4>
                			</div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body--> 
                                <div class="teacherProfile">
                          <div class="pictures-section">
								<div class="row">
									<div class="col-md-4">
									<div class="form-group" id="divImage">
							<img id="output111" style="width:130px;height:150px;" />
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImage1">
							<img id="output1" style="width:130px;height:150px;" />
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImage2">
							<img id="output2" style="width:130px;height:150px;" />
                    		</div>
									</div>
								</div>
							</div>
                            <!--<div class="rating">
                              <p>Rating:-  <span id="rate" ></span>
                              <span class="fa fa-star" id="star1" ></span>
                             <span class="fa fa-star" id="star2"></span>
                              <span class="fa fa-star" id="star3"></span>
                               <span class="fa fa-star" id="star4"></span>
                                <span class="fa fa-star" id="star5"></span>
                              </p>
                            </div>-->
                          </div>
                        <div id="divSubject">
                      			<h3 id="name1"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<h4><p  id="description1" ></p></h4>
                    		</div>
<div class="form-group" id="divFacilities">
    <label>Available Facilities</label>
    <div id="facilities_container" style="display:flex; flex-wrap:wrap; gap:10px;">
        <!-- Facility icons will be injected here -->
    </div>
</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount1" ></h2>&nbsp; <small><strong id="vat_statement"></strong></small>
                    		</div>

                            <div class="form-group" id="divMonthsUpdate">
                                    <label for="">Subscription Months</label>
                                    <input class="form-control " type="number" id="months" min="1" name="months" autocomplete="off" placeholder="Enter Number of months" required>
    </div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
							<div id="paypal-button-container"></div>
							<input type="hidden" name="do"  id="payment_for" value="add_booking" />
                             <input class="form-control " type="hidden" id="total_amount" name="price" autocomplete="off" readonly>
                             <input class="form-control " type="hidden" id="type" name="type" autocomplete="off" readonly>
                             <input class="form-control " type="hidden" id="type_id" name="type_id" autocomplete="off">
                             <input class="form-control " type="hidden" id="start_date" name="start_date" autocomplete="off">
                             <input class="form-control " type="hidden" id="end_date" name="end_date" autocomplete="off">
							<input type="hidden" name="id1"  id="id1" />
							<input type="hidden" name="index_number"  id="index_number" value="<?php echo $_SESSION['index_number'];?>" />
							<input type="hidden" name="currency"  id="currency" />
                    		<button type="submit" class="btn btn-primary" id="btnSubmit2">Submit PAY Later</button>
                            </div><!--/.panel-footer-->  
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->   


  <!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalUpdateform2" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform2" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Checkout:</h4>
                			</div>
                			<form action="https://www.payfast.co.za/eng/process" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body--> 
                          <div class="teacherProfile">
                          <div class="pictures-section">
								<div class="row">
									<div class="col-md-4">
									<div class="form-group" id="divImage">
							<img id="output11" style="width:130px;height:150px;" />
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImage1">
							<img id="output12" style="width:130px;height:150px;" />
                    		</div>
									</div>

									<div class="col-md-4">
									<div class="form-group" id="divImage2">
							<img id="output13" style="width:130px;height:150px;" />
                    		</div>
									</div>
								</div>
							</div>
                            <!--<div class="rating">
                              <p>Rating:-  <span id="rate" ></span>
                              <span class="fa fa-star" id="star1" ></span>
                             <span class="fa fa-star" id="star2"></span>
                              <span class="fa fa-star" id="star3"></span>
                               <span class="fa fa-star" id="star4"></span>
                                <span class="fa fa-star" id="star5"></span>
                              </p>
                            </div>-->
                          </div>
                        <div id="divSubject">
                      			<h3 id="name2"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<h4><p  id="description2" ></p></h4>
                    		</div>
<div class="form-group" id="divFacilities1">
    <label>Available Facilities</label>
    <div id="facilities_container1" style="display:flex; flex-wrap:wrap; gap:10px;">
        <!-- Facility icons will be injected here -->
    </div>
</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount2" ></h2>
                    		</div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_processor.php/notify">
										
                                    <input type="hidden" name="amount" id="amount">
                                    <input type="hidden" name="general_figure" id="general_figure">
                                    <input type="hidden" name="item_name" id="item_name">
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
                                    <input type="hidden" name="custom_int2" value="003">
									<div class="form-group" id="divMonthsUpdate">
                                    <label for="">Subscription Months</label>
                                    <input class="form-control " type="number" value="1" id="months" min="1" name="custom_str2" autocomplete="off" oninput="calculateTotal()" required>
                                </div>
                                    <input type="hidden" name="name_first" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['full_name'])) {echo $get_user['full_name'];}else{ echo "N/A";} ?>">
                                    <input type="hidden" name="email_address" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['email'])) {echo $get_user['email']; }else{ echo "N/A";}?>">
                                    <!--<input type="hidden" name="cell_number" value="">-->
                                    <?php
/**
 * @param array $data
 * @param null $passPhrase
 * @return string
 */
function generateSignature($data, $passPhrase = null) {
    // Create parameter string
    $pfOutput = '';
    foreach( $data as $key => $val ) {
        if($val !== '') {
            $pfOutput .= $key .'='. urlencode( trim( $val ) ) .'&';
        }
    }
    // Remove last ampersand
    $getString = substr( $pfOutput, 0, -1 );
    if( $passPhrase !== null ) {
        $getString .= '&passphrase='. urlencode( trim( $passPhrase ) );
    }
    return md5( $getString );
}?>
                                   <!--<input type="hidden" name="signature" value="<?php 
                                     //$data=array('name_first'=>$get_user['full_name'],'email_address'=>$get_user['email']);
                                     //$passPhrase="23gHjksRBWatg3";
                                  // echo generateSignature($data,$passPhrase);?>">-->
                                    <input type="submit" value="Pay Now" class="btn btn-info" style="width: 100%; margin-top: 5px;">
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->  
    
<!--redirect your own url when clicking browser back button -->
<?php
$logged_user=$_SESSION['index_number'];
?>
<script>
function showModal1(Updateform){

	
	var Id = $(Updateform).data("id"); 
	var path = "../"; 
	
	var xhttp = new XMLHttpRequest();//MSK-00116-Ajax Start
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				var myArray1 = eval( xhttp.responseText );
			 //educator reviews
      /* var roundback1=0;
       var imagePath3 = path.concat(myArray1[19]);
      var stars1=myArray1[12];
      var reviews1=myArray1[13];
      var rating1=stars1/reviews1;
      var roundback1=Math.floor(rating1);
   
      document.getElementById("rate1").innerText=roundback1;
      //console.log(myArray1);
      if(roundback1==1){
        star11=document.getElementById("star11");
        star11.classList.add("checked");

      }
      if(roundback1==2){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
      }
      if(roundback1==3){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
      }
      if(roundback1==4){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
        star14=document.getElementById("star14");
        star14.classList.add("checked");
      }
      if(roundback1==5){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star2.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
        star14=document.getElementById("star14");
        star14.classList.add("checked");
        star15=document.getElementById("star15");
        star15.classList.add("checked");
      }


*/

  //    document.getElementById("photo").src=imagePath3;
    //  document.getElementById('educationDescription1').innerText=myArray1[15];
      
      //end educator review
			
				//MSK-00118
                document.getElementById("type").value =myArray1[1];
                document.getElementById("name1").innerText =myArray1[1];
				document.getElementById("type_id").value =myArray1[2];
			//	document.getElementById("total_amount").value =myArray1[5];
				//document.getElementById("index_number").value =myArray1[5];
				document.getElementById("id1").value =myArray1[0];
				//document.getElementById("currency").value ='USD';
				document.getElementById("total_amount1").value =myArray1[5];
				document.getElementById("output111").src ='../'+myArray1[10];
				document.getElementById("output1").src ='../'+myArray1[11];
				document.getElementById("output2").src ='../'+myArray1[12];
                document.getElementById("description1").innerText =myArray1[2];
                // Clear previous facilities
// Clear previous facilities
var facilitiesDiv = document.getElementById("facilities_container");
facilitiesDiv.innerHTML = "";

// Render facilities dynamically
var facilities = myArray1[15]; // last element
if (facilities && facilities.length > 0) {
    facilities.forEach(function(fac){
        // Create icon + label container
        var facDiv = document.createElement("div");
        facDiv.style.display = "flex";
        facDiv.style.flexDirection = "column";
        facDiv.style.alignItems = "center";
        facDiv.style.width = "70px";
        facDiv.style.fontSize = "14px";

        // Create icon element
        var icon = document.createElement("i");
        icon.className = fac.icon_class; 
        //console.log(fac.icon);// Use exactly what's in DB
        icon.style.fontSize = "24px";
        icon.style.color = "#1c4463";
        facDiv.appendChild(icon);

        // Create text label
        var label = document.createElement("span");
        label.innerText = fac.facility_name;
        label.style.textAlign = "center";
        label.style.marginTop = "4px";
        facDiv.appendChild(label);

        facilitiesDiv.appendChild(facDiv);
    });
} else {
    facilitiesDiv.innerText = "No facilities available.";
}

      //Get the current Location
      fetch("https://ipapi.co/json/")
  .then(response => response.json())
  .then(data => {
    var country=data.country_name;
    var region=data.region;
    var city=data.city;

   sendDataToServer(country,region,city);
    //console.log("Country:", data.country_name); // United States
    //console.log("State:", data.region); // e.g., California, Texas
    //console.log("City:", data.city); // e.g., Los Angeles, Houston
  })
  .catch(error => {
  showErrorAndReload();
  console.error("Error fetching IP data:", error)
      });
//End of get current location
function sendDataToServer(country,region,city){
      var xhttp222 = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp222.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
     // console.log(xhttp222.responseText);
      var myArray222 = eval( xhttp222.responseText );
      var vat=0;//myArray222[0];
      var exemption_status="no";
      var currency=myArray1[7];
      var amountwithoutvat= myArray1[5];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  exchange_rate=myArray222[2];
      var  original_rate=myArray1[13];
      var exchange_currency=myArray222[3];
      var currency=myArray222[3];
      var amountwithVat = (amountwithVat*(exchange_rate/original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithVat;
       var vat_statement="VAT Applied";
      }else{
        var currency=myArray222[3];
        var  exchange_rate=myArray222[2];
        var  original_rate=myArray1[13];
      var amountwithVat = (amountwithoutvat*(exchange_rate/original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithoutvat;
        var vat_statement="";
       // console.log(exchange_rate,original_rate,amountwithVat)
      }
     // document.getElementById("total_amount").value = amountwithVat;
      //document.getElementById("total_amount1").innerText =displayAmountWithVat;
      document.getElementById("vat_statement").innerText=vat_statement;
      document.getElementById("currency").value =currency;
      }
    };
    xhttp222.open("GET", "../model/get_vat.php?country=" + country+ "&region=" + region + "&city="+city , true);//MSK-00116-Ajax End											
    xhttp222.send();
    }
      // Function to alert user and reload the page on error
function showErrorAndReload() {
  alert("An error occurred while fetching your location. Please try again later.");
  location.reload();
}
       
      //  document.getElementById("payment_for").value ='course_payment';
        document.getElementById("index_number").value =<?php echo $logged_user?>;
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/get_venue.php?id=" + Id , true);//MSK-00116-Ajax End											
  		xhttp.send();
	 
};

function showModal2(Updateform2){

	
var Id = $(Updateform2).data("id"); 
//console.log(Id);
var path = "../"; 

var xhttp = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
      
      var myArray2 = eval( xhttp.responseText );
      //educator reviews
    /*  var roundback=0;
      var imagePath2 = path.concat(myArray2[19]);
      var stars=myArray2[12];
      var reviews=myArray2[13];
      var rating=stars/reviews;
      var roundback=Math.floor(rating);
      if(roundback==NaN){
       var roundback=0;
      }
      document.getElementById("rate").innerText=roundback;
      if(roundback==1){
        star1=document.getElementById("star1");
        star1.classList.add("checked");

      }
      if(roundback==2){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
      }
      if(roundback==3){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
      }
      if(roundback==4){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
        star4=document.getElementById("star4");
        star4.classList.add("checked");
      }
      if(roundback==5){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
        star4=document.getElementById("star4");
        star4.classList.add("checked");
        star5=document.getElementById("star5");
        star5.classList.add("checked");
      }




      document.getElementById("photo2").src=imagePath2;
      document.getElementById('educationDescription').innerText=myArray2[15];
      */
      //end educator review
      //MSK-00118
      //document.getElementById("id1").value =myArray1[0];
      document.getElementById("item_name").value =myArray2[1];
      document.getElementById("description2").innerText =myArray2[2];
      document.getElementById("item_description").value =myArray2[9];
     // document.getElementById("amount22").value =myArray2[5];
      //document.getElementById("total_amount22").innerText =myArray2[8];
      document.getElementById("output11").src ='../'+myArray2[10];
	  document.getElementById("output12").src ='../'+myArray2[11];
	  document.getElementById("output13").src ='../'+myArray2[12];

// Clear previous facilities
var facilitiesDiv = document.getElementById("facilities_container1");
facilitiesDiv.innerHTML = "";

// Render facilities dynamically
var facilities = myArray2[15]; // last element
if (facilities && facilities.length > 0) {
    facilities.forEach(function(fac){
        // Create icon + label container
        var facDiv = document.createElement("div");
        facDiv.style.display = "flex";
        facDiv.style.flexDirection = "column";
        facDiv.style.alignItems = "center";
        facDiv.style.width = "70px";
        facDiv.style.fontSize = "14px";

        // Create icon element
        var icon = document.createElement("i");
        icon.className = fac.icon; // Use exactly what's in DB
        icon.style.fontSize = "24px";
        icon.style.color = "#1c4463";
        facDiv.appendChild(icon);

        // Create text label
        var label = document.createElement("span");
        label.innerText = fac.facility_name;
        label.style.textAlign = "center";
        label.style.marginTop = "4px";
        facDiv.appendChild(label);

        facilitiesDiv.appendChild(facDiv);
    });
} else {
    facilitiesDiv.innerText = "No facilities available.";
}

      //Get the current Location
  fetch("https://ipapi.co/json/")
  .then(response => response.json())
  .then(data => {
    var country=data.country_name;
    var region=data.region;
    var city=data.city;

   sendDataToServer(country,region,city);
    //console.log("Country:", data.country_name); // United States
    //console.log("State:", data.region); // e.g., California, Texas
    //console.log("City:", data.city); // e.g., Los Angeles, Houston
  })
  .catch(error => {
  showErrorAndReload();
  console.error("Error fetching IP data:", error)
      });
//End of get current location
function sendDataToServer(country,region,city){
      var xhttp222 = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp222.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
     // console.log(xhttp222.responseText);
      var myArray222 = eval( xhttp222.responseText );
      var vat=myArray222[0];
      var exemption_status=myArray222[1];
      var currency=myArray2[7];
      var amountwithoutvat= myArray2[5];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  $exchange_rate=myArray222[2];
      var  $original_rate=myArray2[13];
      var $exchange_currency=myArray222[3];
      var currency=myArray222[3];
     // var amountwithVat = (amountwithVat*($exchange_rate/original_rate)).toFixed(2);
     //   var  displayAmountWithVat= ""+currency+" "+amountwithVat;
      }else{
        var currency=myArray222[3];
        var  $exchange_rate=myArray222[2];
        var  $original_rate=myArray2[13];
       // var amountwithVat = (amountwithoutvat*($exchange_rate/original_rate)).toFixed(2);
        //var  displayAmountWithVat= ""+currency+" "+amountwithoutvat;
        vat_statement="";
      }
   //   document.getElementById("amount").value = amountwithVat;
    //  document.getElementById("total_amount2").innerText =displayAmountWithVat;
     // document.getElementById("vat_statement2").innerText=vat_statement;    
      }
    };
    xhttp222.open("GET", "../model/get_vat.php?country=" + country+ "&region=" + region + "&city="+city , true);//MSK-00116-Ajax End											
    xhttp222.send();
    }
      // Function to alert user and reload the page on error
function showErrorAndReload() {
  alert("An error occurred while fetching your location. Please try again later.");
  location.reload();
}
     // document.getElementById("ratings").className="checked";
      }
    
    };	
  
    xhttp.open("GET", "../model/get_venue.php?id=" + Id , true);//MSK-00116-Ajax End											
    xhttp.send();
 
};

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
    var do1="get_filtered_venue";
  var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
			xhttp.onreadystatechange = function() {
				
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
       //   console.log(sub_category_name);
					//var myArray2 = eval(xhttp.responseText);
				}
					
			};
			xhttp.open("GET", "../model/get_venue.php?id=" + sub_category_name + "&do="+do1, true);												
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



$(document).ready(function () {
    // Fetch exchange rates and currency flags in parallel
    Promise.all([
        fetch("exchangerates.php").then(response => response.json()),
        fetch("currencyFlags.php").then(response => response.json())
    ])
    .then(([exchangeRates, currencyFlags]) => {
        let storedCurrency = localStorage.getItem("selectedCurrency") || "USD";

        // Initialize select and currency flag
        $("#currencySelect").val(storedCurrency);
        $("#currencyFlag").attr("src", currencyFlags[storedCurrency]);
        updatePrices(storedCurrency);

        // Event listener for currency change
        $("#currencySelect").on("change", function () {
            let selectedCurrency = $(this).val();
            localStorage.setItem("selectedCurrency", selectedCurrency);

            // Update currency cookie via AJAX
            $.post("update_currency.php", { currency: selectedCurrency, set_cookie: true });

            // Update UI
            $("#currencyFlag").attr("src", currencyFlags[selectedCurrency]);
            updatePrices(selectedCurrency);
            setTimeout(function() {
    window.location.reload();
}, 2000);
        });

        // Update prices based on selected currency
        function updatePrices(newCurrency) {
            $(".tab").each(function () {
                let originalPrice = parseFloat($(this).attr("data-original"));
                let originalCurrency = $(this).attr("data-original-currency");

                if (exchangeRates[originalCurrency] && exchangeRates[originalCurrency][newCurrency]) {
                    let convertedPrice = (originalPrice * exchangeRates[originalCurrency][newCurrency]).toFixed(2);
                    $(this).find(".price").text(`${convertedPrice} ${newCurrency}`);
                }
            });
        }

        // Handle enroll button click (open correct modal with price)
        $(".enroll-btn").on("click", function (event) {
            event.preventDefault();
            let selectedCurrency = localStorage.getItem("selectedCurrency") || "USD"; // Ensure we get the latest currency
            let course = $(this).closest(".tab");
            let originalPrice = parseFloat(course.attr("data-original")); 
            let originalCurrency = course.attr("data-original-currency");
            
            let convertedPrice = originalPrice;
            
            // Perform conversion if needed
            if (exchangeRates[originalCurrency] && exchangeRates[originalCurrency][selectedCurrency]) {
                convertedPrice = (originalPrice * exchangeRates[originalCurrency][selectedCurrency]).toFixed(2);
            }

            let priceText = `${convertedPrice} ${selectedCurrency}`;

            if (selectedCurrency === "ZAR") {
                $("#total_amount2").text(priceText);
                $("#amount").val(convertedPrice); // Hidden input for payment
                $("#general_figure").val(convertedPrice); // Hidden input for payment
                openModal("#modalUpdateform2");
            } else {
                $("#total_amount1").text(priceText);
                $("#total_amount").val(convertedPrice); // Hidden input for PayPal
                openModal("#modalUpdateform");
            }
        });

        // Modal functions
        function openModal(modalId) {
            $(".modal").removeClass("active");
            $(".modal-overlay").addClass("active");
            $(modalId).addClass("active");
        }

        function closeModal() {
            $(".modal").removeClass("active");
            $(".modal-overlay").removeClass("active");
        }
    })
    .catch(error => console.error("Error fetching data:", error));
});

function updateCurrency(selectedCurrency) {
    document.cookie = "selected_currency=" + selectedCurrency + "; path=/"; // Update cookie
    updateEnrollButtons(selectedCurrency); // Update buttons dynamically
}

function updateEnrollButtons(selectedCurrency) {
    const enrollButtons = document.querySelectorAll(".enroll-btn");
    enrollButtons.forEach((button) => {
        const parentAnchor = button.closest("a");
        if (selectedCurrency === "ZAR") {
            parentAnchor.href = "#modalUpdateform2";
            parentAnchor.setAttribute("onClick", "showModal2(this)");
        } else {
            parentAnchor.href = "#modalUpdateform";
            parentAnchor.setAttribute("onClick", "showModal1(this)");
        }
    });
}

function calculateTotal() {
            var amount = parseFloat(document.getElementById("general_figure").value) || 0;
            var months = parseInt(document.getElementById("months").value) || 1;
            var total = amount * months;
            document.getElementById("amount").value = total.toFixed(2);
        }
</script>
  	 	
</div><!-- /.content-wrapper -->  
<?php include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>
