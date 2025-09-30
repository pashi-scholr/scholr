<?php
error_reporting(0);
$servername = "scholrserver.mysql.database.azure.com";
$username   ="scholrAdmin";
$password   ="B_bPYm686_E";
$dbname     = "school_manager_db_test";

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
$conn->query("SET time_zone = '+02:00'");
/* PayPal REST API configuration 
 * You can generate API credentials from the PayPal developer panel. 
 * See your keys here: https://developer.paypal.com/dashboard/ 
 */ 
define('PAYPAL_SANDBOX', FALSE); //TRUE=Sandbox | FALSE=Production 
define('PAYPAL_SANDBOX_CLIENT_ID', 'Insert_PayPal_Client_ID_For_Sandbox_Here'); 
define('PAYPAL_SANDBOX_CLIENT_SECRET', 'Insert_PayPal_Secret_Key_For_Sandbox_Here'); 
define('PAYPAL_PROD_CLIENT_ID', 'Insert_Live_PayPal_Client_ID_Here'); 
define('PAYPAL_PROD_CLIENT_SECRET', 'Insert_Live_PayPal_Secret_Key_Here'); 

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
function selectAllCategoriesASC($table ,$condition=[])
{
  global $conn;
  $sql="SELECT * FROM $table";
  if(empty($condition))
  {
    $sql=$sql." ORDER BY category_name ASC";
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
    $sql=$sql." ORDER BY category_name ASC";
    //dd($sql);
     $stmnt= executeQuery($sql,$condition);
     $records = $stmnt->get_result()->fetch_all(MYSQLI_ASSOC);
     return $records;
  }

}

