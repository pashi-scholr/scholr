<?php
include_once('controller/config.php');

if (isset($_POST["do"]) && $_POST["do"] == "update_teacher_profile") {

    // --- Input ---
    $id         = $_POST['id'];
    $full_name  = $_POST['full_name'];
    $i_name     = $_POST['i_name'];
    $gender     = $_POST['gender'];
    $address    = $_POST['address'];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];
    $education  = $_POST['education'];
    $biography  = $_POST['biography'];
    $plain_pass = $_POST['password'];

    // Hash password (but we’ll only update if it changes)
    $hashed_pass = password_hash($plain_pass, PASSWORD_DEFAULT);

    // --- Get current teacher/user data ---
    $teacher_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teacher WHERE id = '$id'"));
    $email_old   = $teacher_row['email'];

    $user_row    = selectOne('user', ['email' => $email_old]);
    $current_pass_hash = $user_row['password'];

    // --- File Upload Paths ---
    $uploads = [
        'image' => [
            'file'   => $_FILES["fileToUpload"] ?? null,
            'dir'    => "uploads/",
            'max'    => 31457280
        ],
        'video' => [
            'file'   => $_FILES["videoFileToUpload"] ?? null,
            'dir'    => "uploads/intro_video/",
            'max'    => 31457280
        ],
        'cv' => [
            'file'   => $_FILES["cv_upload"] ?? null,
            'dir'    => "uploads/cvs/",
            'max'    => 31457280
        ]
    ];

    $uploaded_paths = [
        'image_name'         => null,
        'introduction_video' => null,
        'cv_upload'          => null
    ];

    // --- Handle File Uploads ---
    foreach ($uploads as $key => $info) {
        $file = $info['file'];
        if ($file && $file['name']) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = date("YmdHis") . "." . $ext;
            $target_path = $info['dir'] . $filename;

            // Video uses a custom function
            if ($key === 'video') {
                $video_name = date("YmdHis") . "_" . str_replace(" ", "_", $file['name']);
                $upload_res = media_uploads($file['tmp_name'], $video_name);
                if (!empty($upload_res['success'])) {
                    $uploaded_paths['introduction_video'] = $upload_res['blob_url'];
                }
            } else {
                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    if ($key === 'image') $uploaded_paths['image_name'] = $target_path;
                    if ($key === 'cv') $uploaded_paths['cv_upload'] = $target_path;
                }
            }
        }
    }

    // --- Build UPDATE query dynamically ---
    $fields = [
        "full_name" => $full_name,
        "i_name"    => $i_name,
        "gender"    => $gender,
        "address"   => $address,
        "phone"     => $phone,
        "email"     => $email,
        "education" => $education,
        "biography" => $biography
    ];

    // Include uploaded file paths if they exist
    foreach ($uploaded_paths as $col => $path) {
        if ($path) $fields[$col] = $path;
    }

    // Create SET part of query
    $set_sql = [];
    foreach ($fields as $col => $val) {
        $safe_val = mysqli_real_escape_string($conn, $val);
        $set_sql[] = "$col = '$safe_val'";
    }
    $set_str = implode(", ", $set_sql);

    // --- Execute teacher update ---
    $update_sql = "UPDATE teacher SET $set_str WHERE id = '$id'";
    $msg = 0;
    if (mysqli_query($conn, $update_sql)) {

        // Update password if changed
        if (($email == $email_old) && ($plain_pass != $current_pass_hash)) {
            $safe_pass = mysqli_real_escape_string($conn, $hashed_pass);
            mysqli_query($conn, "UPDATE user SET password = '$safe_pass' WHERE email = '$email'");
        }

        $msg = 1; // success
    } else {
        $msg = 2; // error
    }

    header("Location:view/teacher_profile2.php?do=alert_from_update&msg=$msg");
}
