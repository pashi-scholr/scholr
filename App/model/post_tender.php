<?php
include_once('controller/config.php');
// Check if user is logged in and is a student

$msg=0;
if ($_POST["do"]=='post_tender') {
    $student_index = $_POST['student_index'];
    $currency = $_POST['currency'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $proposed_price = floatval($_POST['proposed_price']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $category = intval($_POST['category']); // assumes this is sub_category_id

    // Optional: validation
    if (empty($title) || empty($description) || empty($deadline) || empty($category) || $proposed_price <= 0) {
        echo "All fields are required.";
        exit;
    }

    // Insert query
    $sql = "INSERT INTO job_enquiries 
            (student_index, title, description, deadline, category, proposed_price,currency) 
            VALUES ('$student_index', '$title', '$description', '$deadline', '$category', '$proposed_price','$currency')";

    if (mysqli_query($conn, $sql)) {
        $msg=2;
       
    } else {
        $msg=3;
       // echo "Error submitting job: " . mysqli_error($conn);
    }
} else {
   // echo "Invalid request.";
    $msg=3;
}

 header("Location: view/tenders.php?do=alert_from_insert&msg=$msg"); // redirect after success
        exit;
?>