function selectAllSubCategoriesASC($table ,$condition=[])
{
  global $conn;
  $sql="SELECT * FROM $table";
  if(empty($condition))
  {
    $sql=$sql." ORDER BY sub_category_name ASC";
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
    $sql=$sql." ORDER BY sub_category_name ASC";
    //dd($sql);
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
    $sql=$sql." ORDER BY country_name ASC";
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

  function selectOneCourseLogDesc($table ,$condition){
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
       $sql=$sql." Order By registerd_at DESC LIMIT 1";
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
    $last_id = $conn->insert_id;
    $sql1="update timetable set subject_id='$last_id' where subject_id='$id'";
    mysqli_query($conn,$sql1);	
   $delete= delete('subject_preview',$id);
  }
  if(isset($_GET['accept']) && $_GET['accept']=='false'){
    $id=$_GET['c'];
   $delete= delete('subject_preview',$id);
   $sql1="delete from timetable where subject_id='$id'";
   mysqli_query($conn,$sql1);
   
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



// Function to fetch IP data from ipapi
function getIPData() {
  $url = "https://ipwho.is/";

  // Initialize cURL session
  $ch = curl_init();

  // Set cURL options
  curl_setopt($ch, CURLOPT_URL, $url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_TIMEOUT, 10);  // Timeout in seconds

  // Execute cURL session and capture the response
  $response = curl_exec($ch);

  // Check if any error occurred
  if (curl_errno($ch)) {
      echo 'cURL Error: ' . curl_error($ch);
      return null;
  }

  // Close cURL session
  curl_close($ch);

  // Decode the JSON response
  $data = json_decode($response, true);
//dd($data);
  // Check if json_decode was successful
  if ($data === null) {
      echo "Error decoding JSON response";
      return null;
  }

  return $data;
}

// Function to send data to the server (same server and same file)
function sendDataToServer($country, $region, $city) {
  // Example of sending data to the same server and file (via POST)
  $data = array(
      'country' => $country,
      'region' => $region,
      'city' => $city
  );

  // You can store the data in the session to make it accessible on the same server
  $_SESSION['ip_data'] = $data;
  
  // If you want to use this data in other scripts, it will be available via the session
  // Optionally, you can return this data to be processed further.
  return $data;
}
$ipData=[
      'country' => "South Africa",
            'region' => "South Africa",
            'city' => "South Africa"
      ]
    ;
// Check if location data is already cached
if (isset($_SESSION['ip_data']) && !empty($_SESSION['ip_data'])) {
     $_SESSION['ip_data']=
[
      'country' => $_SESSION['country'],
            'region' => $_SESSION['country'],
            'city' => $_SESSION['country']
      ]
    ;
    $ipData=$_SESSION['ip_data'];
} else {
    // Fetch IP data from the API
    $ipData = getIPData();
    if ($ipData && isset($ipData['country_name'], $ipData['region'], $ipData['city'])) {
        $userLocation = [
            'country' => $ipData['country_name'],
            'region' => $ipData['region'],
            'city' => $ipData['city']
        ];

        // Store the data in session for later use
        $_SESSION['user_location'] = $userLocation;
    } else {
        $userLocation = ['country' => 'Unknown', 'region' => 'Unknown', 'city' => 'Unknown'];
    }
}

// Check if data was successfully fetched
if ($ipData) {
 /* echo '<pre>';
  print_r($ipData); // Debug: Print the API response to see the structure
  echo '</pre>';*/
 /* $country = $ipData['country'];
  $region = $ipData['region'];
  $city = $ipData['city'];

  // Call the function to send the data to the same server (using session to persist data)
  $storedData = sendDataToServer($country, $region, $city);*/
} else {
  $country = "South Africa";
  $region = "Johanesburg";
  $city = "Cape Town";

  // Call the function to send the data to the same server (using session to persist data)
  $storedData = sendDataToServer($country, $region, $city);
}

	//check if the time aligns with the subscribed time
	function timeDifferenceInMinutes($time1,$time2){
		$starttime=strtotime($time1);
		$endtime=strtotime($time2);
	     
		$diffInseconds= abs($endtime-$starttime);

		$diffInMinutes=$diffInseconds/60;
		return $diffInMinutes;
	}

  function media_uploads($path,$filename){
    $videoFilePath = $path; // Local file path
   // $blobUrl = "https://csb100320036c529b6d.blob.core.windows.net/mymedia/".$filename."?sp=racwl&st=2025-03-25T05:31:29Z&se=2030-01-01T13:31:29Z&spr=https&sv=2024-11-04&sr=c&sig=CBHiZfzW27XQITmuAzBNalOGyHZy0mBkzfukwlrhQPU%3D";
    $blobUrl="https://scholrstorageaccount1.blob.core.windows.net/mymedia/".$filename."?sp=rawl&st=2025-05-14T07:45:50Z&se=2026-05-14T18:45:50Z&spr=https&sv=2024-11-04&sr=c&sig=xlb1I35HQuIe%2BB1Eox%2FHhtHBYXSkrnSuySghUhvR1IU%3D";
    $handle = fopen($videoFilePath, "rb");
    $fileSize = filesize($videoFilePath);
    
    $headers = [
      "x-ms-blob-type: BlockBlob",
      "Content-Length: $fileSize"
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $blobUrl);
    curl_setopt($ch, CURLOPT_PUT, true);
    curl_setopt($ch, CURLOPT_INFILE, $handle);
    curl_setopt($ch, CURLOPT_INFILESIZE, $fileSize);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true); // Ensure headers are included in the response
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get the HTTP status code
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE); // Get header size
    $responseBody = substr($response, $headerSize); // Separate body from headers
    $error = curl_error($ch);
    curl_close($ch);
    fclose($handle);

        // Debugging
     /* if ($responseBody === "") {
        return ["success" => true, "message" => "Upload successful! No body returned from Azure.", "blob_url" => $blobUrl];
      }
    /*

    $chunkSize = 4 * 1024 * 1024; // 4MB chunks
$fileSize = filesize($videoFilePath);
$handle = fopen($videoFilePath, "rb");

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $blobUrl);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-ms-blob-type: BlockBlob"]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true); // Ensure headers are included in the response

while (!feof($handle)) {
    $chunk = fread($handle, $chunkSize);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $chunk);
    curl_exec($ch);
}
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get the HTTP status code
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE); // Get header size
$responseBody = substr($response, $headerSize); // Separate body from headers
curl_close($ch);
fclose($handle);
*/
      if ($httpCode == 201) { // 201 = Created (success)
        return ["success" => true, "message" => "Upload successful!", "blob_url" => $blobUrl];
      } elseif ($error) {
        return ["success" => false, "message" => "Upload failed: " . $error];
      } else {
        return ["success" => false, "message" => "Upload failed. HTTP Code: " . $httpCode];
      }
  }

  $timezones = [
    // Africa
    "Algeria" => ["Africa/Algiers"],
    "Angola" => ["Africa/Luanda"],
    "Benin" => ["Africa/Porto-Novo"],
    "Botswana" => ["Africa/Gaborone"],
    "Burkina Faso" => ["Africa/Ouagadougou"],
    "Burundi" => ["Africa/Bujumbura"],
    "Cameroon" => ["Africa/Douala"],
    "Cape Verde" => ["Atlantic/Cape_Verde"],
    "Central African Republic" => ["Africa/Bangui"],
    "Chad" => ["Africa/Ndjamena"],
    "Comoros" => ["Indian/Comoro"],
    "Congo (Brazzaville)" => ["Africa/Brazzaville"],
    "Congo (Kinshasa)" => ["Africa/Kinshasa", "Africa/Lubumbashi"],
    "Djibouti" => ["Africa/Djibouti"],
    "Egypt" => ["Africa/Cairo"],
    "Equatorial Guinea" => ["Africa/Malabo"],
    "Eritrea" => ["Africa/Asmara"],
    "Eswatini" => ["Africa/Mbabane"],
    "Ethiopia" => ["Africa/Addis_Ababa"],
    "Gabon" => ["Africa/Libreville"],
    "Gambia" => ["Africa/Banjul"],
    "Ghana" => ["Africa/Accra"],
    "Guinea" => ["Africa/Conakry"],
    "Guinea-Bissau" => ["Africa/Bissau"],
    "Ivory Coast" => ["Africa/Abidjan"],
    "Kenya" => ["Africa/Nairobi"],
    "Lesotho" => ["Africa/Maseru"],
    "Liberia" => ["Africa/Monrovia"],
    "Libya" => ["Africa/Tripoli"],
    "Madagascar" => ["Indian/Antananarivo"],
    "Malawi" => ["Africa/Blantyre"],
    "Mali" => ["Africa/Bamako"],
    "Mauritania" => ["Africa/Nouakchott"],
    "Mauritius" => ["Indian/Mauritius"],
    "Morocco" => ["Africa/Casablanca"],
    "Mozambique" => ["Africa/Maputo"],
    "Namibia" => ["Africa/Windhoek"],
    "Niger" => ["Africa/Niamey"],
    "Nigeria" => ["Africa/Lagos"],
    "Rwanda" => ["Africa/Kigali"],
    "Senegal" => ["Africa/Dakar"],
    "Seychelles" => ["Indian/Mahe"],
    "Sierra Leone" => ["Africa/Freetown"],
    "Somalia" => ["Africa/Mogadishu"],
    "South Africa" => ["Africa/Johannesburg"],
    "South Sudan" => ["Africa/Juba"],
    "Sudan" => ["Africa/Khartoum"],
    "Tanzania" => ["Africa/Dar_es_Salaam"],
    "Togo" => ["Africa/Lome"],
    "Tunisia" => ["Africa/Tunis"],
    "Uganda" => ["Africa/Kampala"],
    "Zambia" => ["Africa/Lusaka"],
    "Zimbabwe" => ["Africa/Harare"],

    // Europe
    "United Kingdom" => ["Europe/London"],
    "Germany" => ["Europe/Berlin"],
    "France" => ["Europe/Paris"],
    "Italy" => ["Europe/Rome"],
    "Spain" => ["Europe/Madrid"],
    "Netherlands" => ["Europe/Amsterdam"],
    "Belgium" => ["Europe/Brussels"],
    "Switzerland" => ["Europe/Zurich"],
    "Austria" => ["Europe/Vienna"],
    "Denmark" => ["Europe/Copenhagen"],
    "Sweden" => ["Europe/Stockholm"],
    "Norway" => ["Europe/Oslo"],
    "Finland" => ["Europe/Helsinki"],
    "Poland" => ["Europe/Warsaw"],
    "Czech Republic" => ["Europe/Prague"],
    "Greece" => ["Europe/Athens"],
    "Portugal" => ["Europe/Lisbon"],
    "Russia" => ["Europe/Moscow", "Europe/Kaliningrad", "Asia/Yekaterinburg", "Asia/Novosibirsk", "Asia/Vladivostok"],

    // Asia
    "China" => ["Asia/Shanghai"],
    "Japan" => ["Asia/Tokyo"],
    "India" => ["Asia/Kolkata"],
    "South Korea" => ["Asia/Seoul"],
    "Indonesia" => ["Asia/Jakarta", "Asia/Makassar", "Asia/Jayapura"],
    "Pakistan" => ["Asia/Karachi"],
    "Bangladesh" => ["Asia/Dhaka"],
    "Turkey" => ["Europe/Istanbul"],
    "Philippines" => ["Asia/Manila"],
    "Vietnam" => ["Asia/Ho_Chi_Minh"],
    "Malaysia" => ["Asia/Kuala_Lumpur"],
    "Thailand" => ["Asia/Bangkok"],
    "Saudi Arabia" => ["Asia/Riyadh"],
    "United Arab Emirates" => ["Asia/Dubai"],
    "Iran" => ["Asia/Tehran"],
    "Israel" => ["Asia/Jerusalem"],

    // North America
    "Canada" => ["America/Toronto", "America/Vancouver", "America/Edmonton", "America/Winnipeg"],
    "Mexico" => ["America/Mexico_City", "America/Tijuana", "America/Cancun"],
    
    // U.S. States (Same as previous list)
    "California" => ["America/Los_Angeles"],
    "Texas" => ["America/Chicago", "America/Denver"],
    "New York" => ["America/New_York"],
    "Florida" => ["America/New_York", "America/Chicago"],
    "Hawaii" => ["Pacific/Honolulu"],
    "Alaska" => ["America/Anchorage"],

    // South America
    "Brazil" => ["America/Sao_Paulo", "America/Manaus", "America/Recife"],
    "Argentina" => ["America/Argentina/Buenos_Aires"],
    "Chile" => ["America/Santiago"],
    "Colombia" => ["America/Bogota"],
    "Peru" => ["America/Lima"],
    "Venezuela" => ["America/Caracas"],

    // Australia & Pacific
    "Australia" => ["Australia/Sydney", "Australia/Perth", "Australia/Adelaide"],
    "New Zealand" => ["Pacific/Auckland"],
    "Fiji" => ["Pacific/Fiji"],
    "Papua New Guinea" => ["Pacific/Port_Moresby"]
];

function convertTimeZone($time, $fromTimeZone, $toTimeZone) {
  $date = new DateTime($time, new DateTimeZone($fromTimeZone));
  $date->setTimezone(new DateTimeZone($toTimeZone));
  return $date->format('Y-m-d H:i');
}

// Check offsets dynamically
function getOffset($timezone, $time) {
  $date = new DateTime($time, new DateTimeZone($timezone));
  return $date->format('P'); // Outputs UTC offset
}

//*******************************************************************************************************************

  class ExamModel {
      public $conn;
  
      public function __construct($conn) {
          $this->conn = $conn;
      }
  
      public function createExam($data) {
          $stmt = $this->conn->prepare("INSERT INTO exams (course_id, title, type, start_time, end_time, question_type, total_questions, duration_minutes)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
          $stmt->bind_param("isssssii", $data['course_id'], $data['title'], $data['type'], $data['start_time'], $data['end_time'], $data['question_type'], $data['total_questions'], $data['duration_minutes']);
          return $stmt->execute();
      }
  
      public function addQuestion($exam_id, $text, $type) {
          $stmt = $this->conn->prepare("INSERT INTO questions (exam_id, question_text, question_type) VALUES (?, ?, ?)");
          $stmt->bind_param("iss", $exam_id, $text, $type);
          $stmt->execute();
          return $this->conn->insert_id;
      }
  
      public function addAnswer($question_id, $text, $is_correct) {
          $stmt = $this->conn->prepare("INSERT INTO answers (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
          $stmt->bind_param("isi", $question_id, $text, $is_correct);
          return $stmt->execute();
      }
  
      public function getExamQuestions($exam_id) {
          $stmt = $this->conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
          $stmt->bind_param("i", $exam_id);
          $stmt->execute();
          return $stmt->get_result();
      }
  
      public function getAnswers($question_id) {
          $stmt = $this->conn->prepare("SELECT * FROM answers WHERE question_id = ?");
          $stmt->bind_param("i", $question_id);
          $stmt->execute();
          return $stmt->get_result();
      }

      public function getAllExams($user) {
        return $this->conn->query("SELECT exams.*, subject.id as n, subject.index_number as index_number FROM exams Join subject on exams.course_id=subject.id where subject.index_number=$user ORDER BY exams.id DESC");
    }
    
    public function getExam($examId) {
        $result = $this->conn->query("SELECT * FROM exams WHERE id = $examId");
        return $result->fetch_assoc();
    }
    
    public function hasStudentAttempts($examId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM student_attempts WHERE exam_id = ?");
        $stmt->bind_param("i", $examId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        return $count > 0;
    }
    
    public function deleteExam($examId) {
        // Also delete related questions and answers if needed
        $this->conn->query("DELETE FROM exams WHERE id = $examId");
    }

  }
    function save_question($question) {
    global $conn;
    if ($question['type'] === 'multiple_choice') {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_type, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?,'multiple_choice', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $question['exam_id'], $question['question_text'], $question['option_a'], $question['option_b'], $question['option_c'], $question['option_d'], $question['correct_option']);
    } elseif ($question['type'] === 'structured') {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_type, question_text, answer_text) VALUES (?, 'structured', ?, ?)");
        $stmt->bind_param("iss", $question['exam_id'], $question['question_text'], $question['answer_text']);
    }
    $stmt->execute();
}
function getStructuredAnswer($questionId) {
  global $conn;
    $stmt = $this->$conn->prepare("SELECT answer_text FROM questions WHERE id = ?");
    $stmt->bind_param("i", $questionId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function processZipAndUpload($fileKey, $typeFolder, &$collectedUrls) {
    global $conn;

    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return;
    }

    $zipTmpPath = $_FILES[$fileKey]['tmp_name'];
    $zip = new ZipArchive;

    if ($zip->open($zipTmpPath) === TRUE) {
        $extractPath = 'temp_zip/' . uniqid("{$typeFolder}_", true);
        mkdir($extractPath, 0777, true);
        $zip->extractTo($extractPath);
        $zip->close();

        $files = scandir($extractPath);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;

            $fullPath = $extractPath . '/' . $file;

            // Upload to blob container (your function)
            $upload = media_uploads($fullPath, $file, $typeFolder); // assuming media_uploads returns ['success'=>true, 'blob_url'=>'...']

            if ($upload['success']) {
                $collectedUrls[] = $upload['blob_url'];
            }
        }
    } else {
        echo "<script>alert('Failed to open $fileKey ZIP.');</script>";
    }
}

function runQuery($query) {
    global $conn;
    $result = $conn->query($query);
    $data = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    return $data;
}

// Define this in a config.php or at the top of your footer.php
/*$baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$baseUrl .= "://".$_SERVER['HTTP_HOST'];

// Optional: If your project is inside a subfolder
$baseUrl .= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');*/
?>
