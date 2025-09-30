<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once('head.php'); ?>
<?php include_once('header_teacher.php'); ?>
<?php include_once('sidebar2.php'); ?>
<?php include_once('alert.php'); ?>

<style>

.msk-modal-content {
   position: absolute;
   left: 125px; 
}
.modal-dialog1 {
  width: 75%;
  height: 100%;
  margin: 0;
  padding: 0;
}

.modal-content1 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: 16%; 
}
.modal-content2 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: 18%; 
}

.modal-content3 {
  height: auto;
  min-height: 100%;
  border-radius: 0;
  position: absolute;
  left: -14%; 
}

#table_exam_mark{
	padding-left:0 !important;	
	margin-left:0 !important;	
}

.noScroll{
	overflow-y:hidden;	
}

body { 
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}

.msk-set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}
.msk-set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.5s;
    animation-name: animatetop;
    animation-duration: 0.5s

}
.star1,.star2,.star3,.star4,.star5,.star6,.star7{
  font-size: 6vh;
  cursor: pointer;
}

.star133,.star233,.star333,.star433,.star533,.star633,.star733{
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


/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

/* #modalINV css  */

@media print{

	body{
		
		visibility: hidden;
	
	}

	#modalINV{
		
	   visibility: visible;
	
	}

	#divPhoto{
		display:none;	
	}

}

#modalINV .div-logo {
	float: left;
	height: 130px;
}

#modalINV .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalINV .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalINV h1,#modalINV h2,#modalINV h3{
	margin-top:0;
	color:#8860a7;

}

#modalINV .class-address {
	float: left;
			
}

#modalINV .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#8860a7;
}

#modalINV th{			
	background-color:#8860a7;
	color:white;
}
#modalINV .std-name{
	color:#8860a7;
	font-size:16px;
}
#modalINV #h1{
display:none;	
}

#modalINV .pdetail1 {
	padding:0;
	float:right;
	margin-right:7px; 
	
}

#modalINV .pdetail2 {
	float: right;
	
}

@media print{

#modalINV .logo{
		background-color:#8860a7 !important;	
	}

#modalINV h1,#modalINV h2,#modalINV h3,#modalINV .std-name{
		color:#8860a7 !important;	
	}
	
	
#modalINV .table-bordered th{
			
		color:white!important;
		background-color:#8860a7 !important;		
				
	}
#modalINV .class-email {
		color:white!important;
		background-color:#8860a7 !important;
		
} 
	
#modalINV .panel{
		border:hidden!important;
}
#modalINV #btn1,#modalINV .panel-footer ,#modalINV .msk-heading {
		display:none;
			
}
	
#modalINV #h1{
		display:inline;	
}

#modalINV .close{
		display:none;	
}
	
@-moz-document url-prefix() {
		
	.panel{
		
		margin:0;
		padding:0;
	}
	#modalINV{
		
		margin:0!important;
		padding:0!important;
		position:absolute;
		left:-150px;
	}
	@page{
		margin:0;
		padding:0;	
	}

}


/* #modalINV css  */

@media print{

	body{
		
		visibility: hidden;
	
	}

	#modalINV{
		
	   visibility: visible;
	
	}

	#divPhoto{
		display:none;	
	}

}

#modalINV .div-logo {
	float: left;
	height: 130px;
}

#modalINV .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalINV .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalINV h1,#modalINV h2,#modalINV h3{
	margin-top:0;
	color:#8860a7;

}

#modalINV .class-address {
	float: left;
			
}

#modalINV .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#8860a7;
}

#modalINV th{			
	background-color:#8860a7;
	color:white;
}
#modalINV .std-name{
	color:#8860a7;
	font-size:16px;
}
#modalINV #h1{
display:none;	
}


@media print{

#modalINV .logo{
		background-color:#8860a7 !important;	
	}

#modalINV h1,#modalINV h2,#modalINV h3,#modalINV .std-name{
		color:#8860a7 !important;	
	}
	
	
#modalINV .table-bordered th{
			
		color:white!important;
		background-color:#8860a7 !important;		
				
	}
#modalINV .class-email {
		color:white!important;
		background-color:#8860a7 !important;
		
} 
	
#modalINV .panel{
		border:hidden!important;
}
#modalINV #btn1,#modalINV .panel-footer ,#modalINV .msk-heading {
		display:none;
			
}
	
#modalINV #h1{
		display:inline;	
}

#modalINV .close{
		display:none;	
}
	
@-moz-document url-prefix() {
		
	.panel{
		
		margin:0;
		padding:0;
	}
	#modalINV{
		
		margin:0!important;
		padding:0!important;
		position:absolute;
		left:-150px;
	}
	@page{
		margin:0;
		padding:0;	
	}

}
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	Student
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">All Student</a></li>
        </ol>
	</section>
          
	<!-- table for view all records -->
    <section class="content" > <!-- Start of table section -->
    	<div class="row" id="table1"><!--MSK-000112--> 
		<?php 
$index=$_SESSION['index_number'];
include 'student_grade_wise2.php';
?> 
        </div>
    </section> <!-- End of table section -->
<script>
/*
function showStudentTable(ViewIndex){
//MSK-000109	
	var grade = document.getElementById("grade").value;	
	var index_number = $(ViewIndex).data("id");
	//var index_number="";
	//console.log(index_number)
	var xhttp = new XMLHttpRequest();//MSK-000110-Start Ajax
  		xhttp.onreadystatechange = function() {
			
    	if (this.readyState == 4 && this.status == 200) {	
									
			document.getElementById('table1').innerHTML = this.responseText;//MSK-000111
					
			$(function () {
				$("#example1").DataTable();
			});
										
    	}
			
  	};	
    xhttp.open("GET", "student_grade_wise2.php?grade="+grade+"&index="+index_number, true);												
  	xhttp.send();//MSK-000110-End Ajax
	
};*/

function CPageGrade(grade,page){
//MSK-000125
	
	var currentPage1 = (page-1)*10;
	
	var xhttp = new XMLHttpRequest();//MSK-000126-Ajax Start
  		xhttp.onreadystatechange = function() {
			
			if (this.readyState == 4 && this.status == 200) {	
										
				document.getElementById('table1').innerHTML = this.responseText;
				
				$(function () {
					$("#example1").DataTable({
						"displayStart": currentPage1, //MSK-000127   
						"bDestroy": true       
					} );
				});
						  
				window.scrollTo(0,document.body.scrollHeight);
											
			}
			
  		};
			
    	xhttp.open("GET", "student_grade_wise2.php?grade="+grade , true);												
  		xhttp.send();//MSK-000126-Ajax End
	
};

function CPageGrade1(grade){
//MSK-000125
	
	
	
	var xhttp = new XMLHttpRequest();//MSK-000126-Ajax Start
  		xhttp.onreadystatechange = function() {
			
			if (this.readyState == 4 && this.status == 200) {	
										
				document.getElementById('table1').innerHTML = this.responseText;
				
											
			}
			
  		};
			
    	xhttp.open("GET", "student_grade_wise2.php?grade="+grade , true);												
  		xhttp.send();//MSK-000126-Ajax End
	
};

