<?php
include_once('../controller/config.php');
header('Content-Type: application/json');

// Check POST parameters
if (!isset($_POST['coupon_id']) || !isset($_POST['type'])) {
    echo json_encode(['status'=>0, 'message'=>'Invalid request.']);
    exit;
}

$coupon_id = (int) $_POST['coupon_id'];
$type = $_POST['type'];

// Fetch coupon info
$coupon = selectOne('coupons', ['id' => $coupon_id]);
if (!$coupon) {
    echo json_encode(['status'=>0, 'message'=>'Coupon not found.']);
    exit;
}

// Decode assigned subjects
$subject_ids = [];
if(!empty($coupon['subject_id'])){
    $subject_ids = json_decode(str_replace(['{','}'], ['[',']'], $coupon['subject_id']), true);
}

// Fetch subject names
$subjects = [];
if(!empty($subject_ids)){
    $ids_str = implode(',', array_map('intval', $subject_ids));
    $res = mysqli_query($conn, "SELECT name FROM subject WHERE id IN ($ids_str)");
    while($row = mysqli_fetch_assoc($res)){
        $subjects[] = $row['name'];
    }
}
$subject_list = !empty($subjects) ? implode(', ', $subjects) : 'No subjects assigned';

// Prepare message
$share_message = "🎁 Coupon Code: {$coupon['coupon_code']}\nDiscount: {$coupon['percentage_discount']}%\nSubjects: $subject_list\nLearn more: https://app.scholrs.com/scholr/app/view/coupon.php?id={$coupon['id']}";

// Determine recipients
$recipients = [];
if($type === 'all_students'){
    $res = mysqli_query($conn, "SELECT email FROM user WHERE type='Student' AND email != ''");
    while($row = mysqli_fetch_assoc($res)){
        $recipients[] = $row['email'];
    }
} elseif($type === 'enrolled_students'){
    if(!empty($subject_ids)){
        $ids_str = implode(',', array_map('intval', $subject_ids));
        $res = mysqli_query($conn, "
            SELECT DISTINCT u.email 
            FROM course_logs cl
            JOIN user u ON u.index_number = cl.index_number
            WHERE cl.course_id IN ($ids_str) AND u.email != ''
        ");
        while($row = mysqli_fetch_assoc($res)){
            $recipients[] = $row['email'];
        }
    }
} else {
    echo json_encode(['status'=>0, 'message'=>'Invalid type parameter.']);
    exit;
}

if(empty($recipients)){
    echo json_encode(['status'=>0, 'message'=>'No recipients found.']);
    exit;
}

// Send emails using the remote sendMail API
$sentCount = 0;
$username = $coupon['index_number']; // assuming this is the content creator / coupon owner
$generated_code = $share_message;

foreach($recipients as $email){
    $response = sendMail($username, $generated_code, $email, 'coupon'); // 'coupon' type can be used
    $respData = json_decode($response, true);
    if(isset($respData['status']) && $respData['status'] == 1){
        $sentCount++;
    }
}

// Return JSON response
echo json_encode([
    'status' => 1,
    'message' => "Coupon shared successfully with $sentCount recipient(s)."
]);
