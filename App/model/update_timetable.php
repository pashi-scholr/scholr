<?php ob_start();
/*<script>
	         function createMeeting() {
                let meetingId =  'xxxxyxxx'.replace(/[xy]/g, function(c) {
                    var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
                    return v.toString(16);
                });
                //console.log("http://"+ window.location.host + "?meetingId="+ meetingId)
				var link= "https://"+ window.location.host + "/scholr/app/view/meetings/videosdk2/index.php?meetingId="+ meetingId;
               // document.getElementById("copyInput").value = "http://"+ window.location.host + "/sms/app/view/meetings/videosdk2/index.html?meetingId="+ meetingId;
				
				//console.log("http://"+ window.location.host + "/sms/app/view/meetings/videosdk2/index.html?meetingId="+ meetingId)
				return link;
          };

    link2= createMeeting();
	console.log(link2);
		  // Creating a cookie after the document is ready
$(document).ready(function () {
    createCookie("linka", link2, "2");
});
createCookie("linka", link2, "1");
// Function to create the cookie 
function createCookie(name, value, days) {
    let expires;

    if (days) {
        let date = new Date();
        date.setTime(date.getTime() + (days * 1 * 60 * 60 * 1000));
        expires = "; expires=" + date.toGMTString();
    }
    else {
        expires = "";
    }

    document.cookie = escape(name) + "=" +
        escape(value) + expires + "; path=/";
}
</script>*/
?>
<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="update_timetable")){
//dd($_POST);
	$id=$_POST["id"];
	$grade=$_POST["grade"]; 
	$day=$_POST["day"]; 
	$subject_id=$_POST["subject_id"];
	$teacher_id=$_POST["teacher_id"]; 
	$classroom_id=$_POST["classroom_id"];
	$start_time=$_POST["start_time"]; 
	$end_time=$_POST["end_time"]; 
	//$url= urlencode($_COOKIE['linka']."&t=".$subject_id);

	
	function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
	
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[random_int(0, $charactersLength - 1)];
		}
	
		return $randomString;
	}
	$meeting_id=generateRandomString(8);
	$url="https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;
	$msg=0;//for alerts
	$minutesDifference=timeDifferenceInMinutes($start_time,$end_time);

//get selected subject minutes
     $get_sub=selectOne('subject',['id'=>$subject_id]);
	 $minutes=$get_sub['sub_duration'];
	 if($minutesDifference==$minutes){
	$sql1="SELECT * FROM timetable WHERE day='$day' and classroom_id=$classroom_id and start_time='$start_time'";
	//dd($sql1);
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$id1=$row1['id'];
	$subject_id1=$row1['subject_id'];
	$teacher_id1=$row1['teacher_id'];
	$end_time1=$row1['end_time'];
	
	if($id == $id1){//MSK-000143-U-1
		if($end_time == $end_time1){//MSK-000143-U-2
			if($subject_id != $subject_id1 || $teacher_id != $teacher_id1 ){//MSK-000143-U-3
				$sql="update timetable set subject_id='".$subject_id."', teacher_id='".$teacher_id."',url='".$url."' where id='$id'";
      
	  				if(mysqli_query($conn,$sql)){
						$msg+=1; 
						//MSK-000143-U-4 The record has been successfully updated in the database.
	  				}else{
						$msg+=2;
						//MSK-000143-U-5  Connection problem
	  				}
				
			}else{
				$msg+=3; 
				//MSK-000143-U-6 You didn't make any changes.:D
			}

		}else{//MSK-000143-U-7
			
			$sql2="SELECT * FROM timetable WHERE day='$day' and classroom_id=$classroom_id and end_time > '$start_time' and (start_time <= '$start_time' or start_time<'$end_time') and id!=$id";
		$result2=mysqli_query($conn,$sql2);
		
			if(mysqli_num_rows($result2) > 0){
				$msg+=4; 
				//MSK-000143-U-8 At this time there already have class, in that classroom.
			}else{
				//MSK-000143-U-9
				$sql="update timetable set subject_id='".$subject_id."',teacher_id='".$teacher_id."',end_time='".$end_time."',url='".$url."' where id='$id'";
      
	  			if(mysqli_query($conn,$sql)){
					$msg+=1;  
					//MSK-000143-U-10 The record has been successfully updated in the database.
	  			}else{
					$msg+=2; 
					//MSK-000143-U-11 Connection problem.
	  			}

			}
			
		}
		
	}else{//MSK-000143-U-12
		
		$sql2="SELECT * FROM timetable WHERE day='$day' and classroom_id=$classroom_id and end_time > '$start_time' and (start_time <= '$start_time' or start_time<'$end_time') and id!=$id";
		$result2=mysqli_query($conn,$sql2);
		
		if(mysqli_num_rows($result2) > 0){
			$msg+=4; 
			//MSK-000143-U-13 At this time there already have class, in that classroom.
		}else{
			//MSK-000143-U-14
			$sql="update timetable set day='".$day."', subject_id='".$subject_id."',teacher_id='".$teacher_id."',classroom_id='".$classroom_id."',start_time='".$start_time."',end_time='".$end_time."' ,url='".$url."' where id='$id'";
      
	  		if(mysqli_query($conn,$sql)){
				$msg+=1;  
				//MSK-000143-U-15 The record has been successfully updated in the database.
	  		}else{
				$msg+=2; 
				//MSK-000143-U-16 Connection problem.
	  		}

		}
		
	}
}else{
	$msg+=5;
}
	if(isset($_POST["do1"])&&($_POST["do1"]=="update_timetable1")){
		header("Location: view/timetable.php?do=alert_from_update&msg=$msg&grade=$grade");//MSK-000143-U-17
	}
	
	if(isset($_POST["do2"])&&($_POST["do2"]=="update_timetable2")){
		header("Location: view/my_timetable2.php?do=alert_from_update&msg=$msg");//MSK-000143-U-17
	}

}
?>