</script>
<!--run update alert using PHP & JS/JQUERY  -->    
      
<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_update")){
//MSK-000143-24-PHP-JS-UPDATE  

$msg=$_GET['msg'];
$grade=$_GET['grade'];


	if($msg==2){
		
		echo '<script>','CPageGrade1('.$grade.');','</script>';
		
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
	
	if($msg==4){
		
		echo '<script>','CPageGrade1('.$grade.');','</script>';
		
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
	
}

if(isset($_GET["do"])&&($_GET["do"]=="showSTable")){
	$grade=$_GET['grade_id'];
	echo '<script>','CPageGrade1('.$grade.');','</script>';
}
?>
 
<!-- //MSK-000131 Modal-Delete Confirm Popup -->
	<div class="modal msk-fade " id="deleteConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to leave this Student?
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000132 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>

<script>

$('body').on('click', '.confirm-delete', function (e){	
//MSK-000129
    e.preventDefault();
    var id = $(this).data('id');
	$('#modalviewform').modal('hide');
	$('#deleteConfirm').data('id1', id).modal('show');//MSK-000130
 	
});

$('#btnYes').click(function() {
//MSK-000133
     
    var id = $('#deleteConfirm').data('id1');	
	var myArray3 = id.split(',');
		
	var std_id=myArray3[0];
	var grade=myArray3[1];
	var std_index=myArray3[2];
		
	var do1 = "leave_student";	
	var table_name1= "student";//give data table name
		
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000134-Ajax Start  

  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000135
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000136
					
					var page = myArray[1];
					
					$("#deleteConfirm").modal('hide');	
					Delete_alert(myArray[0]);//MSK-000137       		
					CPageGrade(grade,page);//MSK-000138
					
				}
		
				if(myArray[0]==2){//MSK-000140
			
					$("#deleteConfirm").modal('hide');
					Delete_alert(myArray[0]);//MSK-000141
				
				}

    		}
			
  		};	
		
    	xhttp.open("GET", "../model/leave_student.php?id=" + std_id + "&index_number="+std_index + "&do="+do1 + "&page="+currentPage , true);												
  		xhttp.send();//MSK-000134-Ajax End
	 			   		
});

