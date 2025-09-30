<?php
include_once('../controller/config.php');
$group_id = $_GET['group_id'];
$student = $_GET['student'];

$sql = "DELETE FROM chat_group_members where student_index='$student' and group_id='$group_id'";
mysqli_query($conn, $sql);
//dd($sql);
header("Location: ../view/my_friends1.php?group_id=$group_id");