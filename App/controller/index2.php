<?php
  //$email=$_POST['email'];
   // $name=$_POST['full_name'];
   //  $index_number=$_POST['index_number'];
    // $type=$_POST['account_type'];

/*
$data=file_get_contents('php://input');
$data = json_decode($data, false);
$generated_code = $data->code;	
$type=$data->type;	
$username=$data->username;*/

$currentYear=date('Y');
//dd($type);
if($type!='Password'){
  $email="ryaen@realitatem.com";
  $link ='<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear Admin,</h4>

<p>New account verification has been made with Index '.$generated_code.':</p>


<p>To view more details please login to you platform and approve this user.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>

<div style="text-align:centerss; color: #1ed7bd; background: rgb(255,239,0);
background: -moz-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.cbc.web-techs.co.zw/emails/scholr_logo.png" width:100% height=100%>
</div>
</div>

</div>';  
$from = "ryaenmateu22@gmail.com";
$to = $email;
$subject =  $type.' Registration';
}
else{
    //$email=$data->email;
  $type="Scholr-Login-credentials";
  $password=$data->code;
  $link = 
'<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear '.$username.',</h4>

<p>Congradulations!, Your account has been verified and you new password is: '.$password.'</p>


<p>To view more details please login to you platform.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>
<div style="text-align:centerss; color: #1ed7bd;  background: rgb(255,239,0);
background: -moz-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.yourdomain.com/images/scholr_logo.png"  style="float:right" width="48" height="48" alt="No image">
</div>
</div>

</div>';

	$from = "ryaen@realitatem.com";
$to = $email;
$subject =  $type;
}

$body = $link;

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use phpmailer\PHPMailer;
use phpmailer\SMTP;
use phpmailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'ryaenmateu22@gmail.com';                     //SMTP username
    $mail->Password   = 'fuvk zrgd sfda xujq';  //for scholr                             //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom($from, 'Mailer');
    $mail->addAddress($to, $to);     //Add a recipient
   // $mail->addAddress('ellen@example.com');               //Name is optional
  //  $mail->addReplyTo('info@example.com', 'Information');
   // $mail->addCC('cc@example.com');
   // $mail->addBCC('bcc@example.com');

    //Attachments
   // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
   // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body    = $body;
   // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
























