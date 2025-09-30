<?php
include('../controller/config.php');

if (!isset($_GET['id'])) {
  die("Invalid course ID.");
}else{
  if(isset($_GET['redirect'])){
$id = $_GET['id'];
header ("Location: https://app.scholrs.com/scholr/app/view/login.php?redirect=ssb&id=" . $id);
exit;
  }
}
$id = $_GET['id'];
$course = selectOne('subject', ['id' => $id]);
$tutor = selectOne('teacher', ['index_number' => $course['index_number']]);
//$course['image']="";
$image = !empty($course['image']) ? "https://app.scholrs.com/scholr/app/" . $course['image'] : "https://app.scholrs.com/scholr/app/uploads/scholr_logo.png";
$video = !empty($course['video']) ? $course['video'] : null;
$url = "https://app.scholrs.com/scholr/app/view/course_details.php?redirect=ssb&id=" . $id;


http_response_code(200);
header("X-Robots-Tag: all");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($course['name']) ?> | Scholr</title>

  <!-- ✅ Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($course['name']) ?>" />
  <meta property="og:description" content="Taught by <?= htmlspecialchars($tutor['full_name']) ?> - Enroll now on Scholr." />
  <meta property="og:image" content="<?= $image ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:url" content="<?= $url ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Scholr" />

  <!-- ✅ Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($course['name']) ?>" />
  <meta name="twitter:description" content="Taught by <?= htmlspecialchars($tutor['full_name']) ?> - Enroll now on Scholr." />
  <meta name="twitter:image" content="<?= $image ?>" />
  <meta name="twitter:url" content="<?= $url ?>" />

  <!-- ✅ Canonical -->
  <link rel="canonical" href="<?= $url ?>" />
  <link rel="icon" href="../uploads/scholr_logo.png">
  <!-- ✅ CSS Libraries -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <!-- ✅ Custom Styles -->
  <style>
    body.modal-open #blur-background {
      filter: blur(6px);
      transition: all 0.3s ease-in-out;
    }
    .share-modal .modal-content {
      border-radius: 12px;
    }
    .copy-btn {
      cursor: pointer;
    }
    @media (max-width: 767px) {
      .card img, .card video {
        max-height: 250px;
        object-fit: cover;
      }
    }
  </style>
</head>
<body>

<!-- ✅ Main Content -->
<div id="blur-background" class="container mt-5">
  <div class="card shadow p-4">
    <div class="row">
      <!-- ✅ Course Image/Video -->
      <div class="col-md-5 mb-3 mb-md-0">
        <?php if (!$video): ?>
          <img src="<?= $image ?>" alt="Course Image" class="img-fluid rounded w-100">
        <?php else: ?>
          <video controls class="w-100 rounded">
            <source src="<?= $video ?>" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        <?php endif; ?>
      </div>

      <!-- ✅ Course Info -->
      <div class="col-md-7">
        <h3><?= htmlspecialchars($course['name']) ?></h3>
        <p><strong>Tutor:</strong> <?= htmlspecialchars($tutor['full_name']) ?></p>
        <p><strong>Price:</strong> <?= $course['price'] . ' ' . $course['currency'] ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($course['course_type']) ?></p>
        <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>

        <!-- ✅ Share Button -->
        <button class="btn btn-primary mt-2" data-toggle="modal" data-target="#shareModal">Share Course</button>

        <!-- ✅ Inline Social Icons -->
        <div class="mt-3">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank" title="Share on Facebook">
            <i class="fab fa-facebook fa-2x text-primary mr-2"></i>
          </a>
          <a href="https://twitter.com/intent/tweet?text=Check+out+this+course:+<?= urlencode($course['name']) ?>&url=<?= urlencode($url) ?>" target="_blank" title="Share on Twitter">
            <i class="bi bi-twitter-x fa-2x mr-2" style="color: black;"></i>
          </a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank" title="Share on LinkedIn">
            <i class="fab fa-linkedin fa-2x text-primary mr-2"></i>
          </a>
          <a href="https://api.whatsapp.com/send?text=Check%20out%20this%20course%3A%20<?= urlencode($course['name']) ?>%20<?= urlencode($url) ?>" target="_blank" title="Share on WhatsApp">
            <i class="fab fa-whatsapp fa-2x text-success"></i>
          </a>
          <a href="https://www.instagram.com/" target="_blank" title="View on Instagram">
  <i class="fab fa-instagram fa-2x" style="color: #E1306C;"></i>
</a>

<a href="https://www.tiktok.com/upload?url=<?= urlencode($url) ?>" target="_blank" title="Share on TikTok">
  <i class="fab fa-tiktok fa-2x" style="color: #000;"></i>
</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content share-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="shareModalLabel">Share this Course</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
<div class="modal-body">
  <p class="mb-2">Copy link to share:</p>
  <div class="input-group mb-3">
    <input type="text" class="form-control rounded-input" id="shareLink" value="<?= $url ?>" readonly />
    <div class="input-group-append">
      <button class="btn btn-outline-secondary copy-btn" onclick="copyLink()">Copy</button>
    </div>
  </div>
  <textarea class="form-control mb-3" rows="3" readonly>Check out "<?= $course['name'] ?>: by"
<?= $tutor['full_name'] ?> 
  On Scholr: <?= $url ?></textarea>

  <!-- ✅ Social Share Icons inside Modal -->
  <div class="text-center">
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank" title="Facebook">
      <i class="fab fa-facebook fa-2x text-primary mx-2"></i>
    </a>
    <a href="https://twitter.com/intent/tweet?text=Check+out+this+course:+<?= urlencode($course['name']) ?>&url=<?= urlencode($url) ?>" target="_blank" title="Twitter">
      <i class="bi bi-twitter-x fa-2x mx-2" style="color: black;"></i>
    </a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank" title="LinkedIn">
      <i class="fab fa-linkedin fa-2x text-primary mx-2"></i>
    </a>
    <a href="https://api.whatsapp.com/send?text=Check%20out%20this%20course%3A%20<?= urlencode($course['name']) ?>%20<?= urlencode($url) ?>" target="_blank" title="WhatsApp">
      <i class="fab fa-whatsapp fa-2x text-success mx-2"></i>
    </a>
    <a href="https://www.instagram.com/" target="_blank" title="View on Instagram">
  <i class="fab fa-instagram fa-2x mx-2" style="color: #E1306C;"></i>
</a>

<a href="https://www.tiktok.com/upload?url=<?= urlencode($url) ?>" target="_blank" title="Share on TikTok">
  <i class="fab fa-tiktok fa-2x mx-2" style="color: #000;"></i>
</a>
  </div>
</div>

    </div>
  </div>
</div>

<!-- ✅ JS Libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Clipboard Function -->
<script>
  function copyLink() {
    var copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy");
    alert("Copied the link: " + copyText.value);
  }

  // ✅ Auto-open modal on page load
$(document).ready(function () {
  $('#shareModal').modal('show');

  $('#shareModal').on('hidden.bs.modal', function () {
    window.history.back();
  });
});
</script>

</body>
</html>
