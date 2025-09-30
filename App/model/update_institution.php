<?php
include_once('controller/config.php');

if (isset($_POST["do"]) && $_POST["do"] == "update_institution") {

    // Capture POST values
    $id             = $_POST['id'];
    $full_name      = $_POST['full_name'];
    $i_name         = $_POST['i_name'];
    $address        = $_POST['address'];
    $phone          = $_POST['phone'];
    $email          = $_POST['email'];
    $status         = $_POST['status'];
    $index_number   = $_POST['index_number'];
    $c_page         = $_POST['c_page']; // current table page for redirect

    // Fetch current institution info
    $sql1    = "SELECT * FROM institution WHERE email='$email'";
    $result1 = mysqli_query($conn, $sql1);
    $row1    = mysqli_fetch_assoc($result1);

    $id1         = $row1['id'];
    $full_name1  = $row1['full_name'];
    $i_name1     = $row1['i_name'];
    $address1    = $row1['address'];
    $phone1      = $row1['phone'];
    $email1      = $row1['email'];
    $index_inst  = $row1['index_number'];
    $status1     = $row1['status'];


    // File Upload Config
    $image_dir      = "uploads/intitution/";
    $image_name     = basename($_FILES["fileToUpload"]["name"]);
    $image_tmp      = $_FILES["fileToUpload"]["tmp_name"];
    $image_ext      = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    $image_filename = date("Ymjhis");
    $image_path     = $image_dir . $image_filename . "." . $image_ext;

    // Video Upload Config
    $video_dir      = "uploads/intro_video/";
    $video_name     = basename($_FILES["videoFileToUpload"]["name"]);
    $video_tmp      = $_FILES["videoFileToUpload"]["tmp_name"];
    $video_ext      = strtolower(pathinfo($video_name, PATHINFO_EXTENSION));
    $video_filename = date("Ymjhis");
    $video_final    = str_replace(" ", "_", $video_filename . "_" . $video_name);

    $msg = 0; // Alert message code

    // Check if institution exists by matching email and id
    if ($email == $email1 && $id == $id1) {

        // Check if anything changed
        $isChanged = (
            $full_name !== $full_name1 ||
            $i_name !== $i_name1 ||
            $address !== $address1 ||
            $phone !== $phone1 ||
            $status !== $status1 ||
			!empty(  $image_name) ||
			!empty($video_name)

        );

        if ($isChanged) {

            // Case 1: No image or video uploaded
            if (!$image_name && !$video_name) {
                $sql = "UPDATE institution SET 
                        full_name='$full_name',
                        i_name='$i_name',
                        address='$address',
                        phone='$phone',
                        status='$status',
                        email='$email'
                        WHERE id='$id'";

                $msg = mysqli_query($conn, $sql) ? 1 : 2;

            // Case 2: Only image uploaded
            } elseif ($image_name && !$video_name) {
				dd($image_name);
                if (move_uploaded_file($image_tmp, $image_path)) {
                    $sql = "UPDATE institution SET 
                            full_name='$full_name',
                            i_name='$i_name',
                            address='$address',
                            phone='$phone',
                            status='$status',
                            email='$email',
                            image_name='$image_path'
                            WHERE id='$id'";

                    $msg = mysqli_query($conn, $sql) ? 1 : 2;
                } else {
                    $msg = 3; // Failed to move uploaded image
                }

            // Case 3: Image and video uploaded
            } elseif ($image_name && $video_name) {
				//dd($image_name." ".$video_name);
                if (move_uploaded_file($image_tmp, $image_path)) {

                    $video_upload = media_uploads($video_tmp, $video_final);

                    if ($video_upload['success'] == 1) {
                        $video_blob_url = $video_upload['blob_url'];

                        $sql = "UPDATE institution SET 
                                full_name='$full_name',
                                i_name='$i_name',
                                address='$address',
                                phone='$phone',
                                status='$status',
                                email='$email',
                                image_name='$image_path',
                                introduction_video='$video_blob_url'
                                WHERE id='$id'";

                        $msg = mysqli_query($conn, $sql) ? 1 : 2;

                    } else {
                        $msg = 2; // Video upload failed
                    }
                } else {
                    $msg = 3; // Failed to move uploaded image
                }

            // Case 4: Only video uploaded
            } elseif (!$image_name && $video_name) {
               dd($video_name);
                $video_upload = media_uploads($video_tmp, $video_final);

                if ($video_upload['success'] == 1) {
                    $video_blob_url = $video_upload['blob_url'];

                    $sql = "UPDATE institution SET 
                            full_name='$full_name',
                            i_name='$i_name',
                            address='$address',
                            phone='$phone',
                            status='$status',
                            email='$email',
                            introduction_video='$video_blob_url'
                            WHERE id='$id'";

                    $msg = mysqli_query($conn, $sql) ? 1 : 2;

                } else {
                    $msg = 2; // Video upload failed
                }
            }

        } else {
            $msg = 4; // No changes made
        }

    }

    // Redirect to institution list with message
    header("Location: view/institution_profile.php?do=alert_from_update&msg=$msg&page=$c_page");
}
?>
