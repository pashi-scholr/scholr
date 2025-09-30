<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php 
 include_once('head.php');
include_once('../controller/config.php');
 $get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
 $owner=0;
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php'); 
}
elseif($get_user['type']=="Teacher"){
	$get_instituion_id=selectOne('Teacher',['index_number'=>$_SESSION['index_number']]);
		$owner=$get_instituion_id['owner'];
	include_once('header_teacher.php'); 
	include_once('sidebar2.php'); 
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}
elseif($get_user['type']=="Institution"){
	$get_instituion_id=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
	$owner=$get_instituion_id['institution'];
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
}
?>
<?php include_once('alert.php'); ?>

<style>

body { 
	overflow-y:scroll;
}
.cut-off-2lines {
  -webkit-box-orient: vertical;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  overflow: hidden;
}
.form-control-feedback {
   pointer-events: auto;
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}

    /* Loader styling */
	.loader-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none; /* Initially hidden */
            justify-content: center;
            align-items: center;
            z-index: 9999; /* Ensures it stays on top */
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid white;
            border-top: 5px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }
.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}


/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
	<section class="content-header">
		<h1>
            Create
        	<small>Consultations</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Consultation</a></li>
        </ol>
	</section>
	

	<?php if($get_user['type']=="Admin"){?>
		<?php if($can_create==1){?>
	<!-- Main content -->
    <section class="content">
    	<div class="row">
        	<!-- left column -->
            <div class="col-md-12">
            	<!-- general form elements -->
              	<div class="box box-primary">
                	<div class="box-header with-border">
                  		<h3 class="box-title">Add Course >Edit Course >Publish Course >Add course to timetable</h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../index.php" method="post" enctype="multipart/form-data">
                  		<div class="box-body col-md-4">
                    		<div class="form-group" id="divSubject">
                      			<label for="">Consultation Title</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter title" name="name" autocomplete="off">
                    		</div>
							<div class="form-group" id="divDescription">
                      			<label for="">Consultation Description</label>
                      			<textarea type="textbox" class="form-control rounded-input"  name="description" id="editor" minlength="80" autocomplete="off"></textarea>
                    		</div>
							<div class="form-group" id="divCategory">
                      			<label for="">Category type</label>
                      			<select name="subject_sub_category" class="form-control rounded-select" id="subject_sub_category" placeholder="Select Category Type">
                                  <?php $get_categories=selectAll('subject_sub_categories');
                                  foreach($get_categories as $category){
                                   echo' <option value="'.$category['id'].'">'.$category['sub_category_name'].'</option>';}
                                    ?>
                                </select>
                    		</div>
							<div class="form-group" id="divImage">
							<img id="output" style="width:130px;height:150px;" />
                      			<label for="">Image</label>
                      			<input type="file" class="form-control rounded-input" id="image" placeholder="" name="image" autocomplete="off" style="margin-top:7px;">
<span>
  <small>
    <p style="margin-bottom: 0;"><strong>NB:</strong> Image uploads should not exceed 800KB.</p>
    <p style="margin-bottom: 0;">Recommended dimensions: <strong>763×360px</strong></p>
  </small>
</span>

                    		</div>

							<div class="form-group" id="divCourseType">
                      			<label for="">Consultation Type</label>
                      			<select type="text" class="form-control rounded-select" id="course_type" placeholder="" name="course_type" autocomplete="off" onchange="toggleDiv1()">
									<option value="Instant">Live</option>
									<option value="Self-Paced">Self-Paced</option>
									</select>
                    		</div>

							<div class="form-group" id="divCourseDuration">
                      			<label for="">Consultation Duration</label>
								  <span><small><p><strong>NB </strong>MINIMUM BASE PRICING MODEL WILL BE USED DEPENDING ON THE DURATION SELECTED.</p></small></span>
                      			<select type="text" class="form-control rounded-select" id="course_duration" placeholder="" name="course_duration" autocomplete="off">
									<?php $get_durations=selectAll('base_prices');
									foreach($get_durations as $duration){?>
									<option value="<?php echo $duration['amount'];?>"><?php echo $duration['price_name'];?></option>
									<?php }?>
									</select>
                    		</div>

							<div class="form-group" id="divVideo">
							<img id="output212" style="width:130px;height:150px;" />
                      			<label for="">Video Tutorial</label>
                      			<input type="file" class="form-control rounded-input" id="video" placeholder="" name="video" autocomplete="off">
								  <span><small><p><strong>NB </strong>Video uploads should not exceed 300MB.</p></small></span>
                    		</div>
							<div class="form-group" id="divEbook">
                      			<label for="">E-Book</label>
                      			<input type="file" class="form-control rounded-input" id="book" placeholder="" name="book" autocomplete="off">
                    		</div>
							
							<div class="form-group" id="divClassSize">
                      			<label for="">Class Size</label>
                      			<select type="text" class="form-control rounded-select" id="class_size" placeholder="" name="class_size" autocomplete="off">
									<option value=""></option>
									<?php $get_class_size=selectAll('class_size');
									    foreach($get_class_size as $class){
                                            echo "<option value='".$class['id']."'>".$class['class_name']."</option>";
										}
										?>
									
									</select>
                    		</div>

							<div class="form-group" id="divPrice">
                      			<label for="">Price</label>
                      			<input type="text" class="form-control rounded-input" id="price" placeholder="" name="price" autocomplete="off">
								<p id="error-msg" style="color: red; display: none;"></p>
                    		</div>

							<div class="form-group" id="divCurrencyType">
                      			<label for="">Currency</label>
                      			<select type="text" class="form-control rounded-select" id="currency" placeholder="" name="currency" autocomplete="off">
								  <option value="Instant"></option>
									<?php $get_all_currencies=selectAll('currency');
									foreach($get_all_currencies as $currency):?>
									<option value="<?php echo $currency['currency_code'];?>"><?php echo $currency['currency_code'];?></option>
									<?php endforeach;?>
									</select>
                    		</div>
							<!-- Loader -->
    <div class="loader-container" id="loader">
        <div class="loader"></div>
    </div>
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
							<input type="hidden" name="do" value="add_subject" />
							<input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']?>" />
							<input type="hidden" name="rate" value="<?php $get_rate=selectOne('currency',['currency_code'=>$_SESSION['currency_type']]);
							echo $get_rate['currency_rate'];?>" />
							<div class="col-md-12">
							<button type="submit" class="btn btn-primary">Preview</button>
							</div>
						</div>
					</form>
				</div><!-- /.box -->
			</div>
		</div>
	</section><!-- End of form section -->
	<?php }?>
    <?php }elseif(($get_user['type']=="Teacher" && $owner==0) || $get_user['type']=="Institution"){?>
		<?php 
			if($get_user['type']=="Teacher"){
				$get_all_currencies=selectOne('billing_details',['index_number'=>$_SESSION['index_number']]);
			}else{
				$get_all_currencies=selectOne('billing_details',['index_number'=>$owner]);
			}
			?>
		<?php if(!empty($get_all_currencies['prefered_currency'])){?>
		<!-- Include Bootstrap 5 -->

		<section class="content">
<!-- Tour Modal -->
<div class="modal fade" id="startConsultationCreationTourModal" tabindex="-1" role="dialog" aria-labelledby="tourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="tourModalLabel">🎓 Consultation Tour</h4>
      </div>
      <div class="modal-body">
        Would you like a quick tour of your consultation creation?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startConsultationCreationTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>

  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Consultation Setup: Add > Edit > Publish > Schedule</h3>
        </div>
        <form role="form" action="../index.php" method="post" enctype="multipart/form-data">
          <div class="box-body">
            <div class="row">
              <div class="col-md-6" id="step-create-Consultation-content">
				
                <div class="form-group">
                  <label for="name">Consultation Title</label>
                  <input type="text" class="form-control rounded-input" name="name" placeholder="Enter Title" id="name" required>
                </div>

                <div class="form-group" id="divDescription">
                      			<label for="">Consultation Description</label>
                      			<textarea type="textbox" class="form-control rounded-input"  name="description" id="editor" minlength="80" autocomplete="off"></textarea>
                    		</div>

<div class="form-group">
  <label for="main_category">Main Category</label>
  <select name="main_category" id="main_category" class="form-control rounded-select" required>
    <option value="">-- Select Main Category --</option>
    <?php
    $main_categories = selectAllCategoriesASC('subject_categories');
    foreach ($main_categories as $main) {
        echo '<option value="' . $main['id'] . '">' . $main['category_name'] . '</option>';
    }
    ?>
  </select>
</div>

<div class="form-group">
  <label for="subject_sub_category">Consultation Category</label>
  <select name="subject_sub_category" id="subject_sub_category" class="form-control rounded-select" required>
    <option value="">-- Select Sub Category --</option>
    <!-- Populated by JS -->
  </select>
</div>


                <div class="pictures-section" id="image-section">
  <div class="row">	    <!-- Image 1 -->
        <!-- Image 1 -->
    <div class="col-md-10">
      <div class="image-upload-box" data-index="0">
        <img id="output0" class="preview-img" />
		<div class="row">
			<div class="col-md-4">
        <div class="upload-instruction">
          <p>Drag & drop or<button type="button" class="upload-btn"><h5>Browse</h5></button></p>
          <input type="file" class="file-input" name="image" accept="image/png, image/jpeg" hidden />
        </div>
		</div>
		<div class="col-md-4">
        <div class="error-text text-danger mt-1"></div>
		</div>
		  <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
      </div>
	  </div>
    </div>
</div>
</div>

                <div class="form-group" id="divCourseType">
                  <input  type="hidden"value="Instant" class="form-control rounded-input" name="course_type" id="course_type" onchange="toggleDiv1()" required>
                </div>

				<div class="form-group" id="divClassSize">
                  <input type="hidden" class="form-control rounded-input" name="class_size" value="3" id="class_size" onchange="toggleDiv4()" required>
                </div>


				<!--<div class="form-group" id="divVideo">
                  <label for="video">Video Tutorial <small>(Max 300MB)</small></label>
                  <input type="file" class="form-control rounded-input" name="video" id="video">
                </div>-->

                <!--<div class="form-group" id="divEbook">
                  <label for="book">E-Book</label>
                  <input type="file" class="form-control rounded-input" name="book" id="book">
                </div>-->
				<div class="form-group" id="divVideo">
  <label>Consultation Videos</label>
  <div id="video-upload-wrapper">
    <!-- JS appends fields here -->
  </div>
  <button type="button" class="btn btn-sm btn-primary mt-2" onclick="addVideoInput()">+ Add Video</button>
  <small class="form-text text-muted mt-1">
    <strong>NB:</strong> Only MP4 videos allowed. Max size 300MB. You can upload up to 10 videos.
  </small>
</div>

<div class="form-group" id="divEbook">
  <label>Consultation Documents</label>
  <div id="document-upload-wrapper">
    <!-- JS will append fields here -->
  </div>
  <button type="button" class="btn btn-sm btn-primary mt-2" onclick="addDocumentInput()">+ Add Document</button>
  <small class="form-text text-muted mt-1">
    <strong>NB:</strong> Only PDF and PowerPoint (.ppt, .pptx) files are allowed. Max 15 documents.
  </small>
</div>

                <div class="form-group" id="divPrice">
                  <label for="price">Price</label>
                  <input type="text" class="form-control rounded-input" name="price" id="price" required>
				  <small class="form-text text-muted" style="margin-top: 5px;">
    <strong>NB:</strong> VAT will be included automatically at point of client purchasing the session depending on country,region or state laws.
  </small>
				
                  <p id="error-msg" class="text-danger" style="display: none;"></p>
                </div>

                <div class="form-group" id="divCurrencyType">
                  <label for="currency">Currency</label>
                  <input type="text" class="form-control rounded-input" name="currency" id="currency" value="<?php echo $get_all_currencies['prefered_currency']; ?>" readonly>
                </div>
              </div>

          <div class="col-md-6" >
				
					<div class="col-md-12">
						                <div class="form-group" id="DivStartDay">
                  <label for="<?php echo $day; ?>_start_time">Consultation Starting From:</label>
                  <input type="date" class="form-control rounded-input" name="scheduled_date" id="scheduled_date" required>
                </div>

                <div class="form-group" id="DivCourseMonths">
                  <input type="hidden" class="form-control rounded-input" name="course_months" id="course_months" min="0" value="0">
                </div>

                <div class="form-group" id="DivCourseLessons">
                  <input type="hidden" class="form-control rounded-input" name="course_lessons" id="course_lessons" min="1" value="1">
                </div>

					<div class="form-group" id="divCourseDuration">
                  <label for="course_duration">Consultation Duration</label>
                  <select type="text" class="form-control rounded-select" name="course_duration" id="course_duration"> 
  <?php 
  $get_durations = selectAll('base_prices');
  foreach ($get_durations as $duration) {
    // Example: price_name = "30 Minutes", amount = "50", duration_minutes = 30
    echo '<option value="'.$duration['amount'].'" data-minutes="'.$duration['minutes'].'">'
         .$duration['price_name'].'</option>';
  }
  ?>
</select>
                </div>


				<div class="form-group" id="DivCourseSlots">
                  <input type="hidden" class="form-control rounded-input" name="course_slots" id="course_slots" min="1" value="1">
                </div>
                <div class="form-group" id="DivFrequency">
                  <label for="course_frequency">Consultation Frequency</label>
                  <select type="text" class="form-control rounded-select" name="course_frequency" id="course_frequency" >
                    <option value="DAILY">DAILY</option>
                    <option value="WEEKLY">WEEKLY</option>
                    <option value="MONTHLY">MONTHLY</option>
                  </select>
                </div>
			  <!-- Toggle Button -->
<div class="toggle-container" style="text-align:center; margin-bottom:20px;">
  <div id="scheduleToggle" class="toggle-btn">
    <span class="option active" data-mode="manual">Manual</span>
    <span class="option" data-mode="auto">Auto</span>
    <div class="indicator"></div>
  </div>
</div>
                                    <div id="timetableManual" style="display:none;">
					<h4>Auto Timetable</h4>
  <p><span>Select your day, start date and location below.</span></p>
              <div class="col-md-6" id="DivTimetable">
        <label><strong>Schedule Bookings</strong></label>
		<p><span>Please note that each consultation duration must align with a consultation duration selected.</span></p>
        <div id="timetable-wrapper"></div>
        <button type="button" class="btn btn-success btn-sm" onclick="addScheduleDay()">+ Add Day</button>
				</div> 
            </div>
</div>
<div id="autotimetable" >
  <h4>Manual Timetable</h4>
  <p><span>Select your start date and add lessons directly on the calendar below.</span></p>

  <!-- Calendar -->
  <div id="calendar"></div>
</div>

<!-- Modal -->
<!-- Day Schedule Modal -->
<div id="dayScheduleModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-orange">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><i class="fa fa-calendar"></i> Schedule Slots <span id="modalDayName"></span></h4>
      </div>
      <div class="modal-body">
        <div id="timeSlotsContainer"></div>
        <button type="button" id="addMoreSlots" class="btn btn-success" data-toggle="tooltip" title="Add Slot"><i class="fa fa-plus"></i> Add Slot</button>

        <div class="mt-2">
          <button id="copyAllDay" type="button" class="btn btn-info" data-toggle="tooltip" title="Copy All Slots"><i class="fa fa-clone"></i></button>
          <button id="removeAllDay" type="button" class="btn btn-danger" data-toggle="tooltip" title="Remove All Slots"><i class="fa fa-trash"></i></button>
        </div>
      </div>
      <div class="modal-footer">
        <button id="saveDaySchedule" type="button" class="btn btn-primary">Save Slots</button>
      </div>
    </div>
  </div>
</div>

<!-- Copy Dates Modal -->
<div id="copyDatesModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-info">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Select Dates to Copy Slots</h4>
      </div>
      <div class="modal-body" id="copyDatesContainer" style="max-height:300px; overflow-y:auto;"></div>
      <div class="modal-footer">
        <button id="confirmCopyDates" class="btn btn-primary">Copy to Selected Dates</button>
      </div>
    </div>
  </div>
</div>

            </div>
				</div>
                
            </div>
		<!-- Loader -->
		<div class="loader-container" id="loader">
        <div class="loader"></div>
    </div>
          

          <div class="box-footer">
            <input type="hidden" name="do" value="add_subject">
            <input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']; ?>">
            <input type="hidden" name="owner" id="owner" value="<?php echo $owner; ?>">
			 <input type="hidden" name="consultation" id="consultation" value="yes">
			 <input type="hidden" name="auto_timetable_data" id="auto_timetable_data">
            <input type="hidden" name="rate" id="rate" value="<?php $get_rate=selectOne('currency',['currency_code'=>$_SESSION['currency_type']]); echo $get_rate['currency_rate']; ?>">
            <button type="submit" class="btn btn-primary btn-block" id="step-preview-Consultation">Preview</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

	<?php }else{
         echo '<div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">No Account details detected yet Please go to your settings and upload your account details to create content.<a href="billing.php">Click Here</a></h3>
        </div>
		</div>
		</div>';
	}
}?>
 
