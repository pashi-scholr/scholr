<?php 
ob_start();
session_start();
/*if (!isset($_SESSION['index_number'])) {
  // Redirect to the login page if not logged in
  header("Location: login.php");
  exit();  // Stop script execution after redirection
}*/
/*
  include_once('../controller/config.php');
$get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
//dd($get_user);
if($get_user['type']=="Admin"){
   $get_student=selectOne('Admin',['index_number'=>$_SESSION['index_number']]);
   $country=$get_student['country']; 
}
elseif($get_user['type']=="Teacher"){
$get_student=selectOne('Teacher',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}elseif($get_user['type']=="Student"){
  $get_student=selectOne('student',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}elseif($get_user['type']=="Parents"){
   $get_student=selectOne('Parents',['index_number'=>$_SESSION['index_number']]);
   $country=$get_student['country']; 
}elseif($get_user['type']=="Institution"){
  $get_student=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
  $country=$get_student['country']; 
}
$_SESSION['country']=$country;
if (isset($_SESSION['country']) && !empty($_SESSION['country'])) {
    $_SESSION['ip_data']=
[
      'country' => $_SESSION['country'],
            'region' => $_SESSION['country'],
            'city' => $_SESSION['country']
      ]
    ;
}
*/
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <!-- <meta http-equiv="Content-Security-Policy" content="script-src 'self' https://www.paypal.com;">-->
  <title>Scholr</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/iCheck/flat/blue.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="../plugins/colorpicker/bootstrap-colorpicker.min.css">
  <!--Phone codes--->
  <link
     rel="stylesheet"
     href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"
   />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

  <!-- jvectormap -->
  <link rel="stylesheet" href="../plugins/jvectormap/jquery-jvectormap-1.2.2.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="../plugins/datepicker/datepicker3.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker-bs3.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
   <!-- DataTables
    <link rel="stylesheet" href="../plugins/datatables/dataaTables.bootstrap.css">
 -->
	<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/keytable/2.12.1/css/keyTable.bootstrap.min.css">

    <link rel="icon" href="../uploads/scholr_logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" />
    
    <!-- jQuery 2.1.4 --> 
    <script src="../plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <!-- DataTables 
    <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../plugins/datatables/dataTables.bootstrap.min.js"></script>
-->
	<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/3.1.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.print.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/keytable/2.12.1/js/dataTables.keyTable.min.js"></script>
	<script src="https://cdn.datatables.net/keytable/2.12.1/js/keyTable.bootstrap.min.js"></script>




    <!-- iCheck 1.0.1 -->
    <script src="../plugins/iCheck/icheck.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/app.min.js"></script>
    <!-- AdminLTE for demo purposes 
    <script src="../dist/js/demo.js"></script>-->
   	<!-- Chart JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.4.0/Chart.bundle.js"> </script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.4.0/Chart.js"> </script>
    <!-- Select2 -->
    <script src="../plugins/select2/select2.full.min.js"></script>
    <!-- InputMask -->
    <script src="../plugins/input-mask/jquery.inputmask.js"></script>
    <script src="../plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
    <script src="../plugins/input-mask/jquery.inputmask.extensions.js"></script>
    <!-- date-range-picker -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
    <script src="../plugins/daterangepicker/daterangepicker.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- page script -->
     <!---CK EDITOR 5-->
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.css">
<!---SELECT 2-->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<!-- FullCalendar CSS + JS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>


    <script>
      $(function () {
		let table =new DataTable('#example1', {
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        }
    }
});

$("#example3").DataTable({

});

        $('#example2').DataTable({
          "paging": true,
          "lengthChange": false,
          "searching": false,
          "ordering": true,
          "info": true,
          "autoWidth": false
        });
      });
    </script><!-- Here is the End of page script--> 
    
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->


<style>
.box-footer,.box{
	/*background-image: url('../uploads/scholr_background_watermark.png');*/
}
.content-logo{
	background-image: url('../uploads/login_background.webp');
	
}
.wrapper{
  background-color:rgba(236,240,245,255) !important;
}
.main-sidebar {
    position: fixed;        
    top: 50px;              
    left: 7px;             
    bottom: 10px;           
    width: 215px;
    border-radius: 50px;    
    background-color: #3a576c; 
    z-index: 1000;          
    margin: 0;              
    max-height: calc(100vh - 60px); /* allow space at bottom for radius */
    overflow-y: auto;       /* scrolling enabled */
    scrollbar-width: none;  /* hide scrollbar in Firefox */
    padding-bottom: 20px;   /* keep content from overlapping the curve */
    padding-top:5px
}
/* Hide scrollbar for Chrome, Safari, Edge */
.main-sidebar::-webkit-scrollbar {
    display: none;
}

/* Make header fixed */
.main-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 50px; /* adjust to match your header height */
    z-index: 1100; /* keeps it above sidebar & content */
}

