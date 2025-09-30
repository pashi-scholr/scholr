<?php
include('../controller/config.php');

if (!isset($_GET['id'])) {
    die("Invalid coupon ID.");
}

$id = (int) $_GET['id'];

// Fetch coupon
$coupon = selectOne('coupons', ['id' => $id]);
if (!$coupon) die("Coupon not found.");

// Decode assigned subjects
$subject_ids = [];
if(!empty($coupon['subject_id'])){
    $subject_ids = json_decode(str_replace(['{','}'], ['[',']'], $coupon['subject_id']), true);
}

// Fetch subject names
$subjects = [];
if(!empty($subject_ids)){
    $ids_str = implode(',', array_map('intval', $subject_ids));
    $res = mysqli_query($conn, "SELECT name FROM subject WHERE id IN ($ids_str)");
    while($row = mysqli_fetch_assoc($res)){
        $subjects[] = $row['name'];
    }
}

// Build share message
$subject_list = !empty($subjects) ? implode(', ', $subjects) : 'No subjects assigned';
$share_message = "Coupon Code: {$coupon['coupon_code']}\nDiscount: {$coupon['percentage_discount']}%\nSubjects: $subject_list";

// Build share URL
$share_url = "https://app.scholrs.com/scholr/app/view/login.php?cc={$coupon['id']}";

http_response_code(200);
header("X-Robots-Tag: all");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Share Coupon | <?= htmlspecialchars($coupon['coupon_code']) ?></title>
  <!-- Open Graph -->
   
  <meta property="og:title" content="<?= htmlspecialchars($share_message) ?> | Coupon on Scholr" />
  <meta property="og:description" content="Meet <?= htmlspecialchars($share_message) ?>. Coupon on Scholr." />
  <meta property="og:image" content="<?= $image ?>" />
  <meta property="og:url" content="<?= $share_url ?>" />
  <meta property="og:type" content="Coupon" />
  <meta property="og:site_name" content="Scholr" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($share_message) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($share_message) ?> on Scholr." />
  <meta name="twitter:image" content="<?= $image ?>" />
  <meta name="twitter:url" content="<?= $share_url ?>" />

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="icon" href="../uploads/scholr_logo.png">
    <!-- Canonical -->
  <link rel="canonical" href="<?= $share_url ?>" />
<style>
.copy-btn { cursor: pointer; }
</style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Coupon: <?= htmlspecialchars($coupon['coupon_code']) ?></h3>
        <p><strong>Discount:</strong> <?= htmlspecialchars($coupon['percentage_discount']) ?>%</p>
        <p><strong>Subjects:</strong> <?= $subject_list ?></p>

        <div class="mb-3">
            <!--<p>Copy link to share:</p>
            <div class="input-group mb-2">
                <input type="text" class="form-control rounded-input" id="shareLink" value="<?= $share_url ?>" readonly>
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary copy-btn" onclick="copyLink()">Copy</button>
                </div>
            </div>-->
            <textarea class="form-control rounded-input" rows="4" readonly><?= $share_message . "\nLink: $share_url" ?></textarea>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary" onclick="shareToAll()">Share with All Students</button>
            <button class="btn btn-success" onclick="shareToEnrolled()">Share with Enrolled Students</button>
        </div>

        <div class="mt-3">
            <!-- Optional Social Sharing -->
  <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($share_url) ?>" target="_blank"><i class="fab fa-facebook fa-2x text-primary mr-2"></i></a>
          <a href="https://twitter.com/intent/tweet?text=<?= urlencode($share_message) ?>&url=<?= urlencode($share_url) ?>" target="_blank"><i class="bi bi-twitter-x fa-2x mr-2" style="color: black;" style="color: black;"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($share_url) ?>" target="_blank"><i class="fab fa-linkedin fa-2x text-primary mr-2"></i></a>
          <a href="https://api.whatsapp.com/send?text=<?= urlencode($share_message . ' Link: ' . $share_url) ?>" target="_blank"><i class="fab fa-whatsapp fa-2x text-success"></i></a>
          <a href="https://www.instagram.com/" target="_blank" title="View on Instagram">
  <i class="fab fa-instagram fa-2x" style="color: #E1306C;"></i>
</a>

<a href="https://www.tiktok.com/upload?url=<?= urlencode($share_url) ?>" target="_blank" title="Share on TikTok">
  <i class="fab fa-tiktok fa-2x" style="color: #000;"></i>
</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
function copyLink(){
    var copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("Copied the link: " + copyText.value);
}

// Share with all students
function shareToAll(){
    if(!confirm("Are you sure you want to share this coupon with ALL students?")) return;
    $.post("../model/share_coupon.php", { coupon_id: <?= $coupon['id'] ?>, type: 'all_students' }, function(resp){
        alert(resp.message);
    }, 'json');
}

// Share with previously enrolled students
function shareToEnrolled(){
    if(!confirm("Are you sure you want to share this coupon with previously enrolled students?")) return;
    $.post("../model/share_coupon.php", { coupon_id: <?= $coupon['id'] ?>, type: 'enrolled_students' }, function(resp){
        alert(resp.message);
    }, 'json');
}
</script>

</body>
</html>
