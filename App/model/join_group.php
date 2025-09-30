<?php
include_once('../controller/config.php');
$group_id = $_GET['group_id'];
$student = $_GET['student'];
 $get_user=selectOne('user',['index_number'=>$student]);
 $user_type=$get_user['type'];

$sql = "INSERT INTO chat_group_members (group_id, student_index,status,user_type) VALUES ('$group_id', '$student','Active','$user_type')";
mysqli_query($conn, $sql);
//dd($sql);
header("Location: ../view/my_friends1.php?group_id=$group_id");
