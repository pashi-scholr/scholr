<?php
// Include your DB connection and functions
include('controller/config.php');

// Get course ID
if (!isset($_GET['id'])) {
    http_response_code(400);
    die("Invalid course ID.");
}

$id = $_GET['id'];
$course = selectOne('subject', ['id' => $id]);

if (!$course) {
    http_response_code(404);
    die("Course not found.");
}

$tutor = selectOne('teacher', ['index_number' => $course['index_number']]);

// Use course image if it exists, otherwise fallback to logo
$image = !empty($course['image'])
    ? "https://app.scholrs.com/app/" . ltrim($course['image'], '/')
    : "https://app.scholrs.com/app/scholr_logo.png";

$url = "https://app.scholrs.com/app/test.php?id=" . urlencode($id);

// Ensure headers are set before any output
http_response_code(200);
header("X-Robots-Tag: all");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($course['name']) ?> | Scholr</title>

  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($course['name']) ?>" />
  <meta property="og:description" content="Taught by <?= htmlspecialchars($tutor['full_name']) ?> - Enroll now on Scholr." />
  <meta property="og:image" content="<?= $image ?>" />
  <meta property="og:url" content="<?= $url ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Scholr" />

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($course['name']) ?>" />
  <meta name="twitter:description" content="Taught by <?= htmlspecialchars($tutor['full_name']) ?> - Enroll now on Scholr." />
  <meta name="twitter:image" content="<?= $image ?>" />
  <meta name="twitter:url" content="<?= $url ?>" />

  <!-- Canonical URL -->
  <link rel="canonical" href="<?= $url ?>" />

  <!-- Bootstrap + FontAwesome -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <!-- Custom Styles -->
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
  </style>
</head>
<body>

<div id="blur-background" class="container mt-5">
  <div class="card shadow p-4">
    <div class="row">
      <div class="col-md-5">
        <?php if (!empty($course['image'])): ?>
          <img src="<?= $image ?>" alt="Course Image" class="img-fluid rounded">
        <?php elseif (!empty($course['video'])): ?>
          <video controls class="w-100 rounded">
            <source src="<?= htmlspecialchars($course['video']) ?>" type="video/mp4">
            Your browser does not support video.
          </video>
        <?php else: ?>
          <img src="https://app.scholrs.com/app/scholr_logo.png" class="img-fluid rounded" alt="Default Scholr Logo">
        <?php endif; ?>
      </div>
      <div class="col-md-7">
        <h3><?= htmlspecialchars($course['name']) ?></h3>
        <p><strong>Tutor:</strong> <?= htmlspecialchars($tutor['full_name']) ?></p>
        <p><strong>Price:</strong> <?= htmlspecialchars($course['price']) . ' ' . htmlspecialchars($course['currency']) ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($course['course_type']) ?></p>
        <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>

        <!-- Share Buttons -->
        <button class="btn btn-primary" data-toggle="modal" data-target="#shareModal">Share Course</button>
        <div class="mt-2">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($url) ?>" target="_blank" title="Share on Facebook">
            <i class="fab fa-facebook fa-2x text-primary mr-2"></i>
          </a>
          <a href="https://twitter.com/intent/tweet?text=<?= urlencode("Check out this course: " . $course['name']) ?>&url=<?= urlencode($url) ?>" target="_blank" title="Share on Twitter">
            <i class="fab fa-x-twitter fa-2x text-info mr-2"></i>
          </a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($url) ?>" target="_blank" title="Share on LinkedIn">
            <i class="fab fa-linkedin fa-2x text-primary"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
