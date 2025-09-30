<?php
include_once('head.php');
include_once('../controller/config.php');

if (!isset($_SESSION['index_number']) || $_SESSION['type'] != 'Student') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid job ID.";
    exit;
}

$job_id = intval($_GET['id']);
$student_index = $_SESSION['index_number'];

// Get the job
$job_sql = "SELECT * FROM job_enquiries WHERE id = $job_id AND student_index = '$student_index'";
$job_result = mysqli_query($conn, $job_sql);

if (mysqli_num_rows($job_result) == 0) {
    echo "You are not authorized to view this job or it doesn't exist.";
    exit;
}

$job = mysqli_fetch_assoc($job_result);

// Get subject price
$subject_price = 0;
$subject_name = 'All';



// Get responses
$response_sql = "SELECT r.*, t.full_name, t.image_name 
                 FROM job_responses r
                 JOIN teacher t ON r.teacher_index_number = t.index_number
                 WHERE r.job_id = $job_id
                 ORDER BY r.created_at DESC";
$response_result = mysqli_query($conn, $response_sql);

// Include user UI
$get_user = selectOne('user', ['index_number' => $_SESSION['index_number']]);
$user_type = $get_user['type'];

switch ($user_type) {
    case "Admin":
        include_once('header_admin.php'); include_once('sidebar.php'); break;
    case "Teacher":
        include_once('header_teacher.php'); include_once('sidebar2.php'); break;
    case "Student":
        include_once('header_student.php'); include_once('sidebar1.php'); break;
    case "Parents":
        include_once('header_parents.php'); include_once('sidebar3.php'); break;
    case "Institution":
        include_once('header_institution.php'); include_once('sidebar5.php'); break;
    default:
        echo "<p>User type not supported.</p>"; exit;
}


