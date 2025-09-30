<?php
if (isset($_POST["do"]) && ($_POST["do"] == "update_subject")) {
    include_once('controller/config.php');

    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $price = $_POST['price'];
    $c_page = $_POST['c_page'];

    $sql1 = "SELECT * FROM subject WHERE id='$id'";
    $result1 = mysqli_query($conn, $sql1);
    $row1 = mysqli_fetch_assoc($result1);

    $video_urls = json_decode($row1['video'], true) ?: [];
    $book_urls = json_decode($row1['book'], true) ?: [];

    $original_video_json = json_encode($video_urls);
    $original_book_json = json_encode($book_urls);

    $timestamp = date("Y-m-d H:i:s");

    // === Image Handling ===
    $image_path = $row1['image'];
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "uploads/";
        $img_name = basename($_FILES["image"]["name"]);
        $img_tmp = $_FILES["image"]["tmp_name"];
        $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $img_size = $_FILES["image"]["size"];
        $img_filename = date("Ymjhis") . "_" . $img_name . "_" . random_int(1000, 9999);
        $img_path = $target_dir . $img_filename . "." . $img_ext;

        if (in_array($img_ext, ["jpg", "jpeg", "png"]) && $img_size < 31457280) {
            move_uploaded_file($img_tmp, $img_path);
            $image_path = $img_path;
        }
    }

    // === Multiple Video Upload Handling ===
    if (!empty($_FILES['videos']) && !empty($_POST['video_titles'])) {
       // $video_urls = []; // Reset for update
        for ($i = 0; $i < count($_FILES['videos']['name']); $i++) {
            $v_name = $_FILES['videos']['name'][$i];
            $v_tmp = $_FILES['videos']['tmp_name'][$i];
            $v_size = $_FILES['videos']['size'][$i];
            $v_ext = strtolower(pathinfo($v_name, PATHINFO_EXTENSION));

            $title = $_POST['video_titles'][$i] ?? 'video';
            $safe_title = preg_replace('/[^a-zA-Z0-9-_]/', '_', $title);
            $final_name = date("Ymjhis") . "_video_" . $safe_title . "_" . random_int(1000, 9999) . "." . $v_ext;

            if ($v_ext === "mp4" && $v_size <= 314572800) {
                $upload = media_uploads($v_tmp, $final_name);
                if ($upload['success']) {
                    $video_urls[] = $upload['blob_url'];
                }
            }
        }
    }

    // === Multiple Book Upload Handling ===
    if (!empty($_FILES['documents']) && !empty($_POST['document_titles'])) {
        //$book_urls = []; // Reset for update
        for ($i = 0; $i < count($_FILES['documents']['name']); $i++) {
            $b_name = $_FILES['documents']['name'][$i];
            $b_tmp = $_FILES['documents']['tmp_name'][$i];
            $b_size = $_FILES['documents']['size'][$i];
            $b_ext = strtolower(pathinfo($b_name, PATHINFO_EXTENSION));

            $title = $_POST['document_titles'][$i] ?? 'document';
            $safe_title = preg_replace('/[^a-zA-Z0-9-_]/', '_', $title);
            $final_name = date("Ymjhis") . "_document_" . $safe_title . "_" . random_int(1000, 9999) . "." . $b_ext;

            if (in_array($b_ext, ["pdf", "ppt", "pptx"]) && $b_size <= 314572800) {
                $upload = media_uploads($b_tmp, $final_name);
                if ($upload['success']) {
                    $book_urls[] = $upload['blob_url'];
                }
            }
        }
    }

    // === Prepare update array ===
    $new_video_json = json_encode($video_urls);
    $new_book_json = json_encode($book_urls);

    $fields_to_update = [
        'name' => $name,
        'index_number' => $_POST['index_number'],
        'description' => $description,
        'status' => $status,
        'price' => $price,
        'created_at' => $timestamp,
        'class_size' => $_POST['class_size'],
        'subject_sub_category' => $_POST['subject_sub_category']
    ];

    // Only include changed image
    if ($image_path != $row1['image']) {
        $fields_to_update['image'] = $image_path;
    }

    // Only update video blob if content changed
    if ($new_video_json !== $original_video_json) {
        $fields_to_update['video'] = $new_video_json;
    }

    // Only update book blob if content changed
    if ($new_book_json !== $original_book_json) {
        $fields_to_update['book'] = $new_book_json;
    }

    // Check for any actual changes
    $changed = false;
    foreach ($fields_to_update as $key => $value) {
        if (!isset($row1[$key]) || $row1[$key] != $value) {
            $changed = true;
            break;
        }
    }

    if ($changed) {
        $sql_update = update(table: 'subject', id: $id, data: $fields_to_update);
        $msg = $sql_update ? 1 : 2; // success or DB error
    } else {
        $msg = 3; // No changes made
    }
	//dd($_POST['class_size']);
    if($_POST['class_size']==3){
		
		 header("Location: view/consultations.php?do=alert_from_update&msg=$msg&page=$c_page");
	}elseif($_POST['class_size']==5){
         header("Location: view/product.php?do=alert_from_update&msg=$msg&page=$c_page");
	}else{
		 header("Location: view/subject.php?do=alert_from_update&msg=$msg&page=$c_page");
	}
}

