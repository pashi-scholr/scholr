<?php

include_once('../controller/config.php');
$id=$_GET["id"];
$sql = "SELECT * FROM booking_logs WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

//get actual type and type id for booking
if($row['type']==1){
    $get_type=selectOne('venue',['id'=>$row['type_id']]);
    $name=$get_type['name'];
    $address=$get_type['venue_address'];

}elseif($row['type']==2){
    $get_type=selectOne('classroom',['id'=>$row['type_id']]);
    $name=$get_type['name'];
    $address=$get_type['name'];
}

$row1=array($row['id'],$name,$address,$row['start_date'],$row['end_date'],$row['status'],$row['index_number'],$row['transaction_id'],$row['qr_image_name']);
echo json_encode($row1);//MSK-00106

