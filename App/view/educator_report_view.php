<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>

<style>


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

.checked {
  color: orange;
}
#modalPreviewform .div-logo {
	float: left;
	height: 130px;
}

#modalPreviewform .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalPreviewform .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalPreviewform h1,#modalPreviewform h2,#modalPreviewform h3{
	margin-top:0;
	color:#0c807f;

}

#modalPreviewform .class-address {
	float: left;
			
}

#modalPreviewform .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#1ed7bd;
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

<!-- //MSK-00148 modalviewform-->
   
<div class="modal msk-fade" id="modalPreviewform" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-dialog-centered modal-lg"><!--modal-dialog -->  
		<div class="container  col-lg-12"><!--modal-content --> 
      		<div class="row">
          		<div class="panel panel-success"><!--panel --> 
            		<div class="panel-heading">
					<div class="col-xs-2">
                                	<div class="div-logo">
                                    	<img class="logo" src="../uploads/scholr_logo.png">
                                    </div>
                                </div>
                    	<button type="button"  class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
              			<h3 class="panel-title" id="hname22"></h3>
            		</div>
            		<div class="panel-body"><!--panel-body -->
              			<div class="row">
						  <div class="col-md-3"> 
                				<img id="photo33" alt="User Pic" src="" class="img-circle img-responsive"> 
                			</div>
							<div class="col-md-3 class-name">
							<h4>FUll NAME:&nbsp;<span id="full_name22"></span></h4>
							<h4>Subject:&nbsp;&nbsp;&nbsp;<span id="subject22"></span></h4>
							<h4>LEVEL:&nbsp;&nbsp;&nbsp;&nbsp;<span>N/A</span></h4>
							<h4 >DATE:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="date_created"></span></h4>
                                </div>
								
									
                			<div class=" col-md-12"> 
                  				<table class="table table-user-information table-striped">
                                <thead>
                                <tr style="background:purple; color:white;">
                                <th width="20%">Description</th>
                                <th width="60%">Comments</th>
                                <th width="20%">Rating</th>
                                </tr>
                                </theadv>
                    				<tbody>
									<tr>
                        					<td>Attendance & Participation</td>
                        					<td id="attendance_comment11"></td>
                      					     <td><div class="attendance_comment1">
                              <p>Rating:-  <span id="rate0" ></span>
                              <span class="fa fa-star" id="0star1" ></span>
                             <span class="fa fa-star" id="0star2"></span>
                              <span class="fa fa-star" id="0star3"></span>
                               <span class="fa fa-star" id="0star4"></span>
                                <span class="fa fa-star" id="0star5"></span>
                              </p>
                            </div></td>
                                            </tr>
                        				<tr>
                        					<td>Understanding of Concepts</td>
                        					<td id="concept_comment11"> </td>
                      					     <td><div class="concept_comment1">
                              <p>Rating:-  <span id="rate1" ></span>
                              <span class="fa fa-star" id="1star1" ></span>
                             <span class="fa fa-star" id="1star2"></span>
                              <span class="fa fa-star" id="1star3"></span>
                               <span class="fa fa-star" id="1star4"></span>
                                <span class="fa fa-star" id="1star5"></span>
                              </p>
                            </div></td>
                                            </tr>
                      					<tr>
                        					<td>Practical Application</td>
                        					<td id="practical_comment11"></td>
                      					     <td><div class="practical_comment1">
                              <p>Rating:-  <span id="rate2" ></span>
                              <span class="fa fa-star" id="2star1" ></span>
                             <span class="fa fa-star" id="2star2"></span>
                              <span class="fa fa-star" id="2star3"></span>
                               <span class="fa fa-star" id="2star4"></span>
                                <span class="fa fa-star" id="2star5"></span>
                              </p>
                            </div></td>
                                            </tr>
                        					<td>Problem-Solving Skills</td>
                        					<td id="problem_solving_comment11"> </td>
                           
                      					     <td><div class="problem_solving_comment1">
                              <p>Rating:-  <span id="rate3" ></span>
                              <span class="fa fa-star" id="3star1" ></span>
                             <span class="fa fa-star" id="3star2"></span>
                              <span class="fa fa-star" id="3star3"></span>
                               <span class="fa fa-star" id="3star4"></span>
                                <span class="fa fa-star" id="3star5"></span>
                              </p>
                            </div></td>
                                            </tr>
                                        <tr>
                        					<td>Communication & Collaboration</td>
                        					<td id="communication_comment11"> </td>
                      					     <td><div class="communication_comment1">
                              <p>Rating:-  <span id="rate4" ></span>
                              <span class="fa fa-star" id="4star1" ></span>
                             <span class="fa fa-star" id="4star2"></span>
                              <span class="fa fa-star" id="4star3"></span>
                               <span class="fa fa-star" id="4star4"></span>
                                <span class="fa fa-star" id="4star5"></span>
                              </p>
                            </div></td>
                                            </tr>
                      					<tr>
                        					<td>Educator Feedback </td>
                        					<td >
											<span><h4>Positive Feedback:</h4></span><p id="positive_feedback11"></p>
											<span><h4>Areas for Improvement:</h4></span><p id="areas_of_improvement11"></p>
											<span><h4>Recommended Actions for Improvement:</h4></span><p id="recommendation_comment11"></p>
											</td>
                      					     <td></td>
                                            </tr>
                     					<tr>
                        					<td>Behavior & Attitude</td>
                        					<td id="behavior_comment11"> </td>
                      					     <td><div class="behavior_comment1">
                              <p>Rating:-  <span id="rate5" ></span>
                              <span class="fa fa-star" id="5star1" ></span>
                             <span class="fa fa-star" id="5star2"></span>
                              <span class="fa fa-star" id="5star3"></span>
                               <span class="fa fa-star" id="5star4"></span>
                                <span class="fa fa-star" id="5star5"></span>
                              </p>
                            </div></td>
                                            </tr>

                                          <tr>
                        					<td>Additional Notes</td>
                        					<td id="additional_notes_comment11"> </td>
                      					     <td></td>
                                            </tr>

                                          <tr>
                        					<td>Overal Rating</td>
                        					<td id="overall_comment11"> </td>
                      					     <td><div class="overall_comment1">
                              <p>Rating:-  <span id="rate6" ></span>
                              <span class="fa fa-star" id="6star1" ></span>
                             <span class="fa fa-star" id="6star2"></span>
                              <span class="fa fa-star" id="6star3"></span>
                               <span class="fa fa-star" id="6star4"></span>
                                <span class="fa fa-star" id="6star5"></span>
                              </p>
                            </div></td>
                                            </tr>

                                          <tr>
                        					<td>Next Steps</td>
                        					<td ><span><h4>Focus Areas:</h4></span><p id="focus_areas11"></p>
											<span><h4>Specific goals for improvement:</h4></span><p id="goals_of_improvement_comment11"></p></td>
                      					     <td></td>
                                            </tr>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
                  	</div><!--/.panel-body -->
                	<div class="panel-footer">
					<?php if($_SESSION['type'] =="Teacher"):?>
<a href="#modalEditPerfomanceform" id="id43" onClick="showEditModal(this)" class="btn btn-success btn-xs" data-toggle="modal">Edit</a>
<?php endif;?>
                        </span>
                    </div>
            	</div><!--/. panel--> 
			</div><!--/.row --> 
    	</div><!--/.modal-content -->
	</div><!--/.modal-dialog -->
</div><!--/.modal -->  	      
</div><!-- /.content-wrapper -->