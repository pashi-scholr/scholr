<?php
include_once('../controller/config.php');
header('Content-Type: application/json');

$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$code = isset($_GET['code']) ? trim($_GET['code']) : '';

if ($subject_id <= 0 || $code === '') {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// sanitize input
$code_safe = mysqli_real_escape_string($conn, $code);

$sql = "SELECT id, coupon_code, percentage_discount, expiration, status, subject_id 
        FROM coupons 
        WHERE coupon_code = '{$code_safe}' 
        LIMIT 1";
$res = mysqli_query($conn, $sql);

if (!$res || mysqli_num_rows($res) === 0) {
    echo json_encode(['success' => false, 'message' => 'Coupon not found']);
    exit;
}

$row = mysqli_fetch_assoc($res);

// check status
if ($row['status'] !== 'active') {
    echo json_encode(['success' => false, 'message' => 'Coupon inactive']);
    exit;
}

// check expiry
$now = date('Y-m-d H:i:s');
if (!empty($row['expiration']) && $row['expiration'] < $now) {
    echo json_encode(['success' => false, 'message' => 'Coupon expired']);
    exit;
}

// check subject applicability
$sqlSub = "SELECT id 
           FROM coupons 
           WHERE id = " . (int)$row['id'] . " 
             AND JSON_SEARCH(subject_id, 'one', '{$subject_id}') IS NOT NULL 
           LIMIT 1";
$resSub = mysqli_query($conn, $sqlSub);
if (!$resSub || mysqli_num_rows($resSub) === 0) {
    echo json_encode(['success' => false, 'message' => 'Coupon not valid for this subject']);
    exit;
}

// ✅ Coupon valid
echo json_encode([
    'success' => true,
    'message' => 'Coupon valid',
    'coupon_id' => (int)$row['id'],
    'coupon_code' => $row['coupon_code'],
    'discount_percent' => (float)$row['percentage_discount']
]);
exit;