<script>
//$("#divVideo").hide();
div11=document.getElementById("divVideo");
div12=document.getElementById("divEbook");
div13=document.getElementById("divCourseDuration");

$('#divVideo').hide();
$('#divEbook').hide();
//$('#divCourseDuration').hide();
function toggleDiv1() {
    let value12 = document.getElementById("course_type").value;
    div11=document.getElementById("divVideo");
	div12=document.getElementById("divEbook");
	div13=document.getElementById("divCourseDuration");
    if (value12 == "Self-Paced") {
       // div1.style.visibility = "visible";
		//div2.style.visibility = "visible";
		$('#divVideo').show();
		$('#divEbook').show();
		$('#divCourseDuration').hide();
		$('#DivCourseSlots').hide();
		$('#DivCourseMonths').hide();
		$('#DivCourseLessons').hide();
		$('#DivFrequency').hide();
		$('#DivTimetable').hide();
    }
    else {
		$('#divVideo').hide();
		$('#divEbook').hide();
		$('#divCourseDuration').show();
		$('#DivStartDay').show();
		$('#DivCourseMonths').show();
		$('#DivCourseLessons').show();
		$('#DivFrequency').show();
		$('#DivTimetable').show();

document.getElementById("course_duration").required = true;
document.getElementById("scheduled_date").required = true;
document.getElementById("course_months").required = true;
document.getElementById("course_lessons").required = true;
document.getElementById("course_slots").required = true;

    }
	
}
function toggleDiv4(){
	let value123 = document.getElementById("class_size").value;
	if(value123=='1'){
		$('#DivCourseSlots').show();	
	}else{
		$('#DivCourseSlots').hide();
	}
}
var course_type = $('#course_type').val();	
var currency_type = $('#currency').val();
var rate=<?php $get_rate=selectOne('currency',['currency_code'=>$_SESSION['currency_type']]);
							echo $get_rate['currency_rate'];?>;