function Delete_alert(msg){
//MSK-000139	
	if(msg==1){
		
    	var myModal = $('#leave_Success');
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

<!-- //MSK-00148 modalviewform-->
   
<div class="modal msk-fade" id="modalviewform" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog"><!--modal-dialog -->  
		<div class="container col-lg-12 "><!--modal-content --> 
      		<div class="row">
          		<div class="panel panel-info"><!--panel --> 
            		<div class="panel-heading">
                    	<button type="button"  class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
              			<h3 class="panel-title" id="hname"></h3>
            		</div>
            		<div class="panel-body"><!--panel-body -->
              			<div class="row">
                			<div class="col-md-3"> 
                				<img id="photo2" alt="User Pic" src="" class="img-circle img-responsive"> 
                			</div>
                			<div class=" col-md-9"> 
                  				<table class="table table-user-information">
                    				<tbody>
                      					<tr>
                        					<td>Full Name</td>
                        					<td id="full_name2"> </td>
                      					</tr>
                      					<tr>
                        					<td>Name With Initials</td>
                        					<td id="i_name2"> </td>
                      					</tr>
                             			<tr>
                        					<td>Address</td>
                        					<td id="address2"> </td>
                      					</tr>
                        				<tr>
                        					<td>Gender</td>
                        					<td id="gender2"> </td>
                      					</tr>
                      					<tr>
                        					<td>Email</td>
                        					<td id="email2"> </td>
                      					</tr>
                        					<td>Phone Number</td>
                        					<td id="phone2"> </td>
                           
                      					</tr>
                                        <tr>
                        					<td>Guardians Name</td>
                        					<td id="g_name2"> </td>
                      					</tr>
                        				<tr>
                        					<td>Guardians Address</td>
                        					<td id="g_address2"> </td>
                      					</tr>
                      					<tr>
                        					<td>Guardians Phone</td>
                        					<td id="g_phone2"> </td>
                           
                      					</tr>
                     					<tr>
                        					<td>Guardians Email</td>
                        					<td id="g_email2"> </td>
                      					</tr>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
                  	</div><!--/.panel-body -->
                	<!--<div class="panel-footer">
                    	<a data-original-title="Broadcast Message" data-toggle="tooltip" type="button" class="btn btn-sm btn-primary"><i class="glyphicon glyphicon-envelope"></i></a>
                        <span class="pull-right">
                           
                            <a href="#"  id="id4"  data-toggle="modal" type="button" class="confirm-delete btn btn-sm btn-danger"><i class="glyphicon glyphicon-remove"></i></a><!--MSK-00152-->
                        </span>
                    </div>-->
            	</div><!--/. panel--> 
			</div><!--/.row --> 
    	</div><!--/.modal-content -->
	</div><!--/.modal-dialog -->
</div><!--/.modal -->  

<!-- //MSK-00148 modalviewform-->
   
<div class="modal msk-fade" id="modalviewPerfomanceform" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog"><!--modal-dialog -->  
		<div class="container col-md-12"><!--modal-content --> 
      		<div class="row">
          		<div class="panel panel-info"><!--panel --> 
            		<div class="panel-heading">
                    	<button type="button"  class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
              			<h3 class="panel-title" id="hname1">Student Perfomance Review</h3>
            		</div>
					<form action="../index.php" method="post">
            		<div class="panel-body"><!--panel-body -->
              			<div class="row">
                			<div class="col-md-3"> 
                				<img id="photo3" alt="User Pic" src="" class="img-circle img-responsive"> 
                			</div>
                			<div class=" col-md-9"> 
                  				<table class="table table-user-information">
                    				<tbody>
                      					<tr>
                        					<td>Full Name</td>
                        					<td id="full_name3"> </td>
                      					</tr>
                             			<tr>
                        					<td>Age</td>
                        					<td id="address3"></td>
                      					</tr>
                        				<tr>
                        					<td>Course/Subject</td>
                        					<td id="course3"> </td>
                      					</tr>
                      					<tr>
                        					<td>Level</td>
                        					<td id="email3"></td>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
						<hr>
						   <div class="row">
						   <div class="panel panel-success panel-heading ">
						   <h4 class="panel-title">
						   <a data-toggle="collapse" data-parent="#accordion" href="#accordion">
						   Key Perfomance Areas</a></h4>
						   </div>
						<div class="panel-group panel-collapse collapse" id="accordion">
						<div class="panel panel-default">
		<div class="panel-heading">
		
			<h4 class="panel-title">
				<a data-toggle="collapse" id="main" data-parent="#accordion" href="#senderdetails">
				1.Attendance & Participation</a>
			</h4>
		</div>
		<div id="senderdetails" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg1(1)"
              class="star1">★
        </span>
        <span onclick="gfg1(2)"
              class="star1">★
        </span>
        <span onclick="gfg1(3)"
              class="star1">★
        </span>
        <span onclick="gfg1(4)"
              class="star1">★
        </span>
        <span onclick="gfg1(5)"
              class="star1">★
        </span>
        <h5 id="attendance_output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="attendance_comment" id="attendance_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#concepts">
				2.Understanding of Concepts</a>
			</h4>
		</div>
		<div id="concepts" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg2(1)"
              class="star2">★
        </span>
        <span onclick="gfg2(2)"
              class="star2">★
        </span>
        <span onclick="gfg2(3)"
              class="star2">★
        </span>
        <span onclick="gfg2(4)"
              class="star2">★
        </span>
        <span onclick="gfg2(5)"
              class="star2">★
        </span>
        <h5 id="concept_output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="concept_comment" id="concept_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#practical">
				3.Practical Application</a>
			</h4>
		</div>
		<div id="practical" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg3(1)"
              class="star3">★
        </span>
        <span onclick="gfg3(2)"
              class="star3">★
        </span>
        <span onclick="gfg3(3)"
              class="star3">★
        </span>
        <span onclick="gfg3(4)"
              class="star3">★
        </span>
        <span onclick="gfg3(5)"
              class="star3">★
        </span>
        <h5 id="practical_output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="practical_comment" id="practical_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#skill">
				4.Problem-Solving Skills</a>
			</h4>
		</div>
		<div id="skill" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg4(1)"
              class="star4">★
        </span>
        <span onclick="gfg4(2)"
              class="star4">★
        </span>
        <span onclick="gfg4(3)"
              class="star4">★
        </span>
        <span onclick="gfg4(4)"
              class="star4">★
        </span>
        <span onclick="gfg4(5)"
              class="star4">★
        </span>
        <h5 id="skill_output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="problem_solving_comment" id="problem_solving_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#communication">
				5.Communication & Collaboration</a>
			</h4>
		</div>
		<div id="communication" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg5(1)"
              class="star5">★
        </span>
        <span onclick="gfg5(2)"
              class="star5">★
        </span>
        <span onclick="gfg5(3)"
              class="star5">★
        </span>
        <span onclick="gfg5(4)"
              class="star5">★
        </span>
        <span onclick="gfg5(5)"
              class="star5">★
        </span>
        <h5 id="communication_output">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="communication_comment" id="communication_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	
						</div>
						</div>


						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-info">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#feddback">
				Feedback Section</a>
			</h3>
		</div>
		<div id="feddback" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Positive Feedback </label>
                                   <textarea name="positive_feedback" id="positive_feedback" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Areas for Improvement</label>
                                   <textarea name="areas_of_improvement" id="areas_of_improvement" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Recommended Actions for Improvement </label>
                                   <textarea name="recommendation_comment" id="recommendation_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#behavior">
				Behavior & Attitude</a>
			</h3>
		</div>
		<div id="behavior" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
			<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg6(1)"
              class="star6">★
        </span>
        <span onclick="gfg6(2)"
              class="star6">★
        </span>
        <span onclick="gfg6(3)"
              class="star6">★
        </span>
        <span onclick="gfg6(4)"
              class="star6">★
        </span>
        <span onclick="gfg6(5)"
              class="star6">★
        </span>
        <h5 id="behavior_output">
              Rating is: 0/5
          </h5>
    </div>
								
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="behavior_comment" id="behavior_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>


						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#notes">
				Additional Notes</a>
			</h3>
		</div>
		<div id="notes" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Educators can input any further observations or comments</label>
                                   <textarea name="additional_notes_comment" id="additional_notes_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-success">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#overal">
				Overal Rating</a>
			</h3>
		</div>
		<div id="overal" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
			<div class="card">
        <h5></h5>
        <br />
		<!--<div class="rating" >
                              <p>Rating:-  <span id="rate1" ></span>
                              <span class="fa fa-star" id="star11" ></span>
                             <span class="fa fa-star" id="star12"></span>
                              <span class="fa fa-star" id="star13"></span>
                               <span class="fa fa-star" id="star14"></span>
                                <span class="fa fa-star" id="star15"></span>
                              </p>
                            </div>-->
        <br />
        <span onclick="gfg7(1)"
              class="star7">★
        </span>
        <span onclick="gfg7(2)"
              class="star7">★
        </span>
        <span onclick="gfg7(3)"
              class="star7">★
        </span>
        <span onclick="gfg7(4)"
              class="star7">★
        </span>
        <span onclick="gfg7(5)"
              class="star7">★
        </span>
        <h5 id="overal_output">
              Rating is: 0/5
          </h5>
    </div>
								
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="overall_comment" id="overall_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#next">
				Next Steps</a>
			</h3>
		</div>
		<div id="next" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Suggested focus areas for the upcoming period</label>
                                   <textarea name="focus_areas" id="focus_areas" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Specific goals for improvement </label>
                                   <textarea name="goals_of_improvement_comment" id="goals_of_improvement_comment" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>


						
                  	</div><!--/.panel-body -->
                	<div class="panel-footer">
					<input type="hidden" name="ratings1" id="ratings1" />
					<input type="hidden" name="ratings2" id="ratings2" />
					<input type="hidden" name="ratings3" id="ratings3" />
					<input type="hidden" name="ratings4" id="ratings4" />
					<input type="hidden" name="ratings5" id="ratings5" />
					<input type="hidden" name="ratings6" id="ratings6" />
					<input type="hidden" name="ratings7" id="ratings7" />
					<input type="hidden" name="student" id="std_id2" />
					<input type="hidden" name="subject" id="subject2" />
					<input type="hidden" name="do" value="educator_report" id="ddddo" />
					<button type="submit" name="preview" class="btn btn-sm btn-primary"><i class="glyphicon glyphicon-eye-open"></i>Save&Preview</button>
                        <span class="pull-right">
                           
						<button type="submit" name="posting" class="btn btn-sm btn-warning"><i class="glyphicon glyphicon-eye-open"></i>Save&Post</button>
                        <span class=""><!--MSK-00152--><!--MSK-00152-->
                        </span>
                    </div>
					</form>
            	</div><!--/. panel--> 
			</div><!--/.row --> 
    	</div><!--/.modal-content -->
	</div><!--/.modal-dialog -->
</div><!--/.modal --> 


<div class="modal msk-fade" id="modalEditPerfomanceform" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" style='overflow-y: auto;' data-keyboard="false">
	<div class="modal-dialog"><!--modal-dialog -->  
		<div class="container col-md-12"><!--modal-content --> 
      		<div class="row">
          		<div class="panel panel-info"><!--panel --> 
            		<div class="panel-heading">
                    	<button type="button"  class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
              			<h3 class="panel-title" id="hname333">Student Perfomance Review</h3>
            		</div>
					<form action="../index.php" method="post">
            		<div class="panel-body"><!--panel-body -->
              			<div class="row">
                			<div class="col-md-3"> 
                				<img id="photo333" alt="User Pic" src="" class="img-circle img-responsive"> 
                			</div>
                			<div class=" col-md-9"> 
                  				<table class="table table-user-information">
                    				<tbody>
                      					<tr>
                        					<td>Full Name</td>
                        					<td id="full_name333"> </td>
                      					</tr>
                             			<tr>
                        					<td>Age</td>
                        					<td id="address333"></td>
                      					</tr>
                        				<tr>
                        					<td>Course/Subject</td>
                        					<td id="course333"> </td>
                      					</tr>
                      					<tr>
                        					<td>Level</td>
                        					<td id="email333"></td>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
						<hr>
						   <div class="row">
						   <div class="panel panel-success panel-heading ">
						   <h4 class="panel-title">
						   <a data-toggle="collapse" data-parent="#accordion" href="#accordion3">
						   Key Perfomance Areas</a></h4>
						   </div>
						<div class="panel-group panel-collapse collapse" id="accordion3">
						<div class="panel panel-default">
		<div class="panel-heading">
		
			<h4 class="panel-title">
				<a data-toggle="collapse" id="main" data-parent="#accordion" href="#senderdetails3">
				1.Attendance & Participation</a>
			</h4>
		</div>
		<div id="senderdetails3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg13(1)"
              class="star133">★
        </span>
        <span onclick="gfg13(2)"
              class="star133">★
        </span>
        <span onclick="gfg13(3)"
              class="star133">★
        </span>
        <span onclick="gfg13(4)"
              class="star133">★
        </span>
        <span onclick="gfg13(5)"
              class="star133">★
        </span>
        <h5 id="attendance_output3">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="attendance_comment" id="attendance_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#concepts3">
				2.Understanding of Concepts</a>
			</h4>
		</div>
		<div id="concepts3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg23(1)"
              class="star233">★
        </span>
        <span onclick="gfg23(2)"
              class="star233">★
        </span>
        <span onclick="gfg23(3)"
              class="star233">★
        </span>
        <span onclick="gfg23(4)"
              class="star233">★
        </span>
        <span onclick="gfg23(5)"
              class="star233">★
        </span>
        <h5 id="concept_output3">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="concept_comment" id="concept_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#practical3">
				3.Practical Application</a>
			</h4>
		</div>
		<div id="practical3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg33(1)"
              class="star333">★
        </span>
        <span onclick="gfg33(2)"
              class="star333">★
        </span>
        <span onclick="gfg33(3)"
              class="star333">★
        </span>
        <span onclick="gfg33(4)"
              class="star333">★
        </span>
        <span onclick="gfg33(5)"
              class="star333">★
        </span>
        <h5 id="practical_output3">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="practical_comment" id="practical_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#skill3">
				4.Problem-Solving Skills</a>
			</h4>
		</div>
		<div id="skill3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg43(1)"
              class="star433">★
        </span>
        <span onclick="gfg43(2)"
              class="star433">★
        </span>
        <span onclick="gfg43(3)"
              class="star433">★
        </span>
        <span onclick="gfg43(4)"
              class="star433">★
        </span>
        <span onclick="gfg43(5)"
              class="star433">★
        </span>
        <h5 id="skill_output3">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="problem_solving_comment" id="problem_solving_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#communication3">
				5.Communication & Collaboration</a>
			</h4>
		</div>
		<div id="communication3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
		<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg53(1)"
              class="star533">★
        </span>
        <span onclick="gfg53(2)"
              class="star533">★
        </span>
        <span onclick="gfg53(3)"
              class="star533">★
        </span>
        <span onclick="gfg53(4)"
              class="star533">★
        </span>
        <span onclick="gfg53(5)"
              class="star533">★
        </span>
        <h5 id="communication_output3">
              Rating is: 0/5
          </h5>
    </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="communication_comment" id="communication_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	
						</div>
						</div>


						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-info">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#feddback3">
				Feedback Section</a>
			</h3>
		</div>
		<div id="feddback3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Positive Feedback </label>
                                   <textarea name="positive_feedback" id="positive_feedback3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Areas for Improvement</label>
                                   <textarea name="areas_of_improvement" id="areas_of_improvement3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Recommended Actions for Improvement </label>
                                   <textarea name="recommendation_comment" id="recommendation_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#behavior3">
				Behavior & Attitude</a>
			</h3>
		</div>
		<div id="behavior3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
			<div class="card">
        <h5></h5>
        <br />
        <span onclick="gfg63(1)"
              class="star633">★
        </span>
        <span onclick="gfg63(2)"
              class="star633">★
        </span>
        <span onclick="gfg63(3)"
              class="star633">★
        </span>
        <span onclick="gfg63(4)"
              class="star633">★
        </span>
        <span onclick="gfg63(5)"
              class="star633">★
        </span>
        <h5 id="behavior_output3">
              Rating is: 0/5
          </h5>
    </div>
								
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="behavior_comment" id="behavior_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>


						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#notes3">
				Additional Notes</a>
			</h3>
		</div>
		<div id="notes3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Educators can input any further observations or comments</label>
                                   <textarea name="additional_notes_comment" id="additional_notes_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-success">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#overal3">
				Overal Rating</a>
			</h3>
		</div>
		<div id="overal3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
			<div class="card">
        <h5></h5>
        <br />
		<!--<div class="rating" >
                              <p>Rating:-  <span id="rate1" ></span>
                              <span class="fa fa-star"33 id="star1331" ></span>
                             <span class="fa fa-star"33 id="star1332"></span>
                              <span class="fa fa-star"33 id="star1333"></span>
                               <span class="fa fa-star"33 id="star1334"></span>
                                <span class="fa fa-star"33 id="star1335"></span>
                              </p>
                            </div>-->
        <br />
        <span onclick="gfg73(1)"
              class="star733">★
        </span>
        <span onclick="gfg73(2)"
              class="star733">★
        </span>
        <span onclick="gfg73(3)"
              class="star733">★
        </span>
        <span onclick="gfg73(4)"
              class="star733">★
        </span>
        <span onclick="gfg73(5)"
              class="star733">★
        </span>
        <h5 id="overal_output3">
              Rating is: 0/5
          </h5>
    </div>
								
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Comments(Optional):</label>
                                   <textarea name="overall_comment" id="overall_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>

						<div class="row">
						<div class="panel-group" id="accordion">
						<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#next3">
				Next Steps</a>
			</h3>
		</div>
		<div id="next3" class="panel-collapse collapse">
			<div class="panel-body">
            <div class="remittance-receiver-section">
	
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Suggested focus areas for the upcoming period</label>
                                   <textarea name="focus_areas" id="focus_areas3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
								<div class="form-group" id="divImojisUpdate">
                                    <label for="">Specific goals for improvement </label>
                                   <textarea name="goals_of_improvement_comment" id="goals_of_improvement_comment3" class="form-control rounded-input"></textarea>
                                   <p class="text-secondary"><small>Comment section</small></p>
                                </div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
						</div>
						</div>


						
                  	</div><!--/.panel-body -->
                	<div class="panel-footer">
					<input type="hidden" name="ratings1" id="ratings13" />
					<input type="hidden" name="ratings2" id="ratings23" />
					<input type="hidden" name="ratings3" id="ratings33" />
					<input type="hidden" name="ratings4" id="ratings43" />
					<input type="hidden" name="ratings5" id="ratings53" />
					<input type="hidden" name="ratings6" id="ratings63" />
					<input type="hidden" name="ratings7" id="ratings73" />
					<input type="hidden" name="student" id="std_id23" />
					<input type="hidden" name="subject" id="subject23" />
					<input type="hidden" name="prev_id" id="prev_id" />
					<input type="hidden" name="do" value="update_educator_report" id="dddddo" />
					<button type="submit" name="preview" class="btn btn-sm btn-primary"><i class="glyphicon glyphicon-eye-open"></i>Save&Preview</button>
                        <span class="pull-right">
                           
						<button type="submit" name="posting" class="btn btn-sm btn-warning"><i class="glyphicon glyphicon-eye-open"></i>Save&Post</button>
                        <span class=""><!--MSK-00152--><!--MSK-00152-->
                        </span>
                    </div>
					</form>
            	</div><!--/. panel--> 
			</div><!--/.row --> 
    	</div><!--/.modal-content -->
	</div><!--/.modal-dialog -->
</div><!--/.modal --> 


<?php include('educator_report_view.php');?>

<?php if(isset($_GET['type']) && $_GET['type']=="preview_report"){
	$stdindex=$_GET['std_index'];
	$sbj=$_GET['subject'];
	$stid=$_GET['std_id'];
	//echo "<script>$('#id4').data('id',$stid+','+$sbj);</script>";
	echo"
			<script>
			
			var myModal = $('#modalPreviewform').data('id',$stid+','+$sbj);
			
			myModal.modal('show').showPreviewModal();			
			</script>
		";
	//to rune curtain queries
//	echo '<script>','showModal123(modalPreviewform);','</script>';
}?>
<script>
function showModal1(Viewform){	
//MSK-00147
	var Id = $(Viewform).data("id"); 
	var myArray7 = Id.split(',');
	
	var std_id=myArray7[0];
	var grade=myArray7[1];
	 
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00150
				console.log(xhttp.responseText)
				var myArray09 = eval( xhttp.responseText );
				
				document.getElementById("full_name2").innerHTML =myArray09[1];
				document.getElementById("i_name2").innerHTML =myArray09[2];
				document.getElementById("hname").innerHTML =myArray09[2];
				document.getElementById("address2").innerHTML =myArray09[3];
				document.getElementById("gender2").innerHTML =myArray09[4];
				document.getElementById("phone2").innerHTML =myArray09[5];
				document.getElementById("email2").innerHTML =myArray09[6];
				document.getElementById("photo2").src ="../"+myArray09[7];
				document.getElementById("g_name2").innerHTML =myArray09[8];
				document.getElementById("g_address2").innerHTML =myArray09[9];
				document.getElementById("g_phone2").innerHTML =myArray09[10];
				document.getElementById("g_email2").innerHTML =myArray09[11];
			
				$('#id3').data('id',myArray09[0]);
				$('#id4').data('id',myArray09[0]+','+grade);				
			
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_student.php?id=" + std_id+"&course_id="+grade , true);												
  	xhttp.send();//MSK-00149--End Ajax
	 
};
var n1=0;
var n2=0;
var n3=0;
var n4=0;
var n5=0;
var n6=0;
function overalRating(){
	//educator reviews   gatsira function riri sperate rofonerwa kumusoero wanzwa
      var roundback1=0;
      var star88=n1+n2+n3+n4+n5+n6;
	 // console.log(star88);
      var reviews1=6;
      var rating1=star88/reviews1;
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
        star12.classList.add("checked");
        star13=document.getElementById("star13");
        star13.classList.add("checked");
        star14=document.getElementById("star14");
        star14.classList.add("checked");
        star15=document.getElementById("star15");
        star15.classList.add("checked");
      }
      
      //end educator review
			return roundback1;
}

function showModal123(viewPerfomanceform){	
//MSK-00147
	var Id1 = $(viewPerfomanceform).data("id"); 
	var myArray7 = Id1.split(',');
	
	var std_id=myArray7[0];
	var grade=myArray7[1];
	//console.log(myArray7)
 
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00150
				//console.log(xhttp.responseText);
				var myArray1 = eval( xhttp.responseText );
				//console.log(myArray1[12]);
				document.getElementById("full_name3").innerHTML =myArray1[1];
				document.getElementById("hname").innerHTML =myArray1[2];
				document.getElementById("address3").innerHTML =12;//myArray1[3];
				document.getElementById("course3").innerHTML =myArray1[12];
				document.getElementById("email3").innerHTML ="N/A"//myArray1[6];
				document.getElementById("photo3").src ="../"+myArray1[7];
				document.getElementById("std_id2").value =std_id;
				document.getElementById("subject2").value =grade;
				$('#id3').data('id',myArray1[0]);
				$('#id4').data('id',myArray1[0]+','+grade);	
				
				
				
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_student.php?id=" + std_id +"&course_id="+grade , true);												
  	xhttp.send();//MSK-00149--End Ajax
	 
};


// To access the stars
let stars1 = 
    document.getElementsByClassName("star1");
	let stars2 = 
    document.getElementsByClassName("star2");
	let stars3 = 
    document.getElementsByClassName("star3");
	let stars = 
    document.getElementsByClassName("star");
	let stars4 = 
    document.getElementsByClassName("star4");
	let stars5 = 
    document.getElementsByClassName("star5");
	let stars6 = 
    document.getElementsByClassName("star6");
	let stars7 = 
    document.getElementsByClassName("star7");
	
let output = 
    document.getElementById("attendance_output");
	let output2 = 
    document.getElementById("concept_output");
	let output3 = 
    document.getElementById("practical_output");
	let output4 = 
    document.getElementById("skill_output");
	let output5 = 
    document.getElementById("communication_output");
	let output6 = 
    document.getElementById("behavior_output");
	let output7 = 
    document.getElementById("overal_output");	
 
// Funtion to update rating
function gfg1(n) {
    remove();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars1[i].className = "star1 " + cls;
    }
    output.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings1").value=n;
	var n1=n;
}

