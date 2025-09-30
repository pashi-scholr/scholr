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
  $std_id=0;
  $type=$get_user['type'];
$org=$_GET['ppb_id'];
  /*
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php');
 $owner=0; 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	//include_once('sidebar2.php');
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
  $get_student=selectOne('student',['index_number'=>$_SESSION['index_number']]);
  $std_id=$get_student['id'];
	include_once('header_student.php'); 
	//include_once('sidebar1.php'); 
}elseif($get_user['type']=="Parents"){
  $user_type="Parents";
	include_once('header_parents.php'); 
	include_once('sidebar3.php'); 
}elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	//include_once('sidebar5.php'); 
	$get_institution=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_institution['institution'];
}*/
//dd($pref);
include_once('header_profile.php');
include_once('sidebar6.php');  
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



   .category-component-item{
      position: relative;
      margin: 10px 0px 0px 10px;
      padding: 10px;
      color: #fff;
      border-bottom:2px solid #1c4463;
     /* background-color: #1c4463;
      border: 1px solid #ddd;
      border-radius: 5px;*/
      text-align: center;
      flex: 0 0 auto;
      min-width: 100px;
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
    .fa {
  padding-right:10px;
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header" style="margin-top:50px;">
    	<h1>
        	Profile Page <!--<span><i class="fa fa-arrow-down arrow" ></i></span>-->
          <div class="row seachAndFilter">
          <div class="form-group col-md-10" id="step-search">
          <input type="text" class="form-control rounded-input" name="inputdata" id="inputdata" onkeyup="filter()" value="" placeholder="Search By... Course Name, Groups, Price,Venue Name...">
          </div>
          <form action="../index.php" id="formfilter" method="post">
          <div class="SearchFilter" id="SearchFilter">
          </form>
        </div>
          <div class="row">
          <div class="col-md-2 col-sm-12" id="step-currency-selector">
            <div class="form-group">
            <div class="currency-wrapper">
        <label><b>Prices:</b></label>
        <img id="currencyFlag" src="https://flagcdn.com/w40/us.png" alt="Currency Flag">
        <select id="currencySelect" class="form-control rounded-input">
            <option value="USD">USD - US Dollar</option>
            <option value="EUR">EUR - Euro</option>
            <option value="ZAR">ZAR - South African Rand</option>
        </select>
    </div>
            </div>
          </div>
          </div>


        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Profile</a></li>
        </ol>
        
	</section>
<!-- Explorer Tour Modal -->
<div class="modal fade" id="explorerTourModal" tabindex="-1" role="dialog" aria-labelledby="explorerTourLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="explorerTourLabel">🧭 Explorer Tour</h4>
      </div>
      <div class="modal-body">
        Would you like a quick tour of the course explorer page?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startExplorerTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>

<section class="container" style="width:100%;">
  <div class="category-container" id="step-tabs">
    <div class="category-list">
      <button class="scroll-btn scroll-left">&lt;</button>

      <!-- Rating static tab -->
<div class="sub-category-template" id="ratings" style="display: none;">
   <a href="all_subject1.php?category_filter=title">
    <div class="sub-category-item">A to Z</div>
  </a>
   <a href="all_subject1.php?category_filter=order">
    <div class="sub-category-item">Newest to Oldest</div>
  </a>
     <a href="all_subject1.php?category_filter=price">
    <div class="sub-category-item">Low Price to High Price</div>
  </a>
  <a href="all_subject1.php?category_filter=ratings">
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

  <section class="content" style="padding-left: 0 !important;">
        <div class="row">
          <div class="col-md-10">

        <div class="tabs col-md-12">
           <div class="panel panel-default">
  <div class="panel-heading">
    <strong>Content</strong>
  </div>
  <div class="panel-body">
        <?php
if(isset($_GET['category_filter'])){
  $filter=$_GET['category_filter'];
  if($filter=='ratings'){
    $get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE  status='1' and index_number= '$org' ORDER BY ratings DESC,promotion_type DESC");
  }elseif(isset($_GET['educator_filter'])){
    $educator_indexxx=$_GET['educator_filter'];
    if($filter=='educator'){
     $get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE index_number='$educator_indexxx'  and status='1' and index_number= '$org' ORDER BY ratings DESC, promotion_type DESC");
  }else{
    $get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE index_number='$educator_indexxx' and subject_sub_category IN ($filter) and status='1' and index_number= '$org' ORDER BY promotion_type DESC , ratings DESC");
  }
  }
  elseif($filter=='order'){
    $get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE subject_sub_category IN ($filter)  and status='1' and index_number= '$org' ORDER BY promotion_type DESC, created_at DESC");
  }
else{
    $get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE subject_sub_category IN ($filter)  and status='1' and index_number= '$org' ORDER BY promotion_type DESC");
  }
}else{
 // $get_All_Courses=selectAllDesc('subject',['status'=>1]);
 if(isset($_GET['ssb_id'])){
  $id=$_GET['ssb_id'];
$get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE status='1' AND id='$id'");
 }else{
$get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE status='1' and index_number= '$org' ORDER BY promotion_type DESC");
 }
}
        while($row=mysqli_fetch_array($get_query)){
//dd($row);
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

          if($row['course_type']=="Instant"){
            $check_if_course_timetable_is_set=selectOne('timetable',['subject_id'=>$row['id']]);
            if(!empty($check_if_course_timetable_is_set)){?>
				     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%; height:100%; object-fit:cover; border-radius:25px 25px 0 0;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                      <video  width="326" height="125" controls> <source src="<?php echo $row['video']?>"></video>
                          </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
                <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']?></h6>
                                 <p style="margin: 0px 7px;">
                <?php   
                  
       $stars1=$row['ratings'];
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
      }
       ?></p>
       <?php if($row['promotion_type']!=0){?><span class="sponsored-badge"><i class="fa fa-bullhorn"></i>&nbsp;&nbsp;Sponsored<?php } ?></span>
                <h4 style="margin: 10px 10px;"><small><?php $get_tutor=selectOne('teacher',['index_number'=>$row['index_number']]);echo $get_tutor['full_name'];?></small></h4>
                </div>
                <?php if($row['course_type']=="Instant"):?>
                <p class="cut-off-1line" style="margin: 10px 5px;"> <small>Scheduled Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php else:?>
                  <p class="cut-off-1line" style="margin: 10px 5px;"><small>Self-Paced Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php endif;?>
              
								<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
            <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="course_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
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
                <?php $check_enrollment=selectOne('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>2]);
                 $check_enrollment1=selectOne('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>1]);
                $check_enrollment2=selectOneCourseLogDesc('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>0]);
                $selected_currency = isset($_COOKIE['selected_currency']) ? $_COOKIE['selected_currency'] : 'USD';
                
                $course_size=$row['class_size'];
                if($course_size==1){
                       //counting if the instant course if not fully boooked
                        $subject_id=$row['id'];
                        $query1 = mysqli_query($conn, "
    SELECT COUNT(t.id) AS total
    FROM timetable t
    LEFT JOIN course_logs c 
        ON c.course_id = t.subject_id 
        AND c.index_number = t.booked
    WHERE t.subject_id = '$subject_id'
      AND (
          t.booked = '' OR 
          t.booked = '0' OR 
          t.booked IS NULL OR 
          c.id IS NULL
      )
");
                        $query_result = mysqli_fetch_assoc($query1);
                      $slots_available = $query_result['total'];
                         $slots_created=$row['course_slots'];
                        // dd($slots_available);
                         if($slots_available>=1){
                          if(!empty($check_enrollment) && empty($check_enrollment2)){
                            if($_COOKIE['selected_currency']=="ZAR"){
                          ?>
                        <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                      <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                          <?php }else{ ?>
                            <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                          <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                            <?php }?>
                        
                        <?php }elseif(!empty($check_enrollment1)){?>
                          <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                          <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Completed</button></a>                       
                         <?php }
                         elseif(!empty($check_enrollment2)){?>
                         <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                         <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Enrolled</button></a>  
                         <?php }else{        
                          if($_COOKIE['selected_currency']=="ZAR"){
                          ?>
                                          <?php if($row['class_size']!=3){?>
                <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                          <?php }else{ ?>
                                               <?php if($row['class_size']!=3){ ?>
                <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                            <?php }?>
                          <?php }
                         }else{?>
                          <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Fully Booked</button></a>         
                       <?php  }
                }else{
                  if(!empty($check_enrollment) && empty($check_enrollment2)){
                    if($_COOKIE['selected_currency']=="ZAR"){
                  ?>
                  <?php if($row['class_size']!=3){?>
                <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                  <?php }else{ ?>
                    <?php if($row['class_size']!=3){ ?>
                <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                    
                    <?php }?>
                
                <?php }elseif(!empty($check_enrollment1)){?>
                  <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                  <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Completed</button></a>                       
                 <?php }
                 elseif(!empty($check_enrollment2)){?>
                 <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                 <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Enrolled</button></a>  
                 <?php }else{        
                  if($_COOKIE['selected_currency']=="ZAR"){
                  ?>
                  <?php if($row['class_size']!=3){?>
                <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                  <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block; background-color: #1c4463 !important;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                  <?php }else{ ?>
                    <?php if($row['class_size']!=3){?>
                  <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
   <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                    <?php }?>
                  <?php }
                  }?>
              

              </div>
						</div>
					</div>        <?php   }

          }else{
        ?>
								     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%; height:100%; object-fit:cover; border-radius:25px 25px 0 0;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                      <video  width="326" height="125" controls> <source src="<?php echo $row['video']?>"></video>
                          </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
                <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']?></h6>
                                 <p style="margin: 0px 7px;">
                <?php   
                  
       $stars1=$row['ratings'];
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
      }
       ?></p><?php if($row['promotion_type']!=0){?><span class="sponsored-badge"><i class="fa fa-bullhorn"></i>&nbsp;&nbsp;Sponsored<?php } ?></span>
                <h4 style="margin: 10px 10px;"><small><?php $get_tutor=selectOne('teacher',['index_number'=>$row['index_number']]);echo $get_tutor['full_name'];?></small></h4>
                </div>
                <?php if($row['course_type']=="Instant"):?>
                <p class="cut-off-1line" style="margin: 10px 5px;"> <small>Scheduled Course<?php 				                            $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo $class_size_name['class_name'];
										   }else{
											echo " N/A ";
										   }?></small></p>
                <?php else:?>
                  <p class="cut-off-1line" style="margin: 10px 5px;"><small>Self-Paced Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php endif;?>
               
								<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
               <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="course_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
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
                <?php $check_enrollment=selectOne('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>2]);
                 $check_enrollment1=selectOne('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>1]);
                $check_enrollment2=selectOneCourseLogDesc('course_logs',['course_id'=>$row['id'],'index_number'=>$_SESSION['index_number'],'progress_status'=>0]);
                
                if(!empty($check_enrollment) && empty($check_enrollment2)){
                  if($_COOKIE['selected_currency']=="ZAR"){
                ?>
              <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                <?php }else{ ?>
                  <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <?php }?>
                                 <?php if($row['class_size']!=3){ ?>
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
              <?php }elseif(!empty($check_enrollment1)){?>
                <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
                <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Completed</button></a>                       
               <?php }
               elseif(!empty($check_enrollment2)){
               // dd($check_enrollment2);?>
               <a href="#" onClick="" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="">
               <button type="button" style="border-radius: 50px;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-warning btn-lg ">Enrolled</button></a>  
               <?php }else{       
                 if($_COOKIE['selected_currency']=="ZAR"){
                ?>
                                  <?php if($row['class_size']!=3){ ?>
                <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                <?php }else{ ?>
                          <?php if($row['class_size']!=3){ ?>
                <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Enroll</button></a>
                <?php }else{?>
                 <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>" data-toggle="modal">
                  <button type="button" style="border-radius: 50px; background-color: #1c4463 !important; color:white !important;margin: 0 auto 10px auto; 
              padding: 10px 40px;
              display: inline-block;" class="btn btn-lg  enroll-btn">Book</button></a>
                  <?php }
                  ?>
                  <?php }?>
                <?php } ?>
              </div>
						</div>
					</div>
   
					
    <?php }}?>
                </div></div>
		</div>
       <div class="tabs col-md-12">
              <div class="panel panel-default">
  <div class="panel-heading">
    <strong><i class="fa fa-university"></i>Venues</strong>
  </div>
  <div class="panel-body">
        <?php

 $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE institution='$org'AND approved_status='1'");
 
 // $get_All_Courses=selectAllDesc('venue',['approved_status'=>1]);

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
				<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
                 <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="venue_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
        <i class="fa fa-share-alt"></i> Share
      </a>
    ';
  ?>
</div>
                <div class="text-center">

              </div>
						</div>
					</div>        
    <?php }?>
		</div>
       </div></div>
    <!-- Left Column: Posts -->
    <div class="tabs col-md-12">
      <div class="panel panel-default">
  <div class="panel-heading">
    <strong><i class="fa fa-users"></i>Groups</strong>
  </div>
<div class="panel-body" style="overflow-x: auto; white-space: nowrap; padding: 10px;">
  <?php 
  // The profile being viewed
  $get_user = selectOne('user', ['index_number' => $org]);
  $profile_user_id = $get_user['id'];

  // The logged-in viewer
  $get_viewer = selectOne('user', ['index_number' => $_SESSION['index_number']]);
  $viewer_id = $get_viewer['id'];

  // Fetch groups of the profile owner
  $your_groups = runQuery("
    SELECT g.*
    FROM community_group g
    JOIN group_members gm ON g.id = gm.group_id
    WHERE gm.user_id = $profile_user_id
  ");

  foreach ($your_groups as $g): 
    // Check if viewer is also a member of this group
    $viewer_membership = selectOne('group_members', ['group_id' => $g['id'], 'user_id' => $viewer_id]);
  ?>
    <div class="group-tile" style="display: inline-block; width: 200px; margin-right: 10px; vertical-align: top;">
      <div class="panel panel-info" style="margin-bottom: 0;">
        <div class="panel-body" style="padding: 10px;">
          <img src="../<?= $g['image']; ?>" class="img-responsive" style="height:100px; width:100%; object-fit:cover;">
          
          <h5 style="margin-top:10px; font-size: 14px;">
            <?= (strlen($g['name']) > 26) ? substr($g['name'], 0, 26) . '...' : $g['name']; ?>
          </h5>

          <p style="font-size:12px; height: 36px; overflow: hidden;">
            <?= (strlen($g['description']) > 33) ? substr($g['description'], 0, 33) . '...' : $g['description']; ?>
          </p>

          <?php if ($viewer_membership): ?>
  <!-- Already a member -->
  <button 
    class="btn btn-primary btn-xs group-action-btn" 
    data-group-id="<?= $g['id']; ?>" 
    data-action="view">
    View Group
  </button>

<?php else: ?>
  <?php if ($g['access'] === 'Private'): ?>
    <button 
      class="btn btn-warning btn-xs group-action-btn" 
      data-group-id="<?= $g['id']; ?>" 
      data-action="private">
      Private 🔒
    </button>
  <?php elseif ($g['access'] === 'Staff'): ?>
    <button 
      class="btn btn-danger btn-xs group-action-btn" 
      data-group-id="<?= $g['id']; ?>" 
      data-action="staff">
      Staff Only
    </button>
  <?php else: ?>
    <button 
      class="btn btn-success btn-xs group-action-btn" 
      data-group-id="<?= $g['id']; ?>" 
      data-action="join">
      Join Group
    </button>
  <?php endif; ?>
<?php endif; ?>

        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
            </div>

    </div>
    </div>
     <div class="adverts col-lg-2 col-md-2 col-sm-12 col-xs-12" style="boarder: 1px solid black; padding:0px 0px 0px 0px;">
            <!-- Banners -->
      <div class="panel panel-default">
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
       <hr>
       <?php endforeach;?>
        </div>
      </div>
     </div>
     </div>
    </section>

 <?php include('course_bookings.php');?> 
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
                            <div class="image1">
                              <?php ?>
                              <video id="photo" width="600" height="200" class="img-box img-responsive" controls><source id="photo" type="video/mp4"></video>
                            </div>
                            <div class="education1">
                              <h5 id="educationDescription1"></h5>
                              <p><i class="fa fa-calendar"></i> Starting Date: <span id="course_start_date"></span></p>
                              <p><i class="fa fa-clock-o"></i> Duration (Mo): <span id="course_duration"></span></p>
                              <p><i class="fa fa-list-ol"></i> Total Lessons: <span id="course_lessons"></span></p>
                              <p><i class="fa fa-repeat"></i> Course Frequency: <span id="course_frequency"></span></p>
                            </div>
                            <div class="rating1">
                              <p>Rating:<span id="rate1" ></span>
                              <span class="fa fa-star" id="star11" ></span>
                              <span class="fa fa-star" id="star12"></span>
                              <span class="fa fa-star" id="star13"></span>
                               <span class="fa fa-star" id="star14"></span>
                                <span class="fa fa-star" id="star15"></span>
                              </p>
                            </div>
                          </div>
                        <div id="divSubject">
                      			<h3 id="name1"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<p  id="description1" ></p>
                    		</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount1" ></h2>&nbsp; <small><strong id="vat_statement"></strong></small>
                           
                    		</div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="total_amount"  name="total_amount" value="" />
                                    <input type="hidden" id="id1"  name="id" value="" />
                                      <?php  if($_SESSION['type'] == "Student"){?><div id="book-slots-button-container" class="mt-3"></div><div id="paypal-button-container"></div>
                                    <?php }else{?>
                                        <h3><p class="text-danger"><strong>NB:Create a Student Profile to Purchase this Course!</strong></p></h3>
                                        <div id="paypal-button-container"></div>
                                      <?php }?>
                                     <input type="hidden" name="payment_for" id="payment_for" value="course_payment">
                                    <input type="hidden" id="coupon_discount"  name="coupon_discount" value="" />
                                    <input type="hidden" name="index_number" id="index_number" value="">
                                    <input type="hidden" name="currency" id="currency" value="">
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
                            <div class="image">
                              <?php ?>
                              <video id="photo2" width="600" height="200" class="img-box img-responsive" controls><source  type="video/mp4"></video>
                            </div>
                            <div class="education">
                              <h5 id="educationDescription"></h5>
                              <p><i class="fa fa-calendar"></i> Starting Date: <span id="course_start_date1"></span></p>
                              <p><i class="fa fa-clock-o"></i> Duration (Mo): <span id="course_duration1"></span></p>
                              <p><i class="fa fa-list-ol"></i> Total Lessons: <span id="course_lessons1"></span></p>
                              <p><i class="fa fa-repeat"></i> Course Frequency: <span id="course_frequency1"></span></p>
                            </div>
                            <div class="rating">
                              <p>Rating:-  <span id="rate" ></span>
                              <span class="fa fa-star" id="star1" ></span>
                             <span class="fa fa-star" id="star2"></span>
                              <span class="fa fa-star" id="star3"></span>
                               <span class="fa fa-star" id="star4"></span>
                                <span class="fa fa-star" id="star5"></span>
                              </p>
                            </div>
                          </div>
                        <div id="divSubject">
                      			<h3 id="name2"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<p  id="description2" ></p>
                    		</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount2" ></h2> &nbsp; <small><strong id="vat_statement2"></strong></small>
                            
                    		</div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_processor.php/notify">

                                    <input type="hidden" name="amount" id="amount">
                                    <input type="hidden" name="item_name" id="item_name">
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
                                    <input type="hidden" name="custom_int2" value="001">
                                    <input type="hidden" name="custom_str1" id="coupon_discount2">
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
                                    <?php if($_SESSION['type'] == "Student"):?> <div id="book-slots-button-container1" class="mt-3"></div>
                                    <input type="submit" value="Pay Now" class="btn btn-info" style="width: 100%; margin-top: 5px;">
                                    <?php else:?>
                                      <p><strong>NB:</strong>Create a Student Profile to Purchase this Course!</p>
                                    <?php endif;?>
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->  
    




  <div class="modal msk-fade" id="modalReviewform" tabindex="-1" role="dialog" aria-labelledby="modalReviewform" aria-hidden="true">  
    <div class="modal-dialog">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="panel">
                        <div class="panel-heading bg-orange">               
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                                <span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
                            </button>
                            <h4 class="modal-title custom_align" id="Heading">Reviews</h4>
                        </div>
                        <form action="../index.php" method="post" enctype="multipart/form-data" id="form23">
                            <div class="panel-body"><!-- Start of the modal body--> 
                                <!-- Reviews Chat Feed -->
                                <div class="reviews-chat" style="max-height: 300px; overflow-y: auto; padding: 10px; background: #f9f9f9; border-radius: 5px; margin-top: 20px;">
                                    <?php
                                    // Fetch reviews for this course
                                    $reviews = runQuery("
                                        SELECT 
    uf.*, 
    s.full_name, 
    s.image_name,
    u.id AS user_id_check,
    s.index_number AS student_index_check,
    su.id AS subject_id_check,
    t.index_number AS teacher_index_check
FROM `user_feedback` uf
LEFT JOIN `user` u 
       ON u.id = uf.user_id
LEFT JOIN `student` s 
       ON s.index_number = u.index_number
LEFT JOIN `subject` su 
       ON su.id = uf.course_id
LEFT JOIN `teacher` t 
       ON t.index_number = su.index_number
WHERE t.index_number = '$org'
ORDER BY uf.created_at ASC;
                                    ");
                                   // dd($reviews);
                                    if(!empty($reviews)){
                                    foreach ($reviews as $rev):
                                        $icon = $rev['type'] === 'feedback' 
                                                ? '<span style="color: rgba(0,128,0,0.4);" class="fa fa-check"></span>'
                                                : '<span style="color: rgba(255,0,0,0.4);" class="fa fa-times"></span>';
                                    ?>
                                    <div class="review-item" style="display: flex; margin-bottom: 15px;">
                                        <!-- Reviewer image -->
                                        <div style="flex-shrink: 0; margin-right: 10px;">
                                            <img src="../uploads/<?= $rev['image_name'] ?>" alt="<?= htmlspecialchars($rev['full_name']) ?>" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
                                        </div>
                                        <!-- Review content -->
                                        <div style="background:#fff; padding:10px; border-radius:8px; flex-grow:1; position:relative;">
                                            <strong><?= htmlspecialchars($rev['full_name']) ?></strong>
                                            <p style="margin:5px 0 5px 0;"><?= htmlspecialchars($rev['feedback'] ?? $rev['report']) ?> <?= $icon ?></p>
                                            <small class="review-time" data-time="<?= $rev['created_at'] ?>"></small>
                                        </div>
                                    </div>
                                    <?php endforeach; 
                                    }else{
                                      echo "No Reviews as yet";
                                    }?>
                                </div>

                            </div><!--/.modal body-->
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
       var roundback1=0;
       var imagePath3 = myArray1[19];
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




      document.getElementById("photo").src=imagePath3;
      document.getElementById('educationDescription1').innerText=myArray1[15];
      
      //end educator review
		//	console.log(myArray1);
				//MSK-00118
				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name1").innerText =myArray1[1];
				document.getElementById("description1").innerHTML =myArray1[2];

        document.getElementById("course_duration").innerText =myArray1[24];
				document.getElementById("course_lessons").innerText =myArray1[25];
				document.getElementById("course_frequency").innerText =myArray1[27];
        document.getElementById("course_start_date").innerText =myArray1[22];

                // Render Book Slots button if class_size == 1
  const classSize = myArray1[16];//parseInt(myArray1[26]); // Assuming class size is index 26
  const std_id = <?php echo $std_id; ?>; // you can pass these in your PHP/JS integration
  const subject_id = myArray1[0];

  const buttonContainer = document.getElementById("book-slots-button-container");
  buttonContainer.innerHTML = ""; // clear previous

  if (classSize == 'Consultation' || classSize == 'One on One') {
    const button = document.createElement("a");
    button.className = "btn btn-primary btn-lg  mt-2";
    button.href = "javascript:void(0);";
    button.setAttribute("onClick", "openBookSlotModal(this)");
    button.setAttribute("data-id", `${std_id},${subject_id}`);
    button.innerText = "View and Book Slots";
    buttonContainer.appendChild(button);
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
      var currency=myArray1[9];
      var amountwithoutvat= myArray1[6];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  exchange_rate=myArray222[2];
      var  original_rate=myArray1[20];
      var exchange_currency=myArray222[3];
      var currency=myArray222[3];
      var amountwithVat = (amountwithVat*(exchange_rate/original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithVat;
       var vat_statement="VAT Applied";
      }else{
        var currency=myArray222[3];
        var  exchange_rate=myArray222[2];
        var  original_rate=myArray1[20];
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
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);//MSK-00116-Ajax End											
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
      var roundback=0;
      var imagePath2 = myArray2[19];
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
      
      //end educator review
      //MSK-00118
      //document.getElementById("id1").value =myArray1[0];
      document.getElementById("name2").innerText =myArray2[1];
      document.getElementById("item_name").value =myArray2[1];
      document.getElementById("description2").innerHTML =myArray2[2];
      document.getElementById("item_description").value =myArray2[11];

      document.getElementById("course_duration1").innerText =myArray2[24];
				document.getElementById("course_lessons1").innerText =myArray2[25];
				document.getElementById("course_frequency1").innerText =myArray2[27];
        document.getElementById("course_start_date1").innerText =myArray2[22];

                        // Render Book Slots button if class_size == 1
  const classSize = myArray2[16];//parseInt(myArray1[26]); // Assuming class size is index 26
  const std_id = <?php echo $std_id; ?>; // you can pass these in your PHP/JS integration
  const subject_id = myArray2[0];

  const buttonContainer = document.getElementById("book-slots-button-container1");
  buttonContainer.innerHTML = ""; // clear previous

  if (classSize == 'Consultation' || classSize == 'One on One') {
    const button = document.createElement("a");
    button.className = "btn btn-warning btn-lg  mt-2";
    button.href = "javascript:void(0);";
    button.setAttribute("onClick", "openBookSlotModal1(this)");
    button.setAttribute("data-id", `${std_id},${subject_id}`);
    button.innerText = "View and Book Slots";
    buttonContainer.appendChild(button);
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
      var currency=myArray2[9];
      var amountwithoutvat= myArray2[6];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  $exchange_rate=myArray222[2];
      var  $original_rate=myArray2[20];
      var $exchange_currency=myArray222[3];
      var currency=myArray222[3];
      var amountwithVat = (amountwithVat*($exchange_rate/$original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithVat;
         var vat_statement="VAT Applied";
      }else{
        var currency=myArray222[3];
        var  $exchange_rate=myArray222[2];
        var  $original_rate=myArray2[20];
        var amountwithVat = (amountwithoutvat*($exchange_rate/$original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithoutvat;
        var vat_statement="";
      }
   //   document.getElementById("amount").value = amountwithVat;
    //  document.getElementById("total_amount2").innerText =displayAmountWithVat;
      document.getElementById("vat_statement2").innerText=vat_statement;    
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
  
    xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);//MSK-00116-Ajax End											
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
    var do1="get_filtered_subject";
  var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
			xhttp.onreadystatechange = function() {
				
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
          //console.log(sub_category_name);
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

 const currentUserId = <?= $viewer_id; ?>;
function showModal333(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal1').modal('show');
    msgRead1(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody1').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "community_group.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody1').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread1();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody1').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}


document.querySelectorAll('.group-action-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const groupId = btn.getAttribute('data-group-id');
    const action = btn.getAttribute('data-action');

    if (action === 'view') {
      // Already a member → open modal or redirect
      showModal333(currentUserId, groupId, 'group', 'Affiliator');

    } else if (action === 'private') {
      // Request invite
      fetch('../model/send_private_invite.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: currentUserId, group_id: groupId })
      })
      .then(res => res.text())
      .then(msg => alert("Invite request sent successfully!"))
      .catch(err => alert("Error sending invite."));

    } else if (action === 'staff') {
      alert("This group is restricted to staff only.");

    } else if (action === 'join') {
      // Join group
      toggleMembership(groupId);
    }
  });
});
// Join or leave group via API and update button state
async function toggleMembership(groupId, buttonEl) {
  try {
    const res = await fetch('../model/toggle_membership.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ user_id: currentUserId, group_id: groupId })
    });

    const result = await res.json();

    if (result.success) {
      // Update button based on new membership status
      if (result.is_member) {
        // Now a member → switch to "View Group"
        buttonEl.textContent = 'View Group';
        buttonEl.className = 'btn btn-primary btn-xs group-action-btn';
        buttonEl.setAttribute('data-action', 'view');
      } else {
        // Left the group → switch back to "Join Group"
        buttonEl.textContent = 'Join Group';
        buttonEl.className = 'btn btn-success btn-xs group-action-btn';
        buttonEl.setAttribute('data-action', 'join');
      }
    } else {
      alert('Error updating membership.');
    }
  } catch (err) {
    console.error('Error:', err);
    alert('Error updating membership.');
  }
}

</script>

  	 	
</div><!-- /.content-wrapper -->  
<?php include_once('payments_cdn.php');?>                           
<?php include_once('footer.php');?>