if(course_type == 'Instant'){
		//MSK-00099-description
		
/*		var base_price=document.getElementById('course_duration').value;
		var base_price=base_price*rate;
		var minValue =base_price; // Set your minimum value dynamically

document.getElementById("price").setAttribute("min", minValue);
//var minValue = currency_type+" "+base_price; // Set your minimum value dynamically
//document.getElementById("error-msg").textContent = `Minimum price for course must be at least ${minValue}`;

document.getElementById("price").addEventListener("input", function () {
  let inputValue = parseFloat(this.value);
  let errorMsg = document.getElementById("error-msg");

  if (inputValue < minValue) {
	errorMsg.style.display = "block"; // Show error message
	//errorMsg.textContent = `Value must be at least ${minValue}`; // Update dynamically
  } else {
	errorMsg.style.display = "none"; // Hide error message when valid
  }
});*/

//var rate = 100; // Example rate per month
    var minValue = 0; // Initial minValue
function updateMinValue() {
        var courseDuration = document.getElementById('course_duration').value;
        var base_price = courseDuration * rate; // Calculate base price
		minValue = parseFloat(base_price.toFixed(2)); // Update minValue

        document.getElementById("price").setAttribute("min", minValue);
        document.getElementById("price").value = ""; // Clear input to enforce new min

        validatePrice(); // Revalidate price if changed
    }

    function validatePrice() {
        let inputValue = parseFloat(document.getElementById("price").value);
        let errorMsg = document.getElementById("error-msg");

        if (!isNaN(inputValue) && inputValue < minValue) {
            errorMsg.style.display = "block";
            errorMsg.textContent = `Value must be at least ${minValue}`;
        } else {
            errorMsg.style.display = "none";
        }
    }

    document.getElementById("course_duration").addEventListener("change", updateMinValue);
    document.getElementById("price").addEventListener("input", validatePrice);

    updateMinValue(); // Initialize on page load
	}

$("form").submit(function (e) {
//MSK-000098-form submit	

	var name = $('#name').val();
	var description = $('#description').val();	
	var course_type = $('#course_type').val();	
	var currency_type = $('#currency').val();
	var class_size=$('#class_size').val();
	var subject_sub_category=$('#subject_sub_category').val();

	$('#image').change(function(){
	//MSK-00098
			
	var fileSize = this.files[0].size;	
    var maxSize = 921600;// bytes
	var ext = $('#image').val().split('.').pop().toLowerCase();
	var imageNoError = 0;
	
	if($.inArray(ext, ['png','jpg','jpeg']) == -1){
		//MSK-00099
		output.src="../uploads/error.png";
		$("#btnSubmit").attr("disabled", true);
		$('#divPhoto').addClass('has-error');
		$('#divPhoto1').addClass('has-feedback');
		$('#divPhoto1').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"                                title="The file type is not allowed" ></span>');
		
	}else{

		if(fileSize > maxSize) {
			//MSK-00100
			output.src="../uploads/error.png";
			$("#btnSubmit").attr("disabled", true);
			$('#divPhoto').addClass('has-error');
			$('#divPhoto1').addClass('has-feedback');	
			$('#divPhoto1').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
			
					
		}else{
			// MSK-00101
			output.src = URL.createObjectURL(this.files[0]);	
			$("#btnSubmit").attr("disabled", false);	
			$('#divPhoto').removeClass('has-error');
			$('#spanPhoto').remove();// MSK-00101
			
		}
	}
});

	if(name == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divSubject').addClass('has-error has-feedback');	
		$('#divSubject').append('<span id="spanName" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The subject is required" ></span>');	
			
		$("#name").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divSubject').removeClass('has-error has-feedback');
			$('#spanName').remove();
			
		});	
		
	}else{
		
	}
	if(subject_sub_category == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divCategory').addClass('has-error has-feedback');	
		$('#divCategory').append('<span id="spanCategory" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Category is required" ></span>');	
			
		$("#subject_sub_category").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divCategory').removeClass('has-error has-feedback');
			$('#spanCategory').remove();
			
		});	
		
	}else{
		
	}
	if(class_size == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divClassSize').addClass('has-error has-feedback');	
		$('#divClassSize').append('<span id="spanClassSize" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Class size is required" ></span>');	
			
		$("#class_size").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divClassSize').removeClass('has-error has-feedback');
			$('#spanClassSize').remove();
			
		});	
		
	}else{
		
	}
	if(description == ''){
		//MSK-00099-description
		$("#btnSubmit").attr("disabled", true);
		$('#divDescription').addClass('has-error has-feedback');	
		$('#divDescription').append('<span id="spandescription" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Description is required" ></span>');	
			
		$("#description").keydown(function() {
			//MSK-00100-description
			$("#btnSubmit").attr("disabled", false);	
			$('#divDescription').removeClass('has-error has-feedback');
			$('#spandescription').remove();
			
		});	
		
	}else{
		
	}

	if(course_type == ''){
		//MSK-00099-description
		$("#btnSubmit").attr("disabled", true);
		$('#divCourseType').addClass('has-error has-feedback');	
		$('#divCourseType').append('<span id="spanCourseType" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Description is required" ></span>');	
			
		$("#course_type").keydown(function() {
			//MSK-00100-description
			$("#btnSubmit").attr("disabled", false);	
			$('#divCourseType').removeClass('has-error has-feedback');
			$('#spanCourseType').remove();
			
		});	
		
	}else{
		
	}
	if(currency_type == ''){
		//MSK-00099-description
		$("#btnSubmit").attr("disabled", true);
		$('#divCurrencyType').addClass('has-error has-feedback');	
		$('#divCurrencyType').append('<span id="spanCurrencyType" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="Currency Type is required" ></span>');	
			
		$("#currency").keydown(function() {
			//MSK-00100-description
			$("#btnSubmit").attr("disabled", false);	
			$('#divCurrencyType').removeClass('has-error has-feedback');
			$('#spanCurrencyType').remove();
			
		});	
		
	}else{
		
	}

	if(name == '' || description =='' || course_type=='' || currency_type == '' || class_size=='' || image=='' || subject_sub_category==''){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		//alert('Please wait patiently while your course is uploading and preview page to show, click OK to preview.');
		            // Show alert message first
            alert('Please wait patiently while your course materials are uploading and for the Preview Page to load.\n\n\nClick OK to continue');

            // Show loading spinner
			document.getElementById("loader").style.display = "flex";;

            // Allow form submission to proceed naturally to PHP
	}


});
</script> 
    
<!--run Insert alert using PHP & JS/jQuery  -->     
<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
//MSK-000143-6-PHP-JS-INSERT
  
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#subject_Duplicated  ');
			myModal.modal('show');
    		
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
				
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
}
?><!--./Insert alert -->    
    
<!-- table for view all records -->
       
	<!-- Main content -->
	<section class="content" > <!-- Start of table section -->
		<div class="row" id="table1"><!--MSK-000132-1-->
			<div class="col-md-12">
				<div class="box">
                	<div class="box-header">
						<h3 class="box-title">All Consultations</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!--MSK-00101
						<h5>After publishing your course,add it to your timetable in the timetable section.<br><strong>NB:</strong> TIMETABLE CAN ONLY BE SET ON LIVE COURSES.SELF-PACED COURSES DO NOT APPLY TO TIMETABLE SCHEDULING.</h4>-->
                		<table id="example1" class="table table-bordered table-striped">
							
                    		<thead>
                        		<th>ID</th>
                            	<th>Consultation Title</th>
								<th> Reference</th>
								<th>Status</th>
                            	<th>Action</th>
                        	</thead>
                        	<tbody>
