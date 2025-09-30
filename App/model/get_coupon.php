<?php
include_once('../controller/config.php');

$id = $_GET['id'];
$index_number = $_GET['index_number'];

// 1️⃣ Get the coupon info
$sql = "SELECT * FROM coupons WHERE id='$id'";
$res = mysqli_query($conn, $sql);
$coupon = mysqli_fetch_assoc($res);

// 2️⃣ Collect all subject_ids assigned to other coupons of this user
$assigned_subject_ids = [];
$res2 = mysqli_query($conn, "SELECT subject_id FROM coupons WHERE index_number='$index_number' AND id != '$id'");
while($row2 = mysqli_fetch_assoc($res2)) {
    if(!empty($row2['subject_id'])){
        // convert {1,2,3} to JSON
        $ids = str_replace(['{','}'], ['[',']'], $row2['subject_id']);
        $decoded_ids = json_decode($ids, true);
        if(is_array($decoded_ids)){
            $assigned_subject_ids = array_merge($assigned_subject_ids, $decoded_ids);
        }
    }
}
$assigned_subject_ids = array_unique($assigned_subject_ids);

// 3️⃣ Get all subjects for this user that are not assigned to other coupons
$subjects = [];
$res3 = mysqli_query($conn, "SELECT id, name FROM subject WHERE index_number='$index_number' ORDER BY name ASC");
while($row3 = mysqli_fetch_assoc($res3)){
    if(!in_array($row3['id'], $assigned_subject_ids)){
        $subjects[] = $row3;
    }
}

// 4️⃣ Return JSON with coupon info and available subjects
$response = [
    'coupon' => $coupon,
    'available_subjects' => $subjects
];

echo json_encode($response);
?>
