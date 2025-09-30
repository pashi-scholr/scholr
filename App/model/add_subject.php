<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add_subject")){
foreach ($_POST as $key => $value) {
    if ($key === 'description') {
        // Keep CKEditor HTML, only escape for SQL
        $_POST[$key] = mysqli_real_escape_string($conn, $value);
    } else {
        if (is_array($value)) {
            $_POST[$key] = array_map(function($item) use ($conn) {
                $item = mysqli_real_escape_string($conn, $item);
                return preg_replace('/[<>{}[\]()]/', '', $item); // keep your old rule
            }, $value);
        } else {
            $_POST[$key] = mysqli_real_escape_string($conn, $value);
            $_POST[$key] = preg_replace('/[<>{}[\]()]/', '', $_POST[$key]); 
        }
    }
}

//
	$name=$_POST["name"]; 
	unset($_POST['do']);
	//get duration
	$duration=0;
	if(!isset($_POST['class_size'])){
		$_POST['class_size']=4;
	}
	//dd($_POST);
	if(isset($_POST['consultation'])){
$get_durations=selectOne('base_prices',['amount'=>$_POST['course_duration']]);
$duration=$get_durations['minutes'];
	}else{
$get_durations=selectOne('base_prices',['amount'=>$_POST['course_duration']]);
$duration=$get_durations['minutes'];
	}
	

	if(!isset($_POST['day1_location'])){
    $_POST['day1_location']=0;
	$_POST['day2_location']=0;
	$_POST['day3_location']=0;
	$_POST['day4_location']=0;
	$_POST['day5_location']=0;
	$_POST['day6_location']=0;
	$_POST['day7_location']=0;
	}
$givenDate = $_POST['scheduled_date'];
if(empty($givenDate)){
	$givenDate=date('Y-m-d');
	$_POST['scheduled_date']=$givenDate;
} // your starting date
if($_POST['course_months']==0){
$monthsToAdd=240; // add 3 months
}else{
$monthsToAdd=$_POST['course_months']; // add 3 months
}