function gfg2(n) {
    remove2();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars2[i].className = "star2 " + cls;
    }
    output2.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings2").value=n;
	var n2=n;
}

function gfg3(n) {
    remove3();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars3[i].className = "star3 " + cls;
    }
    output3.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings3").value=n;
	var n3=n;
}

function gfg4(n) {
    remove4();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars4[i].className = "star4 " + cls;
    }
    output4.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings4").value=n;
	var n4=n;
}
function gfg5(n) {
    remove5();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars5[i].className = "star5 " + cls;
    }
    output5.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings5").value=n;
	var n5=n;
}
function gfg6(n) {
    remove6();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars6[i].className = "star6 " + cls;
    }
    output6.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings6").value=n;
	var n6=n;
}
function gfg7(n) {
    remove7();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars7[i].className = "star7 " + cls;
    }
    output7.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings7").value=n;
	var n7=n;
}
// To remove the pre-applied styling
function remove() {
    let i = 0;
    while (i < 5) {
        stars1[i].className = "star1";
        i++;
    }
}
 
// To remove the pre-applied styling
function remove2() {
    let i = 0;
    while (i < 5) {
        stars2[i].className = "star2";
        i++;
    }
}
// To remove the pre-applied styling
function remove3() {
    let i = 0;
    while (i < 5) {
        stars3[i].className = "star3";
        i++;
    }
}
// To remove the pre-applied styling
function remove4() {
    let i = 0;
    while (i < 5) {
        stars4[i].className = "star4";
        i++;
    }
}
// To remove the pre-applied styling
function remove5() {
    let i = 0;
    while (i < 5) {
        stars5[i].className = "star5";
        i++;
    }
}
// To remove the pre-applied styling
function remove6() {
    let i = 0;
    while (i < 5) {
        stars6[i].className = "star6";
        i++;
    }
}