include_once('alert.php');
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Job / Tender Responses</h1>
                <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Courses Tenders</a></li>
        </ol>
    </section>

    <section class="content">
        <style>
            .panel-job {
                background: #fff;
                border-radius: 6px;
                padding: 20px;
                margin-bottom: 30px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            }
            .job-title {
                font-size: 24px;
                font-weight: bold;
                margin-bottom: 10px;
            }
            .job-meta {
                color: #777;
                margin-bottom: 15px;
            }
            .response-card {
                border: 1px solid #e2e2e2;
                background: #fff;
                border-radius: 6px;
                padding: 15px;
                margin-bottom: 20px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            }
            .educator-img {
                width: 70px;
                height: 70px;
                border-radius: 50%;
                object-fit: cover;
                margin-right: 15px;
            }
            .educator-header {
                display: flex;
                align-items: center;
                margin-bottom: 10px;
            }
            .educator-header h4 {
                margin: 0;
                font-size: 18px;
            }
            .text-muted {
                font-size: 12px;
                color: #999;
            }
            .enroll-btn {
                margin-top: 10px;
            }
        </style>

        <div class="container">
            <div class="panel-job">
                <div class="job-title"><?= htmlspecialchars($job['title']) ?></div>
                <div class="job-meta">
                    <b>Subject:</b> <?= htmlspecialchars($subject_name) ?> |
                    <b>Budget:</b> <?= htmlspecialchars($job['currency'] . ' ' . $job['proposed_price']) ?> |
                    <b>Posted:</b> <?= date("F j, Y", strtotime($job['created_at'])) ?>
                </div>
                <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
            </div>

            <h3 style="margin-bottom: 20px;">Educator Responses</h3>
                <div class="container">
                    <div class="row">
                           <div class="col-md-3">
            <?php if (mysqli_num_rows($response_result) > 0): ?>
                <?php while ($response = mysqli_fetch_assoc($response_result)):
    $subject_id = intval($response['subject_id']);
    $subject_sql = "SELECT name, price FROM subject WHERE id = $subject_id LIMIT 1";
    $subject_result = mysqli_query($conn, $subject_sql);
    if ($subject_row = mysqli_fetch_assoc($subject_result)) {
        $subject_name = $subject_row['name'];
        $subject_price = $subject_row['price'];
    }

                     ?>
                    <div class="response-card">
                        <div class="educator-header">
                            <img src="<?= $response['image_name'] ?  '../'.$response['image_name'] : '../uploads/empty_profile_picture.webp' ?>" class="educator-img" alt="Educator">
                            <div>
                                <h4><?= htmlspecialchars($response['full_name']) ?></h4>
                                <span class="text-muted">Submitted on <?= date("F j, Y, g:i a", strtotime($response['created_at'])) ?></span>
                            </div>
                        </div>
                        <p><b>Message:</b><br><?= nl2br(htmlspecialchars($response['message'])) ?></p>
                         <p><b>Subject/Course Offered:</b> <?= nl2br(htmlspecialchars($subject_name)) ?></p>
                        <p><b>Original Course Price:</b> <?= $job['currency']." ".number_format($subject_price, 2) ?></p>
                        <p><b>Negotiated Price:</b> <?= $job['currency']." ".number_format($response['quote'], 2) ?></p>
                        

                        <form method="POST" action="enroll_course.php" class="enroll-btn">
                            <input type="hidden" name="job_id" value="<?= $job_id ?>">
                            <input type="hidden" name="teacher_index" value="<?= $response['teacher_index_number'] ?>">
                            <input type="hidden" name="quote" value="<?= $response['quote'] ?>">
                           <?php if($job['currency']=="ZAR"){
                  ?>
                <a href="#modalUpdateform2" onClick="showModal2(this)" class=""  data-id="<?php echo $response['subject_id']; ?>,<?php echo $response['quote'];?>" data-toggle="modal">
                <button type="button" style="border-radius: 0px;" class="btn btn-success btn-lg btn-block enroll-btn">Enroll with <?= htmlspecialchars($response['full_name']) ?></button></a>
                  <?php }else{ ?>
                    <a href="#modalUpdateform" onClick="showModal1(this)" class=""  data-id="<?php echo $response['subject_id']; ?>,<?php echo $response['quote'];?>" data-toggle="modal">
                    <button type="button" style="border-radius: 0px;" class="btn btn-success btn-lg btn-block enroll-btn">Enroll with <?= htmlspecialchars($response['full_name']) ?></button></a>
                    <?php }?>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info">No responses yet. Please check again later.</div>
            <?php endif; ?>

                           </div>
                    </div>
                </div>
               
        </div>
    </section>

    <!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalUpdateform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Checkout:</h4>
                			</div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body--> 
                        <div class="teacherProfile">
                            <div class="image1">
                              <?php ?>
                              <video id="photo" width="600" height="200" class="img-box img-responsive" controls><source id="photo" type="video/mp4"></video>
                            </div>
                            <div class="education1">
                              <h5 id="educationDescription1"></h5>
                              <p><i class="fa fa-calendar"></i> Starting Date: <span id="course_start_date"></span></p>
                              <p><i class="fa fa-clock-o"></i> Duration (Mo): <span id="course_duration"></span></p>
                              <p><i class="fa fa-list-ol"></i> Total Lessons: <span id="course_lessons"></span></p>
                              <p><i class="fa fa-repeat"></i> Course Frequency: <span id="course_frequency"></span></p>
                            </div>
                            <div class="rating1">
                              <p>Rating:<span id="rate1" ></span>
                              <span class="fa fa-star" id="star11" ></span>
                              <span class="fa fa-star" id="star12"></span>
                              <span class="fa fa-star" id="star13"></span>
                               <span class="fa fa-star" id="star14"></span>
                                <span class="fa fa-star" id="star15"></span>
                              </p>
                            </div>
                          </div>
                        <div id="divSubject">
                      			<h3 id="name1"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<p  id="description1" ></p>
                    		</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount1" ></h2>&nbsp; <small><strong id="vat_statement"></strong></small>
                    		</div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="total_amount"  name="total_amount" value="" />
                                    <input type="hidden" id="id1"  name="id" value="" />
                                      <?php  if($_SESSION['type'] == "Student"){?><div id="book-slots-button-container" class="mt-3"></div><div id="paypal-button-container"></div>
                                    <?php }else{?>
                                        <h3><p class="text-danger"><strong>NB:Create a Student Profile to Purchase this Course!</strong></p></h3>
                                        <div id="paypal-button-container"></div>
                                      <?php }?>
                                     <input type="hidden" name="payment_for" id="payment_for" value="course_payment">
                                    <input type="hidden" id="coupon_discount"  name="coupon_discount" value="" />
                                    <input type="hidden" name="index_number" id="index_number" value="">
                                    <input type="hidden" name="currency" id="currency" value="">
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->   


  <!--Modal-Update form //MSK-00114-->  
