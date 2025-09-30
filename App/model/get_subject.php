<?php
include_once('../controller/config.php');

$id=$_GET["id"];
$sql = "SELECT * FROM subject WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

//check for reviews
$sql1 = "SELECT sum(ratings) as total_ratings FROM user_feedback WHERE course_id=$id and type='feedback'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
if(empty($row1)){
$row1['total_ratings']=0;
}


$sql2 = "SELECT count(id) as total_reviews FROM user_feedback WHERE course_id=$id and type='feedback'";
$result2=mysqli_query($conn,$sql2);
$row2=mysqli_fetch_assoc($result2);
if(empty($row2)){
$row2['total_reviews']=0;
}

$sql3 = "SELECT teacher.image_name as image_n,teacher.education as educations, teacher.full_name as t_name,teacher.introduction_video as t_video FROM subject join teacher on subject.index_number=teacher.index_number WHERE subject.id=$id";
$result3=mysqli_query($conn,$sql3);
$row3=mysqli_fetch_assoc($result3);
if(empty($row3)){
$row3['educations']="";
$row3['image_n']="";
}
$class=$row['class_size'];
 $sql4=selectOne('class_size',['id'=>$class]);
 $class_size=$sql4['class_name'];
//$getAllPromotions=selectAll('promotion_type');
//PAYFAST AMOUNT AFTER TAX
/*if($row['currency']=='ZAR'){
    $tax_percentage=$company_details['percentage_vat'];
    $tax_value=$row['price']*($tax_percentage/100);
    $amount_with_tax=$row['price']+$tax_value;
    $row['price']=$amount_with_tax;
    $amount_with_currency=$row['currency']." ".$amount_with_tax;
}else{
    $amount_with_currency=$row['currency']." ".$row['price'];
}*/
if($row['course_type']=="Self-Paced"){
    $row['course_slots']="";
    $row['course_months']="Lifetime Access";
    $row['course_lessons']="N/A";
    $row['scheduled_date']="Instant";
    $row['course_frequency']="Self-Paced";
}
$amount_with_currency=$row['currency']." ".$row['price'];
$get_exchange_rate=selectOne('currency',['currency_code'=>$row['currency']]);
$orginal_rate=$get_exchange_rate['currency_rate'];
$course_description='ID-'.$row['id'].'-'.$row['index_number'];
if(empty($row3['t_video'])){
    $row3['t_video']="../uploads/replace_video.mp4";
}
$res=array($row['id'],$row['name'],$row['description'],$row['image'],$row['video'],$row['book'],$row['price'],$row['status'],$row['index_number'],$row['currency'],$amount_with_currency,$course_description,$row1['total_ratings'],$row2['total_reviews'],$row3['image_n'],$row3['educations'],$class_size,$row['subject_sub_category'],$row3['t_name'],$row3['t_video'],$orginal_rate,$row['sub_duration'],$row['scheduled_date'],$row['course_slots'],$row['course_months'],$row['course_lessons'],$row['scheduled_enddate'],$row['course_frequency']);
// after $res array is built, add coupon lookup
// Look for active coupons where the subject id appears in the JSON subject_ids
$coupon_available = "No";
$coupon_code = "";
$coupon_percent = 0;
$coupon_id = 0;

// sanitize $id (int)
$subject_id = (int)$id;
$sql_coupon = "SELECT id, coupon_code, percentage_discount, expiration, status 
               FROM coupons 
               WHERE status='active' 
               AND JSON_SEARCH(subject_id, 'one', '{$subject_id}') IS NOT NULL
               AND expiration >= NOW()
               LIMIT 1";
$result_coupon = mysqli_query($conn, $sql_coupon);
if ($result_coupon && mysqli_num_rows($result_coupon) > 0) {
    $row_coupon = mysqli_fetch_assoc($result_coupon);
    $coupon_available = "Yes";
    $coupon_code = $row_coupon['coupon_code'];
    $coupon_percent = (float)$row_coupon['percentage_discount'];
    $coupon_id = (int)$row_coupon['id'];
}

// append coupon info to the response
$res[] = $coupon_available;
$res[] = $coupon_code;
$res[] = $coupon_percent;
$res[] = $coupon_id;

echo json_encode($res);//MSK-00106








