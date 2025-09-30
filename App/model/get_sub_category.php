<?php
include_once('../controller/config.php');
$id=$_GET["id"];
$sql = "SELECT * FROM subject_sub_categories WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$row1=array($row['id'],$row['category_id'],$row['sub_category_name']);
echo json_encode($row1);//MSK-00106
?>	