<div class="modal msk-fade" id="modalUpdateform2" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform2" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Checkout:</h4>
                			</div>
                			<form action="https://www.payfast.co.za/eng/process" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body--> 
                          <div class="teacherProfile">
                            <div class="image">
                              <?php ?>
                              <video id="photo2" width="600" height="200" class="img-box img-responsive" controls><source  type="video/mp4"></video>
                            </div>
                            <div class="education">
                              <h5 id="educationDescription"></h5>
                              <p><i class="fa fa-calendar"></i> Starting Date: <span id="course_start_date1"></span></p>
                              <p><i class="fa fa-clock-o"></i> Duration (Mo): <span id="course_duration1"></span></p>
                              <p><i class="fa fa-list-ol"></i> Total Lessons: <span id="course_lessons1"></span></p>
                              <p><i class="fa fa-repeat"></i> Course Frequency: <span id="course_frequency1"></span></p>
                            </div>
                            <div class="rating">
                              <p>Rating:-  <span id="rate" ></span>
                              <span class="fa fa-star" id="star1" ></span>
                             <span class="fa fa-star" id="star2"></span>
                              <span class="fa fa-star" id="star3"></span>
                               <span class="fa fa-star" id="star4"></span>
                                <span class="fa fa-star" id="star5"></span>
                              </p>
                            </div>
                          </div>
                        <div id="divSubject">
                      			<h3 id="name2"><h3>
                    		</div>
							          <div  id="divDescription">
                      			<p  id="description2" ></p>
                    		</div>

                        <div  id="divAmount">
                      			<h2  id="total_amount2" ></h2> &nbsp; <small><strong id="vat_statement2"></strong></small>
                    		</div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="https://scholrs.com/scholr/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_processor.php/notify">

                                    <input type="hidden" name="amount" id="amount">
                                    <input type="hidden" name="item_name" id="item_name">
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
                                    <input type="hidden" name="custom_int2" value="001">
                                    <input type="hidden" name="custom_str1" id="coupon_discount2">
                                    <input type="hidden" name="name_first" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['full_name'])) {echo $get_user['full_name'];}else{ echo "N/A";} ?>">
                                    <input type="hidden" name="email_address" value="<?php $get_user=selectOne('student',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['email'])) {echo $get_user['email']; }else{ echo "N/A";}?>">
                                    <!--<input type="hidden" name="cell_number" value="">-->
                                    <?php
/**
 * @param array $data
 * @param null $passPhrase
 * @return string
 */
function generateSignature($data, $passPhrase = null) {
    // Create parameter string
    $pfOutput = '';
    foreach( $data as $key => $val ) {
        if($val !== '') {
            $pfOutput .= $key .'='. urlencode( trim( $val ) ) .'&';
        }
    }
    // Remove last ampersand
    $getString = substr( $pfOutput, 0, -1 );
    if( $passPhrase !== null ) {
        $getString .= '&passphrase='. urlencode( trim( $passPhrase ) );
    }
    return md5( $getString );
}?>
                                   <!--<input type="hidden" name="signature" value="<?php 
                                     //$data=array('name_first'=>$get_user['full_name'],'email_address'=>$get_user['email']);
                                     //$passPhrase="23gHjksRBWatg3";
                                  // echo generateSignature($data,$passPhrase);?>">-->
                                    <?php if($_SESSION['type'] == "Student"):?> <div id="book-slots-button-container1" class="mt-3"></div>
                                    <input type="submit" value="Pay Now" class="btn btn-info" style="width: 100%; margin-top: 5px;">
                                    <?php else:?>
                                      <p><strong>NB:</strong>Create a Student Profile to Purchase this Course!</p>
                                    <?php endif;?>
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->  
    
