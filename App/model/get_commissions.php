<?php

include_once('../controller/config.php');
$id=$_GET["id"];
$sql = "SELECT * FROM commission_settings WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$row1=array($row['id'],$row['commission_type'],$row['percentage_commission'],$row['base_price'],$row['minutes']);
echo json_encode($row1);//MSK-00106



?>	