// To remove the pre-applied styling
function remove7() {
    let i = 0;
    while (i < 5) {
        stars7[i].className = "star7";
        i++;
    }
}


function showEditModal(EditPerfomanceform){	
//MSK-00147
	var Id1 = $(EditPerfomanceform).data("id"); 
	var myArray91 = Id1.split(',');
	var std_id=myArray91[0];
	var grade=myArray91[1];
	//console.log(myArray7)
       
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00150
				//console.log(xhttp.responseText);
				var myArray33 = eval( xhttp.responseText );
				//console.log(myArray33[12]);
				document.getElementById("full_name333").innerHTML =myArray33[1];
				document.getElementById("hname333").innerHTML =myArray33[2];
				document.getElementById("address333").innerHTML =12;//myArray33[3];
				document.getElementById("course333").innerHTML =myArray33[8];
				document.getElementById("email333").innerHTML ="N/A"//myArray33[6];
				document.getElementById("photo333").src ="../"+myArray33[6];
				document.getElementById("std_id23").value =std_id;
				document.getElementById("subject23").value =grade;
				document.getElementById("prev_id").value =myArray33[10];

				document.getElementById("attendance_comment3").value =myArray33[11];
				document.getElementById("concept_comment3").value =myArray33[12];
				document.getElementById("practical_comment3").value =myArray33[13];
				document.getElementById("problem_solving_comment3").value =myArray33[14];
				document.getElementById("communication_comment3").value =myArray33[15];
				document.getElementById("positive_feedback3").value =myArray33[16];
				document.getElementById("behavior_comment3").value =myArray33[17];
				document.getElementById("additional_notes_comment3").value =myArray33[18];
                document.getElementById("overall_comment3").value =myArray33[19];
				document.getElementById("focus_areas3").value =myArray33[20];
                document.getElementById("goals_of_improvement_comment3").value =myArray33[21];
				document.getElementById("date_created").value =myArray33[22];
				document.getElementById("areas_of_improvement3").value =myArray33[24];
				document.getElementById("recommendation_comment3").value =myArray33[25];
				var status =myArray33[34];
				//console.log(status);
				if(status==0){
					$('#modalPreviewform').modal('hide');
					document.body.style.overflow = 'hidden'; // Disable body scroll

				}
				document.getElementById("ratings13").value= myArray33[26];
				document.getElementById("ratings23").value= myArray33[27];
				document.getElementById("ratings33").value= myArray33[28];
				document.getElementById("ratings43").value= myArray33[29];
				document.getElementById("ratings53").value= myArray33[30];
				document.getElementById("ratings63").value= myArray33[31];
				document.getElementById("ratings73").value= myArray33[32];


				// To access the stars
let stars133 = 
    document.getElementsByClassName("star133");
	let stars233 = 
    document.getElementsByClassName("star233");
	let stars333 = 
    document.getElementsByClassName("star333");
	let stars433 = 
    document.getElementsByClassName("star433");
	let stars533 = 
    document.getElementsByClassName("star533");
	let stars633 = 
    document.getElementsByClassName("star633");
	let stars733 = 
    document.getElementsByClassName("star733");


	    var n13 =myArray33[26];
        if (n13 == 1) var cls = "one";
        else if (n13 == 2) var cls = "two";
        else if (n13 == 3) var cls = "three";
        else if (n13 == 4) var cls = "four";
        else if (n13 == 5) var cls = "five";
		//console.log(cls);
        stars133.className = "star133 " + cls;
        document.getElementById("attendance_output3").innerText = "Rating is: " + n13 + "/5";

		var n23 =myArray33[27];
        if (n23 == 1) var cls = "one";
        else if (n23 == 2) var cls = "two";
        else if (n23 == 3) var cls = "three";
        else if (n23 == 4) var cls = "four";
        else if (n23 == 5) var cls = "five";
        stars233.className = "star233 " + cls;
        document.getElementById("concept_output3").innerText = "Rating is: " + n23 + "/5";


		var n33 =myArray33[28];
        if (n33 == 1) var cls = "one";
        else if (n33 == 2) var cls = "two";
        else if (n33 == 3) var cls = "three";
        else if (n33 == 4) var cls = "four";
        else if (n33 == 5) var cls = "five";
        stars333.className = "star333 " + cls;
        document.getElementById("practical_output3").innerText = "Rating is: " + n33 + "/5";

		var n43 =myArray33[29];
        if (n43 == 1) var cls = "one";
        else if (n43 == 2) var cls = "two";
        else if (n43 == 3) var cls = "three";
        else if (n43 == 4) var cls = "four";
        else if (n43 == 5) var cls = "five";
        stars433.className = "star433 " + cls;
        document.getElementById("skill_output3").innerText = "Rating is: " + n43 + "/5";

		var n53 =myArray33[30];
        if (n53 == 1) var cls = "one";
        else if (n53 == 2) var cls = "two";
        else if (n53 == 3) var cls = "three";
        else if (n53 == 4) var cls = "four";
        else if (n53 == 5) var cls = "five";
        stars533.className = "star533 " + cls;
        document.getElementById("communication_output3").innerText = "Rating is: " + n53 + "/5";

		var n63 =myArray33[31];
        if (n63 == 1) var cls = "one";
        else if (n63 == 2) var cls = "two";
        else if (n63 == 3) var cls = "three";
        else if (n63 == 4) var cls = "four";
        else if (n63 == 5) var cls = "five";
        stars633.className = "star633 " + cls;
        document.getElementById("behavior_output3").innerText = "Rating is: " + n63 + "/5";

		var n73 =myArray33[32];
        if (n73 == 1) var cls = "one";
        else if (n73 == 2) var cls = "two";
        else if (n73 == 3) var cls = "three";
        else if (n73 == 4) var cls = "four";
        else if (n73 == 5) var cls = "five";
        stars733.className = "star733 " + cls;
        document.getElementById("overal_output3").innerText = "Rating is: " + n73 + "/5";
	


				$('#id3').data('id',myArray91[0]);
				$('#id4').data('id',myArray91[0]+','+grade);	
				
				
				
    		}
			
  		};	
	
    xhttp.open("GET", "../model/get_educator_report.php?id=" + std_id +"&course_id="+grade , true);												
  	xhttp.send();//MSK-00149--End Ajax
	 
};

