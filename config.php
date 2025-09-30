<?php
$servername = "localhost";
$username   = "root";
$password   = "wuapkn";
$dbname     = "school_manager";

// Create connection
$conn = @mysqli_connect($servername, $username, $password, $dbname);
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
 */ 
define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production 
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
			$url ='https://cbc.web-techs.co.zw/emails/';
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
        return $this->conn->query("SELECT * FROM exams Join subject on exams.course_id=subject.id where subject.index_number=$user ORDER BY exams.id DESC");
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
    if ($question['type'] === 'mcq') {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_type, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, 'mcq', ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $question['exam_id'], $question['question_text'], $question['option_a'], $question['option_b'], $question['option_c'], $question['option_d'], $question['correct_option']);
    } elseif ($question['type'] === 'structured') {
        $stmt = $conn->prepare("INSERT INTO questions (exam_id, question_type, question_text, answer_text) VALUES (?, 'structured', ?, ?)");
        $stmt->bind_param("iss", $question['exam_id'], $question['question_text'], $question['answer_text']);
    }
    $stmt->execute();
}





?>



