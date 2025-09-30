<?php
include_once('../controller/config.php');
$my_index=$_GET["my_index"];

$sql = "SELECT * FROM student WHERE index_number='$my_index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$email=$row['email'];

$sql1="SELECT * FROM user WHERE email='$email'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);

$get_parent=selectAll('parents');
$g_name="";
$g_email="";
foreach($get_parent as $row2){
	$array_my_son=$row2['my_son_index'];
	$array_my_son=explode(',',$array_my_son);
	
	if(in_array($my_index,$array_my_son)){
$g_name=$row2['i_name'];
$g_address=$row2['address'];
$g_phone=$row2['phone'];
$g_email=$row2['email'];
		break;
	}
}
if(empty($g_name) && empty($g_email)){
	$row2=selectOne('parents',['my_son_index'=>1]);
	$g_name=$row2['i_name'];
	$g_address=$row2['address'];
	$g_phone=$row2['phone'];
	$g_email=$row2['email'];
}
/*$sql2="SELECT * FROM parents WHERE my_son_index='$my_index'";
$result2=mysqli_query($conn,$sql2);
$row2=mysqli_fetch_assoc($result2);
*/
$res=array($row['id'],$row['full_name'],$row['i_name'],$row['gender'],$row['address'],$row['phone'],$row['email'],$row['image_name'],$g_name,$g_address,$g_phone,$g_email,$row1['email'],$row1['password'],$my_index);

echo json_encode($res);//MSK-00106



?>	