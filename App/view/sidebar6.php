<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar" style="backghround-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
       <?php
// Get educator dynamically
if (!isset($_GET['ppb_id'])) {
    die("Educator not specified.");
}

$ppb_id = $_GET['ppb_id'];

// Step 1: Look up the user type from the user table
$user = selectOne('user', ['index_number' => $ppb_id]);

if (!$user) {
    die("User not found.");
}

$type = strtolower($user['type']); // normalize

// Step 2: Decide table name
if ($type === 'institution') {
    $table = 'institution_user';
} else {
    $table = $type; // teacher, student, etc.
}

// Step 3: Fetch educator (or institution) details
$educator = selectOne($table, ['index_number' => $ppb_id]);

if (!$educator) {
    die("Educator/Institution not found.");
}


// Reviews and courses
//$reviews = selectAll('educator_review', ['teacher_index'=>$educator['index_number']]);
$courses = selectAll('subject', ['index_number'=>$educator['index_number'], 'status'=>1]);
?>
<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar" style="backgrounfd-color:#3a576c;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" id="step-sidebar">
      <!-- sidebar menu: : style can be found in sidebar.less -->
    
  <div class="panel-body text-center" style="background-color:#3a576c; padding: 20px; color:white;">
    <!-- Profile Image -->
    <img src="<?= !empty($educator['image_name']) ? '../' . htmlspecialchars($educator['image_name']) : 'uploads/empty_profile_picture.webp' ?>"
         alt="<?= htmlspecialchars($educator['full_name']) ?>"
         class="img-circle img-responsive center-block"
         style="max-width: 120px; margin-bottom: 15px;">

    <!-- Name and Qualifications -->
    <?php 
      $type_educator="";
if($table=="teacher"){
 $type_educator=$educator['educator_type'];
}
    ?>
    <h4 style="margin-bottom: 5px;"><?= htmlspecialchars($educator['full_name']) ?></h4>
    <p style="margin: 0 0 10px;"><em><?= htmlspecialchars($type_educator) ?> - <?= htmlspecialchars($educator['education']) ?></em></p>

    <!-- Rating -->
    <p style="margin: 0 0 10px;">

      <?php
      // Calculate average rating
$sum = array_sum(array_column($courses,'ratings'));
$count = count($courses);
$avg = $count ? round($sum/$count,1) : 0;
      for ($i = 1; $i <= 5; $i++): ?>
        <span class="fa fa-star <?= $i <= floor($avg) ? 'checked' : '' ?>"></span>
      <?php endfor; ?>
      <small>(<?= $avg ?>/5)<!-- Review icon button -->
<i class="fa fa-comment fa-2x" 
   style="cursor:pointer; color:hotpink;" 
   id="reviewIcon" 
   title="View Reviews"><span style="cursor:pointer; color:white;">Reviews</span></i>
</small>
    </p>

    <!-- Intro Video (autoplay muted loop) -->
    <?php if (!empty($educator['introduction_video'])): ?>
      <video controls style="width: 100%; max-height: 180px; margin-bottom: 10px; border-radius: 8px;">
        <source src="<?= htmlspecialchars($educator['introduction_video']) ?>" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    <?php endif; ?>

    <!-- Biography -->
    <div style="text-align: left; margin-top: 10px;">
      <h5><strong>Biography</strong></h5>
      <p style="font-size: 13px;"><?= nl2br(htmlspecialchars($educator['biography'])) ?></p>
    </div>
  </div>
</div>

<!-- Minimal styling for checked stars -->
<style>
  .fa-star.checked {
    color: #e4e21c;
  }
</style>

    </section>
    <!-- /.sidebar -->
  </aside>
    </section>
    <!-- /.sidebar -->
  </aside>
  <script>
$(document).on('click', '#reviewIcon', function () {
  //console.log("Review icon clicked!");
  $('#modalReviewform').modal('show');
});

</script>