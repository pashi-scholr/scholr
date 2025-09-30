<?php
if (!isset($_SERVER['HTTP_REFERER'])) {
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>

<?php include_once('header_student.php'); ?>
<?php include_once('sidebar1.php'); ?>

<style>
  body { overflow-y: scroll; }
  .video-large { width: 100%; margin-bottom: 1rem; }
  .video-thumb { width: 100%; max-height: 120px; object-fit: cover; }
  .video-list .col-sm-4 { margin-bottom: 0.5rem; }
</style>


<div class="content-wrapper">
<?php
include_once('../controller/config.php');
$course_id = $_GET['id'];

function extractCleanName($url) {
    if (strpos($url, '_document_') !== false) {
        $parts = explode('_document_', $url);
    } elseif (strpos($url, '_video_') !== false) {
        $parts = explode('_video_', $url);
    } else {
        return basename($url);
    }

    $fileSegment = $parts[1] ?? '';
    $nameParts = explode('.', $fileSegment);
    return $nameParts[0];
}

$sql = "SELECT subject.name AS s_name, teacher.full_name AS t_name, course_logs.id AS c_id,
        subject.video, subject.image, subject.description, subject.book, subject.class_size
        FROM course_logs
        INNER JOIN subject ON course_logs.course_id = subject.id
        INNER JOIN teacher ON subject.index_number = teacher.index_number
        WHERE subject.id = '$course_id' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    $videos = json_decode($row['video'], true) ?: [];
    $docs   = json_decode($row['book'], true) ?: [];
    $subject_name = $row['s_name'];
    $class_size = intval($row['class_size']);
?>
<section class="content-header">
  <h1><?php echo $subject_name; ?> <small>Routing</small></h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="#"><?php echo $subject_name; ?></a></li>
  </ol>
</section>

<section class="content">
  <div class="container">
    <div class="row">
      <!-- Video Section -->
      <div class="col-md-8 col-sm-12">
        <div class="video-section">
          <?php if (count($videos) > 0): ?>
            <div id="mainVideoWrapper">
              <video id="mainVideo" class="video-large" controls>
                <source src="<?php echo $videos[0]; ?>">
              </video>
              <p id="mainVideoTitle">
                <?php echo extractCleanName($videos[0]); ?>
                <?php if ($class_size == 5 || $class_size == 4): ?>
                  <a href="<?php echo $videos[0]; ?>" download title="Download for offline use" class="btn btn-sm btn-outline-secondary ml-2">
                    <i class="fa fa-download"></i>
                  </a>
                  <br><small class="text-muted">Available for offline use</small>
                <?php endif; ?>
              </p>
            </div>

            <?php if (count($videos) > 1): ?>
            <div class="row video-list mt-3">
              <?php foreach ($videos as $video): ?>
              <div class="col-sm-4 text-center">
                <video class="video-thumb" onclick="swapVideo(this)" muted>
                  <source src="<?php echo $video; ?>">
                </video>
                <p>
                  <?php echo extractCleanName($video); ?>
                  <?php if ($class_size == 5 || $class_size == 4): ?>
                    <a href="<?php echo $video; ?>" download title="Download video" class="btn btn-sm btn-outline-secondary ml-1">
                      <i class="fa fa-download"></i>
                    </a>
                    <br><small class="text-muted">Available for offline use</small>
                  <?php endif; ?>
                </p>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          <?php elseif (!empty($row['image'])): ?>
            <img class="img-fluid" src="<?php echo $row['image']; ?>" alt="Cover">
          <?php endif; ?>

          <div class="decription-section mt-3">
            <?php echo $row['description']; ?>
          </div>
        </div>
      </div>

      <!-- Documents Section -->
      <div class="col-md-4 col-sm-12">
        <h5 class="text-underline">Additional Materials</h5>
        <?php if (count($docs) > 0): ?>
        <ul class="list-unstyled">
          <?php foreach ($docs as $doc): ?>
          <li>
            <a href="<?php echo $doc; ?>" target="_blank">
              <?php echo extractCleanName($doc); ?>
            </a>
            <?php if ($class_size == 5 || $class_size == 4): ?>
              <a href="<?php echo $doc; ?>" download title="Download document" class="ml-1">
                <i class="fa fa-download"></i>
              </a>
              <br><small class="text-muted">Available for offline use</small>
            <?php endif; ?>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else: ?>
        <p>No reading material available.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php } ?>



    
    	<!-- //MSK-00103 Modal-Update form -->  
	<div class="modal msk-fade" id="modalUpdateform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Course FeedBack</h4>
   							</div>
                               <form role="form1" action="../index.php" method="post">  
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="form-group" id="divComment">
                                    <p>As Scholr we alue your feedback on all courses.This helps us help you enjoy your learning curve.</p>
                                </div>
								<div class="card">
        <h5>How would you rate this course?</h5>
        <br />
        <span onclick="gfg(1)"
              class="star">★
        </span>
        <span onclick="gfg(2)"
              class="star">★
        </span>
        <span onclick="gfg(3)"
              class="star">★
        </span>
        <span onclick="gfg(4)"
              class="star">★
        </span>
        <span onclick="gfg(5)"
              class="star">★
        </span>
        <h5 id="output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments:</label>
                                   <textarea name="feedback" id="feedback" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Your feedback must not be greater than 120 characters</small></p>
                                </div>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="do" value="add_feedback" />
								<input type="hidden" name="user_id" value="<?php echo $_SESSION['index_number'];?>" />
								<input type="hidden" name="ratings" id="ratings" />
								<input type="hidden" name="course_id" id="course_id" />
                                <button type="submit" id="btnSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Submit</button>
                            </div><!--/.panel-footer-->  
                            </form>
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form --> 

	    	<!-- //MSK-00103 Modal-Update form -->  
			<div class="modal msk-fade" id="modalReportform" tabindex="-1" role="dialog" aria-labelledby="modalReportform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">	
           			<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
        						<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          						<h4 class="modal-title custom_align" id="Heading">Report Course</h4>
   							</div>
                               <form role="form2" action="../index.php" method="post">  
                            <div class="panel-body"> <!-- Start of modal body--> 
							<div class="form-group" id="divComment">
                                    <p>We dont take reports lighlty. Courses reported from by students might be blocked on the platform for a review.</p>
                                </div> 
								<div class="checkBoxes">
								<p class="text-secondary"><small>*Check all boxes that suits your report</small></p>
								<p><input type="checkbox" name="p1" id="p1">&nbsp;Did the Educator used inappropiate language?</p>
								<p><input type="checkbox" name="p2" id="p2">&nbsp;Did the Educator asked for money outside the platform?</p>
								<p><input type="checkbox" name="p3" id="p3">&nbsp;Is the course material not inline with topic title?</p>
								<p><input type="checkbox" name="p4" id="p4">&nbsp;The tutor is not attending the lessons as the course suggests?</p>
								<p><input type="checkbox" name="p5" id="p5">&nbsp;Other?</p>
								</div>
								<div class="form-group" id="divReport">
                                    <label for="">Report more:</label>
                                   <textarea name="report" id="report" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Your report must not be greater than 120 characters</small></p>
                                </div>
                            </div><!--/.modal body-->
                            <div class="panel-footer bg-gray-light">
                                <input type="hidden" name="do" value="add_report" />
								<input type="hidden" name="user_id" value="<?php echo $_SESSION['index_number'];?>" />
								<input type="hidden" name="course_id2" id="course_id2" />
                                <button type="submit" id="btnSubmit1" class="btn btn-info" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Submit</button>
                            </div><!--/.panel-footer-->  
                            </form>
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form --> 

	    <!-- //MSK-xxxxx Modal-Cancel Confirm Popup -->
		<div class="modal msk-fade " id="CancelConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Cancel</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong> You want to cancel this course?
					<p><strong>Note!</strong> Cancelling courses after 48 Hours,will result in non-refundable of payments made for this course.</p>
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes1" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000132 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>

   <!--Warnning! - Cancel success-->
   <div class="modal fade" id="cancellSuccess" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information...!</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:red; font-size:14px">Success!</strong> Course Cancelled Successfully.
        		</div>
			</div>
		</div>
	</div><!--/.Modal--> 