<!--redirect your own url when clicking browser back button -->
<?php
$logged_user=$_SESSION['index_number'];
?>
<script>
function showModal1(Updateform){

	 var data= $(Updateform2).data("id");
     var array= data.split(',');
 
      var Id = array[0]; 
	var path = "../"; 
	
	var xhttp = new XMLHttpRequest();//MSK-00116-Ajax Start
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				
				var myArray1 = eval( xhttp.responseText );
			 //educator reviews
       var roundback1=0;
       var imagePath3 = myArray1[19];
      var stars1=myArray1[12];
      var reviews1=myArray1[13];
      var rating1=stars1/reviews1;
      var roundback1=Math.floor(rating1);
   
      document.getElementById("rate1").innerText=roundback1;
      //console.log(myArray1);
      if(roundback1==1){
        star11=document.getElementById("star11");
        star11.classList.add("checked");

      }
      if(roundback1==2){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
      }
      if(roundback1==3){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
      }
      if(roundback1==4){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star12.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
        star14=document.getElementById("star14");
        star14.classList.add("checked");
      }
      if(roundback1==5){
        star11=document.getElementById("star11");
        star11.classList.add("checked");
        star12=document.getElementById("star12");
        star2.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
        star14=document.getElementById("star14");
        star14.classList.add("checked");
        star15=document.getElementById("star15");
        star15.classList.add("checked");
      }




      document.getElementById("photo").src=imagePath3;
      document.getElementById('educationDescription1').innerText=myArray1[15];
      
      //end educator review
			console.log(myArray1);
				//MSK-00118
				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name1").innerText =myArray1[1];
				document.getElementById("description1").innerHTML =myArray1[2];

        document.getElementById("course_duration").innerText =myArray1[24];
				document.getElementById("course_lessons").innerText =myArray1[25];
				document.getElementById("course_frequency").innerText =myArray1[27];
        document.getElementById("course_start_date").innerText =myArray1[22];
      //Get the current Location
      fetch("https://ipapi.co/json/")
  .then(response => response.json())
  .then(data => {
    var country=data.country_name;
    var region=data.region;
    var city=data.city;

   sendDataToServer(country,region,city);
    //console.log("Country:", data.country_name); // United States
    //console.log("State:", data.region); // e.g., California, Texas
    //console.log("City:", data.city); // e.g., Los Angeles, Houston
  })
  .catch(error => {
  showErrorAndReload();
  console.error("Error fetching IP data:", error)
      });
//End of get current location
function sendDataToServer(country,region,city){
      var xhttp222 = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp222.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
     // console.log(xhttp222.responseText);
      var myArray222 = eval( xhttp222.responseText );
      var vat=myArray222[0];
      var exemption_status=myArray222[1];
      var currency=myArray1[9];
      var amountwithoutvat= myArray1[6];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  exchange_rate=myArray222[2];
      var  original_rate=myArray1[20];
      var exchange_currency=myArray222[3];
      var currency=myArray222[3];
      var amountwithVat = (amountwithVat*(exchange_rate/original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithVat;
       var vat_statement="VAT Applied";
      }else{
        var currency=myArray222[3];
        var  exchange_rate=myArray222[2];
        var  original_rate=myArray1[20];
      var amountwithVat = (amountwithoutvat*(exchange_rate/original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithoutvat;
        var vat_statement="";
       // console.log(exchange_rate,original_rate,amountwithVat)
      }
      var amountwithVat=array[1];
      var displayAmountWithVat=array[1];
      document.getElementById("total_amount").value = amountwithVat;
      document.getElementById("total_amount1").innerText =displayAmountWithVat;
      document.getElementById("vat_statement").innerText=vat_statement;
      document.getElementById("currency").value =currency;
      }
    };
    xhttp222.open("GET", "../model/get_vat.php?country=" + country+ "&region=" + region + "&city="+city , true);//MSK-00116-Ajax End											
    xhttp222.send();
    }
      // Function to alert user and reload the page on error
function showErrorAndReload() {
  alert("An error occurred while fetching your location. Please try again later.");
  location.reload();
}
       
      //  document.getElementById("payment_for").value ='course_payment';
        document.getElementById("index_number").value =<?php echo $logged_user?>;
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);//MSK-00116-Ajax End											
  		xhttp.send();
	 
};

