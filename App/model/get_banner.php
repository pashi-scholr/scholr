<?php
include_once('../controller/config.php');

$id=$_GET["id"];
$sql = "SELECT * FROM banner WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$res=array($row['id'],$row['name'],$row['image'],$row['video'],$row['status'],$row['created_by'],$row['hyper_link']);
echo json_encode($res);//MSK-00106
?>	