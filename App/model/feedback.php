<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_feedback")){
	$feedback=$_POST["feedback"]; 
    $index_number=$_POST["user_id"];
    $course_id=$_POST['course_id'];
    $_POST['type']="feedback";
    $_POST['created_at']=$timestamp;
   // $_POST['index_number'];//$_SESSION["index_number"]; to change with nemunhu ari logged in
    unset($_POST['do']);
    $get_subject_id=selectOne('course_logs',['id'=>$course_id]);
    $sub_id=$get_subject_id['course_id'];
    $get_current_overal_rating=selectOne('subject',['id'=>$sub_id]);
    $ratings_subject=$get_current_overal_rating['ratings'];
    $total_ratings_subject=$ratings_subject+$_POST['ratings'];
    $rating_increament_subject=$get_current_overal_rating['rate_contribution']+1;

    $teacher_index=$get_current_overal_rating['index_number'];
    $get_current_overal_rating_for_teacher=selectOne('teacher',['index_number'=>$teacher_index]);
    $teacher_id=$get_current_overal_rating_for_teacher['id'];
    $ratings_teacher=$get_current_overal_rating_for_teacher['ratings'];
    $total_ratings_teacher=$ratings_teacher+$_POST['ratings'];
    $rating_increament_teacher=$get_current_overal_rating_for_teacher['rate_contribution']+1;
    //dd($_POST);
	$sql=selectOne('user_feedback',['user_id'=>$index_number,'course_id'=>$course_id,'type'=>'feedback']);
    $msg=0;//for alerts
   // dd($sql);
	if(!empty($sql)){
       $id=$sql['id'];
       $done=update('user_feedback',$id,$_POST);
       if($done){
        $msg+=2;  
        //MSK-000143-3 The record has been successfully inserted into the database.
      }else{
        $msg+=3;  
        //MSK-000143-4 Connection problem.	
      }
    }else{
        $done=create('user_feedback',$_POST);
        update('subject',$sub_id,['ratings'=>$total_ratings_subject,'rate_contribution'=>$rating_increament_subject]);
        update('teacher',$teacher_id,['ratings'=>$total_ratings_teacher,'rate_contribution'=>$rating_increament_teacher]);
        if($done){
            $msg+=2;  
            //MSK-000143-3 The record has been successfully inserted into the database.
          }else{
            $msg+=3;  
            //MSK-000143-4 Connection problem.	
          }
    }
header("Location: view/my_subject.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
}

include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_report")){
	$feedback=$_POST["report"]; 
    $index_number=$_POST["user_id"];
    $course_id=$_POST['course_id2'];
    $_POST['course_id']= $course_id;
    $_POST['type']="report";
    $p1="";
    $p2="";
    $p3="";
    $p4="";
    $p5="";
    if(isset($_POST['p1'])){
      $p1=$_POST['p1'];
    }
    if(isset($_POST['p2'])){
      $p2=$_POST['p2'];
    }   if(isset($_POST['p3'])){
      $p3=$_POST['p3'];
    }   if(isset($_POST['p4'])){
      $p4=$_POST['p4'];
    }   if(isset($_POST['p5'])){
      $p5=$_POST['p5'];
    }
    unset($_POST['p1']);
    unset($_POST['course_id2']);
    unset($_POST['p2']);
    unset($_POST['p3']);
    unset($_POST['p4']);
    unset($_POST['p5']);
    $month1=date('F');
    $year=date('Y');
    $date=date("Y-m-d");
    $message="Student with index- ".$index_number." has made a course report";
    $_POST['created_at']=$timestamp;
   // $_POST['index_number'];//$_SESSION["index_number"]; to change with nemunhu ari logged in
    unset($_POST['do']);
  // dd($_POST);
	$sql=selectOne('user_feedback',['user_id'=>$index_number,'course_id'=>$course_id,'type'=>'report']);
    $msg=0;//for alerts
	if(!empty($sql)){
       $id=$sql['id'];
       $done=update('user_feedback',$id,$_POST);
       if($done){
        $msg+=2;  
        //MSK-000143-3 The record has been successfully inserted into the database.
      }else{
        $msg+=3;  
        //MSK-000143-4 Connection problem.	
      }
    }else{
        $done=create('user_feedback',$_POST);
        $last_id=$done;
        $point_feedback=array('report_id'=>$last_id,'p1'=>$p1,'p2'=>$p2,'p3'=>$p3,'p4'=>$p4,'p5'=>$p5,'created_at'=>$timestamp);
        create('report_points',$point_feedback);
        $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','Course-Report',0,'user_feedback',0,'".$year."','".$month1."','".$date."')";
                mysqli_query($conn,$sql1);
        //dd($point_feedback);
        if($done){
            $msg+=2;  
            //MSK-000143-3 The record has been successfully inserted into the database.
          }else{
            $msg+=3;  
            //MSK-000143-4 Connection problem.	
          }
    }
header("Location: view/my_subject.php?do=alert_from_insert&msg=$msg");//MSK-000143-5
}
?>