// To access the stars
let stars133 = 
    document.getElementsByClassName("star133");
	let stars233 = 
    document.getElementsByClassName("star233");
	let stars333 = 
    document.getElementsByClassName("star333");
	let stars433 = 
    document.getElementsByClassName("star433");
	let stars533 = 
    document.getElementsByClassName("star533");
	let stars633 = 
    document.getElementsByClassName("star633");
	let stars733 = 
    document.getElementsByClassName("star733");
	
let output133 = 
    document.getElementById("attendance_output3");
	let output233 = 
    document.getElementById("concept_output3");
	let output333 = 
    document.getElementById("practical_output3");
	let output433 = 
    document.getElementById("skill_output3");
	let output533 = 
    document.getElementById("communication_output3");
	let output633 = 
    document.getElementById("behavior_output3");
	let output733 = 
    document.getElementById("overal_output3");	
 
// Funtion to update rating
function gfg13(n) {
    remove13();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars133[i].className = "star133 " + cls;
    }
    output133.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings13").value=n;
	var n1=n;
}

function gfg23(n) {
    remove23();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars233[i].className = "star233 " + cls;
    }
    output233.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings23").value=n;
	var n2=n;
}

function gfg33(n) {
    remove33();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars333[i].className = "star333 " + cls;
    }
    output333.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings33").value=n;
	var n3=n;
}