<?php
include_once('../controller/config.php');
if($_SESSION['type']=="Admin"){
	$sql="SELECT * FROM subject where subject_owner='edubridge' and status in('0','1','2') and class_size='3'";
}elseif($_SESSION['type']=="Institution"){
$sql="SELECT * FROM subject where subject_owner='private' and owner='$owner' and status in('0','1') and class_size='3'";
}
else{
	$teacher_index=$_SESSION['index_number'];
	$sql="SELECT * FROM subject where index_number='$teacher_index' and status in('0','1') and class_size='3'";
}

$result=mysqli_query($conn,$sql);
$count = 0;
$cant_remove1=0;
$cant_remove2=0;
$cant_remove3=0;
$cant_remove4=0;
$cant_remove5=0;
$cant_remove6=0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
		$id=$row['id'];
?>   
								<tr>
									<td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
			     <!--MSK-000115-td1--><td id="td2_<?php echo $row['id']; ?>"><?php 
				                            $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo $class_size_name['class_name'];
										   }else{
											echo "N/A";
										   }
				 ?></td>
				 <td id="td3_<?php echo $row['id']; ?>">
				 <?php 
                                           if($row['status']==0){
											echo "Hidden";
										   }else{
											echo "Published";
										   }
				 ?>
				 </td>
                                	<td>    
                                    
<?php 

$sql1="SELECT * FROM exam_timetable WHERE subject_id='$id'";	
   
$result1=mysqli_query($conn,$sql1);

if(mysqli_num_rows($result1) > 0){
	$cant_remove1=1;
}else{
	$cant_remove1=0;
}

$sql2="SELECT * FROM exams WHERE course_id='$id' and status='published'";	
   
$result2=mysqli_query($conn,$sql2);

if(mysqli_num_rows($result2) > 0){
	$cant_remove2=1;
}else{
	$cant_remove2=0;
}

$sql3="SELECT * FROM student_payment_history WHERE subject_id='$id'";	
   
$result3=mysqli_query($conn,$sql3);

if(mysqli_num_rows($result3) > 0){
	$cant_remove3=1;
}else{
	$cant_remove3=0;
}

$sql4="SELECT * FROM subject_routing WHERE subject_id='$id'";	
   
$result4=mysqli_query($conn,$sql4);

if(mysqli_num_rows($result4) > 0){
	$cant_remove4=1;
}else{
	$cant_remove4=0;
}

$sql5="SELECT * FROM teacher_salary_history WHERE subject_id='$id'";	
   
$result5=mysqli_query($conn,$sql5);

if(mysqli_num_rows($result5) > 0){
	$cant_remove5=1;
}else{
	$cant_remove5=0;
}

$sql6="SELECT * FROM timetable WHERE subject_id='$id'";	
   
$result6=mysqli_query($conn,$sql6);

if(mysqli_num_rows($result6) > 0){
	$cant_remove6=0;
}else{
	$cant_remove6=0;
}




if($cant_remove1 > 0 || $cant_remove2 > 0 || $cant_remove3 > 0 || $cant_remove4 > 0 || $cant_remove5 > 0 || $cant_remove6 > 0 ){
	if($get_user['type']=="Admin"){
		if($can_edit==1){
//echo '<div  class="my-4 p-3 bg-light border"></div>';
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-info btn-xs" data-id="'.$id.'" data-toggle="modal" id="step-edit-Consultation">Edit</a>';
}}
}else{
	if($get_user['type']=="Admin"){
		if($can_edit==1){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-warning btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
		}}elseif(($get_user['type']=="Teacher" && $owner==0) || $get_user['type']=="Institution"){
		//	echo '<div id="step-edit-course" class="my-4 p-3 bg-light border"></div>';
			echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-warning btn-xs" data-id="'.$id.'" data-toggle="modal" id="step-edit-Consultation">Edit</a>';	
		}
	if($get_user['type']=="Admin"){
	if($can_delete==1){
	echo ' <a href="#" class="confirm-delete btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';
	}}elseif(($get_user['type']=="Teacher" && $owner==0) || $get_user['type']=="Institution"){
		echo ' <a href="#" class="confirm-delete btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';	
	}
}
if(($get_user['type']=="Teacher" && $owner==0) || $get_user['type']=="Institution"){
if($row['currency']=='ZAR'){
	echo '<a href="#modalPromoteCourseformZAR" onClick="showModal5(this)" class="btn btn-success btn-xs" data-id="'.$id.'" data-toggle="modal" id="step-promote-Consultation">Promote</a>';

}else{
	echo '<a href="#modalPromoteCourseformUSD" onClick="showModal6(this)" class="btn btn-success btn-xs" data-id="'.$id.'" data-toggle="modal" id="step-promote-Consultation">Promote</a>';

}

if($row['status']==1){
		echo ' <a href="course_details.php?id='.$id.'" class="btn btn-primary btn-xs"  data-id="'.$id.'">Share &nbsp;&nbsp;<i class="fa fa-share" id="step-share-Consultation"></i></a>';	
			}
}
?>                                    

                            		</td>
                            	</tr>
<?php } } ?>
							</tbody>
						</table>	
					</div>
				</div>
			</div>
    	</div>
	</section> <!-- End of table section --> 
        
	<!-- //MSK-00103 Modal-Update form -->  
  	<div class="modal msk-fade" id="modalUpdateform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">                 
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Edit Consultation</h4>
                            </div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                            <div class="panel-body"> <!-- Start of modal body--> 
                                <div class="form-group" id="divSubjectUpdate">
                                    <label for="">Consultation Title</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off">
                                </div> 
								<div class="form-group" id="divDescriptionUpdate">
                      			<label for="">Consultation Description</label>
                      			<textarea type="textbox" class="form-control rounded-input" name="description" id="description1" minlength="80"  autocomplete="off"></textarea>
                    		</div>
							<div class="form-group" id="divCategoryUpdate">
                      			<label for="">Category type</label>
                      			<select name="subject_sub_category" class="form-control rounded-select" id="subject_sub_category1" placeholder="Select Category Type">
                                  <?php $get_categories=selectAll('subject_sub_categories');
                                  foreach($get_categories as $category){
                                   echo' <option value="'.$category['id'].'">'.$category['sub_category_name'].'</option>';}
                                    ?>
                                </select>
                    		</div>
							<div class="pictures-section" id="image-section">
  <div class="row">
    <!-- Image 1 -->
    <div class="col-md-4">
      <div class="image-upload-box" data-index="0">
        <img id="output1" class="preview-img" />
        <div class="upload-instruction">
          <p><strong>Image 1</strong><br>Drag & drop or <button type="button" class="upload-btn">Browse</button></p>
          <input type="file" class="file-input" name="image" id="image1" accept="image/png, image/jpeg" hidden />
        </div>
        <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
        <div class="error-text text-danger mt-1"></div>
      </div>
    </div>
  </div>
</div>
<br><br><br><br><br><br>
							<!--<div class="">
								<label for="">Video Tutorial</label>
							</div>					
							<div class="form-group" id="divVideoUpdate">
							<video id="output2" width="320" height="240" controls >
							<source  type="video/mp4">
							<span><small><p><strong>NB </strong>Image uploads should not exceed 300MB.</p></small></span>
							</video>
                      			<input type="file" class="form-control rounded-input" id="video1" placeholder="" name="video" style="margin-top:7px; " autocomplete="off">
                    		</div>
							<div class="form-group" id="divEbookUpdate">
							<a id="output3">View Book</a> <br>
                      			<label for="">E-Book</label>
                      			<input type="file" class="form-control rounded-input" id="book1" placeholder="" name="book" style="margin-top:7px; " autocomplete="off">
                    		</div>-->
							<!-- Video Upload -->
							 <!--<div class="form-group" id="divVideoUpdate">

								  </div>-->

