<?php

if(isset($_POST["do"])&&($_POST["do"]=="update_banner")){
	include_once('controller/config.php');
	$id=$_POST['id'];
	$name=$_POST['name'];
	$status=$_POST['status']; 
	$hyper=$_POST['hyper_link'];
//dd($_FILES);
	$c_page=$_POST['c_page'];//current table page
	
	$sql1="SELECT * FROM banner where id='$id'";	
	$result1=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($result1);
	
	$id1=$row1['id'];
	$name1=$row1['name']; 
	$status1=$row1['status']; 
	$image1=$row1['image'];
	$video=$row1['video'];
	$hyper1=$row1['hyper_link'];
	//image file
	$target_dir = "uploads/";
	$name22 = basename($_FILES["image"]["name"]);
	$size = $_FILES["image"]["size"];
	$type = $_FILES["image"]["type"];
	$tmpname = $_FILES["image"]["tmp_name"];
//dd($_FILES);
	$max = 31457280;
	$extention = strtolower(substr($name22, strpos($name22, ".")+ 1));
	$filename = date("Ymjhis")."_".$name22."_".random_int(1000,9999);

		
/*video file
$name1 = basename($_FILES["video"]["name"]);
$size1 = $_FILES["video"]["size"];
$type1 = $_FILES["video"]["type"];
$tmpname1 = $_FILES["video"]["tmp_name"];

$max1 = 31457280;
$extention1 = strtolower(substr($name1, strpos($name1, ".")+ 1));
$filename1 = date("Ymjhis")."_".$name1."_".random_int(1000,9999);
*/
$msg=0;//for alerts
$v_msg=0;//for alerts
$b_msg=0;//for alerts
$image_path =  $target_dir.$filename.".".$extention;
$video_path = 0;
$one=[];
if(($extention!="jpg" || $extention!="jpeg" || $extention!="png") && $size > $max && !empty($_FILES['image'])){
	$one[]="image_error";
}
	if($id == $id1){//MSK-000143-U-1
	//dd($one);
		if($name != $name1|| $status != $status1 || $hyper != $hyper1 || $image_path != $image1 ){//MSK-000143-U-2		
			//dd($one);
 //MSK-000143-U-6
 //dd($image1." ".$image_path);
 if( $name22 !='' ){
				if(move_uploaded_file(from: $tmpname, to: $image_path)){ //MSK-000143-U-7
                    $array=array('name'=>$_POST['name'],'created_by'=>$_SESSION['index_number'],'video'=>$video_path,'image'=>$image_path,'status'=>$_POST['status'],'created_at'=>$timestamp,'hyper_link'=>$_POST['hyper_link']);
					//dd($array);	
		          $sql1 = update(table: 'banner',id: $id,data: $array);
					if($sql1){
									
						$msg+=1; 
						//MSK-000143-U-8 The record has been successfully updated into the database
					}else{
						$msg+=2; 
						//MSK-000143-U-9 Connection problem
					}
		
				}
            }
        else{
					//dd($_FILES);
                    $array=array('name'=>$_POST['name'],'created_by'=>$_SESSION['index_number'],'status'=>$_POST['status'],'created_at'=>$timestamp,'hyper_link'=>$_POST['hyper_link']);
					//dd($array);
					$sql1 = update(table: 'banner',id: $id,data: $array);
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

	header("Location: view/banners.php?do=alert_from_update&msg=$msg&page=$c_page");//MSK-000143-U-23		

}