function gfg43(n) {
    remove43();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars433[i].className = "star433 " + cls;
    }
    output433.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings43").value=n;
	var n4=n;
}
function gfg53(n) {
    remove53();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars533[i].className = "star533 " + cls;
    }
    output533.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings53").value=n;
	var n5=n;
}
function gfg63(n) {
    remove63();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars633[i].className = "star633 " + cls;
    }
    output633.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings63").value=n;
	var n6=n;
}
function gfg73(n) {
    remove73();
    for (let i = 0; i < n; i++) {
        if (n == 1) cls = "one";
        else if (n == 2) cls = "two";
        else if (n == 3) cls = "three";
        else if (n == 4) cls = "four";
        else if (n == 5) cls = "five";
        stars733[i].className = "star733 " + cls;
    }
    output733.innerText = "Rating is: " + n + "/5";
	document.getElementById("ratings73").value=n;
	var n7=n;
}
// To remove the pre-applied styling
function remove13() {
    let i = 0;
    while (i < 5) {
        stars133[i].className = "star133";
        i++;
    }
}
 
// To remove the pre-applied styling
function remove23() {
    let i = 0;
    while (i < 5) {
        stars233[i].className = "star233";
        i++;
    }
}
// To remove the pre-applied styling
function remove33() {
    let i = 0;
    while (i < 5) {
        stars333[i].className = "star333";
        i++;
    }
}
// To remove the pre-applied styling
function remove43() {
    let i = 0;
    while (i < 5) {
        stars433[i].className = "star433";
        i++;
    }
}
// To remove the pre-applied styling
function remove53() {
    let i = 0;
    while (i < 5) {
        stars533[i].className = "star533";
        i++;
    }
}
// To remove the pre-applied styling
function remove63() {
    let i = 0;
    while (i < 5) {
        stars633[i].className = "star633";
        i++;
    }
}

// To remove the pre-applied styling
function remove73() {
    let i = 0;
    while (i < 5) {
        stars733[i].className = "star733";
        i++;
    }
}

  
</script>

<div id="viewSubjectDiv"><!--MSK-000126--> 
            
</div>
    
<div id="insertSubjectDiv"><!--MSK-000134--> 
        
</div>

<div id="viewSubjectDiv1"><!--MSK-000126--> 
            
</div>

<div id="viewSubjectDiv2"><!--MSK-000126 me tika mokadda kiyala nawatha bala creative widiyta edit karanwa :D --> 

</div>

<!-- //MSK-00122 modalSelectGrade -->      
    <div class="modal msk-fade" id="modalSelectGrade" tabindex="-1" role="dialog" aria-labelledby="modalSelectGrade" aria-hidden="true" data-backdrop="static" data-keyboard="false">  
		<div class="modal-dialog"><!--modal-dialog -->  
			<div class="container col-lg-6 msk-modal-content"><!--modal-content --> 
      			<div class="row">
          			<div class="panel panel-primary "><!--panel --> 
            			<div class="panel-heading ">
              				<h3 class="panel-title">Select Grade</h3>
            			</div>
            			<div class="panel-body"><!--panel-body -->
              				<div class="row">
                				<div class="col-lg-3">
                                	<div class="form-group">
                                        <label for="">Grade</label>
                                        <select type="text" class="form-control rounded-select" style="width:200px;" id="grade1" name="grade">
                                            <option>Select Grade</option>
<?php
include_once('../controller/config.php');
$sql="SELECT * FROM grade";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
?>                   				
                                            <option value="<?php echo $row["id"]; ?>" data-id=""><?php echo $row['name']; ?></option>
<?php }} ?>                                    
                                        </select>
                                    </div> 
                            	</div>        
                        	</div>             
              			</div><!--./panel-body -->
             		</div><!--./panel -->
            	</div>
			</div><!--./modal-content -->
		</div><!--./modal-dialog --> 
	</div><!--./modal--> 
    
    <!-- //MSK-xxxxx Modal-Upgrade Confirm Popup -->
	<div class="modal msk-fade " id="upgradeConfirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  		<div class="modal-dialog">
    		<div class="modal-content">
				<div class="modal-header bg-primary">
        			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        			<h4 class="modal-title" id="frm_title">Delete</h4>
      			</div>

				<div class="modal-body bgColorWhite">
        			<strong style="color:red;">Are you sure?</strong>  Do you want to upgrade this Student?
        		</div>
      			<div class="modal-footer">
					<a href="#" style='margin-left:10px;' id="btnYes1" class="deletebtn btn btn-danger col-sm-2 pull-right">Yes</a><!-- MSK-000132 -->
        			<button type="button" class="btn btn-primary col-sm-2 pull-right" data-dismiss="modal" id="frm_cancel">No</button>
      			</div>
    		</div>
  		</div>
	</div>
    
    <div id="test5">
    
    </div>