<!-- Book Upload -->
 <!--<div class="form-group" id="divEbookUpdate">
								  </div>-->

							<div class="form-group" id="divPriceUpdate">
                      			<label for="">Price</label>
                      			<input type="text" class="form-control rounded-input" id="price1" placeholder="" name="price" autocomplete="off">
                    		</div>

							<div class="form-group" id="divClassSize">
                      			<label for="class_size">Reference</label>
                  <select type="text" class="form-control rounded-select" name="class_size" id="class_size1"  required>
                    <?php $get_class_size=selectOne('class_size',['id'=>3]);
                      echo "<option value='".$get_class_size['id']."'>".$get_class_size['class_name']."</option>";
                     ?>
                  </select>
                    		</div>
							<div class="form-group" id="divStatusUpdate">
                      			<label for="">Consultation Status</label>
								<select name="status" class="form-control rounded-select" id="status1">
									<option value=""></option>
									<option value="1">Published</option>
									<option value="0">Hidden</option>
								</select>
                    		</div>
                            <div class="panel-footer bg-gray-light">
							<input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="id1"  name="id" value="" />
									<input type="hidden" id="index_number1" name="index_number" value="" />
                                    <input type="hidden" name="do" value="update_subject">
                                    <button type="submit" class="btn btn-info" id="btnSubmit1" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>       
        	  				</div><!--/.panel-footer--> 
							  </form> 
            			</div><!--/.panel-->
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                        
        	</div><!-- /.modal-content -->  		 
		</div><!-- /.modal-dialog -->            
	</div><!--/.Modal-Update form -->                     </div><!--/.modal body-->

          

		<!-- //MSK-00103 Modal-Promote Course form -->  
		<div class="modal msk-fade" id="modalPromoteCourseformZAR" tabindex="-1" role="dialog" aria-labelledby="modalPromoteCourseform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">                 
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Promote Consultation</h4>
                            </div>
                			<form action="https://www.payfast.co.za/eng/process" method="post" enctype="multipart/form-data" id="form3">
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="col-md-12 tab" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px;">
            
                      <div style="height: 200px; overflow: hidden;" class="col-12 px-0">
					  <img id="output11" style="width:100%;height:100%;" />
					     </div>

                      <!--<div style="height: 120px; overflow: hidden;" class="col-12 px-0">
					  <video id="output12" width="100%" height="240" controls >
							<source  type="video/mp4">
							</video>
                          </div>-->
        
								<div style="width: 100%; padding-right: 20px;">
                <h5 class="cut-off-1line" style="margin: 10px 10px;" id="name11"></h5>
                <h6 style="margin: 10px 10px;" id="tutor"></h6>
                </div>
                <p class="cut-off-2lines" style="margin: 10px 5px;" id="course_type11"></p>
					<p class="cut-off-2lines" style="margin: 10px 5px;" id="description11"></p>
						</div>
					</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">#Days</label>
                      			<input type="number" class="form-control rounded-input" id="days1" placeholder="" name="custom_int2" autocomplete="off" min=1 required>
                    		</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Promotion Type</label>
								  <select name="custom_int3" class="form-control rounded-input" id="promo_type" onchange="toggleDiv()" required>
									<option value="0">--Select--</option>
									<?php $getPromoType=selectAll('promotion_type');
									foreach($getPromoType as $promoType){
										echo "<option value='".$promoType['id']."'>".$promoType['name']."</option>";
									}
									?>
								</select>
							</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Start Date</label>
                      			<input type="date" class="form-control rounded-input" id="start_date1" placeholder="" name="item_name" autocomplete="off" required>
                    		</div>
							<p id="promo_type_desc"></p>
							<h5 id="price11"></h5> 

							<div class="panel-footer bg-gray-light">
                                    <input type="hidden" name="merchant_id" value="27485335">
                                    <input type="hidden" name="merchant_key" value="551ubzyvdx5tb">
                                    <!--<input type="hidden" name="return_url" value="http://localhost:81/sms/app/view/all_subject1.php/success">
                                    <input type="hidden" name="cancel_url" value="http://localhost:81/sms/app/view/all_subject1.php/cancel">-->
                                    <input type="hidden" name="notify_url" value="https://app.scholrs.com/scholr/app/view/payfast_course_promotion_processor.php/notify">

                                    <input type="hidden" name="amount" id="amount">
                                   <!--<input type="hidden" name="item_name" id="item_name">-->
                                    <input type="hidden" name="item_description" id="item_description">
                                    <input type="hidden" name="m_payment_id" value="<?php echo rand(1,10000000)?>">
                                    <input type="hidden" name="custom_int1" value="<?php echo $_SESSION['index_number'];?>">
									<input type="hidden" name="custom_int2" value="002">
                                    <input type="hidden" name="name_first" value="<?php $get_user=selectOne('teacher',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['full_name'])) {echo $get_user['full_name'];}else{ echo "N/A";} ?>">
                                    <input type="hidden" name="email_address" value="<?php $get_user=selectOne('teacher',['index_number'=>$_SESSION['index_number']]); if(!empty($get_user['email'])) {echo $get_user['email']; }else{ echo "N/A";}?>">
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
                                    <input type="submit" value="Pay Now" class="btn btn-info" style="width: 100%; margin-top: 5px;">
                            	</div><!--/.panel-footer-->
							  </form> 
            			</div><!--/.panel-->
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                        
        	</div><!-- /.modal-content -->  		 
		</div><!-- /.modal-dialog -->            
	</div><!--/.Modal-Update form -->          
</div><!--/.modal body-->
    

		<!-- //MSK-00103 Modal-Promote Course form -->  
		<div class="modal msk-fade" id="modalPromoteCourseformUSD" tabindex="-1" role="dialog" aria-labelledby="modalPromoteCourseform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">                 
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Promote Consultation</h4>
                            </div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form3">
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="col-md-12 tab" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px;">
            
                      <div style="height: 200px; overflow: hidden;" class="col-12 px-0">
					  <img id="output111" style="width:100%;height:100%;" />
					     </div>

                     <!--<div style="height: 120px; overflow: hidden;" class="col-12 px-0">
					  <video id="output12" width="100%" height="240" controls >
							<source  type="video/mp4">
							</video>
                          </div>-->
        
								<div style="width: 100%; padding-right: 20px;">
                <h5 class="cut-off-1line" style="margin: 10px 10px;" id="name111"></h5>
                <h6 style="margin: 10px 10px;" id="tutor1"></h6>
                </div>
                <p class="cut-off-2lines" style="margin: 10px 5px;" id="course_type111"></p>
					<p class="cut-off-2lines" style="margin: 10px 5px;" id="description111"></p>
               
						</div>
					</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">#Days</label>
                      			<input type="number" class="form-control rounded-input" id="days11" placeholder="" name="days" autocomplete="off">
                    		</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Promotion Type</label>
								  <select name="promo_type" class="form-control rounded-input" id="promo_type1" onchange="toggleDivUSD()">
									<?php $getPromoType=selectAll('promotion_type');
									foreach($getPromoType as $promoType){
										echo "<option value='".$promoType['id']."'>".$promoType['name']."</option>";
									}
									?>
								</select>
							</div>
							<div class="form-group col-md-4" id="divPriceUpdate" >
                      			<label for="">Start Date</label>
                      			<input type="date" class="form-control rounded-input" id="start_date" placeholder="" name="start_date" autocomplete="off">
                    		</div>
							<p id="promo_type_desc1"></p>
							<h5 id="price111"></h5> 

							<div class="panel-footer bg-gray-light">
                                    <input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="total_amount"  name="total_amount" value="" />
                                    <input type="hidden" id="id1"  name="id" value="" />
                                    <div id="paypal-button-container"></div>
                                    <input type="hidden" name="payment_for" id="payment_for" value="">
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
</div><!--/.modal body-->

