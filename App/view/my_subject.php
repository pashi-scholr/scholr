<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_student.php'); ?>
<?php include_once('sidebar1.php'); ?>

<style>

body { 
	overflow-y:scroll;
}
.modal-content1 {
   position: absolute;
   left: 125px; 
}
.card {
  max-width: 310rem;
  background: #fff;
  margin: 0 0rem;
  padding: 1rem;
  box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
  width: 100%;
  border-radius: 0.5rem;
}
 
.star {
  font-size: 6vh;
  cursor: pointer;
}
 
.one {
  color: rgb(255, 0, 0);
}
 
.two {
  color: rgb(255, 106, 0);
}
 
.three {
  color: rgb(251, 255, 120);
}
 
.four {
  color: purple;
}
 
.five {
  color: rgb(24, 159, 14);
}
@media only screen and (max-width: 500px) {

	.modal-content1 {
   		
		position:static;
   
	}
}

.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
}
.set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.msk-fade{  
      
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
        	Course
            <small>Routing</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Course Routing</a></li>
        </ol>
	</section>
<!-- Student Courses Modal -->
<div class="modal fade" id="studentCoursesTourModal" tabindex="-1" role="dialog" aria-labelledby="studentCoursesTourLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="studentCoursesTourLabel">💳 Student Courses Tour</h4>
      </div>
      <div class="modal-body">
        Explore how to monitor,view course material,review educator,report educator ,cancelling courses and booking slots.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startStudentCoursesTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- table for view all records -->
	<section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000132-1-->
        	<div class="col-md-12">
            	<div class="box">
                	<div class="box-header">
                  		<h3 class="box-title">My Course</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!-- MSK-00093-->
                		<table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <th class="col-md-1">ID</th>
                                <th class="col-md-2">Course</th>
                                <th class="col-md-1">Tutor</th>
								<th class="col-md-1">Reg Date</th>
                                <th class="col-md-1" id="step-monitoring">Status</th>
                                <th class="col-md-2">Actions</th>
                            </thead>
                        	<tbody>
<?php
include_once('../controller/config.php');

$index=$_SESSION["index_number"];
$current_year=date('Y');

/*$sql="select subject_routing.id as sr_id,subject_routing.fee as s_fee,grade.name as g_name,subject.name as s_name,teacher.i_name as t_name
	  from student_subject
	  inner join subject_routing
      on student_subject.sr_id=subject_routing.id
	  inner join grade
      on subject_routing.grade_id=grade.id 
      inner join subject
      on subject_routing.subject_id=subject.id 
      inner join teacher
      on subject_routing.teacher_id=teacher.id
	  where student_subject.index_number='$index' and year='$current_year'";*/
      $sql="select subject.name as s_name,teacher.full_name as t_name,student.id as std_id,course_logs.progress_status as p_status,course_logs.id as c_id,course_logs.registerd_at as reg,subject.id as s_id,subject.class_size as size
	  from course_logs
	  inner join subject
      on course_logs.course_id=subject.id
	  inner join student
      on course_logs.index_number=student.index_number
      inner join teacher
      on subject.index_number=teacher.index_number
	  where course_logs.index_number='$index'";
$result=mysqli_query($conn,$sql);
$count = 0;
if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
        $course_id=$row['c_id'];
		$subject_id=$row['s_id'];
?>   
                                <tr>
                                    <td><?php echo $count; ?></td>
               						<td><?php echo $row['s_name']; ?></td>
               						<td><?php echo $row['t_name']; ?></td>
									   <td><?php echo $row['reg']; ?></td>
                                       <td><?php
                                       if($row['p_status']==1){
                                       echo "<a class='btn btn-xs btn-sucess' href=''>Completed</a>";
                                       }
                                       elseif($row['p_status']==0){
                                        echo "<a class='btn btn-xs btn-warning' href=''>In-Progress</a>";
                                       }elseif($row['p_status']==2){
										echo "<a class='btn btn-xs btn-danger' href=''>Cancelled</a>";
									   } ?></td>
                                       <td>
									   <?php
                                       if($row['p_status']==1){
										echo '<a class="btn btn-warning btn-xs" href="#modalPreviewform" onClick="showPreviewModal(this)"  data-id="'.$row["std_id"].','.$subject_id.'" data-toggle="modal">Perfomance Review</a>&nbsp;&nbsp;';
									   echo '<a href="#modalUpdateform" onClick="showModal2(this)" class="btn btn-success btn-xs" data-id="'.$course_id.'" data-toggle="modal" id="step-review-educator">Review</a>&nbsp;&nbsp;';
                                       }
                                       elseif($row['p_status']==0){
										echo "<a class='btn btn-xs btn-info' href='view_course.php?id=".$subject_id."' id='step-course-material'>View</a> &nbsp;&nbsp;";
									   echo '<a href="#modalUpdateform" onClick="showModal2(this)" class="btn btn-success btn-xs" data-id="'.$course_id.'" data-toggle="modal" id="step-review-educator">Review</a>&nbsp;&nbsp;';
										echo '<a href="#" class="confirm-cancel btn btn-danger btn-xs"  data-id="'.$course_id.'"id="step-cancel-course" >Cancel</a>';
                                  
                                       }elseif($row['p_status']==2){
										echo "<a class='btn btn-xs btn-danger' href=''>Cancelled</a>";
									   } ?>
									   <?php echo '<a href="#modalReportform" onClick="showModal3(this)" class="btn btn-primary btn-xs" data-id="'.$course_id.'" data-toggle="modal" id="step-report-educator" >Report</a>';?>
									   <?php
                                       if($row['size']==1 && $row['p_status']!=1){
										echo '<a class="btn btn-warning btn-xs" href="javascript:void(0);" onClick="showBookSlotModal(this)" data-id="'.$row["std_id"].','.$subject_id.'" id="step-book-slot">Book Slots</a>';
                                       }?>
									</td>
                            	</tr>
<?php } } ?>
                        	</tbody>
                    	</table>
                	</div><!-- ./box-body -->
            	</div><!-- ./box -->
        	</div> 
    	</div><!-- ./row -->
	</section> <!-- End of table section --> 
	<?php include('educator_report_view.php');?>
	<?php include('course_bookings.php');?>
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
                                    <p>As Scholr we value your feedback on all courses.This helps us help you enjoy your learning curve.</p>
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

   <!--warning! - Cancel success-->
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
                            
<?php include_once('footer.php');?>