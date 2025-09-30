<?php
include('controller/config.php');
if(isset($_POST['do']) && $_POST['do']=="update_educator_report"){
   // dd($_POST);
    $_POST['created_at']=$timestamp;
    $subject=selectOne('subject',['id'=>$_POST['subject']]);
    $_POST['created_by']=$subject['index_number'];
    $student=$_POST['student'];
    $get_student=selectOne('student',['id'=>$student]);
    $s_id=$get_student['id'];
    $subject=$_POST['subject'];
    $id=$_POST['prev_id'];
    unset($_POST['do']);
    unset($_POST['prev_id']);
    //dd($_POST['preview']);
    if($_POST['ratings1']==''){
        $_POST['ratings1']=0;
    }
    if($_POST['ratings2']==''){
        $_POST['ratings2']=0;
    }
    if($_POST['ratings3']==''){
        $_POST['ratings3']=0;
    }
    if($_POST['ratings4']==''){
        $_POST['ratings4']=0;
    }
    if($_POST['ratings5']==''){
        $_POST['ratings5']=0;
    }
    if($_POST['ratings6']==''){
        $_POST['ratings6']=0;
    }
    if($_POST['ratings7']==''){
        $_POST['ratings7']=0;
    }
    $_POST['ratings7']=((int)$_POST['ratings1']+(int)$_POST['ratings2']+(int)$_POST['ratings3']+(int)$_POST['ratings4']+(int)$_POST['ratings5']+(int)$_POST['ratings6'])/6;
    $_POST['ratings7']=round($_POST['ratings7'],0,PHP_ROUND_HALF_DOWN);
    if(isset($_POST['preview']) && $_POST['preview']==""){
        unset($_POST['preview']);
         $done=update('educator_report_preview',$id,$_POST);
       // dd($done);
        if($done){
            //header("Location: view/my_student.php?type=preview_report&std_index=$student&subject=$subject&std_id=$s_id");
            header("Location: view/my_student.php");
        }
    }else{
        unset($_POST['posting']);
        $_POST['status']=1;
        $status=1;
        update('educator_report_preview',$id,$_POST);
        $sql1 = "update course_logs set progress_status='".$status."' where course_id ='".$subject."'";			
        mysqli_query($conn,$sql1);
        $done=update('educator_report_preview',$id,$_POST);
        $student_index=$_POST['student'];
        $get_current_overal_rating_for_student=selectOne('student',['id'=>$student_index]);
        $student_id=$get_current_overal_rating_for_student['id'];
        $ratings_student=$get_current_overal_rating_for_student['ratings'];
        $total_ratings_student=$ratings_student+$_POST['ratings'];
        $rating_increament_student=$get_current_overal_rating_for_student['rate_contribution']+1;
        update('student',$student_id,['ratings'=>$total_ratings_student,'rate_contribution'=>$rating_increament_student]);
        //header("Location: view/my_student.php?type=preview_report&std_index=$student&subject=$subject&std_id=$s_id");
        header("Location: view/my_student.php");
    }
    
   


}
?>