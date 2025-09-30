<?php
date_default_timezone_set("Africa/Johannesburg");
//error_reporting(0);

/*$servername = "scholrserver.mysql.database.azure.com";
$username   = "scholrAdmin";  // Ensure full user@host syntax
$password   = "B_bPYm686_E";
$dbname     = "school_manager_db";
$ssl_ca     = "/home/webtechs/DigiCertGlobalRootCA.crt.pem"; // Adjust path

$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, $ssl_ca, NULL, NULL);
mysqli_real_connect($conn, $servername, $username, $password, $dbname, 3306, NULL, MYSQLI_CLIENT_SSL);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_SESSION)) {
    $logged_user = $_SESSION['index_number'];
}*/
$servername = "scholrserver.mysql.database.azure.com";
$username   ="scholrAdmin";
$password   ="B_bPYm686_E";
$dbname     = "school_manager_db";

// Create connection
$conn = @mysqli_connect($servername, $username, $password, $dbname);
//echo $conn;
if(isset($_SESSION)){
  $logged_user=$_SESSION['index_number'];
}

// Check connection
if (!$conn) {
	
die("Connection failed: " . mysqli_connect_error());

}



/* PayPal REST API configuration 
 * You can generate API credentials from the PayPal developer panel. 
 * See your keys here: https://developer.paypal.com/dashboard/ 
 */ /*
define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production 
define('PAYPAL_SANDBOX_CLIENT_ID', 'Insert_PayPal_Client_ID_For_Sandbox_Here'); 
define('PAYPAL_SANDBOX_CLIENT_SECRET', 'Insert_PayPal_Secret_Key_For_Sandbox_Here'); 
define('PAYPAL_PROD_CLIENT_ID', 'Insert_Live_PayPal_Client_ID_Here'); 
define('PAYPAL_PROD_CLIENT_SECRET', 'Insert_Live_PayPal_Secret_Key_Here'); 
*/
//error_reporting(0);
function dd($value){
	echo "<pre>";
		print_r($value);
	echo "</pre>";
	exit();
}

$timestamp = date('Y-m-d H:i:s');

//edited
function executeQuery($sql,$data){
	global $conn;
	$stmnt=$conn->prepare($sql);
	$valuess=array_values($data);
	$types=str_repeat('s',count($valuess));
	$stmnt->bind_param($types,...$valuess);
	$stmnt->execute();
	return $stmnt;   
}
function selectDistinct($table,$col=[],$col2=[])
{
  global $conn;
  $sql="SELECT DISTINCT $col,$col2 FROM $table ";
 if(empty($condition))
  {
$stmnt=$conn->prepare($sql);
$stmnt->execute();
$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
return $records;
  }
  else{
    //return records from the matching conditions
   // $sql="SELECT* FROM $table WHERE username='ryaen mateu' AND admin= 1 ORDER BY created_at DESC"";
    $one=0;
     foreach( $col as $key)
     {
       if($one==0){
       $sql=$sql." $key, ";
       }
       else{
        $sql=$sql." ,$key";
       }
       $one++;
     }
     $sql=$sql." FROM $table ORDER BY gen_name DESC LIMIT 1";
     
     $stmnt= executeQuery($sql,$col);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }

}


function selectAll($table ,$condition=[])
{
  global $conn;
  $sql="SELECT * FROM $table";
  if(empty($condition))
  {

$stmnt=$conn->prepare($sql);
$stmnt->execute();
$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
return $records;
  }
  else{
   
    $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
     }
    
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }

}
function selectAllDesc($table ,$condition=[])
{
  global $conn;
  $sql="SELECT * FROM $table";
  if(empty($condition))
  {
    $sql=$sql." ORDER BY promotion_type DESC";
$stmnt=$conn->prepare($sql);
$stmnt->execute();
$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
return $records;
  }
  else{
   
    $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
     }
    $sql=$sql." ORDER BY promotion_type DESC";
    //dd($sql);
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }

}

function selectCountryAllASC($table ,$condition=[])
{
  global $conn;
  $sql="SELECT * FROM $table";
  if(empty($condition))
  {
    $sql=$sql." ORDER BY country_name ASC";
$stmnt=$conn->prepare($sql);
$stmnt->execute();
$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
return $records;
  }
  else{
   
    $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
     }
    $sql=$sql." ORDER BY promotion_type DESC";
    //dd($sql);
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }

}


