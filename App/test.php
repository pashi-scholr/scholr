<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta property="og:title" content="TEST COURSE" />
  <meta property="og:description" content="Taught by Test Educator - Enroll now on Scholrs." />
  <meta property="og:image" content="https://app.scholrs.com/scholr/app/scholr_logo.png" />
  <meta property="og:url" content="https://app.scholrs.com/scholr/app/test.php?id=1" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Scholrs" />

  <!-- ✅ Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="TEST COURSE" />
  <meta name="twitter:description" content="Taught by Test Educator - Enroll now on Scholrs." />
  <meta name="twitter:image" content="https://app.scholrs.com/scholr/app/scholr_logo.png" />
  <meta name="twitter:url" content="https://app.scholrs.com/scholr/app/test.php?id=1" />

  <!-- ✅ Canonical URL for SEO -->
  <link rel="canonical" href="https://app.scholrs.com/scholr/app/test.php?id=1" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TEST COURSE | Scholrs</title>

  <!-- ✅ CSS Libraries -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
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
  </style>
</head>

<body>

<!-- ✅ Main Content Container -->
<div id="blur-background" class="container mt-5">
  <div class="card shadow p-4">
    <div class="row">
      <!-- Course Image -->
      <div class="col-md-5">
        <img src="https://app.scholrs.com/scholr/app/scholr_logo.png" alt="Course Image" class="img-fluid rounded">
      </div>

      <!-- Course Details -->
      <div class="col-md-7">
        <h3>TEST COURSE</h3>
        <p><strong>Tutor:</strong> Test Educator</p>
        <p><strong>Price:</strong> 100 USD</p>
        <p><strong>Type:</strong> COURSE TYPE</p>
        <p>This is a sample course description that highlights what this course is about.</p>

        <!-- Share Modal Button -->
        <button class="btn btn-primary" data-toggle="modal" data-target="#shareModal">Share Course</button>

        <!-- Social Icons -->
        <div class="mt-2">
          <a href="https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fapp.scholrs.com%2Fscholr%2Fapp%2Ftest.php%3Fid%3D1"
             target="_blank" title="Share on Facebook">
            <i class="fab fa-facebook fa-2x text-primary mr-2"></i>
          </a>
          <a href="https://twitter.com/intent/tweet?text=Check+out+this+course%3A+TEST+COURSE&url=https%3A%2F%2Fapp.scholrs.com%2Fscholr%2Fapp%2Ftest.php%3Fid%3D1"
             target="_blank" title="Share on Twitter">
            <i class="fab fa-x-twitter fa-2x text-info mr-2"></i>
          </a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=https%3A%2F%2Fapp.scholrs.com%2Fscholr%2Fapp%2Ftest.php%3Fid%3D1"
             target="_blank" title="Share on LinkedIn">
            <i class="fab fa-linkedin fa-2x text-primary"></i>
          </a>
     <a href="https://api.whatsapp.com/send?text=Check%20out%20this%20course%3A%20TEST%20COURSE%20https%3A%2F%2Fapp.scholrs.com%2Fscholr%2Fapp%2Ftest.php%3Fid%3D1"
     target="_blank" title="Share on WhatsApp">
    <i class="fab fa-whatsapp fa-2x text-success mr-2"></i>
  </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Share Modal (optional) -->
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
        <p>Copy link to share:</p>
        <div class="input-group">
          <input type="text" class="form-control rounded-input" id="shareLink" value="https://app.scholrs.com/scholr/app/test.php?id=1" readonly />
          <div class="input-group-append">
            <button class="btn btn-outline-secondary copy-btn" onclick="copyLink()">Copy</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ JS Libraries -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ JS Clipboard Copy -->
<script>
  function copyLink() {
    var copyText = document.getElementById("shareLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); // For mobile devices
    document.execCommand("copy");
    alert("Copied the link: " + copyText.value);
  }
</script>

</body>
</html>