$newDate = strtotime("+$monthsToAdd months", strtotime($givenDate));
// Format the result
$schduled_enddate = date("Y-m-d", $newDate);
//dd($_POST);
	$sql1="SELECT * FROM subject_preview where name='$name'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	$get_course_creator_type=selectOne('user',['index_number'=>$_POST['index_number']]);
	$owner="private";
	if($get_course_creator_type['type']=="Admin"){
		$owner="edubridge";
	}
	$owner2=$_POST['owner'];
	$name1=$row1['name'];
	$msg=0;//for alerts
	//dd($name);
	if($name == $name1){
		$msg+=1;
		//MSK-000143-1 The Subject name is duplicated.;	
	}else{
         function clean_filename($filename) {
    // Remove spaces, special symbols except underscores, dashes, and dots
    return preg_replace('/[^a-zA-Z0-9_\.-]/', '', $filename);
}




		//image file
		$target_dir = "uploads/";
		$name = clean_filename(basename($_FILES["image"]["name"]));
		$size = $_FILES["image"]["size"];
		$type = $_FILES["image"]["type"];
		$tmpname = $_FILES["image"]["tmp_name"];
	
		$max = 31457280;
		$extention = strtolower(pathinfo($name,PATHINFO_EXTENSION));
		$filename = date("Ymjhis")."_".$name;

		/**$safe_filename = preg_replace('/[^a-zA-Z0-9-_]/', '_', $name); // sanitize
		$extention = strtolower(pathinfo($name,PATHINFO_EXTENSION));
		$filename = date("Ymjhis")."_".$safe_filename.".".$extention; */

			
	//video file
$name1 = clean_filename(basename($_FILES["video"]["name"]));
	$size1 = $_FILES["video"]["size"];
	$type1 = $_FILES["video"]["type"];
	$tmpname1 = $_FILES["video"]["tmp_name"];

	$max1 = 31457280;
	$extention1 = strtolower(pathinfo($name1,PATHINFO_EXTENSION));
	$filename1 = date("Ymjhis")."_".$name1."_".random_int(1000,9999);

	//video file
$name2 = clean_filename(basename($_FILES["book"]["name"]));
	$size2 = $_FILES["book"]["size"];
	$type2 = $_FILES["book"]["type"];
	$tmpname2 = $_FILES["book"]["tmp_name"];
//	dd($_FILES);

	$max2 = 31457280;
	$extention2 = strtolower(pathinfo($name2,PATHINFO_EXTENSION));
	$filename2 = date("Ymjhis")."_".$name2."_".random_int(1000,9999);
	$video_name=$filename1."_".$name1;
$video_name = str_replace(" ", "_", $video_name);
$book_name=$filename2."_".$name2;
$book_name = str_replace(" ", "_", $book_name);
	$msg=0;//for alerts 
	$v_msg=0;//for alerts
	$b_msg=0;//for alerts
	$image_path =  $target_dir.$filename;
	$video_path =  "";
	$e_book_path =  "";
	//dd($image_path);
$one='';
	if(($extention!="jpg" || $extention!="jpeg" || $extention!="png") && $size > $max && !empty($_FILES["image"]["name"])){

	}/*
	if($extention2 == "pdf" && !empty($_FILES['book']["name"])){
		$book_upload= media_uploads($tmpname2,	$book_name);
		if($book_upload['success']){
			$e_book_path=$book_upload['blob_url'];
		}else{
			$error="Could not upload book";
		}
	   $one=[1];
	}
     if($extention1 == "mp4" && !empty($_FILES['video']["name"])){
		$video_upload= media_uploads($tmpname1,	$video_name);
		$video_path=$video_upload['blob_url'];
		$one[2];
	 }*/
	$video_urls = [];
$book_urls = [];

// Handle multiple videos
if (!empty($_FILES['videos']) && !empty($_POST['video_titles'])) {
    for ($i = 0; $i < count($_FILES['videos']['name']); $i++) {
        $v_name = $_FILES['videos']['name'][$i];
        $v_tmp = $_FILES['videos']['tmp_name'][$i];
        $v_size = $_FILES['videos']['size'][$i];
        $v_ext = strtolower(pathinfo($v_name, PATHINFO_EXTENSION));

        $title = $_POST['video_titles'][$i] ?? 'video';
        $safe_title = preg_replace('/[^a-zA-Z0-9-_]/', '_', $title); // sanitize
        $final_name = date("Ymjhis") . "_video_" . $safe_title . "_" . random_int(1000, 9999) . "." . $v_ext;

        if ($v_ext === "mp4" && $v_size <= 314572800) {
           $upload = media_uploads($v_tmp, $final_name);
            if ($upload['success']) {
                $video_urls[] = $upload['blob_url'];
				
            }
			$one=[1];
        }
    }
}

// Handle multiple documents/books
if (!empty($_FILES['documents']) && !empty($_POST['document_titles'])) {
    for ($i = 0; $i < count($_FILES['documents']['name']); $i++) {
        $b_name = $_FILES['documents']['name'][$i];
        $b_tmp = $_FILES['documents']['tmp_name'][$i];
        $b_size = $_FILES['documents']['size'][$i];
        $b_ext = strtolower(pathinfo($b_name, PATHINFO_EXTENSION));

        $title = $_POST['document_titles'][$i] ?? 'document';
        $safe_title = preg_replace('/[^a-zA-Z0-9-_]/', '_', $title); // sanitize
        $final_name = date("Ymjhis") . "_document_" . $safe_title . "_" . random_int(1000, 9999) . "." . $b_ext;

        if (($b_ext === "pdf" || $b_ext==="ppt" || $b_ext==="pptx") && $b_size <= 314572800) {
            $upload = media_uploads($b_tmp, $final_name);
            if ($upload['success']) {
                $book_urls[] = $upload['blob_url'];
				
            }
			$one=[2];
        }
    }
}

// 3. Handle ZIP extraction (both docs and videos from ZIP)
//dd($_FILES);
$zip_inputs = [
    'zip_videos' => ['mp4', 'mov', 'avi'],
    'zip_documents' => ['pdf', 'ppt', 'pptx']
];

foreach ($zip_inputs as $input_name => $allowed_extensions) {
    if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {
        $zipTmpPath = $_FILES[$input_name]['tmp_name'];
        $zip = new ZipArchive;

        if ($zip->open($zipTmpPath) === TRUE) {
            $extractPath = 'temp_zip/' . uniqid($input_name . '_', true);
            mkdir($extractPath, 0777, true);
            $zip->extractTo($extractPath);
            $zip->close();

            $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($extractPath));
            foreach ($rii as $file) {
                if ($file->isDir()) continue;

                $fullPath = $file->getPathname();
                $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                $basename = basename($fullPath);

                // === Begin normalization of filename ===

                // Replace spaces with underscores
                $cleanName = preg_replace('/\s+/', '_', pathinfo($basename, PATHINFO_FILENAME));

                // Append unique number
                $uniqueSuffix = '_' . uniqid();
                $newBaseName = $cleanName . $uniqueSuffix . '.' . $ext;

                // Rename the file to reflect the clean name
                $newFullPath = dirname($fullPath) . DIRECTORY_SEPARATOR . $newBaseName;
                rename($fullPath, $newFullPath);

                // Upload to blob
                $upload = media_uploads($newFullPath, $newBaseName);

                if (in_array($ext, ['mp4', 'mov', 'avi'])) {
                    $video_urls[] = $upload['blob_url'];
                } elseif (in_array($ext, ['pdf', 'ppt', 'pptx'])) {
                    $book_urls[] = $upload['blob_url'];
                }
                // === End normalization ===
            }
        } else {
            $errors[] = "Failed to open ZIP file: $input_name";
        }
    }
}


    // dd($one." video-".json_encode($video_urls)." documents-".json_encode($book_urls));
	 //if($_POST['course_type']=="Instant"){
	 if($upload['success']){
		//dd($video_name);
		//dd($video_path."".);
		if($upload['success'] && move_uploaded_file($tmpname, $image_path)){				
			//MSK-000143-5

                 $array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'class_size'=>$_POST['class_size'],'video'=>json_encode($video_urls),'image'=>$image_path,'book'  => json_encode($book_urls),'status'=>0,'price'=>$_POST['price'],'currency'=>$_POST['currency'],'course_type'=>$_POST['course_type'],'created_at'=>$timestamp,'subject_owner'=>$owner,'subject_sub_category'=>$_POST['subject_sub_category'],'sub_duration'=>$duration,'owner'=>$owner2,'scheduled_date'=>$_POST['scheduled_date'],'course_lessons'=>$_POST['course_lessons'],'course_slots'=>$_POST['course_slots'],'course_frequency'=>$_POST['course_frequency'],'scheduled_enddate'=>$schduled_enddate,'course_months'=>$_POST['course_months']);
				 		//MSK-000143-2
		$sql=create('subject_preview',$array);
		$subject_id= $conn->insert_id;
		if($sql){
			//Now create a timetable
			if (!empty($_POST['auto_timetable_data'])) {
				
    
				$timeslots = '"title":"Lesson","date":"2025-09-30","start":"09:25:00","end":null,"title":"Lesson","date":"2025-09-29","start":"23:26:00","end":"00:26:00"';

// Step 1: Split by "title" (since each slot starts there)
$parts = preg_split('/"title":/', $timeslots, -1, PREG_SPLIT_NO_EMPTY);

$jsonArray = [];

foreach ($parts as $part) {
    $part = '"title":' . $part; // add back title
    // Add curly braces around the object
    $jsonArray[] = '{' . rtrim(trim($part), ',') . '}';
}

// Step 2: Wrap in array brackets
$finalJson = '[' . implode(',', $jsonArray) . ']';

//echo $finalJson;

				$slots = json_decode($finalJson, true);
	

    foreach ($slots as $slot) {
        $fullday = $slot['date']; // full date from calendar
		$day = date('l', strtotime($fullday));

        $start_time = $slot['start'];
        $end_time   = $slot['end'];
        $location   = $slot['location'] ?? 0;

        $meeting_id = generateRandomString(8);
        $url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;

        $sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url, booked, location,date) 
                  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$start_time', '$end_time', '', '$url','1','$location','$fullday')";
        $donen=mysqli_query($conn, $sql11);
		
    }
}else{

			$schedule_array = array(
				array("day" => $_POST['day1'], "start_time" => $_POST['day1_start_time'],"location"=>$_POST['day1_location']),
				array("day" => $_POST['day2'], "start_time" => $_POST['day2_start_time'],"location"=>$_POST['day2_location']),
				array("day" => $_POST['day3'], "start_time" => $_POST['day3_start_time'],"location"=>$_POST['day3_location']),
				array("day" => $_POST['day4'], "start_time" => $_POST['day4_start_time'],"location"=>$_POST['day4_location']),
				array("day" => $_POST['day5'], "start_time" => $_POST['day5_start_time'],"location"=>$_POST['day5_location']),
				array("day" => $_POST['day6'], "start_time" => $_POST['day6_start_time'],"location"=>$_POST['day6_location']),
				array("day" => $_POST['day7'], "start_time" => $_POST['day7_start_time'],"location"=>$_POST['day7_location'])
			);
			
			$grade_id = 1;
			$classroom_id = 1;
			$teacher_id = $_POST["index_number"];
			$time_character = "";
			//$subject_id = $_POST["subject_id"]; // Make sure you define this
			//$duration = 45; // Or however long your duration is
			
			function generateRandomString($length = 10) {
				$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
				$charactersLength = strlen($characters);
				$randomString = '';
				for ($i = 0; $i < $length; $i++) {
					$randomString .= $characters[random_int(0, $charactersLength - 1)];
				}
				return $randomString;
			}
			
			foreach ($schedule_array as $entry) {
				$day = $entry["day"];
				$fullday="";
				$start_time = $entry["start_time"];
			     $location=$entry['location'];
				if (!empty($day) && !empty($start_time)) {
					if (!empty($_POST['course_slots']) && $_POST['course_slots'] > 1) {
						$slots = $_POST['course_slots'];
						$current_start_time = $start_time;
					
						for ($i = 0; $i < $slots; $i++) {
							// Calculate end time of current slot
							$current_end_time = strtotime("+$duration minutes", strtotime($current_start_time));
							$formatted_end_time = date("H:i:s", $current_end_time);
					
							// Generate meeting ID and URL
							$meeting_id = generateRandomString(8);
							//if($_POST['day1_location']=1){}
							$url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=" . $meeting_id . "&t=" . $subject_id . "&account=" . $teacher_id;
					
							// Insert current slot into timetable
							$sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url,booked,location,date) 
									  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$current_start_time', '$formatted_end_time', '$time_character,'$fullday', '$url','1','$location','$fullday')";
							mysqli_query($conn, $sql11);
					
							// Set next slot's start time: 5 minutes after this slot's end time
							$current_start_time = date("H:i:s", strtotime("+5 minutes", $current_end_time));
						}
					}
					else{
		
						$givenTime = $start_time;
						$end_time = strtotime("+$duration minutes", strtotime($givenTime));
						$end_time = date("H:i:s", $end_time);
				
						$meeting_id = generateRandomString(8);
						$url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;
				
						$sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url,booked) 
								  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$start_time', '$end_time', '$time_character', '$url','1')";
				
						mysqli_query($conn, $sql11);
					}
		
				}
			}
			//End of creating time table
		   $msg+=2;  
	
		   //MSK-000143-3 The record has been successfully inserted into the database.
		 }
		}else{
		   $msg+=3;  
			 //MSK-000143-4 Connection problem.	
		 }
			
	 }

	
	}else{
		//$image_path = "";
	//	dd($tmpname);
		move_uploaded_file($tmpname, $image_path);
		$video_path = "";
		$e_book_path = "";
			//MSK-000143-5	
			$array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'class_size'=>$_POST['class_size'],'video'=>$video_path,'image'=>$image_path,'book'=>$e_book_path,'status'=>0,'price'=>$_POST['price'],'currency'=>$_POST['currency'],'course_type'=>$_POST['course_type'],'created_at'=>$timestamp,'subject_owner'=>$owner,'subject_sub_category'=>$_POST['subject_sub_category'],'sub_duration'=>$duration,'owner'=>$owner2,'scheduled_date'=>$_POST['scheduled_date'],'course_lessons'=>$_POST['course_lessons'],'course_slots'=>$_POST['course_slots'],'course_frequency'=>$_POST['course_frequency'],'scheduled_enddate'=>$schduled_enddate,'course_months'=>$_POST['course_months']);
			//MSK-000143-2
			//dd($array);
