<?php
include_once('../controller/config.php');
$id=$_GET["id"];

$sql = "SELECT * FROM user WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$get_user=selectOne('user_permissions',['user_id'=>$id]);

$row1=array($row['id'],$row['type']);
echo json_encode($row1);//MSK-00117 - Ajax Response Json