<script>
function showModal(Updateform) {
    $('#modalViewform').modal('hide');
    var info = $('#example1').DataTable().page.info();
    var currentPage = (info.page + 1);

    var Id = $(Updateform).data("id");
    var path = "../";

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var myArray1 = JSON.parse(xhttp.responseText);
            var videoList = JSON.parse(myArray1[4] || "[]");
            var bookList = JSON.parse(myArray1[5] || "[]");

            // Basic field population
            document.getElementById("id1").value = myArray1[0];
            document.getElementById("name1").value = myArray1[1];
            document.getElementById("description1").value = myArray1[2];
            document.getElementById("output1").src = '../' + myArray1[3];
            document.getElementById("price1").value = myArray1[6];
            document.getElementById("status1").value = myArray1[7];
            document.getElementById("index_number1").value = myArray1[8];
           if(myArray1[16]=='Consultation'){
                 var class_size=3;
			}
            document.getElementById("class_size1").value = class_size;
            document.getElementById("subject_sub_category1").value = myArray1[17];
            document.getElementById("c_page").value = currentPage;

            // Clear old dynamic inputs
            document.getElementById("dynamicVideoInputs")?.remove();
            document.getElementById("dynamicBookInputs")?.remove();

            // === VIDEO SECTION ===
            const videoContainer = document.createElement("div");
            videoContainer.id = "dynamicVideoInputs";
            document.getElementById("divVideoUpdate").appendChild(videoContainer);

            // Show existing videos
            videoList.forEach((videoPath, i) => {
                const row = document.createElement("div");
                row.className = "row mb-2";
row.setAttribute("data-url", videoPath); // used to identify removed ones
                row.innerHTML = `
                    <div class="col-md-6">
                        <video src="${videoPath}" controls width="100%"></video>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control rounded-input" value="Video ${i + 1}" disabled>
                    </div>
                    <div class="col-md-1 text-right">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeDocumentInputRow(this)">×</button>
                    </div>
                `;
    const hidden = document.createElement("input");
    hidden.type = "hidden";
    hidden.name = "existing_videos[]";
    hidden.value = videoPath;
    hidden.classList.add("existing-video-hidden");

    row.appendChild(hidden);
                videoContainer.appendChild(row);
            });

            // Add button to add more video fields
            if (!document.getElementById("addMoreVideosBtn")) {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.id = "addMoreVideosBtn";
                btn.className = "btn btn-primary btn-sm mt-2";
                btn.textContent = "Add More Videos";

                btn.onclick = () => {
                    const row = document.createElement("div");
                    row.className = "row mb-2";

                    row.innerHTML = `
                        <div class="col-md-6">
                            <input type="file" name="videos[]" class="form-control rounded-input" accept="video/*" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="video_titles[]" class="form-control rounded-input" placeholder="Enter Video Title" required>
                        </div>
                        <div class="col-md-1 text-right">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeDocumentInputRow(this)">×</button>
                        </div>
                    `;

                    videoContainer.appendChild(row);
                };

                document.getElementById("divVideoUpdate").appendChild(btn);
            }

            // === BOOK SECTION ===
            const bookContainer = document.createElement("div");
            bookContainer.id = "dynamicBookInputs";
            document.getElementById("divEbookUpdate").appendChild(bookContainer);

            // Show existing books
            bookList.forEach((bookPath, i) => {
                const row = document.createElement("div");
                row.className = "row mb-2";

                row.innerHTML = `
                    <div class="col-md-6">
                        <a href="${bookPath}" target="_blank" class="btn btn-outline-secondary btn-block">View Book ${i + 1}</a>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control rounded-input" value="Book ${i + 1}" disabled>
                    </div>
                    <div class="col-md-1 text-right">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeDocumentInputRow(this)">×</button>
                    </div>
                `;
const hidden = document.createElement("input");
hidden.type = "hidden";
hidden.name = "existing_books[]";
hidden.value = bookPath;
hidden.classList.add("existing-book-hidden");

row.setAttribute("data-url", bookPath);
row.appendChild(hidden);
                bookContainer.appendChild(row);
            });

            // Add button to add more book fields
            if (!document.getElementById("addMoreBooksBtn")) {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.id = "addMoreBooksBtn";
                btn.className = "btn btn-primary btn-sm mt-2";
                btn.textContent = "Add More Books";

                btn.onclick = () => {
                    const row = document.createElement("div");
                    row.className = "row mb-2";

                    row.innerHTML = `
                        <div class="col-md-6">
                            <input type="file" name="documents[]" class="form-control doc-file  rounded-input" accept=".pdf,.ppt,.pptx" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="document_titles[]" class="form-control rounded-input" placeholder="Enter Document Title" required>
                        </div>
                        <div class="col-md-1 text-right">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeDocumentInputRow(this)">×</button>
                        </div>
                    `;

                    bookContainer.appendChild(row);
                };

                document.getElementById("divEbookUpdate").appendChild(btn);
            }

            // Image validation still works
            $('#image1').change(function () {
                var fileSize = this.files[0].size;
                var maxSize = 921600;
                var ext = $('#image1').val().split('.').pop().toLowerCase();

                if ($.inArray(ext, ['png', 'jpg', 'jpeg']) == -1) {
                    output1.src = "../uploads/error.png";
                    $("#btnSubmit1").attr("disabled", true);
                    $('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');
                    $('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" title="This file type is not allowed"></span>');
                } else if (fileSize > maxSize) {
                    output1.src = "../uploads/error.png";
                    $("#btnSubmit1").attr("disabled", true);
                    $('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');
                    $('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" title="The image size is too large"></span>');
                } else {
                    output1.src = URL.createObjectURL(this.files[0]);
                    $("#btnSubmit1").attr("disabled", false);
                    $('#divImageUpdate').removeClass('has-error has-feedback msk-col-md-4');
                    $('#spanPhoto').remove();
                }
            });
        }
    };

    xhttp.open("GET", "../model/get_subject.php?id=" + Id, true);
    xhttp.send();
}

// === Helper to remove a row ===
function removeDocumentInputRow(button) {
    const row = button.closest('.row');
    if (!row) return;
    
    row.remove(); // removes both the preview and the corresponding hidden input
}


/*
function showModal(Updateform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(Updateform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				//console.log(myArray1);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				var bookPath = path.concat(myArray1[5]);

				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("description1").value =myArray1[2];
				document.getElementById("output1").src ='../'+myArray1[3];
				document.getElementById("output2").src =myArray1[4];
				if(myArray1[5]==''){
				}else{
					document.getElementById("output3").href =myArray1[5];
				}
				
				//document.getElementById("image1").value =myArray1[3];
				//document.getElementById("video1").value ='../'+myArray1[4];
				//document.getElementById("book1").value ='../'+myArray1[5];
				document.getElementById("price1").value =myArray1[6];
				document.getElementById("status1").value =myArray1[7];
				document.getElementById("index_number1").value =myArray1[8];
				document.getElementById("class_size1").value =myArray1[16];
				document.getElementById("subject_sub_category1").value =myArray1[17];
				document.getElementById("c_page").value =currentPage;

				$('#image1').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 921600;// bytes
					var ext = $('#image1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
    						//MSK-00120-photo
							
							output1.src="../uploads/error.png";
							
							$("#btnSubmit1").attr("disabled", true);
							$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output1.src="../uploads/error.png";
								
								$("#btnSubmit1").attr("disabled", true);
								$('#divImageUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divImageUpdate').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The image size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output1.src = URL.createObjectURL(this.files[0]);
								
								$("#btnSubmit1").attr("disabled", false);	
								$('#divImageUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanPhoto').remove();
	   
							}
						}
					});
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};*/

function toggleDiv() {
    let value1 = document.getElementById("promo_type").value;
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//console.log(xhttp.responseText);
				var myArray2 = eval(xhttp.responseText);
				//console.log(myArray2)
				document.getElementById("promo_type_desc").innerText =myArray2[2];
				var price=myArray2[3];
				var days=document.getElementById('days1').value;
                 var total=(price*days).toFixed(2);
				 var currency="ZAR";
					var total2=currency+' '+total;
				document.getElementById("amount").value =total;
				document.getElementById("price11").innerText =total2;

			}	
		};	  	  
	  xhttp.open("GET", "../model/get_promotion.php?id=" +value1, true);												
		xhttp.send();//MSK-00105-Ajax End
}

function toggleDivUSD() {
    let value1 = document.getElementById("promo_type1").value;
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				var myArray2 = eval(xhttp.responseText);
				//console.log(myArray2)
				document.getElementById("promo_type_desc1").innerText =myArray2[2];
				var price=myArray2[3];
				var days=document.getElementById('days11').value;
                 var total=(price*days).toFixed(2);
				 var currency="USD";
					var total2=currency+' '+total;
				document.getElementById("total_amount").value =total;
				document.getElementById("price111").innerText =total2;


			}	
		};	  	  
	  xhttp.open("GET", "../model/get_promotion.php?id=" +value1, true);												
		xhttp.send();//MSK-00105-Ajax End
}
function showModal5(PromoteCourseform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteCourseform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = myArray1[3];
				var videoPath = myArray1[4];
				//console.log(myArray1)
			//	document.getElementById("id").value =myArray1[0];
				document.getElementById("name11").innerText =myArray1[1];
				//document.getElementById("item_name").value =myArray1[1];
				document.getElementById("item_description").value =myArray1[11];
				document.getElementById("description11").innerText =myArray1[2];
				document.getElementById("output11").src ='../'+myArray1[3];
			//	document.getElementById("output12").src ='../'+myArray1[4];
				document.getElementById("payment_for").value ="Promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("course_type11").innerText =myArray1[16];
				//document.getElementById("course_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor").innerText =myArray1[18];
				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;
    		}
			
  		};	  
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};

function showModal6(PromoteCourseform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteCourseform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				//console.log(myArray1)
				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name111").innerText =myArray1[1];
				document.getElementById("description111").innerText =myArray1[2];
				document.getElementById("output111").src ='../'+myArray1[3];
			//	document.getElementById("output12").src ='../'+myArray1[4];
				document.getElementById("payment_for").value ="course_promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("course_type111").innerText =myArray1[16];
				//document.getElementById("course_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor1").innerText =myArray1[18];
				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;
    		}
			
  		};	  
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};


