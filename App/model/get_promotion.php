<?php

include_once('../controller/config.php');
$id=$_GET["id"];
$sql = "SELECT * FROM promotion_type WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$row1=array($row['id'],$row['name'],$row['description'],$row['price']);
echo json_encode($row1);//MSK-00106



?>	


