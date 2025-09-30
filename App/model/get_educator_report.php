<?php

include_once('../controller/config.php');
$id=$_GET["id"];
$grade=$_GET["course_id"];
$sql = "SELECT * FROM educator_report_preview WHERE student=$id and subject=$grade";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$sql1 = "SELECT * FROM student WHERE id=$id";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$get_course=selectOne('subject',['id'=>$grade]);
$date=date("j F Y",strtotime($row['created_at']));
$ratingArray=array($row['ratings1'],$row['ratings2'],$row['ratings2'],$row['ratings3'],$row['ratings4'],$row['ratings5'],$row['ratings6'],$row['ratings7']);
$subject_level="N/A";
$row1=array($row1['id'],$row1['full_name'],$row1['i_name'],$row1['address'],$row1['gender'],$row1['phone'],$row1['image_name'],$row1['email'],$get_course['name'],$subject_level,$row['id'],$row['attendance_comment'],$row['concept_comment'],$row['practical_comment'],$row['problem_solving_comment'],$row['communication_comment'],$row['positive_feedback'],$row['behavior_comment'],$row['additional_notes_comment'],$row['overall_comment'],$row['focus_areas'],$row['goals_of_improvement_comment'],$date,$ratingArray,$row['areas_of_improvement'],$row['recommendation_comment'],$row['ratings1'],$row['ratings2'],$row['ratings2'],$row['ratings3'],$row['ratings4'],$row['ratings5'],$row['ratings6'],$row['ratings7'],$row['status']);
echo json_encode($row1);//MSK-00117 

?>