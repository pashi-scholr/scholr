<?php
include_once('controller/config.php');
if(isset($_POST['do']) && $_POST['do']=='get_filtered_subject'){

    $category_ids=$_POST['sub_category_name'];
  //  dd($category_ids);
    $one=0;
    //$key="?category_filter";
    $extended_link=implode(',',$category_ids);
   
/*$sql = "SELECT * FROM subject WHERE subject_sub_category=$category_id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

/*$res=array($row['id'],$row['name'],$row['description'],$row['image'],$row['video'],$row['book'],$row['price'],$row['status'],$row['index_number'],$row['currency'],$row['course_type'],$row['class_size'],$row['status'],$row['created_at'],$row['subject_owner'],$row['promotion_type'],$row['subject_sub_category']);
echo json_encode($res);//MSK-00106
*/
header('location:view/all_subject1.php?category_filter='.$extended_link);
}

if(isset($_POST['do']) && $_POST['do']=='get_filtered_venue'){

  $category_ids=$_POST['sub_category_name'];
//  dd($category_ids);
  $one=0;
  //$key="?category_filter";
  $extended_link=implode(',',$category_ids);
 
/*$sql = "SELECT * FROM subject WHERE subject_sub_category=$category_id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

/*$res=array($row['id'],$row['name'],$row['description'],$row['image'],$row['video'],$row['book'],$row['price'],$row['status'],$row['index_number'],$row['currency'],$row['course_type'],$row['class_size'],$row['status'],$row['created_at'],$row['subject_owner'],$row['promotion_type'],$row['subject_sub_category']);
echo json_encode($res);//MSK-00106
*/
header('location:view/venue2.php?category_filter='.$extended_link);
}
