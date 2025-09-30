<?php
include_once('../controller/config.php');

$id = $_GET['id'];
$coupon_code = $_GET['coupon_code'];
$percentage_discount = $_GET['percentage_discount'];
$expiration = $_GET['expiration'];

// Get subjects JSON from AJAX
$subject_json = isset($_GET['subject_id']) ? $_GET['subject_id'] : '[]';

// Convert JSON to array and back to your DB format {1,2,3}
$subject_array = json_decode($subject_json, true);
$subject_ids = '[' . implode(',', $subject_array) . ']';

// Update query including subject_id
$sql = "UPDATE coupons 
        SET coupon_code='$coupon_code', 
            percentage_discount='$percentage_discount', 
            expiration='$expiration',
            subject_id='$subject_ids'
        WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(['msg'=>1]);
} else {
    echo json_encode(['msg'=>0, 'error'=>mysqli_error($conn)]);
}
?>
