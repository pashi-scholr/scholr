<?php
include_once('../controller/config.php');

$group_name = $_POST['group_name'];
$created_by = $_POST['created_by'];
$students = $_POST['students'] ?? [];

$sql = "INSERT INTO chat_groups (group_name, created_by) VALUES ('$group_name', '$created_by')";
mysqli_query($conn, $sql);
$group_id = mysqli_insert_id($conn);

// Insert group creator too
array_push($students, $created_by);

// Add members
foreach($students as $student_index){
    $stmt = "INSERT INTO chat_group_members (group_id, student_index,user_type,status) VALUES ('$group_id', '$student_index','Student','Active')";
    mysqli_query($conn, $stmt);
}
$msg=2;

// Redirect back or show a success message
header("Location: ../view/my_friends1.php?do=$msg");