function selectAllBetween($table,$condition=[],$param=[],$d1=[],$d2=[]){
  global $conn;
 // $sql="SELECT COUNT(order_id) from sales_order where order_id>'$condition' "; 
 $sql="SELECT * from $table"; 

 if(empty($condition))
 {

$stmnt=$conn->prepare($sql);
$stmnt->execute();
$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
return $records;
 }
 else{
	
	 $one=0;
		foreach( $condition as $key=>$value)
		{
			if($one==0){
			$sql=$sql." WHERE ($key= ?";
			}
			else{
			 $sql=$sql." OR $key= ?";
			}
			$one++;
		}
	 $sql=$sql.") AND ($param between '$d1' and '$d2')";
	 //dd($sql);
		$stmnt= executeQuery($sql,$condition);
		$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
		return $records;
 }
}

function selectOne($table ,$condition)
{
  global $conn;
  $sql="SELECT * FROM $table";
      $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
     }
     $sql=$sql." LIMIT 1";
     //echo $sql;
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_assoc();
     return $records;
  }

	function selectOneDesc($table ,$condition){
  global $conn;
  $sql="SELECT * FROM $table";
      $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
     }
     $sql=$sql." Order By " . $table . "_id Desc LIMIT 1";
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_assoc();
     return $records;
  }


	function create($table,$data){
		global $conn;
		//$sql ="INSERT INTO $table SET username=?,admin=?,email=?,password=?";
		//$sql ="INSERT INTO $table(username,admin,email,password)VALUES('?','?','?')";
		$sql="INSERT INTO $table SET ";
				$one=0;
			 foreach( $data as $key=>$value)
			 {
				 if($one==0){
				 $sql=$sql." $key= ?";
				 }
				 else{
					$sql=$sql." ,$key=?";
				 }
				 $one++;
			 }
	 //dd($sql);
			 $stmnt= executeQuery($sql,$data);
			$id = $stmnt->insert_id;
			 return $id;
		}
//end of edit


function delete($table,$id){
	global $conn;
	$sql ="DELETE FROM $table WHERE id=?";
	$data['id']=$id;
	$stmnt= executeQuery($sql,['id'=>$id]);
	$id = $stmnt->insert_id;
	return $stmnt->affected_rows;
}

function getTotalAmount($table,$condition=[],$name=[]){
  global $conn;
  $sql="SELECT sum($name) FROM $table";
  if(empty($condition)){
		$stmnt=$conn->prepare($sql);
		$stmnt->execute();
		$records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
		return $records;
  }else{
    //return records from the matching conditions
		// $sql="SELECT* FROM $table WHERE username='ryaen mateu' AND admin= 1 ORDER BY created_at DESC"";
    $one=0;
     foreach( $condition as $key=>$value)
     {
       if($one==0){
       $sql=$sql." WHERE $key= ?";
       }
       else{
        $sql=$sql." AND $key= ?";
       }
       $one++;
      
     }
    
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }
}

function update($table,$id,$data)
{
  global $conn;
  //$sql ="UPDATE $table SET username=?,admin=?,email=?,password=? WHERE id=?"
  $sql="UPDATE $table SET "; 
      $one=0;
     foreach( $data as $key=>$value)
     {
       if($one==0){
       $sql=$sql." $key= ?";
       }
       else{
        $sql=$sql." ,$key=?";
       }
       $one++;
     }
     $sql=$sql." WHERE id=?";
    $data['id']=$id;
     $stmnt= executeQuery($sql,$data);
    $id = $stmnt->insert_id;
     return $stmnt->affected_rows;
  }
//subject creation preview
  if(isset($_GET['accept']) && $_GET['accept']=='true'){
    $id=$_GET['c'];
    $sql=mysqli_query($conn,"INSERT INTO subject SELECT * FROM subject_preview WHERE id = $id");
   $delete= delete('subject_preview',$id);
  }
  if(isset($_GET['accept']) && $_GET['accept']=='false'){
    $id=$_GET['c'];
   $delete= delete('subject_preview',$id);
   
  }
 function sendMail($username,$generated_code,$email,$type) {
  //include "emails/index.php";

		$user = "edubridge";
		$password = "=k345hnvrbHBHCEkJJ3r4hnfc";

		$message='{
				"code": "'.$generated_code.'",
				"username": "'.$username.'",
				"email": "'.$email.'",
                                 "type":"'.$type.'"
	}';
		//dd($username);
