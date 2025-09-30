<?php
include_once('../controller/config.php');

$teacher_id = $_GET['teacher_id'];
$currency   = $_GET['currency'];
$amount_without_tax = $_GET['amount'];

// 1. Count lessons to determine tier commission
$countMonday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Monday']));
$countTuesday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Tuesday']));
$countWednesday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Wednesday']));
$countThursday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Thursday']));
$countFriday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Friday']));
$countSaturday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Saturday']));
$countSunday = count(selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Sunday']));

$totalLessons = $countMonday + $countTuesday + $countWednesday + $countThursday + $countFriday + $countSaturday + $countSunday;

// 2. Get incentive tier commission
$check_tier = selectOne('incentive_tiers',['total_lessons'=>$totalLessons]);
if(!empty($check_tier)){
    $commission = $check_tier['percentage_commission'];
}else{
    $get_all_tiers = selectAll('incentive_tiers');
    $nearest = 0;
    foreach($get_all_tiers as $all){
        if($all['total_lessons'] <= $totalLessons) $nearest = $all['total_lessons'];
    }
    if($nearest > 0){
        $check_tier2 = selectOne('incentive_tiers',['total_lessons'=>$nearest]);
        $commission = $check_tier2['percentage_commission'];
    }else{
        $get_commission = selectOne('commission_settings',['commission_type'=>'Courses','currency'=>$currency]);
        $commission = $get_commission['percentage_commission'];
    }
}

// 3. Teacher commission (base, before coupon)
$teachers_commission_rate = 100 - $commission;
$teachers_commission_value = ($teachers_commission_rate/100) * $amount_without_tax;

$res = array(
    'platform_commission' => $commission,
    'teacher_commission_rate' => $teachers_commission_rate,
    'teacher_commission_value' => $teachers_commission_value
);

echo json_encode($res);