/*if(isset($_POST["do"])&&($_POST["do"]=="update_subject")){
	include_once('controller/config.php');
	$id=$_POST['id'];
	$name=$_POST['name'];
	$description=$_POST['description']; 
	$status=$_POST['status']; 
	$price=$_POST['price'];

	$c_page=$_POST['c_page'];//current table page
	
	$sql1="SELECT * FROM subject where id='$id'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	
	$id1=$row1['id'];
	$name1=$row1['name']; 
	$description1=$row1['description']; 
	$status1=$row1['status']; 
	$image1=$row1['image'];
	$video=$row1['video'];
	$book=$row1['book'];
	$price=$row1['price'];
	
	//image file
	$target_dir = "uploads/";
	$name = basename($_FILES["image"]["name"]);
	$size = $_FILES["image"]["size"];
	$type = $_FILES["image"]["type"];
	$tmpname = $_FILES["image"]["tmp_name"];

	$max = 31457280;
	$extention = strtolower(pathinfo($name,PATHINFO_EXTENSION));
	$filename = date("Ymjhis")."_".$name."_".random_int(1000,9999);

		
//video file
$name1 = basename($_FILES["video"]["name"]);
$size1 = $_FILES["video"]["size"];
$type1 = $_FILES["video"]["type"];
$tmpname1 = $_FILES["video"]["tmp_name"];

$max1 = 31457280;
$extention1 = strtolower(pathinfo($name1,PATHINFO_EXTENSION));
$filename1 = date("Ymjhis")."_".$name1."_".random_int(1000,9999);

//book file
$name2 = basename($_FILES["book"]["name"]);
$size2 = $_FILES["book"]["size"];
$type2 = $_FILES["book"]["type"];
$tmpname2 = $_FILES["book"]["tmp_name"];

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
$image_path =  $target_dir.$filename.".".$extention;
$video_path =  $target_dir.$filename1.".".$extention1;
$e_book_path =  $target_dir.$filename2.".".$extention2;
$one=[];
//dd($max."-".$size);
	if(($extention=="jpg" || $extention=="jpeg" || $extention=="png") && ($size < $max) && !empty($_FILES["image"]["name"])){
		//dd($_FILES);
		move_uploaded_file($tmpname, $image_path);
	}
	//dd($image_path);
	if($extention2 == "pdf" && !empty($_FILES['book']["name"])){
//dd($_FILES);
		$book_upload= media_uploads($tmpname2,	$book_name);
		if($book_upload['success']){
			$e_book_path=$book_upload['blob_url'];
		}else{
			$error="Could not upload book";
		}
	//	dd($book_upload);
	$one=[1];
	}
     if($extention1 == "mp4" && !empty($_FILES['video']["name"])){
		$video_upload= media_uploads($tmpname1,	$video_name);
		$video_path=$video_upload['blob_url'];
		$one=[2];
		//dd($video_upload);
	 }

	if($id == $id1){//MSK-000143-U-1
	//dd($one);
		if($name != $name1 || $description != $description1 || $price != $price1 || $status != $status1 || $image_path != $image1 || $video_path!=$video || $e_book_path!= $book){//MSK-000143-U-2		
			//dd($one);
 //MSK-000143-U-6 
				if(!empty($_FILES['video']["name"]) && !empty($_FILES['book']["name"])){ //MSK-000143-U-7
					$array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'video'=>$video_path,'book'=>$e_book_path,'image'=>$image_path,'status'=>$status,'price'=>$_POST['price'],'created_at'=>$timestamp,'class_size'=>$_POST['class_size'],'subject_sub_category'=>$_POST['subject_sub_category']);
					//dd($array);
		          $sql1 = update(table: 'subject',id: $id,data: $array);
					if($sql1){
									
						$msg+=1; 
						//MSK-000143-U-8 The record has been successfully updated into the database
					}else{
						$msg+=2; 
						//MSK-000143-U-9 Connection problem
					}
		
				}elseif(!empty($_FILES['book']["name"]) && empty($_FILES['video']["name"])){
					$array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'image'=>$image_path,'book'=>$e_book_path,'status'=>$status,'price'=>$_POST['price'],'created_at'=>$timestamp,'class_size'=>$_POST['class_size'],'subject_sub_category'=>$_POST['subject_sub_category']);
					//dd($array);
		          $sql1 = update(table: 'subject',id: $id,data: $array);
					if($sql1){
									
						$msg+=1; 
						//MSK-000143-U-8 The record has been successfully updated into the database
					}else{
						$msg+=2; 
						//MSK-000143-U-9 Connection problem
					}
				}elseif(empty($_FILES['book']["name"]) && !empty($_FILES['video']["name"])){
					$array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'image'=>$image_path,'video'=>$video_path,'status'=>$status,'price'=>$_POST['price'],'created_at'=>$timestamp,'class_size'=>$_POST['class_size'],'subject_sub_category'=>$_POST['subject_sub_category']);
					//dd($array);
		          $sql1 = update(table: 'subject',id: $id,data: $array);
					if($sql1){
									
						$msg+=1; 
						//MSK-000143-U-8 The record has been successfully updated into the database
					}else{
						$msg+=2; 
						//MSK-000143-U-9 Connection problem
					}
				}
				else{
					//dd($_FILES);
					$array=array('name'=>$_POST['name'],'index_number'=>$_POST['index_number'],'description'=>$_POST['description'],'status'=>$status,'price'=>$_POST['price'],'created_at'=>$timestamp,'class_size'=>$_POST['class_size'],'subject_sub_category'=>$_POST['subject_sub_category']);
					//dd($array);
					$sql1 = update(table: 'subject',id: $id,data: $array);
					  if($sql1){
									  
						  $msg+=1; 
						  //MSK-000143-U-8 The record has been successfully updated into the database
					  }else{
						  $msg+=2; 
						  //MSK-000143-U-9 Connection problem
					  }
					//$msg+=3;  
				}
		
		
			
		}else{
			//MSK-000143-U-11 You didn't make any changes.:D
			$msg+=3;  
		}
	
	}else{	
		//MSK-000143-U-10 invalid folder upload - "uploads"
		$msg+=6;  
	}		

	header("Location: view/subject.php?do=alert_from_update&msg=$msg&page=$c_page");//MSK-000143-U-23		

}*/
if(isset($_GET['cancel_course'])){
	include_once('../controller/config.php');
	$index=$_GET['course_id'];
	$page=$_GET['page'];
	$msg=0;
	$month1=date('F');
	$year=date('Y');
	$date=date("Y-m-d");
	//$sql="update course_logs set progress_status=2 where id=$index";
	$sql=update('course_logs',$index,['progress_status'=>2]);
	//mysqli_query($conn,$sql);
	if($sql){
		$last_id = $sql;
		$sql1="INSERT INTO main_notifications(notification_id,_status,_isread,year,month,date) 
     	       VALUES ('".$last_id."','Course Cancellations',0,'".$year."','".$month1."','".$date."')";
		mysqli_query($conn,$sql1);
		       $course=selectOne('course_logs',['id'=>$index]);
               $get_course_owner=selectOne('subject',['id'=>$course['course_id']]);
		        $index_number=$get_course_owner['index_number'];
				$sql2="INSERT INTO notification_history (notification_id,index_number,user_type,_isread) 
					  VALUES ( '".$last_id."','".$index_number."','Teacher',0)";
				mysqli_query($conn,$sql2);
		$msg+=1;
		
	}else{
		//$error=mysqli_error($conn,$sql);
		$msg+=2; 
	}
	
		$res=array($msg,$page,$sql);
		echo json_encode($res);//MSK-000128-Del
		//header("Location: ../view/my_subject.php?do=alert_from_update&msg=$msg&page=$page");//MSK-000143-U-23		
}