/*
$user="edubridge";
$password="=k345hnvrbHBHCEkJJ3r4hnfc";
$currentYear=date('Y');
if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
  header('WWW-Authenticate: Basic realm="Authentication"');
  header('HTTP/1.0 401 Unauthorized');
  exit;
}
elseif($_SERVER['PHP_AUTH_USER']!=$user && $_SERVER['PHP_AUTH_PW'] !=$password ){
    //dd($_SERVER['PHP_AUTH_USER']);
      header('WWW-Authenticate: Basic realm="Authentication"');
      header('HTTP/1.0 401 Unauthorized');
      exit;
}
elseif($_SERVER['PHP_AUTH_USER']!=$user || $_SERVER['PHP_AUTH_PW'] !=$password ){
      header('WWW-Authenticate: Basic realm="Authentication"');
      header('HTTP/1.0 401 Unauthorized');
      exit;
}
else{
function dd($value){
	echo "<pre>";
		print_r($value);
	echo "</pre>";
	exit();
}
//ini_set("include_path", '/home/tegnfina/php:' . ini_get("include_path"));
ini_set("include_path", '/home/webtechs/php:' . ini_get("include_path"));

require_once("Mail.php");
if(isset($_POST)){
  //$email=$_POST['email'];
   // $name=$_POST['full_name'];
   //  $index_number=$_POST['index_number'];
    // $type=$_POST['account_type'];

        //dd($_POST);
$data=file_get_contents('php://input');
$data = json_decode($data, false);
$generated_code = $data->code;		
$username=$data->username;
$email="ryaen@realitatem.com";
$type=$data->type;
//dd($type);

if($type!='Password'){
  $link ='<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear Admin,</h4>

<p>New account verification has been made with Index '.$generated_code.':</p>


<p>To view more details please login to you platform and approve this user.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>

<div style="text-align:centerss; color: #1ed7bd; background: rgb(255,239,0);
background: -moz-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.cbc.web-techs.co.zw/emails/scholr_logo.png" width:100% height=100%>
</div>
</div>

</div>';  
$from = "ryaen@realitatem.com";
$to = $email;
$subject =  $type.' Registration';
}
else{
    $email=$data->email;
  $type="Scholr-Login-credentials";
  $password=$data->code;
  $link = 
'<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear '.$username.',</h4>

<p>Congradulations!, Your account has been verified and you new password is: '.$password.'</p>


<p>To view more details please login to you platform.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>
<div style="text-align:centerss; color: #1ed7bd;  background: rgb(255,239,0);
background: -moz-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
background: linear-gradient(90deg, rgba(255,239,0,0.8127626050420168) 30%, rgba(9,23,46,0.9556197478991597) 61%, rgba(9,23,46,1) 80%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.yourdomain.com/images/scholr_logo.png"  style="float:right" width="48" height="48" alt="No image">
</div>
</div>

</div>';

	$from = "ryaen@realitatem.com";
$to = $email;
$subject =  $type;
}

$body = $link;

$host = "mail.web-techs.co.zw";
$username = "support@web-techs.co.zw";
$password = "Dev3l0pm3n+Gw@nZ";

$headers = array('From' => $from, 'To' => $to, 'Subject' => $subject, 'Content-type'=>'text/html', 'charset'=>'iso-8859-1');

$smtp = Mail::factory('smtp', array ('host' => $host,
                                     'auth' => true,
                                     'username' => $username,
                                     'password' => $password));

$mail = $smtp->send($to, $headers, $body);

if ( PEAR::isError($mail) ) {
    $mail_error= PEAR::isError($mail);
    dd($mail_error);
    echo("<p>Error sending mail</p>");
} else {
    dd($mail);
    echo("<p>Message sent.</p>");
}
}
}


below was taken from the email we are using as domain
<?php
$user="edubridge";
$password="=k345hnvrbHBHCEkJJ3r4hnfc";
$currentYear=date('Y');
if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
  header('WWW-Authenticate: Basic realm="Authentication"');
  header('HTTP/1.0 401 Unauthorized');
  exit;
}
elseif($_SERVER['PHP_AUTH_USER']!=$user && $_SERVER['PHP_AUTH_PW'] !=$password ){
    //dd($_SERVER['PHP_AUTH_USER']);
      header('WWW-Authenticate: Basic realm="Authentication"');
      header('HTTP/1.0 401 Unauthorized');
      exit;
}
elseif($_SERVER['PHP_AUTH_USER']!=$user || $_SERVER['PHP_AUTH_PW'] !=$password ){
      header('WWW-Authenticate: Basic realm="Authentication"');
      header('HTTP/1.0 401 Unauthorized');
      exit;
}
else{
function dd($value){
	echo "<pre>";
		print_r($value);
	echo "</pre>";
	exit();
}
//ini_set("include_path", '/home/tegnfina/php:' . ini_get("include_path"));
ini_set("include_path", '/home/webtechs/php:' . ini_get("include_path"));

require_once("Mail.php");
if(isset($_POST)){
  //$email=$_POST['email'];
   // $name=$_POST['full_name'];
   //  $index_number=$_POST['index_number'];
    // $type=$_POST['account_type'];

        //dd($_POST);
$data=file_get_contents('php://input');
$data = json_decode($data, false);
$generated_code = $data->code;		
$username=$data->username;
$email="ryaen@realitatem.com";
$type=$data->type;
//dd($type);

if($type!='Password'){
  $link ='<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear Admin,</h4>

<p>New account verification has been made with Index '.$generated_code.':</p>


<p>To view more details please login to you platform and approve this user.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>

<div style="text-align:centerss; color: #1ed7bd;  background: rgb(228,226,28);
background: -moz-linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: -webkit-linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.cbc.web-techs.co.zw/emails/scholr_logo.png" width:100% height=100%>
</div>
</div>

</div>';  
$from = "ryaen@realitatem.com";
$to = $email;
$subject =  $type.' Registration';
}
else{
    $email=$data->email;
   // dd($email);
  $type="Scholr-Login-credentials";
  $password=$data->code;
  $link = 
'<div style="text-align:justify;">
<h3>Do not reply - This is an auto-generated email.</h3>
<h4>Dear '.$username.',</h4>

<p>Congradulations!, Your account has been verified and you new password is: '.$password.'</p>


<p>To view more details please login to you platform.</p>

<p>Kind regards</p>

<h4 style="color: #fff;">Scholr</h4>

<hr/>
<div style="text-align:centerss; color: #1ed7bd;   background: rgb(228,226,28);
background: -moz-linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: -webkit-linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
background: linear-gradient(90deg, rgba(228,226,28,1) 30%, rgba(28,68,99,1) 61%, rgba(28,68,99,1) 82%, rgba(28,68,99,1) 90%);
padding:20px;">
<div class="row col-md-8">
<strong>Scholr (Pvt) Ltd.</strong><br>
Copyright &copy ' . $currentYear . ' | <a href="https://www.scholr.com/" style="color: ##0c807f;">Scholr</a><br>
(+263) 700000000 | (+263) 7222222222
</div>
<div class="row col-md-4">
<img src="https://www.yourdomain.com/images/scholr_logo.png"  style="float:right" width="48" height="48" alt="No image">
</div>
</div>

</div>';

$from = "ryaen@realitatem.com";
$to = $email;
$subject =  $type;
}

$body = $link;

$host = "mail.web-techs.co.zw";
$username = "support@web-techs.co.zw";
$password = "Dev3l0pm3n+Gw@nZ";

$headers = array('From' => $from, 'To' => $to, 'Subject' => $subject, 'Content-type'=>'text/html', 'charset'=>'iso-8859-1');

$smtp = Mail::factory('smtp', array ('host' => $host,
                                     'auth' => true,
                                     'username' => $username,
                                     'password' => $password));

$mail = $smtp->send($to, $headers, $body);

if ( PEAR::isError($mail) ) {
    $mail_error= PEAR::isError($mail);
    dd($mail_error);
    echo("<p>Error sending mail</p>");
} else {
    dd($mail);
    echo("<p>Message sent.</p>");
}
}
}
?


















*/
?>