<script>

$('body').on('click', '.confirm-upgrade', function (e){	
//MSK-000129
    e.preventDefault();
    var index = $(this).data('id');
	
	$('#upgradeConfirm').data('id', index).modal('show');//MSK-000130
 	
});

$('#btnYes1').click(function() {
//MSK-000133
     
	var std_index=$('#upgradeConfirm').data('id');
	
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var xhttp = new XMLHttpRequest();//MSK-000134-Ajax Start  

  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000135
				var myArray = eval( xhttp.responseText );
					
				if(myArray[0]==1){//MSK-000136
					
					var page = myArray[1];
					
					$("#upgradeConfirm").modal('hide');	
					
					$('#modalSelectGrade').data('id', std_index).modal('show');
						
				}
		
				if(myArray[0]==2){//MSK-000140
					
					var myModal = $('#connection_Problem');
					myModal.modal('show');
													
					myModal.data('hideInterval', setTimeout(function(){
						
						myModal.modal('hide');
										
					}, 3000));
			
				}

    		}
			
  		};	
		
    	xhttp.open("GET", "../model/delete_student_grade_subject.php?index=" + std_index + "&page="+currentPage , true);												
  		xhttp.send();//MSK-000134-Ajax End
	
});

$('#grade1').change(function () {
	//MSK-00123
	
	var grade = $('#grade1').val();
	
						 
	var index = $('#modalSelectGrade').data("id");
	
	var do1 = "view_subject";
						
	$('#modalSelectGrade').modal('hide');
						 
	var xhttp1 = new XMLHttpRequest();//MSK-000124-Start Ajax 
		xhttp1.onreadystatechange = function() {
								
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('viewSubjectDiv').innerHTML=this.responseText;//MSK-000125
				$("#modalViewSubject").modal('show');//MSK-000127
									
			}
									
		};
							
		xhttp1.open("GET", "show_student_grade_subject.php?id=" + grade + "&do="+do1+ "&index="+index, true);												
		xhttp1.send();//MSK-000124-End Ajax
						
					
});
					
function upgradeGrade(){
	
	var index = $("#index1").val();
	var grade = $("#grade1").val();
    var yourArray = new Array();
    
	$("#checkbox2:checked").each(function(){
		
		yourArray.push($(this).val());
		
	});
	
	
	var xhttp = new XMLHttpRequest();//MSK-000132-Start Ajax 
  		xhttp.onreadystatechange = function() {
			
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('insertSubjectDiv').innerHTML=this.responseText;//MSK-000133
				
				$('#modalSelectGrade').modal('hide');
				$('#modalViewSubject').modal('hide');
				$('#modalINV').modal('show');
				
				
			}
			
		};
		xhttp.open("GET", "student_first_payment.php?index=" + index + "&grade="+grade + "&id="+JSON.stringify(yourArray), true);	
		xhttp.send();//MSK-000132-End Ajax

};

function addSPayment(){
	//MSK-000139
	var index = $("#index").val();
	var totalSFee = $("#total_sfee").val();
	var aFee = $("#a_fee").val(); 
	var inv_num = $("#inv_num").val();
	
	var xhttp = new XMLHttpRequest();//MSK-000140-Start Ajax 
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {//MSK-000142
				
				window.print(); 
				
				$("#modalINV").modal('hide');
				
				var myArray = eval( xhttp.responseText );
				
				if(myArray[0] == 1){//MSK-000144
					
					var myModal = $('#insert_Success');
					myModal.modal('show');//MSK-000145
					
					myModal.data('hideInterval', setTimeout(function(){
    					myModal.modal('hide');
				
    				}, 3000));
					
				}


				if(myArray[0] == 2){//MSK-000146
					var myModal = $('#connection_Problem');
					myModal.modal('show');//MSK-000147
					
					myModal.data('hideInterval', setTimeout(function(){
    					myModal.modal('hide');
				
    				}, 3000));
				
				}
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/add_student_first_payment.php?index=" + index + "&afee="+aFee + "&totalsfee="+totalSFee  + "&inv_num="+inv_num , true);												
  		xhttp.send();//MSK-000140-End Ajax	
	                                       
};					


function editSubject(eSubject){
	
	var index = $(eSubject).data('id');
	
	var do1="edit_subject";
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00150
				
				document.getElementById('viewSubjectDiv1').innerHTML=this.responseText;
				$("#modalEditSubject").modal('show');
				
				var xhttp1 = new XMLHttpRequest();//MSK-00149-Start Ajax  
  					xhttp1.onreadystatechange = function() {
    		
						if (this.readyState == 4 && this.status == 200) {
							
							var myArray1 = eval(xhttp1.responseText);
							
							$('#modalEditSubject').find('input[type=checkbox]').each(function () {
                    			$(this).prop("checked", ($.inArray($(this).val(), myArray1) != -1));
                			});
							 
						}
					
					};	
		
    				xhttp1.open("GET", "../model/get_student_subject.php?index=" + index, true);												
  					xhttp1.send();//MSK-00149--End Ajax
							
    		}
			
  		};	
		
    xhttp.open("GET", "show_student_subject1.php?index=" + index + "&do="+do1  , true);												
  	xhttp.send();//MSK-00149--End Ajax
	
}

function editSubject1(){
	
	var index = $("#index1").val();
	var grade = $("#grade1").val();
	
    var yourArray = new Array();
     
	$("#checkbox1:checked").each(function(){
		
		yourArray.push($(this).val());
		
	});
	
	var xhttp = new XMLHttpRequest();//MSK-000132-Start Ajax 
  		xhttp.onreadystatechange = function() {
			
			if (this.readyState == 4 && this.status == 200) {
				
				$('#modalEditSubject').modal('hide');
				var myArray = eval(xhttp.responseText);
				var msg = myArray[0];
				
				if(msg==1){
					
					var myModal = $('#insert_Success');
					myModal.modal('show');
													
					myModal.data('hideInterval', setTimeout(function(){
						
						myModal.modal('hide');
										
					}, 3000));
					
				}
				
				if(msg==2){
					
					var myModal = $('#connection_Problem');
					myModal.modal('show');
													
					myModal.data('hideInterval', setTimeout(function(){
						
						myModal.modal('hide');
										
					}, 3000));
					
				}
				
			}
			
		};
		
		xhttp.open("GET", "../model/add_student_subject.php?index=" + index + "&id="+JSON.stringify(yourArray), true);												
		xhttp.send();//MSK-000132-End Ajax

}

function showModalGrade(){
	$('#modalSelectGrade').modal('show');	
	document.getElementById("grade").value ='Select Grade';
	$('body').addClass('noScroll');
};

function scrollDown(){
	
	window.scrollTo(0,document.body.scrollHeight);
};

</script> 

<!--redirect your own url when clicking browser back button -->

	      
</div><!-- /.content-wrapper -->  
             
<?php 

include_once('footer.php');?>