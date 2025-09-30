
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
  $get_student=selectOne('student',['index_number'=>$_SESSION['index_number']]);
  $std_id=$get_student['id'];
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
</style>
<?php
// Determine filters
$filter = $_GET['category_filter'] ?? null;
$educator_index = $_GET['educator_filter'] ?? null;

// Prepare query
if ($filter === 'ratings') {
  $q = "SELECT * FROM subject WHERE status='1' ORDER BY ratings DESC, promotion_type DESC";
} elseif ($filter === 'order') {
  $q = "SELECT * FROM subject WHERE status='1' ORDER BY promotion_type DESC, created_at DESC";
} elseif ($filter && $educator_index && $_GET['educator'] === 'educator') {
  $q = "SELECT * FROM subject WHERE index_number='$educator_index' AND status='1' ORDER BY ratings DESC, promotion_type DESC";
} elseif ($filter) {
  $q = "SELECT * FROM subject WHERE subject_sub_category IN ($filter) AND status='1' ORDER BY promotion_type DESC, ratings DESC";
} elseif (isset($_GET['ssb_id'])) {
  $id = intval($_GET['ssb_id']);
  $q = "SELECT * FROM subject WHERE status='1' AND id='$id'";
} else {
  $q = "SELECT * FROM subject WHERE status='1' ORDER BY promotion_type DESC";
}

$get_query = mysqli_query($conn, $q);
if (!$get_query) die("Query error: ".mysqli_error($conn));

function calculatePrice($price, $currencyFrom, $country, $region, $city, $conn) {
    $get_country = selectOne('countries_vat', ['country_name'=>$region])
                 ?: selectOne('countries_vat', ['country_name'=>$country])
                 ?: selectOne('countries_vat', ['country_name'=>$city]);

    $vat_rate = $get_country['vat_rate'] ?? 0;
    $exempt = ($get_country['vat_on_digital_education'] ?? 'No') === 'Yes';
    return $exempt ? round($price,3) : round(($price * (1 + $vat_rate/100)),3);
}
?>

<div class="container">
    <section class="container mt-5">
  <div class="row">
    <div class="col-md-4 text-center">
      <img src="<?= !empty($educator['image_name']) ? '../'.$educator['image_name'] : 'uploads/empty_profile_picture.webp' ?>"
           alt="<?= htmlspecialchars($educator['full_name']) ?>" class="img-circle img-responsive" style="max-width:200px">
      <h3 class="mt-3"><?= htmlspecialchars($educator['full_name']) ?></h3>
      <p><strong>Qualifications:</strong> <?= htmlspecialchars($educator['education']) ?></p>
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
  <!-- Category Filter Bar -->
  <section class="my-3">
    <div class="category-container" id="step-tabs">
      <button class="scroll-btn scroll-left">&lt;</button>
      <div class="category-list">
        <!-- Static Ratings -->
        <div class="category-wrapper">
          <div class="category-item" data-category="ratings"  style="background:lightgrey; color: black;">Filters</div>
        </div>
        <div class="category-wrapper">
          <div class="category-item" data-category="order">Newest</div>
        </div>
        <?php foreach(selectAllCategoriesASC('subject_categories') as $cat): ?>
          <div class="category-wrapper">
            <div class="category-item" data-category="cat-<?= $cat['id'] ?>">
              <?= htmlspecialchars($cat['category_name']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="scroll-btn scroll-right">&gt;</button>
    </div>
  </section>

  <!-- Modal for Sub-Categories -->
  <div id="subCategoryModal">
    <span class="close-modal">&times;</span>
    <div id="modal-sub-category-content"></div>
  </div>

  <!-- Courses Grid -->
  <div class="row">
    <?php while($row = mysqli_fetch_assoc($get_query)):
      $currencyFrom = $row['currency'];
      $price = $row['price'];
      $priceWithVat = isset($_SESSION['ip_data'])
        ? calculatePrice($price, $currencyFrom, $_SESSION['ip_data']['country'], $_SESSION['ip_data']['region'], $_SESSION['ip_data']['city'], $conn)
        : $price;
      $currency = $currencyFrom;
      $ratingStars = floor(($row['ratings']>=1 && $row['rate_contribution']>=1)
        ? ($row['ratings'] / $row['rate_contribution']) : 0);
    ?>
      <div class="col-sm-6 col-md-4 col-lg-3 tab p-2" data-original="<?= $priceWithVat ?>" data-original-currency="<?= $currency ?>">
        <div class="card">
          <?php if(!empty($row['image'])): ?>
            <img src="../<?= htmlspecialchars($row['image']) ?>" class="card-img-top" style="height:160px; object-fit:cover;">
          <?php else: ?>
            <video class="card-img-top" style="height:160px;" controls>
              <source src="<?= htmlspecialchars($row['video']) ?>">
            </video>
          <?php endif; ?>
          <div class="card-body">
            <h6 class="card-title"><?= htmlspecialchars($row['name']) ?></h6>
            <p>
              <?php for($i=1; $i<=5; $i++): ?>
                <span class="fa fa-star <?= $i <= $ratingStars ? 'checked' : '' ?>"></span>
              <?php endfor; ?>
            </p>
            <?php if($row['promotion_type']!=0): ?>
              <span class="sponsored-badge"><i class="fa fa-bullhorn"></i> Sponsored</span>
            <?php endif; ?>
            <p class="card-text"><?= htmlspecialchars(substr($row['description'],0,80)) ?>…</p>
            <p><strong><?= number_format($priceWithVat,2) ?> <?= $currency ?></strong></p>
          </div>
          <div class="card-footer text-center">
            <a href="course_details.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Share</a>
            <a href="#modalEnquiryForm" class="btn btn-outline-secondary btn-sm"
               data-toggle="modal"
               data-student-index="<?= $_SESSION['index_number'] ?? '' ?>"
               data-educator-index="<?= $row['index_number'] ?>">
              Enquire
            </a>
            <?php if($row['class_size'] != 3 || $row['class_size'] == 3): ?>
              <button class="btn btn-success btn-block">Enroll</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
  // Scroll buttons
  $('.scroll-left').click(() => $('.category-list').animate({scrollLeft:'-=200'},300));
  $('.scroll-right').click(() => $('.category-list').animate({scrollLeft:'+=200'},300));

  // Open subcategory modal
  $('.category-item').click(function(){
    const cat = $(this).data('category');
    let content = '';
    if (cat === 'ratings') {
      content = `
        <a href="all_subject1.php?category_filter=ratings"><div class="sub-category-item">Star Rating</div></a>
        <a href="all_subject1.php?category_filter=order"><div class="sub-category-item">Newest to Oldest</div></a>`;
    } else if (cat === 'order') {
      content = `<a href="all_subject1.php?category_filter=order"><div class="sub-category-item">Newest to Oldest</div></a>`;
    } else {
      content = document.getElementById(cat)?.innerHTML || '';
    }
    if (content) {
      $('#modal-sub-category-content').html(content);
      $('#subCategoryModal').fadeIn();
    }
  });

  // Close modal
  $('.close-modal').click(() => $('#subCategoryModal').fadeOut());

  // Close on click outside
  $(document).mouseup(e => {
    if (!$('#subCategoryModal .modal-content').is(e.target) && $('#subCategoryModal').has(e.target).length === 0) {
      $('#subCategoryModal').fadeOut();
    }
  });
</script>
</body>
</html>
