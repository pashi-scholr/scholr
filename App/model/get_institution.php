<?php

include_once('../controller/config.php');
$id=$_GET["id"];

$sql = "SELECT * FROM institution WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$index_number=$row["index_number"];
$gender="N/A";

$row1=array($row['id'],$row['full_name'],$row['i_name'],$row['address'],$row['phone'],$row['email'],$row['image_name'],$row['reg_date'],$row['status'],$row['index_number'],$row['document_name'],$gender);
echo json_encode($row1);//MSK-00117 - Ajax Response Json

?>	
