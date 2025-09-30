<?php
include('../controller/config.php');

if (!isset($_GET['id'])) {
  die("Invalid educator ID.");
}
else{
    if(isset($_GET['redirect'])){
$id = $_GET['id'];
header ("Location: https://app.scholrs.com/scholr/app/view/login.php?redirect=ppb&id=" . $id);
exit;
    }
}
$id = (int) $_GET['id'];
$educator = selectOne('teacher', ['id' => $id]);

$defaultImage = "https://app.scholrs.com/scholr/app/uploads/scholr_logo.png";
$image = !empty($educator['image_name']) ? "https://app.scholrs.com/scholr/app/" . $educator['image_name'] : $defaultImage;
$video = !empty($educator['introduction_video']) ? $educator['introduction_video'] : null;

$url = "https://app.scholrs.com/scholr/app/view/educator_details.php?redirect=ppb&id=" . $id;

http_response_code(200);
header("X-Robots-Tag: all");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($educator['full_name']) ?> | Educator Profile | Scholr</title>

  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($educator['full_name']) ?> | Educator on Scholr" />
  <meta property="og:description" content="Meet <?= htmlspecialchars($educator['full_name']) ?>. Learn from experienced educators on Scholr." />
  <meta property="og:image" content="<?= $image ?>" />
  <meta property="og:url" content="<?= $url ?>" />
  <meta property="og:type" content="profile" />
  <meta property="og:site_name" content="Scholr" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($educator['full_name']) ?>" />
  <meta name="twitter:description" content="Meet <?= htmlspecialchars($educator['full_name']) ?> on Scholr." />
  <meta name="twitter:image" content="<?= $image ?>" />
  <meta name="twitter:url" content="<?= $url ?>" />

  <!-- Canonical -->
  <link rel="canonical" href="<?= $url ?>" />
  <link rel="icon" href="../uploads/scholr_logo.png">
  <!-- CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    .profile-img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 10px;
    }
    .share-modal .modal-content {
      border-radius: 12px;
    }
    .copy-btn {
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <div class="card shadow p-4">
    <div class="row">
      <!-- Educator Photo/Video -->
      <div class="col-md-5">
        <?php if (!$video): ?>
          <img src="<?= $image ?>" alt="Educator Photo" class="profile-img mb-3">
        <?php else: ?>
          <video controls class="w-100 rounded mb-3">
            <source src="<?= $video ?>" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        <?php endif; ?>
      </div>

      <!-- Educator Info -->
      <div class="col-md-7">
        <h3><?= htmlspecialchars($educator['full_name']) ?></h3>
        <p><strong>Education:</strong> <?= nl2br(htmlspecialchars($educator['education'])) ?></p>
        <p><strong>Biography:</strong><br><?= nl2br(htmlspecialchars($educator['biography'])) ?></p>

        <button class="btn btn-primary mt-2" data-toggle="modal" data-target="#shareModal">Share Profile</button>

        <div class="mt-3">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-facebook fa-2x text-primary mr-2"></i></a>
          <a href="https://twitter.com/intent/tweet?text=Meet+<?= urlencode($educator['full_name']) ?>&url=<?= urlencode($url) ?>" target="_blank"><i class="bi bi-twitter-x fa-2x mr-2" style="color: black;" style="color: black;"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-linkedin fa-2x text-primary mr-2"></i></a>
          <a href="https://api.whatsapp.com/send?text=Meet%20<?= urlencode($educator['full_name']) ?>%20on%20Scholr%3A%20<?= urlencode($url) ?>" target="_blank"><i class="fab fa-whatsapp fa-2x text-success"></i></a>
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

<!-- Share Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content share-modal">
      <div class="modal-header">
        <h5 class="modal-title">Share this Educator</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Copy link to share:</p>
        <div class="input-group mb-3">
          <input type="text" class="form-control rounded-input" id="shareLink" value="<?= $url ?>" readonly />
          <div class="input-group-append">
            <button class="btn btn-outline-secondary copy-btn" onclick="copyLink()">Copy</button>
          </div>
        </div>
        <textarea class="form-control mb-3" rows="3" readonly>
Meet <?= $educator['full_name'] ?>, a Scholr Educator.
Learn more: <?= $url ?>
        </textarea>

        <!-- Social Icons -->
        <div class="text-center">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-facebook fa-2x text-primary mx-2"></i></a>
          <a href="https://twitter.com/intent/tweet?text=Meet+<?= urlencode($educator['full_name']) ?>&url=<?= urlencode($url) ?>" target="_blank"><i class="bi bi-twitter-x fa-2x mx-2" style="color: black;"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-linkedin fa-2x text-primary mx-2"></i></a>
          <a href="https://api.whatsapp.com/send?text=Meet%20<?= urlencode($educator['full_name']) ?>%20on%20Scholr%3A%20<?= urlencode($url) ?>" target="_blank"><i class="fab fa-whatsapp fa-2x text-success mx-2"></i></a>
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

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function copyLink() {
    var copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
    alert("Copied the link: " + copyText.value);
  }

  $(document).ready(function () {
    $('#shareModal').modal('show');

    $('#shareModal').on('hidden.bs.modal', function () {
      window.location.href = 'teacher_profile2.php'; // fallback redirect
    });
  });
</script>

</body>
</html>