//dd($message);
			$url ='https://cbc.web-techs.co.zw/emails/emails/';
			$headers = array(
				'Content-Type:application/json',
				'Authorization: Basic '. base64_encode($user.":".$password)
		);
			// Initializes a new cURL session
			$curl = curl_init($url);
			// Set the CURLOPT_RETURNTRANSFER option to true
			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			// Set the request data as json message
			// Set the CURLOPT_POST option to true for POST request
			curl_setopt($curl, CURLOPT_POST, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, $message);
			// Set custom headers for T Auth and Content-Type header
			curl_setopt($curl, CURLOPT_HTTPHEADER,$headers);
			// Execute cURL request with all previous settings
			$response = curl_exec($curl);
			// Close cURL session
			curl_close($curl);
			return $response;
		//}
 
	}
 function get_ip_address(){
    $ip = $_SERVER['REMOTE_ADDR'];
  return $ip;
  exit();
}
$ip_address= get_ip_address();
  function taxCalculations($amount,$currency,$reference,$ip_address){
    // $customer_city=$customer_details[0];
    // $customer_state=$customer_details[1];
     //$customer_country=$customer_details[2];
   //  $customer_postal_code=$customer_details[3];
     

   $curl = curl_init();

   curl_setopt_array($curl, array(
     CURLOPT_URL => 'https://sandbox-rest.avatax.com/api/v2/transactions/create',
     CURLOPT_RETURNTRANSFER => true,
     CURLOPT_ENCODING => '',
     CURLOPT_MAXREDIRS => 10,
     CURLOPT_TIMEOUT => 0,
     CURLOPT_FOLLOWLOCATION => false,
     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
     CURLOPT_CUSTOMREQUEST => 'POST',
     CURLOPT_POSTFIELDS =>'{"lines":[{"number":"1","quantity":1,"amount":100,"taxCode":"PS081282","itemCode":"Y0001","description":"Yarn"}],"type":"SalesInvoice","companyCode":"DEFAULT","date":"2025-01-28","customerCode":"ABC","purchaseOrderNo":"2025-01-28-001","addresses":{"singleLocation":{"line1":"2000 Main Street","city":"Irvine","region":"CA","country":"US","postalCode":"92614"}},"commit":true,"currencyCode":"USD","description":"Yarn"}',
     CURLOPT_HTTPHEADER => array(
       'X-Avalara-Client: {X-Avalara-Client}',
       'Authorization: Basic <Base64-encoded credentials>',
       'Content-Type: application/json'
     ),
   ));
   
   $response = curl_exec($curl);
   
   curl_close($curl);
   echo $response;
   
  }
$company_details=selectOne('company_details',['id'=>1]);
$current_year=date("Y");
$current_month=date("F");
$current_date=date("Y-m-d");
//Advertisments scheduling
$get_all_advertisements=selectAll('advertisements');
foreach($get_all_advertisements as $promotion){
       $end_date=$promotion['end_date'];
       $start_date=$promotion['start_date'];
       $id=$promotion['id'];
       $promotion_type=$promotion['promotion_type'];
       $subject_id=$promotion['subject_id'];
       $status=$promotion['status'];
       $date=date('Y-m-d');
       $get_course_name=selectOne('subject',['id'=>$subject_id]);
       $course_name=$get_course_name['name'];
       $course_index=$get_course_name['index_number'];
       if(($start_date <= $date) && $status==0){
          update('advertisements',$id,['status'=>1]);
          update('subject',$subject_id,['promotion_type'=>$promotion_type]);
          $msg="Kindly Note that your promotion for your course ".$course_name." has started running.You can now view stats on your subscription tab on dashboard.";
          $sql1222="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
          VALUES ('".$id."','".$msg."','Promotion-Subscription','".$course_index."','advertisements',0,'".$current_year."','".$current_month."','".$current_date."')";
  mysqli_query($conn,$sql1222);
       }
       if(($end_date <= $date) && $status==1){
        update('advertisements',$id,['status'=>2]);
        update('subject',$subject_id,['promotion_type'=>0]);
         $msg="Kindly Note that your promotion for your course ".$course_name." has ended.To continue promoting kindly subscribe again.";
        $sql122="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
        VALUES ('".$id."','".$msg."','Promotion-Subscription','".$course_index."','advertisements',0,'".$current_year."','".$current_month."','".$current_date."')";
mysqli_query($conn,$sql122);
       }
}

