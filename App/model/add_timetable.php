<?php
ob_start();
/*<script>
function createMeeting() {
   let meetingId =  'xxxxyxxx'.replace(/[xy]/g, function(c) {
	   var r = Math.random() * 16 | 0, v = c == 'x' ? r : (r & 0x3 | 0x8);
	   return v.toString(16);
   });
   //console.log("http://"+ window.location.host + "?meetingId="+ meetingId)
   var link= "https://"+ window.location.host + "/app/view/meetings/videosdk2/index.php?meetingId="+ meetingId;
  // document.getElementById("copyInput").value = "http://"+ window.location.host + "/sms/app/view/meetings/videosdk2/index.html?meetingId="+ meetingId;
   
   //console.log("http://"+ window.location.host + "/sms/app/view/meetings/videosdk2/index.html?meetingId="+ meetingId)
   return link;
};

link2= createMeeting();
//	console.log(link2);
// Creating a cookie after the document is ready
/*$(document).ready(function () {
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
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_timetable")){
    $grade_id=1; 
	//dd($_POST);
	$day=$_POST["day"]; 
	$subject_id=$_POST["subject_id"];
	$teacher_id=$_POST["teacher_id"]; 
	$classroom_id=$_POST["classroom_id"];
	$start_time=$_POST["start_time"]; 
	$end_time=$_POST["end_time"]; 
	$time_character="";
    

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
	//$url= urlencode($_COOKIE['linka']."&t=".$subject_id);
	$msg=0;//for alerts

	$minutesDifference=timeDifferenceInMinutes($start_time,$end_time);

//get selected subject minutes
     $get_sub=selectOne('subject',['id'=>$subject_id]);
	 $minutes=$get_sub['sub_duration'];
	 if($get_sub['class_size']==1){
		$booked=0;
	 }else{
		$booked=1;
	 }
	// dd($minutesDifference."".$minutes);
	 if($minutesDifference==$minutes){
	//dd($url);
	$sql1="SELECT * FROM timetable WHERE day='$day' and classroom_id=$classroom_id and end_time > '$start_time' and (start_time <= '$start_time' or start_time < '$end_time' )";
	//dd($sql1);
	$result1=mysqli_query($conn,$sql1);
	
	if(mysqli_num_rows($result1) > 0){//MSK-000143-1 At this time there already have class, in that classroom.
		$msg+=1; 
		
	}else{//MSK-000143-2 
		$idd=1;
		$sql="INSERT INTO timetable (grade_id, day, subject_id,teacher_id,classroom_id,start_time,end_time,time_character,url,booked) 
      VALUES ('".$grade_id."','".$day."','".$subject_id."','".$teacher_id."','".$classroom_id."','".$start_time."','".$end_time."','".$time_character."','".$url."','".$booked."')";
	  
	  	if(mysqli_query($conn,$sql)){
			$msg+=2;  
			//MSK-000143-3 The record has been successfully inserted into the database.
	  	}else{
			$msg+=3;  
			//MSK-000143-4 Connection problem.
	  	}

	}
}else{
	$msg+=4;
}


	if(isset($_POST["do1"])&&($_POST["do1"]=="add_timetable1")){
		
		header("Location: view/timetable.php?do=alert_from_insert&msg=$msg&grade=$grade_id");//MSK-000143-5
		exit;

	}
	
	
	if(isset($_POST["do2"])&&($_POST["do2"]=="add_timetable2")){
		
		header("Location: view/my_timetable2.php?do=alert_from_insert&msg=$msg&grade=$grade_id");//MSK-000143-5
		exit;

	}

}
ob_end_flush();
?>