/* Push content below header */
.wrapper,
.content-wrapper {
    margin-top: 20px; /* same as header height */
}
.modal {
    z-index: 1200 !important;
    
}
.modal-backdrop {
    z-index: 1190 !important;
}
.introjs-button {
  border-radius: 50px !important;
  padding: 6px 16px; /* optional, looks better with pill shape */
}
.introjs-nextbutton {
  backgrsound-color: #1c4463 !important;
  colsor:white !important;
}
.introjs-tooltip {
  border-radius: 25px !important; /* adjust value to your liking */
  overflow: hidden; /* keeps inner content from spilling outside corners */
}


.panel-heading, .modal-header{
  background: rgb(255,255,255);
background: -moz-linear-gradient(90deg, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%);
background: -webkit-linear-gradient(90deg, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%);
background: linear-gradient(90deg, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%, rgba(28,68,99,1) 90%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff',endColorstr='#1c4463',GradientType=1);
color:white !important;
	}

.quick-nav-tabs {
  display: flex;
  align-items: center;
  margin-top:10px;
  margin-bottom:10px;
}

.quick-nav-tabs > li {
  margin-right: 10px;
  position: relative;
}

.nav-pill {
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: hotpink;
  color: white !important;
  border-radius: 50px;
  font-weight: 500;
  transition: background-color 0.3s ease;

  height: 20px;
  max-width: 130px;
  width: 100%;
  overflow: hidden;
  padding: 0 6px;
  text-align: center;
  font-size: 12px;
  line-height: 1;
}

.nav-pill .all-main {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 3px; /* adds spacing between icon, text, caret */
  width: 100%;
  height: 100%;
}

.nav-pill i {
  font-size: 12px;
  line-height: 1;
  display: flex;
  align-items: center;
  justify-content: center;
}

.nav-pill .caret {
  margin-left: 2px;
  display: inline-block;
  vertical-align: middle;
  font-size: 10px;
  margin-top: 1px;
}


.nav-pill:hover,
.quick-nav-tabs > li.open .nav-pill {
  background-color: #d91d8e;
  text-decoration: none;
}

.quick-nav-tabs .dropdown-menu {
  background-color: white;
  border-radius: 10px;
  min-width: 180px;
  margin-top: 8px;
  padding: 10px 0;
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.quick-nav-tabs .dropdown-menu li a {
  padding: 10px 20px;
  color: #333;
  white-space: nowrap;
}

.quick-nav-tabs .dropdown-menu li a:hover {
  background-color: #f7f7f7;
  color: #000;
}
.image-upload-box {
  border: 2px dashed #ccc;
  padding: 15px;
  text-align: center;
  position: relative;
  height: 230px;
  cursor: pointer;
  transition: 0.3s;
}

.image-upload-box.dragover {
  border-color: #007bff;
  background-color: #f0f8ff;
}

.preview-img {
  width: 130px;
  height: 150px;
  object-fit: cover;
  border: 1px solid #ccc;
  margin-bottom: 10px;
  display: block;
  margin-left: auto;
  margin-right: auto;
}

.upload-instruction {
  font-size: 14px;
  color: #666;
}

.upload-instruction .upload-btn {
  background: none;
  border: none;
  color: #007bff;
  text-decoration: underline;
  cursor: pointer;
  padding: 0;
}
.file-input {
  display: none !important;
  visibility: hidden !important;
  height: 0;
  width: 0;
  overflow: hidden;
  position: absolute;
  z-index: -1;
}
.image-upload-box {
  border: 2px dashed #ccc;
  padding: 15px;
  text-align: center;
  border-radius: 10px;
  transition: border-color 0.3s ease;
  background-color: #fafafa;
  position: relative;
}

.image-upload-box:hover {
  border-color: hotpink;
}
.file-upload-box {
  border: 2px dashed #ccc;
  padding: 15px;
  text-align: center;
  border-radius: 10px;
  transition: border-color 0.3s ease;
  background-color: #fafafa;
  position: relative;
}

.file-upload-box:hover {
  border-color: hotpink;
}
.preview-img {
  width: 100%;
  height: 180px;
  object-fit: contain;
  background: url('../uploads/drag_and_drop_image.png') center center no-repeat;
  background-size: 50px;
  border-radius: 8px;
  margin-bottom: 10px;
  border: 1px solid #ddd;
}
#minimizedChatsContainer {
  position: fixed;
  bottom: 20px;
  right: 20px;
  display: flex;
  flex-direction: row-reverse;
  gap: 10px;
  z-index: 9999;
}

.minimized-chat-icon {
  position: relative;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-size: cover;
  background-position: center;
  border: 2px solid #ddd;
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
  cursor: pointer;
}

.minimized-chat-icon:hover::after {
  content: attr(data-name);
  position: absolute;
  bottom: 110%;
  left: 50%;
  transform: translateX(-50%);
  background: #333;
  color: #fff;
  font-size: 12px;
  padding: 4px 8px;
  border-radius: 5px;
  white-space: nowrap;
  pointer-events: none;
  opacity: 0.9;
}

.minimized-close-btn {
  position: absolute;
  top: -5px;
  right: -5px;
  background: red;
  color: white;
  font-size: 12px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  line-height: 16px;
  text-align: center;
  cursor: pointer;
  font-weight: bold;
}
.upload-btn {
  background-color: hotpink;
  color: white;
  border: none;
  padding: 5px 12px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1.3rem;
}

.upload-instruction p {
  margin: 0;
}

.error-text {
  font-size: 0.8rem;
}
@media (max-width: 768px) {
  .quick-nav-tabs {
    display: none !important;
  }
}
    .unread-marker {
    text-align: center;
    font-size: 12px;
    color: gray;
    padding: 4px 0;
    font-style: italic;
}
.msg-time {
    display: block;
    font-size: 11px;
    color: #fff;
    margin-top: 4px;
    text-align: right;
}

    .badge-danger {
    background-color: red;
    color: white;
    padding: 3px 7px;
    border-radius: 12px;
    font-size: 12px;
}
    .msg-preview {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
    max-width: 100%;
}
#tableMyFriend tr {
    transition: background-color 0.3s ease;
    cursor: pointer;
}