function showModal2(Updateform2){

 var data= $(Updateform2).data("id");
 var array= data.split(',');
 
var Id = array[0]; 
//console.log(array);
var path = "../"; 

var xhttp = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
        //console.log(xhttp.responseText);
      var myArray2 = eval( xhttp.responseText );
      //educator reviews
      var roundback=0;
      var imagePath2 = myArray2[19];
      var stars=myArray2[12];
      var reviews=myArray2[13];
      var rating=stars/reviews;
      var roundback=Math.floor(rating);
      if(roundback==NaN){
       var roundback=0;
      }
      document.getElementById("rate").innerText=roundback;
      if(roundback==1){
        star1=document.getElementById("star1");
        star1.classList.add("checked");

      }
      if(roundback==2){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
      }
      if(roundback==3){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
      }
      if(roundback==4){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
        star4=document.getElementById("star4");
        star4.classList.add("checked");
      }
      if(roundback==5){
        star1=document.getElementById("star1");
        star1.classList.add("checked");
        star2=document.getElementById("star2");
        star2.classList.add("checked");
        star3=document.getElementById("star3");
        star3.classList.add("checked");
        star4=document.getElementById("star4");
        star4.classList.add("checked");
        star5=document.getElementById("star5");
        star5.classList.add("checked");
      }




      document.getElementById("photo2").src=imagePath2;
      document.getElementById('educationDescription').innerText=myArray2[15];
      
      //end educator review
      //MSK-00118
      //document.getElementById("id1").value =myArray1[0];
      document.getElementById("name2").innerText =myArray2[1];
      document.getElementById("item_name").value =myArray2[1];
      document.getElementById("description2").innerHTML =myArray2[2];
      document.getElementById("item_description").value =myArray2[11];

      document.getElementById("course_duration1").innerText =myArray2[24];
				document.getElementById("course_lessons1").innerText =myArray2[25];
				document.getElementById("course_frequency1").innerText =myArray2[27];
        document.getElementById("course_start_date1").innerText =myArray2[22];
      //Get the current Location
  fetch("https://ipapi.co/json/")
  .then(response => response.json())
  .then(data => {
    var country=data.country_name;
    var region=data.region;
    var city=data.city;

   sendDataToServer(country,region,city);
    //console.log("Country:", data.country_name); // United States
    //console.log("State:", data.region); // e.g., California, Texas
    //console.log("City:", data.city); // e.g., Los Angeles, Houston
  })
  .catch(error => {
  showErrorAndReload();
  console.error("Error fetching IP data:", error)
      });
//End of get current location
function sendDataToServer(country,region,city){
      var xhttp222 = new XMLHttpRequest();//MSK-00116-Ajax Start
    xhttp222.onreadystatechange = function() {
      if (this.readyState == 4 && this.status == 200) {
     // console.log(xhttp222.responseText);
      var myArray222 = eval( xhttp222.responseText );
      var vat=myArray222[0];
      var exemption_status=myArray222[1];
      var currency=myArray2[9];
      var amountwithoutvat= myArray2[6];
      if(exemption_status=='Yes'){
        var vat_amount=   (amountwithoutvat*(vat/100));
        var amountwithVat= ((amountwithoutvat*1)+vat_amount);
      var   amountwithVat=amountwithVat.toFixed(2);
      var  $exchange_rate=myArray222[2];
      var  $original_rate=myArray2[20];
      
      var $exchange_currency=myArray222[3];
      var currency=myArray222[3];
      var amountwithVat = (amountwithVat*($exchange_rate/$original_rate)).toFixed(2);
      
        var  displayAmountWithVat= ""+currency+" "+amountwithVat;
      }else{
        var currency=myArray222[3];
        var  $exchange_rate=myArray222[2];
        var  $original_rate=myArray2[20];
        var amountwithVat = (amountwithoutvat*($exchange_rate/$original_rate)).toFixed(2);
        var  displayAmountWithVat= ""+currency+" "+amountwithoutvat;
        var vat_statement="";
      }
      var amountwithVat=array[1];
      var displayAmountWithVat=array[1];
       document.getElementById("amount").value = amountwithVat;
      document.getElementById("total_amount2").innerText =displayAmountWithVat;
      document.getElementById("vat_statement2").innerText=vat_statement;    
    //  console.log(amountwithVat);
      }
    };
    xhttp222.open("GET", "../model/get_vat.php?country=" + country+ "&region=" + region + "&city="+city , true);//MSK-00116-Ajax End											
    xhttp222.send();
    }
      // Function to alert user and reload the page on error
function showErrorAndReload() {
  alert("An error occurred while fetching your location. Please try again later.");
  location.reload();
}
     // document.getElementById("ratings").className="checked";
      }
    
    };	
  
    xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);//MSK-00116-Ajax End											
    xhttp.send();
 
};
</script>
</div>
<?php include_once('payments_cdn.php');?>   
<?php include_once('footer.php'); ?>