$("#form2").submit(function(e){
//MSK-000098-form2 submit

	var Id1 = document.getElementById('id1').value;
	var name1 = document.getElementById('name1').value;
	var decription1=document.getElementById("description1").value;
	var image1=document.getElementById("image1").value;
	var video1=document.getElementById("video1").value;
	var book1=document.getElementById("book1").value;
	var	price1=document.getElementById("price1").value;
	var status=document.getElementById("status1").value;
	var class_size1=document.getElementById("class_size1").value;
	var subject_sub_category1=document.getElementById("subject_sub_category1").value;

	if(name1 == ''){
		//MSK-00123-full_name 
		$('#divFullNameUpdate').addClass('has-error has-feedback');
		$('#divFullNameUpdate').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The title is required" ></span>');
			
		$("#name1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divFullNameUpdate').removeClass('has-error has-feedback');
			$('#divFullNameUpdate').children("span").remove();
			
		});
		
	}else{
			
	}
	if(class_size1 == ''){
		//MSK-00123-full_name 
		$('#divClassSize').addClass('has-error has-feedback');
		$('#divClassSize').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The Class type is required" ></span>');
			
		$("#class_size1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divClassSize').removeClass('has-error has-feedback');
			$('#divClassSize').children("span").remove();
			
		});
		
	}else{
			
	}
	if(subject_sub_category1 == ''){
		//MSK-00123-full_name 
		$('#divCategoryUpdate').addClass('has-error has-feedback');
		$('#divCategoryUpdate').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The Category is required" ></span>');
			
		$("#subject_sub_category1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divCategoryUpdate').removeClass('has-error has-feedback');
			$('#divCategoryUpdate').children("span").remove();
			
		});
		
	}else{
			
	}
	
	if(description1 == ''){
		//MSK-00123-i_name 
		$('#divDescriptionUpdate').addClass('has-error has-feedback');
		$('#divDescriptionUpdate').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The description is required" ></span>');
		
		$("#description1").keydown(function(){
			//MSK-00124-i_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divDescriptionUpdate').removeClass('has-error has-feedback');
			$('#divDescriptionUpdate').children("span").remove();
			
		});
		
	}else{
			
	}
	


	if(name1 == '' || description1 == '' || class_size1=='' || subject_sub_category1 == '' ){
		//MSK-000098- form2 validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
		
	}else{
		$("#btnSubmit1").attr("disabled", false);
		//return true;
	}
});

//MSK-000125
function cTablePage(page){
	
	var currentPage1 = (page-1)*10;
	
	$(function(){
		$("#example1").DataTable({
			"displayStart": currentPage1,    
			"bDestroy": true       
   		});
						
	});
					  
	window.scrollTo(0,document.body.scrollHeight);
	
};
 /* 
function Updatesubject(){
//MSK-000108
	
	var Id1 = document.getElementById('id').value;
	var name1 = document.getElementById('name1').value;
	var decription1=document.getElementById("description1").value;
	var image1=document.getElementById("image1").value;
	var video1=document.getElementById("video1").value;
	var book1=document.getElementById("book1").value;
	var	price1=document.getElementById("price1").value;
	var status=document.getElementById("status1").value;

	if(name1 == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divSubjectUpdate').addClass('has-error has-feedback');	
		$('#divSubjectUpdate').append('<span id="spanSubjectUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Course Title is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divSubjectUpdate').removeClass('has-error has-feedback');
			$('#spanSubjectUpdate').remove();
			
		});	
	}else{
		
	}

	if(description1 == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divUpdateDescription').addClass('has-error has-feedback');	
		$('#divUpdateDescription').append('<span id="spanDescriptionUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Description is required" ></span>');	
			
		$("#name1").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divUpdateDescription').removeClass('has-error has-feedback');
			$('#spanDescriptionUpdate').remove();
			
		});	
	}else{
		
	}
	
	if(name1 == '' || description1==''){
		//MSK-000098-validation failed
		$("#btnSubmit1").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		
		var do1 = "update_subject";	
		
		var xhttp = new XMLHttpRequest();//MSK-00111-Ajax Start  
  			xhttp.onreadystatechange = function() {
			
				if (this.readyState == 4 && this.status == 200) {
					//MSK-000112
					var myArray2 = eval(xhttp.responseText);
					var msg = myArray2[2];
			
					if(msg==1){//MSK-000112
					
						document.getElementById("td1_"+Id1 ).innerHTML =myArray2[1];//MSK-000114
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);//MSK-000116
					
					}
				
					if(msg==2){//MSK-000118
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
						
					}

					if(msg==3){//MSK-000119
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
		
					}
				
					if(msg==4){//MSK-000120
						
						$("#modalUpdateform").modal('hide');
						Update_alert(msg);
		
					}
		    			
    			}
			
  		};
  		
		xhttp.open("GET", "../model/update_subject.php?id=" + Id1 + "&name="+name1  + "&description="+decription1 + "&price="+price1 + "&status="+status1 + "&video="+video1 + "&book="+book1 + "&image="+image1 + "&do="+do1, true);												
  		xhttp.send();//MSK-00111-Ajax End
		
	}
						
};

function Update_alert(msg){
//MSK-000117	
	if(msg==1){
		
    	var myModal = $('#update_Success');
		myModal.modal('show');
		
		clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
			
    	}, 3000));
    	
				
	}
	
	if(msg==2){
		
    	var myModal = $('#connection_Problem');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
		
	if(msg==3){

    	var myModal = $('#update_error1');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	
	if(msg==4){ 
		
    	var myModal = $('#subject_Duplicated');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}
	 
};
*/
</script>   
<?php
// MSK-000143-24-PHP-JS-UPDATE
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_update")){
  
$msg=$_GET['msg'];
$page=$_GET['page'];

	if($msg==1){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#update_Success');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	if($msg==2){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#connection_Problem');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	if($msg==3){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#upload_error1');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		
	}
	
	if($msg==4){
		
		echo '<script>','cTablePage('.$page.');','</script>';
		echo"
				<script>
				
				var myModal = $('#update_error1');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 3000));
							
				</script>
			";
		 
	}
	
	
}
?>
    <!-- //MSK-000124 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade" id="deleteConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to Delete this Record
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000125 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>
         
<script>

$('body').on('click', '.confirm-delete', function (e){
//MSK-000122		
    e.preventDefault();
    var id = $(this).data('id');
	$('#deleteConfirm').data('id1', id).modal('show');//MSK-000123

});

$('#btnYes').click(function() {
//MSK-000126
     
    var id = $('#deleteConfirm').data('id1');	
	var do1 = "delete_record";	
	var table_name = "subject";
		
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000130
				
					$("#deleteConfirm").modal('hide');	        		
					var page = myArray[1];
				
					/*var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
						xhttp1.onreadystatechange = function() {		
				
							if (this.readyState == 4 && this.status == 200) {
										
								document.getElementById('table1').innerHTML = this.responseText;//MSK-000132*/
								cTablePage(page);//MSK-000133
								Delete_alert(myArray[0]);//MSK-000134	
							
							//}
								
						//};
						
						//xhttp1.open("GET", "show_subject_table.php" , true);												
  					//	xhttp1.send();//MSK-000131-End Ajax
				
				 }
		
				 if(myArray[0]==2){//MSK-000137
			
					$("#deleteConfirm").modal('hide');
					Delete_alert(myArray[0]);//MSK-000138
				
				 }


    		}
			
  		};	
    	
		xhttp.open("GET", "../model/delete_record.php?id=" + id + "&do="+do1 + "&table_name="+table_name + "&page="+currentPage , true);												
  		xhttp.send();//MSK-000127-Ajax End
	 			   		
});

function cTablePage(page){
//MSK-000135	
	var currentPage1 = (page-1)*10;
	
	$(function(){
		$("#example1").DataTable({
			"displayStart": currentPage1,    
			"bDestroy": true       
   		});
						
	});
					  
	window.scrollTo(0,document.body.scrollHeight);
	
};	

function Delete_alert(msg){
//MSK-000136	
	if(msg==1){
		
    	var myModal = $('#delete_Success');
		myModal.modal('show');
		
		clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
			
    	}, 3000));
			
	}
	
	if(msg==2){
		
    	var myModal = $('#connection_Problem');
		myModal.modal('show');
		
    	clearTimeout(myModal.data('hideInterval'));
    	myModal.data('hideInterval', setTimeout(function(){
    		myModal.modal('hide');
    	}, 3000));
				
	}

};	

</script> 

<!--redirect your own url when clicking browser back button -->

