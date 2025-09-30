<?php
include_once('../controller/config.php');
$id=$_GET["id"];
$date=date('Y-m');
$month=$date."-%";
$index_number=$_GET['index_number'];
$sql = "SELECT * FROM subject where index_number=$index_number";
$result=mysqli_query($conn,$sql);
$value=[];
$key=[];
while($row=mysqli_fetch_assoc($result)){
    $key[]=$row['name'];
    $id=$row['id'];
 $sql2="SELECT count(course_id)FROM  course_logs where registerd_at like '$month' and course_id='$id'";
 $result2=mysqli_query($conn,$sql2);
 $row2=mysqli_fetch_assoc($result2);
 $value[]=$row2['count(course_id)'];

 $courses=array_combine($key,$value);
}/*
$courses=count($courses);
$key=[];
$value=[];
if($courses!=3){
    $key[]="NA";
    $value[]=0;
    $courses=array_combine($key,$value);
}
$courses=count($courses);
$key=[];
$value=[];
if($courses!=3){
    $key[]="NA";
    $value[]=0;
    $courses=array_combine($key,$value);
}
$courses=count($courses);
$key=[];
$value=[];
if($courses!=3){
    $key[]="NA";
    $value[]=0;
    $courses=array_combine($key,$value);
}*/
$array=arsort($courses);
//print_r($array);
//dd($courses);
//$courses=arsort($courses);
$slicedArray = array_slice($courses, 0, 3, true);
echo json_encode($slicedArray);//MSK-00106
