<?php

include_once('../controller/config.php');
$my_index=$_GET["id"];
$sql = "SELECT * FROM affiliator WHERE id='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$email=$row['email'];
$row2=array($row['id'],$row['full_name'],$row['i_name'],$row['gender'],$row['address'],$row['phone'],$row['email'],$row['image_name'],$row['agent']);
echo json_encode($row2);//MSK-00106

?>	