<!--redirect your own url when clicking browser back button -->
<script>

function showModal2(modalUpdateform){
//MSK-00104
	
	var Id = $(modalUpdateform).data("id");  
		document.getElementById("course_id").value =Id;
	 
};

function showModal3(modalReportform){
//MSK-00104
	var Id2 = $(modalReportform).data("id"); 
	console.log(Id2);
		document.getElementById("course_id2").value =Id2;
	 
};

$("form1").submit(function (e) {
//MSK-000098-form submit
	
	var comment =  $('#feedback').val();	

	if(comment == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divComment').addClass('has-error has-feedback');	
		$('#divComment').append('<span id="spanComment" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="A comment on this course is required" ></span>');	
			
		$("#feedback").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divComment').removeClass('has-error has-feedback');
			$('#spanComment').remove();
			
		});	
	}else{
		
	}

				 		
	if(comment==''){
		//MSK-000098-validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
	}


});

$("form2").submit(function (e) {
//MSK-000098-form submit
	
	var report =  $('#report').val();	

	if(report == ''){
		//MSK-00109-name
		$("#btnSubmit1").attr("disabled", true);
		$('#divReport').addClass('has-error has-feedback');	
		$('#divReport').append('<span id="spanReport" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="A Report descrption on this course is required" ></span>');	
			
		$("#report").keydown(function() {
			//MSK-00110-name 
			$("#btnSubmit1").attr("disabled", false);	
			$('#divReport').removeClass('has-error has-feedback');
			$('#spanReport').remove();
			
		});	
	}else{
		
	}
				 		
	if(report==''){
		//MSK-000098-validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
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

$('body').on('click', '.confirm-cancel', function (e){	
//MSK-000129
    e.preventDefault();
    var index = $(this).data('id');
	
	$('#CancelConfirm').data('id', index).modal('show');//MSK-000130
 	
});

$('#btnYes1').click(function() {
//MSK-000133
     
	var Id=$('#CancelConfirm').data('id');
	
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);

	var xhttp = new XMLHttpRequest();//MSK-000134-Ajax Start  

  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000135
				//console.log(xhttp.responseText)
				var myArray = eval( xhttp.responseText );
			
				if(myArray[0]==1){//MSK-000136
					
					var page = myArray[1];
					$("#CancelConfirm").modal('hide');
					$('#cancellSuccess').modal('show');
				}
				if(myArray[0]==2){//MSK-000140
			
				}

    		}
			
  		};	
    	xhttp.open("GET", "../model/update_subject.php?course_id=" + Id + "&cancel_course=true"+"&page="+currentPage , true);												
  		xhttp.send();//MSK-000134-Ajax End
	
});

