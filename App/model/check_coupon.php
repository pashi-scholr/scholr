<?php
include_once('../controller/config.php');

if(isset($_GET['code'])){
    $code = $_GET['code'];
    $stmt = $conn->prepare("SELECT id FROM coupons WHERE coupon_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();

    echo json_encode(["exists" => $result->num_rows > 0]);
}
?>