<script type="importmap">
            {
                "imports": {
                    "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.js",
                    "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/43.3.1/"
                }
            }
        </script>
		<script type="module">
            import {
                ClassicEditor,
                Essentials,
                Paragraph,
                Bold,
                Italic,
                Font
            } from 'ckeditor5';

            ClassicEditor
                .create( document.querySelector( '#editor' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font ],
                    toolbar: [
						'undo', 'redo', '|', 'bold', 'italic', '|',
						'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
        </script>
        <!-- A friendly reminder to run on a server, remove this during the integration. -->
        <script>
		        window.onload = function() {
		            if ( window.location.protocol === "file:" ) {
		                alert( "This sample requires an HTTP server. Please serve this file with a web server." );
		            }
		        };
		</script>
 <script>
document.getElementById('main_category').addEventListener('change', function () {
    const mainCategoryId = this.value;

    if (mainCategoryId) {
        fetch('../model/get_subject_sub_categories.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `main_category_id=${mainCategoryId}`
        })
        .then(res => res.text())
        .then(data => {
            document.getElementById('subject_sub_category').innerHTML = data;
        })
        .catch(err => {
            console.error('Failed to load sub-categories', err);
        });
    } else {
        document.getElementById('subject_sub_category').innerHTML = '<option value="">-- Select Sub Category --</option>';
    }
});
</script>
 	<script>
let documentCount = 0;
const maxDocuments = 15;

function addDocumentInput() {
  if (documentCount >= maxDocuments) {
    alert("You can upload a maximum of 15 documents.");
    return;
  }

  const wrapper = document.getElementById('document-upload-wrapper');

  const group = document.createElement('div');
  group.classList.add('document-group', 'mb-2');

  group.innerHTML = `
    <div class="row">
      <div class="col-md-6">
        <input type="file" name="documents[]" class="form-control doc-file  rounded-input" accept=".pdf,.ppt,.pptx" required>
      </div>
      <div class="col-md-5">
        <input type="text" name="document_titles[]" class="form-control rounded-input" placeholder="Enter Document Title" required>
      </div>
      <div class="col-md-1 text-right">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeDocumentInputGroup(this)">×</button>
      </div>
    </div>
  `;

  wrapper.appendChild(group);
  documentCount++;
}

function removeDocumentInputGroup(button) {
  const group = button.closest('.document-group');
  if (group) {
    group.remove();
    if (typeof documentCount !== 'undefined') {
      documentCount--;
    }
  } else {
    console.warn("Remove failed: .document-group not found.");
  }
}

</script>
 <script>
let videoCount = 0;
const maxVideos = 10;

function addVideoInput() {
  if (videoCount >= maxVideos) {
    alert("You can upload a maximum of 10 videos.");
    return;
  }

  const wrapper = document.getElementById('video-upload-wrapper');

  const group = document.createElement('div');
  group.classList.add('video-group', 'mb-2');

  group.innerHTML = `
    <div class="row">
      <div class="col-md-6">
        <input type="file" name="videos[]" class="form-control video-file rounded-input" accept="video/mp4" required>
      </div>
      <div class="col-md-5">
        <input type="text" name="video_titles[]" class="form-control rounded-input" placeholder="Enter Video Title" required>
      </div>
      <div class="col-md-1 text-right">
        <button type="button" class="btn btn-danger btn-sm" onclick="removeVideoInput(this)">×</button>
      </div>
    </div>
  `;

  wrapper.appendChild(group);
  videoCount++;
}

function removeVideoInput(button) {
  const group = button.closest('.video-group');
  group.remove();
  videoCount--;
}
</script>
<script>
let dayCount = 1;

function addScheduleDay() {
    const wrapper = document.getElementById('timetable-wrapper');
    const dayEntries = document.querySelectorAll('.schedule-day');
    
    // Determine previous times per day
    const dayMap = {};
    dayEntries.forEach(entry => {
    const select = entry.querySelector('select');
    const timeInput = entry.querySelector('input[type="time"]');
    if (!select || !timeInput) return; // Skip malformed entries

    const day = select.value;
    if (day && timeInput.value) {
        if (!dayMap[day]) dayMap[day] = [];
        dayMap[day].push(timeInput.value);
    }
});

    const container = document.createElement('div');
    container.classList.add('schedule-day', 'mb-2');

    // Create the new row first
    container.innerHTML = `
        <div class="row align-items-end mb-1" id="day-entry-${dayCount}">
            <div class="col-md-4">
                <label>Day</label>
                <select name="day${dayCount}" class="form-control rounded-select" required onchange="setNextTime(this, ${dayCount})">
                    <option value="">Select Day</option>
                    <option value="Monday">Monday</option>
                    <option value="Tuesday">Tuesday</option>
                    <option value="Wednesday">Wednesday</option>
                    <option value="Thursday">Thursday</option>
                    <option value="Friday">Friday</option>
                    <option value="Saturday">Saturday</option>
                    <option value="Sunday">Sunday</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>Start Time</label>
                <input type="time" name="day${dayCount}_start_time" id="time-${dayCount}" class="form-control rounded-input" required>
            </div>
            <div class="col-md-2 text-right">
			 <label>Remove</label>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeScheduleDay(${dayCount})">×</button>
            </div>
        </div>
    `;

    wrapper.appendChild(container);
    dayCount++;
}

// When day is selected, set next available hour if it already exists
function setNextTime(selectEl, index) {
    const selectedDay = selectEl.value;
    if (!selectedDay) return;

    const durationSelect = document.getElementById('course_duration');
    const selectedOption = durationSelect.options[durationSelect.selectedIndex];
    const durationMinutes = parseInt(selectedOption.getAttribute('data-minutes'), 10) || 60;

    const timeInputs = Array.from(document.querySelectorAll(`select[name^="day"]`))
        .filter(sel => sel !== selectEl && sel.value === selectedDay)
        .map(sel => {
            const row = sel.closest('.row');
            return row.querySelector('input[type="time"]').value;
        }).filter(Boolean);

    const latestTime = timeInputs.sort().pop();

    if (latestTime) {
        let [hours, minutes] = latestTime.split(':').map(Number);

        // Add the selected duration in minutes
        minutes += durationMinutes;
        hours += Math.floor(minutes / 60);
        minutes = minutes % 60;
        hours = hours % 24;

        const newTime = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        document.getElementById(`time-${index}`).value = newTime;
    }
}

function removeScheduleDay(index) {
    const element = document.getElementById(`day-entry-${index}`);
    if (element) {
        const container = element.closest('.schedule-day');
        if (container) container.remove();
    }
}

// Validate on submission
document.getElementById('subjectForm')?.addEventListener('submit', function (e) {
    let isValid = true;
    const dayInputs = document.querySelectorAll('.schedule-day');

    const scheduleTracker = {}; // { Monday: [08:00, 09:00] }

    dayInputs.forEach(entry => {
        const select = entry.querySelector('select');
        const timeInput = entry.querySelector('input[type="time"]');

        if (!select.value || !timeInput.value) {
            isValid = false;
            select.classList.add('is-invalid');
            timeInput.classList.add('is-invalid');
        } else {
            select.classList.remove('is-invalid');
            timeInput.classList.remove('is-invalid');

            const key = select.value;
            if (!scheduleTracker[key]) scheduleTracker[key] = [];

            const currentTime = timeInput.value;
            if (scheduleTracker[key].includes(currentTime)) {
                isValid = false;
                alert(`You have already added ${currentTime} for ${key}. No double booking allowed.`);
            } else {
                scheduleTracker[key].push(currentTime);
            }
        }
    });

    if (!isValid) {
        e.preventDefault();
        alert("Please ensure no duplicate schedule times and all fields are filled.");
    }
});
document.getElementById('course_duration')?.addEventListener('change', function () {
    // Get the new selected duration
    const selectedOption = this.options[this.selectedIndex];
    const durationMinutes = parseInt(selectedOption.getAttribute('data-minutes'), 10) || 60;

    // Group times by day
    const scheduleRows = Array.from(document.querySelectorAll('.schedule-day'));
    const dayMap = {};

    // First, gather existing entries by day
    scheduleRows.forEach((entry, idx) => {
        const select = entry.querySelector('select');
        const timeInput = entry.querySelector('input[type="time"]');

        if (!select || !timeInput) return;

        const day = select.value;
        if (!day) return;

        if (!dayMap[day]) dayMap[day] = [];
        dayMap[day].push({ row: entry, timeInput });
    });

    // Now sort times and recalculate for each day
    for (const [day, entries] of Object.entries(dayMap)) {
        // Sort entries by DOM order
        entries.sort((a, b) => {
            return a.row.compareDocumentPosition(b.row) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
        });

        // Reassign times using the new duration
        let currentHour = 8;
        let currentMinute = 0;

        entries.forEach(({ timeInput }) => {
            const newTime = `${String(currentHour).padStart(2, '0')}:${String(currentMinute).padStart(2, '0')}`;
            timeInput.value = newTime;

            currentMinute += durationMinutes;
            currentHour += Math.floor(currentMinute / 60);
            currentMinute = currentMinute % 60;
            currentHour = currentHour % 24;
        });
    }
});

</script>


</div><!-- /.content-wrapper -->  
               

<?php include_once('payments_cdn.php');?>              
<?php include_once('footer.php');?>