$sql=create('subject_preview',$array);
$subject_id= $conn->insert_id;
if($sql){
	$schedule_array = array(
		array("day" => $_POST['day1'], "start_time" => $_POST['day1_start_time'],"location"=>$_POST['day1_location']),
		array("day" => $_POST['day2'], "start_time" => $_POST['day2_start_time'],"location"=>$_POST['day2_location']),
		array("day" => $_POST['day3'], "start_time" => $_POST['day3_start_time'],"location"=>$_POST['day3_location']),
		array("day" => $_POST['day4'], "start_time" => $_POST['day4_start_time'],"location"=>$_POST['day4_location']),
		array("day" => $_POST['day5'], "start_time" => $_POST['day5_start_time'],"location"=>$_POST['day5_location']),
		array("day" => $_POST['day6'], "start_time" => $_POST['day6_start_time'],"location"=>$_POST['day6_location']),
		array("day" => $_POST['day7'], "start_time" => $_POST['day7_start_time'],"location"=>$_POST['day7_location'])
	);
	
	$grade_id = 1;
	$classroom_id = 1;
	$teacher_id = $_POST["index_number"];
	$time_character = "";
	//$subject_id = $_POST["subject_id"]; // Make sure you define this
	//$duration = 45; // Or however long your duration is
	
	function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[random_int(0, $charactersLength - 1)];
		}
		return $randomString;
	}
	if(isset($_POST['consultation'])){
		//dd($schedule_array);
	if (!empty($_POST['auto_timetable_data'])) {
		
    $timeslots = '"title":"Lesson","date":"2025-09-30","start":"09:25:00","end":null,"title":"Lesson","date":"2025-09-29","start":"23:26:00","end":"00:26:00"';

// Step 1: Split by "title" (since each slot starts there)
$parts = preg_split('/"title":/', $timeslots, -1, PREG_SPLIT_NO_EMPTY);

$jsonArray = [];

foreach ($parts as $part) {
    $part = '"title":' . $part; // add back title
    // Add curly braces around the object
    $jsonArray[] = '{' . rtrim(trim($part), ',') . '}';
}

// Step 2: Wrap in array brackets
$finalJson = '[' . implode(',', $jsonArray) . ']';

//echo $finalJson;

		$slots = json_decode($finalJson, true);
	

    foreach ($slots as $slot) {
        $fullday = $slot['date']; // full date from calendar
		$day = date('l', strtotime($fullday));

        $start_time = $slot['start'];
        $end_time   = $slot['end'];
        $location   = $slot['location'] ?? 0;

        $meeting_id = generateRandomString(8);
        $url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;

        $sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url, booked, location,date) 
                  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$start_time', '$end_time', '', '$url','0','$location','$fullday')";
        $donen=mysqli_query($conn, $sql11);
		
    }
}
else{

		foreach ($schedule_array as $entry) {
    $day = $entry["day"];
	$fullday="";
    $start_time = $entry["start_time"];
    $location = $entry["location"];

    if (!empty($day) && !empty($start_time)) {
        $givenTime = $start_time;
        $end_time = strtotime("+$duration minutes", strtotime($givenTime));
        $end_time = date("H:i:s", $end_time);

        $meeting_id = generateRandomString(8);
        $url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId={$meeting_id}&t={$subject_id}&account={$teacher_id}";

        $sql11 = "INSERT INTO timetable (
            grade_id, day, subject_id, teacher_id, classroom_id,
            start_time, end_time, time_character, url, booked, location
        ) VALUES (
            '$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id',
            '$start_time', '$end_time', '$time_character', '$url', '0', '$location'
        )";

        mysqli_query($conn, $sql11);
    }
}
	}
	}else{

	if (!empty($_POST['auto_timetable_data'])) {
		
    $timeslots = '"title":"Lesson","date":"2025-09-30","start":"09:25:00","end":null,"title":"Lesson","date":"2025-09-29","start":"23:26:00","end":"00:26:00"';

// Step 1: Split by "title" (since each slot starts there)
$parts = preg_split('/"title":/', $timeslots, -1, PREG_SPLIT_NO_EMPTY);

$jsonArray = [];

foreach ($parts as $part) {
    $part = '"title":' . $part; // add back title
    // Add curly braces around the object
    $jsonArray[] = '{' . rtrim(trim($part), ',') . '}';
}

// Step 2: Wrap in array brackets
$finalJson = '[' . implode(',', $jsonArray) . ']';

//echo $finalJson;

		$slots = json_decode($finalJson, true);
	

    foreach ($slots as $slot) {
        $fullday = $slot['date']; // full date from calendar
		$day = date('l', strtotime($fullday));

        $start_time = $slot['start'];
        $end_time   = $slot['end'];
        $location   = $slot['location'] ?? 0;

        $meeting_id = generateRandomString(8);
        $url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;

        $sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url, booked, location,date) 
                  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$start_time', '$end_time', '', '$url','0','$location','$fullday')";
        $donen=mysqli_query($conn, $sql11);
		
    }
}
else{

	foreach ($schedule_array as $entry) {
		$day = $entry["day"];
		$fullday="";
		$start_time = $entry["start_time"];
	    $location=$entry['location'];
		if (!empty($day) && !empty($start_time)) {
			if (!empty($_POST['course_slots']) && $_POST['course_slots'] > 1) {
				$slots = $_POST['course_slots'];
				$current_start_time = $start_time;
			
				for ($i = 0; $i < $slots; $i++) {
					// Calculate end time of current slot
					$current_end_time = strtotime("+$duration minutes", strtotime($current_start_time));
					$formatted_end_time = date("H:i:s", $current_end_time);
			
					// Generate meeting ID and URL
					$meeting_id = generateRandomString(8);
					$url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=" . $meeting_id . "&t=" . $subject_id . "&account=" . $teacher_id;
			
					// Insert current slot into timetable
					$sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url,booked,location,date) 
							  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$current_start_time', '$formatted_end_time', '$time_character, '$url','0','$location','$fullday')";
					mysqli_query($conn, $sql11);
			
					// Set next slot's start time: 5 minutes after this slot's end time
					$current_start_time = date("H:i:s", strtotime("+5 minutes", $current_end_time));
				}
			}
			else{

				$givenTime = $start_time;
				$end_time = strtotime("+$duration minutes", strtotime($givenTime));
				$end_time = date("H:i:s", $end_time);
		
				$meeting_id = generateRandomString(8);
				$url = "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php?meetingId=".$meeting_id."&t=".$subject_id."&account=".$teacher_id;
		
				$sql11 = "INSERT INTO timetable (grade_id, day, subject_id, teacher_id, classroom_id, start_time, end_time, time_character, url,booked,location,date) 
						  VALUES ('$grade_id', '$day', '$subject_id', '$teacher_id', '$classroom_id', '$start_time', '$end_time', '$time_character', '$url','0','$location','$fullday')";
		
				mysqli_query($conn, $sql11);
			}

		}
	}
}
}
	
$msg+=2;  
//MSK-000143-3 The record has been successfully inserted into the database.
}else{
$msg+=3;  
//MSK-000143-4 Connection problem.	
}
	}
	//dd($msg);
	header("Location: view/preview.php?do=alert_from_insert&msg=$msg&c=$sql");//MSK-000143-5
//}
//else{
//	header("Location: view/preview.php?do=course_creation&name=".$_POST['name']."&index_number=".$_SESSION['index_number']."&description=".$_POST['description']."&video=".$video_path."&image=".$image_path."&book=".$e_book_path."&status=0&price=".$_POST['price']."&course_type=".$_POST['course_type']."&created_at=".$timestamp);//MSK-000143-5
//}

}
}
