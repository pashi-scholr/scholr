<?php
include('../controller/config.php');

if (!isset($_GET['id'])) {
  die("Invalid venue ID.");
}
else{
if(isset($_GET['redirect'])){
$id = $_GET['id'];
header ("Location: https://app.scholrs.com/scholr/app/view/login.php?redirect=vvb&id=" . $id);
exit;
}
}

$id = (int) $_GET['id'];
$venue = selectOne('venue', ['id' => $id]);

// Fallback image
$defaultImage = "https://app.scholrs.com/scholr/app/uploads/scholr_logo.png";
$image = !empty($venue['image']) ? "https://app.scholrs.com/scholr/app/" . $venue['image'] : $defaultImage;
$image1 = !empty($venue['image1']) ? "https://app.scholrs.com/scholr/app/" . $venue['image1'] : null;
$image2 = !empty($venue['image2']) ? "https://app.scholrs.com/scholr/app/" . $venue['image2'] : null;

$url = "https://app.scholrs.com/scholr/app/view/venue_details.php?redirect=vvb&id=" . $id;

http_response_code(200);
header("X-Robots-Tag: all");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($venue['name']) ?> | Scholr</title>

  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($venue['name']) ?>" />
  <meta property="og:description" content="Located at <?= htmlspecialchars($venue['venue_address']) ?>. Book this venue now on Scholr." />
  <meta property="og:image" content="<?= $image ?>" />
  <meta property="og:url" content="<?= $url ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Scholr" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($venue['name']) ?>" />
  <meta name="twitter:description" content="Located at <?= htmlspecialchars($venue['venue_address']) ?>. Book this venue now on Scholr." />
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
    .venue-img {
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

<div id="blur-background" class="container mt-5">
  <div class="card shadow p-4">
    <div class="row">
      <!-- Venue Image Gallery -->
      <div class="col-md-5">
        <div class="mb-3">
          <img src="<?= $image ?>" class="venue-img" alt="Venue Image">
        </div>
        <?php if ($image1): ?>
          <div class="mb-3"><img src="<?= $image1 ?>" class="venue-img" alt="Image 1"></div>
        <?php endif; ?>
        <?php if ($image2): ?>
          <div><img src="<?= $image2 ?>" class="venue-img" alt="Image 2"></div>
        <?php endif; ?>
      </div>

      <!-- Venue Info -->
      <div class="col-md-7">
        <h3><?= htmlspecialchars($venue['name']) ?></h3>
        <p><strong>Address:</strong> <?= htmlspecialchars($venue['venue_address']) ?></p>
        <p><strong>Capacity:</strong> <?= htmlspecialchars($venue['student_count']) ?> Students</p>
        <p><strong>Price:</strong> <?= $venue['price'] . ' ' . $venue['currency'] ?></p>

        <!-- Share Button -->
        <button class="btn btn-primary mt-2" data-toggle="modal" data-target="#shareModal">Share Venue</button>

        <!-- Social Icons -->
        <div class="mt-3">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-facebook fa-2x text-primary mr-2"></i></a>
          <a style="color:black;" href="https://twitter.com/intent/tweet?text=Check+out+this+venue:+<?= urlencode($venue['name']) ?>&url=<?= urlencode($url) ?>" target="_blank"><i class="bi bi-twitter-x fa-2x mr-2" style="color: black;"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-linkedin fa-2x text-primary mr-2"></i></a>
          <a href="https://api.whatsapp.com/send?text=Check%20out%20this%20venue%3A%20<?= urlencode($venue['name']) ?>%20<?= urlencode($url) ?>" target="_blank"><i class="fab fa-whatsapp fa-2x text-success"></i></a>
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
        <h5 class="modal-title">Share this Venue</h5>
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
Check out "<?= $venue['name'] ?>" 
Location: <?= $venue['venue_address'] ?>
Available on Scholr: <?= $url ?>
        </textarea>

        <!-- Social Share Icons inside Modal -->
        <div class="text-center">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-facebook fa-2x text-primary mx-2"></i></a>
          <a style="color:black;" href="https://twitter.com/intent/tweet?text=Check+out+this+venue:+<?= urlencode($venue['name']) ?>&url=<?= urlencode($url) ?>" target="_blank"><i class="bi bi-twitter-x fa-2x mx-2" style="color: black;"></i></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank"><i class="fab fa-linkedin fa-2x text-primary mx-2"></i></a>
          <a href="https://api.whatsapp.com/send?text=Check%20out%20this%20venue%3A%20<?= urlencode($venue['name']) ?>%20<?= urlencode($url) ?>" target="_blank"><i class="fab fa-whatsapp fa-2x text-success mx-2"></i></a>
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
      window.history.back();
    });
  });
</script>

</body>
</html>
