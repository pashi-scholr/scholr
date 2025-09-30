<?php
include_once('../controller/config.php');
header('Content-Type: application/json');

// === INPUTS ===
$subject_id   = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
$student_id   = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
$coupon_code  = isset($_GET['coupon_code']) ? trim($_GET['coupon_code']) : '';
$currency     = isset($_GET['currency']) ? $_GET['currency'] : 'USD';
$country = isset($_GET['country']) ? $_GET['country'] : 'South Africa';
if ($subject_id == 0 || $student_id == 0 || $coupon_code == '') {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// === 1. VERIFY COUPON ===
$code_safe = mysqli_real_escape_string($conn, $coupon_code);
$sql = "SELECT id, coupon_code, percentage_discount, expiration, status
        FROM coupons
        WHERE coupon_code = '{$code_safe}'
        LIMIT 1";
$res = mysqli_query($conn, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    echo json_encode(['success' => false, 'message' => 'Coupon not found']);
    exit;
}
$coupon = mysqli_fetch_assoc($res);

// Active?
if ($coupon['status'] != 'active') {
    echo json_encode(['success' => false, 'message' => 'Coupon inactive']);
    exit;
}
// Not expired?
$now = date('Y-m-d H:i:s');
if (!empty($coupon['expiration']) && $coupon['expiration'] < $now) {
    echo json_encode(['success' => false, 'message' => 'Coupon expired']);
    exit;
}

// === 2. SUBJECT PRICE + VAT ===
$get_subject = selectOne('subject', ['id' => $subject_id]);
if (!$get_subject) {
    echo json_encode(['success' => false, 'message' => 'Subject not found']);
    exit;
}
$teacher_id       = $get_subject['index_number'];
$subject_currency = $get_subject['currency'];
$base_price       = $get_subject['price'];

// Currency conversion
$get_exchange_rate = selectOne('currency', ['currency_code' => $subject_currency]);
$subject_rate = $get_exchange_rate['currency_rate'];

$get_currency_rate = selectOne('currency', ['currency_code' => $currency]);
$target_rate = $get_currency_rate['currency_rate'];

$amount_without_tax = round($base_price * ($target_rate / $subject_rate), 2);

// VAT lookup
$vat_rate = 0;
$NotExempted = "no";
$get_country = selectOne('countries_vat', ['country_name' => $country ?? 'South Africa']);
if (!empty($get_country)) {
    $vat_rate = $get_country['vat_rate'];
    $NotExempted = $get_country['vat_on_digital_education'];
}

$vat_amount = ($NotExempted == "Yes") ? ($amount_without_tax * ($vat_rate / 100)) : 0;
$amount_with_vat = $amount_without_tax + $vat_amount;

// === 3. CALCULATE TIER COMMISSION ===
// Count lessons per week for teacher
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$totalLessons = 0;
foreach ($days as $day) {
    $rows = selectAll('timetable', ['teacher_id' => $teacher_id, 'day' => $day]);
    $totalLessons += count($rows);
}

// Find matching tier
$check_tier = selectOne('incentive_tiers', ['total_lessons' => $totalLessons]);
if (!empty($check_tier)) {
    $commission = $check_tier['percentage_commission']; // EduBridges %
} else {
    $get_all_tiers = selectAll('incentive_tiers');
    $lesson_array = [];
    foreach ($get_all_tiers as $t) {
        $lesson_array[] = $t['total_lessons'];
    }
    $lesson_array[] = 0;
    sort($lesson_array);

    // Nearest round down
    $nearest = 0;
    foreach ($lesson_array as $val) {
        if ($val <= $totalLessons) {
            $nearest = $val;
        }
    }

    if ($nearest == 0) {
        $get_commission = selectOne('commission_settings', ['commission_type' => 'Courses', 'currency' => $currency]);
        $commission = $get_commission['percentage_commission'];
    } else {
        $check_tier2 = selectOne('incentive_tiers', ['total_lessons' => $nearest]);
        $commission = $check_tier2['percentage_commission'];
    }
}

// Teacher commission = 100 - EduBridges %
$teacher_commission_rate = 100 - $commission;
$teacher_commission_value = ($teacher_commission_rate / 100) * $amount_without_tax;

// === 4. APPLY COUPON (on raw teacher commission before affiliates) ===
$coupon_discount = ($coupon['percentage_discount'] / 100) * $teacher_commission_value;

// Final payable = total (with VAT) - discount
$final_payable = $amount_with_vat - $coupon_discount;

// === 5. RETURN JSON ===
echo json_encode([
    'success' => true,
    'message' => 'Coupon applied to creator commission',
    'subject_id' => $subject_id,
    'teacher_id' => $teacher_id,
    'amount_without_tax' => $amount_without_tax,
    'vat_amount' => $vat_amount,
    'amount_with_vat' => $amount_with_vat,
    'teacher_commission_rate' => $teacher_commission_rate,
    'teacher_commission_value' => $teacher_commission_value,
    'coupon_percentage' => (float)$coupon['percentage_discount'],
    'coupon_discount' => $coupon_discount,
    'final_payable' => $final_payable,
    'currency' => $currency
]);
exit;