// To access the stars
let stars = 
    document.getElementsByClassName("star");
let output = 
    document.getElementById("output");
 
// Funtion to update rating
function gfg(n) {
    remove();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars[i].className = "star " + cls;
    }
    output.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings").value=n;
}
 
// To remove the pre-applied styling
function remove() {
    let i = 0;
    while (i < 5) {
        stars[i].className = "star";
        i++;
    }
}
</script>
<script>
function extractCleanName(url) {
  const match = url.match(/_(video|document)_([^_.]+)/);
  return match ? match[2] : url.split('/').pop();
}

function swapVideo(thumbVideo) {
  const mainVideo = document.getElementById('mainVideo');
  const mainSource = mainVideo.querySelector('source');
  const mainTitle = document.getElementById('mainVideoTitle');

  const thumbSource = thumbVideo.querySelector('source');
  const tempSrc = thumbSource.src;
  const tempTitle = thumbSource.src.split('/').pop();

  // Swap the src
  thumbSource.src = mainSource.src;
  mainSource.src = tempSrc;

  // Swap titles
  const currentThumbTitle = thumbVideo.nextElementSibling.innerText;
 mainTitle.innerText = extractCleanName(tempSrc);
thumbVideo.nextElementSibling.innerText = extractCleanName(mainSource.src);

  mainVideo.load();
  mainVideo.play();
}
</script>

<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
//MSK-000143-6-PHP-JS-INSERT
	
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#venue_Duplicated');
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
?>	 	
</div><!-- /.content-wrapper -->  
   <!-- JS -->                       
<?php include_once('footer.php');?>