<?php
include_once('../controller/config.php');
session_start();
if(isset($_POST['do']) && $_POST['do'] == "add_coupon"){
    $msg=0;
    $index_number = $_POST['index_number'];
    $coupon_code = $_POST['coupon_code'];
    $percentage_discount = $_POST['percentage_discount'];
    $expiration = $_POST['expiration'];
// Convert selected subjects to JSON
    $subject_ids = !empty($_POST['subject_id']) ? json_encode($_POST['subject_id']) : json_encode([]);

    $sql = "INSERT INTO coupons (index_number, coupon_code, percentage_discount, expiration,status,subject_id)
            VALUES ('$index_number', '$coupon_code', '$percentage_discount', '$expiration','active','$subject_ids')";

    if(mysqli_query($conn, $sql)){
        $msg=+1;
 	header("Location: ../view/coupons.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
   exit;
    }else{
         $msg=+2;
  	header("Location: ../view/coupons.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
    exit;
    }
}

if(isset($_GET['do']) && $_GET['do'] == "delete"){
    $id = $_GET['id'];
    $sql = "DELETE FROM coupons WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
         $msg=+3;
      	header("Location: ../view/coupons.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
        exit;
    }else{
         $msg=+2;
  	header("Location: ../view/coupons.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
    exit;
    }
}
?>