#tableMyFriend tr:hover {
    background-color: #f5f5f5;
}
#chatModalBody {
    max-height: 80vh;
    overflow-y: auto;
}
.msg-p1{
	
	max-width:250px !important;
	word-break: break-all;
	float:right;
	text-align:left;
	font-size:11px;  
	font-weight:700;
	
	background-color:#5bc0de;
	color:white;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}

.msg-p2{
	
	max-width:250px !important;
	word-break: break-all;
	float:left;
	text-align:left;
	font-size:11px;  
	font-weight:600;
	
	background-color:#dbdada;
	color:black;
	border-radius:15px;
	padding:7px;
	font-family:Gotham, "Helvetica Neue", Helvetica, Arial, sans-serif;
}

.friend-image{
	float: left;
	width: 80px;
	height: 80px;
	
	
	text-align: center;
	
}
/* Hide scrollbar but keep scroll functionality 
#chatModal .modal-dialog {
    overflow: hidden;
}*/
#conversation-panel-body {
   /* height: 60vh;*/
    overflow-y: auto;
    -ms-overflow-style: none;  /* IE/Edge */
    scrollbar-width: none;     /* Firefox */
}
.rounded-input {
    border-radius: 50px;        /* makes it fully rounded */
    border: 1px solid #ccc;     /* optional: subtle border */
    padding: 10px 20px 10px;         /* add horizontal padding for better look */
    outline: none;              /* remove default focus outline */
    transition: 0.3s all ease;  /* smooth hover/focus effect */
}

.rounded-input:focus {
    border-color: #3a576c;      /* optional: change border on focus */
    box-shadow: 0 0 5px rgba(58, 87, 108, 0.5); /* subtle shadow */
}
/* For select fields */
.rounded-select {
    border-radius: 50px;
    border: 1px solid #ccc;
    padding: 8px 15px;   /* slightly smaller padding to avoid cutting text */
    outline: none;
    transition: 0.3s all ease;
    box-sizing: border-box;
    background-color: #fff;
    appearance: none;    /* optional: remove default arrow for custom styling */
}
.btn-primary {
  background-color:#1c4463 !important;
}
.rounded-heading {
    border-radius: 50px; /* makes it pill/round */
}


.reviews-chat {
    background: #f9f9f9;
    border-radius: 5px;
    padding: 10px;
    max-height: 300px;
    overflow-y: auto;
}

.review-item {
    display: flex;
    margin-bottom: 15px;
}

.review-item img {
    border-radius: 50%;
}

.review-item p {
    margin: 5px 0;
}

.review-item small {
    color: #888;
    font-size: 0.85em;
}

/* Toggle styling */
.toggle-btn {
  display: inline-flex;
  position: relative;
  background: #f0f0f0;
  border-radius: 50px;
  overflow: hidden;
  width: 200px;
  cursor: pointer;
  font-weight: 600;
  font-size: 14px;
}
.toggle-btn .option {
  flex: 1;
  text-align: center;
  padding: 10px 0;
  z-index: 2;
  transition: color 0.3s ease;
}
.toggle-btn .option.active {
  color: white;
}
.toggle-btn .indicator {
  position: absolute;
  top: 0;
  left: 0;
  width: 50%;
  height: 100%;
  background: #1c4463;
  border-radius: 50px;
  transition: all 0.3s ease;
  z-index: 1;
}
.error-indicator {
  display: inline-block;
  vertical-align: middle;
}

</style>

</head>