//to check for all lessons about to begin and send notification each time 24 for educator
$get_timetable=selectAll('timetable');
foreach($get_timetable as $timetable){
   $subject_id=$timetable['subject_id'];
   $timetable_id=$timetable['id'];
   $get_all_courses=selectOne('course_logs',['course_id'=>$subject_id]);
   if(!empty($get_all_courses)){
   $student_index=$get_all_courses['index_number'];
   $get_teacher=selectOne('subject',['id'=>$subject_id]);
   $teacher_index=$get_teacher['index_number'];
   $notification_day=date("l");
   $notification_time=date('H:i', strtotime('+24 hours'));
   //dd($notification_time);
   $timetable_time=str_replace(".",":",$timetable['start_time']);
   $timetable_time=date('H:i', strtotime("$timetable_time"));
   $timetable_day=$timetable['day'];
   ///echo $notification_day."==".$timetable_day."--".$notification_time.'=='.$timetable_time;
   if(($notification_day==$timetable_day) && $notification_time== $timetable_time){
      $msg="<h3>Lesson Reminder<h3>: <p>Your lesson starts in 24 Hours</p>";
      //send notification to student
            $last_id = $conn->insert_id;
    /*  $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
     	       	   VALUES ('".$timetable_id."','".$msg."','Meeting','".$student_index."','Timetable',0,'".$current_year."','".$current_month."','".$current_date."')";
		    mysqli_query($conn,$sql1);*/

           //send notification to teacher
                     $last_id1 = $conn->insert_id;
               $sql12="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
     	       	   VALUES ('".$timetable_id."','".$msg."','Meeting','".$teacher_index."','Timetable',0,'".$current_year."','".$current_month."','".$current_date."')";
                   mysqli_query($conn, $sql12);
                  

   }
}
}


//to check for all lessons about to begin and send notification each time
$get_timetable=selectAll('timetable');
foreach($get_timetable as $timetable){
   $subject_id=$timetable['subject_id'];
   $timetable_id=$timetable['id'];
   $get_all_courses=selectOne('course_logs',['course_id'=>$subject_id]);
   if(!empty($get_all_courses)){
   $student_index=$get_all_courses['index_number'];
   $get_teacher=selectOne('subject',['id'=>$subject_id]);
   $teacher_index=$get_teacher['index_number'];
   $notification_day=date("l");
   $notification_time=date('H:i', strtotime('+5 minutes'));
   //dd($notification_time);
   $timetable_time=str_replace(".",":",$timetable['start_time']);
   $timetable_time=date('H:i', strtotime("$timetable_time"));
   $timetable_day=$timetable['day'];
   echo $notification_day."==".$timetable_day."--".$notification_time.'=='.$timetable_time;
   if(($notification_day==$timetable_day) && $notification_time== $timetable_time){
      $msg="<h3>Lesson Reminder<h3>: <p>Your lesson starts in 5 minutes</p>";
      //send notification to student
            $last_id = $conn->insert_id;
      $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
     	       	   VALUES ('".$timetable_id."','".$msg."','Meeting','".$student_index."','Timetable',0,'".$current_year."','".$current_month."','".$current_date."')";
		    mysqli_query($conn,$sql1);

           //send notification to teacher
                     $last_id1 = $conn->insert_id;
               $sql12="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
     	       	   VALUES ('".$timetable_id."','".$msg."','Meeting','".$teacher_index."','Timetable',0,'".$current_year."','".$current_month."','".$current_date."')";
                   mysqli_query($conn, $sql12);
                  

   }
}
}



//send venue subscription notifications
$get_booking_logs=selectAll('booking_logs');
foreach($get_booking_logs as $booking){
   if($booking['status'] != 4){
      $booking_id=$booking['id'];
      $booker_index=$booking['index_number'];
//get the payment_date
$start_date=$booking['created_at'];
$months_subscribed=$booking['months'];
$expiry_date2=date($start_date, strtotime($months_subscribed));
if($timestamp>$expiry_date2){
   update('booking_logs',$booking_id,['status'=>4]);
   $last_id1 = $booking_id;
   $venue_id=$booking['type_id'];
   $get_venue_name=selectOne('venue',['id'=>$venue_id]);
   $booking_name=$get_venue_name['name'];
   $msg="Kindly Note that your venue subscription for ".$booking_name." has expired.";
   $sql12="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
         VALUES ('".$last_id1."','".$msg."','Venue-Subscription','".$booker_index."','booking_logs',0,'".$current_year."','".$current_month."','".$current_date."')";
       mysqli_query($conn, $sql12);
}
   }
}