<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php 
include_once('../controller/config.php');
 include_once('head.php'); 
 $get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
if($get_user['type']=="Admin"){
 include_once('header_admin.php'); 
 include_once('sidebar.php'); 
}
elseif($get_user['type']=="Teacher"){
	include_once('header_teacher.php'); 
	include_once('sidebar2.php'); 
}elseif($get_user['type']=="Student"){
	include_once('header_student.php'); 
	include_once('sidebar1.php'); 
}?>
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
            Banner
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Banner</a></li>
        </ol>
	</section>
	<?php if($can_create==1){?>
	<!-- Main content -->
    <section class="content">
    	<div class="row">
        	<!-- left column -->
            <div class="col-md-12">
            	<!-- general form elements -->
              	<div class="box box-primary">
                	<div class="box-header with-border">
                  		<h3 class="box-title">Add Banner</h3>
                	</div><!-- /.box-header -->
                	<!-- //MSK-00097 form start -->
                	<form role="form" action="../index.php" method="post" enctype="multipart/form-data">
                  		<div class="box-body col-md-4">
                    		<div class="form-group" id="divSubject">
                      			<label for="">Name</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter Banner title" name="name" autocomplete="off">
                    		</div>
							<div class="form-group" id="divImage">
							 <div class="pictures-section" id="image-section">
  
      <div class="image-upload-box" data-index="0">
        <img id="output0" src="../uploads/drag_and_drop_image.png" class="preview-img" />
		<div class="row">
			
        <div class="upload-instruction">
          <p>Drag & drop or<button type="button" class="upload-btn"><h5>Browse</h5></button></p>
          <input type="file" class="file-input" name="image" accept="image/png, image/jpeg" hidden />
        </div>
        <div class="error-text text-danger mt-1"></div>
		  <small class="form-text text-muted">Max: 800KB • JPG/PNG • Recommended: 763×360px</small>
      </div>
	  </div>
    </div>
                    		</div><br><br>
							<div class="form-group" id="divHyperLink">
                      			<label for="">Hyper Link</label>
                      			<input type="text" class="form-control rounded-input" id="hyper_link" placeholder="Enter Banner hyper link" name="hyper_link" autocomplete="off">
                    		</div>
						<!--	<div class="form-group" id="divVideo">
							<img id="output" style="width:130px;height:150px;" />
                      			<label for="">Video</label>
                      			<input type="file" class="form-control rounded-input" id="video" placeholder="" name="video" autocomplete="off">
                    		</div>-->
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
							<input type="hidden" name="do" value="add_banner" />
							<input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number']?>" />
							<div class="col-md-12">
							<button type="submit" class="btn btn-primary">Submit</button>
							</div>
						</div>
					</form>
				</div><!-- /.box -->
			</div>
		</div>
	</section><!-- End of form section -->
	<?php }?>
    
<script>
$("form").submit(function (e) {
//MSK-000098-form submit	

	var name = $('#name').val();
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


	if(name == ''){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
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
						<h3 class="box-title">All Banners</h3>
                	</div><!-- /.box-header -->
                	<div class="box-body table-responsive">
                    	<!--MSK-00101-->
                		<table id="example1" class="table table-bordered table-striped">
                    		<thead>
                        		<th>ID</th>
                            	<th>Banner Title</th>
                                <th>Status</th>
                            	<th>Action</th>
                        	</thead>
                        	<tbody>
<?php
include_once('../controller/config.php');
if($_SESSION['type']=="Admin"){
	$sql="SELECT * FROM banner";
}
$result=mysqli_query($conn,$sql);
$count = 0;

if(mysqli_num_rows($result) > 0) {
	while($row=mysqli_fetch_assoc($result)){
		$count++;
		$id=$row['id'];
?>   
								<tr>
									<td><?php echo $count; ?></td>
               <!--MSK-000115-td1--><td id="td1_<?php echo $row['id']; ?>"><?php echo $row['name']; ?></td>
			     <!--MSK-000115-td1--><td id="td2_<?php echo $row['id']; ?>"><?php 
                                           if($row['status']==1){
											echo "Running";
										   }else{
											echo "Blocked";
										   }
				 ?></td>
                                	<td>    
                                    
<?php 
	if($can_edit==1){
	echo '<a href="#modalUpdateform" onClick="showModal(this)" class="btn btn-warning btn-xs" data-id="'.$id.'" data-toggle="modal">Edit</a>';
	//echo ' <a href="#" class="confirm-delete btn btn-danger btn-xs"  data-id="'.$id.'">Delete</a>';
	}
}
?>                                    

                            		</td>
                            	</tr>
<?php }  ?>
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
          						<h4 class="modal-title custom_align" id="Heading">Edit Banner</h4>
                            </div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                            <div class="panel-body"> <!-- Start of modal body--> 
                                <div class="form-group" id="divSubjectUpdate">
                                    <label for="">Name</label>
                                    <input class="form-control rounded-input" type="text" id="name1" name="name" autocomplete="off">
                                </div> 
							<div class="form-group" id="divPhotoUpdate1">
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
</div>
<div class="form-group" id="divHyperLink">
                      			<label for="">Hyper Link</label>
                      			<input type="text" class="form-control rounded-input" id="hyper_link1" placeholder="Enter Banner hyper link" name="hyper_link" autocomplete="off">
                    		</div>
						<!--	<div class="">
								<label for="">Video Tutorial</label>
							</div>					
							<div class="form-group" id="divVideoUpdate">
							<video id="output2" width="320" height="240" controls >
							<source  type="video/mp4">
							</video>
                      			<input type="hidden" class="form-control rounded-input" id="video1" placeholder="" name="video" style="margin-top:7px; " autocomplete="off">
                    		</div>-->
							<div class="form-group" id="divStatusUpdate">
                      			<label for="">Banner Status</label>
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
                                    <input type="hidden" name="do" value="update_banner">
                                    <button type="submit" class="btn btn-info" id="btnSubmit1" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>       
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
				var imagePath = path.concat(myArray1[2]);
				var videoPath = path.concat(myArray1[3]);
				document.getElementById("id1").value =myArray1[0];
				document.getElementById("name1").value =myArray1[1];
				document.getElementById("output1").src ='../'+myArray1[2];
				//document.getElementById("output2").src ='../'+myArray1[3];
				document.getElementById("status1").value =myArray1[4];
				document.getElementById("index_number1").value =myArray1[5];
				document.getElementById("c_page").value =currentPage;
                document.getElementById("hyper_link1").value=myArray1[6];     
				$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 100000000;// bytes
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


					$('[type="file"]').change(function () {
					//MSK-00119-photo
					var fileSize = this.files[0].size;	
					var maxSize = 10000000000;// bytes
					var ext = $('#video1').val().split('.').pop().toLowerCase();
										
						if($.inArray(ext, ['mp4']) == -1) {
    						//MSK-00120-photo
							
							output2.src="../uploads/error.png";
							
							$("#btnSubmit1").attr("disabled", true);
							$('#divVideoUpdate').addClass('has-error has-feedback msk-col-md-4');
							$('#divVideoUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="This file type is not allowed" ></span>');
														
						}else{
							
							if(fileSize > maxSize) {
								//MSK-00121-photo
								output2.src="../uploads/error.png";
								
								$("#btnSubmit1").attr("disabled", true);
								$('#divVideoUpdate').addClass('has-error has-feedback msk-col-md-4');	
								$('#divVideoUpdate').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The video size is too large" ></span>');		
							
							}else{
								//MSK-00122-photo 
								output2.src = URL.createObjectURL(this.files[0]);
								
								$("#btnSubmit1").attr("disabled", false);	
								$('#divVideoUpdate').removeClass('has-error has-feedback msk-col-md-4');
								$('#spanVideo').remove();
	   
							}
						}
					});


    		}
			
  		};	
		
    	xhttp.open("GET", "../model/get_banner.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};


function showModal5(PromoteBannerform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteBannerform).data("id"); 
	var path = "../"; 

	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				var myArray1 = eval(xhttp.responseText);
				var imagePath = path.concat(myArray1[3]);
				var videoPath = path.concat(myArray1[4]);
				//console.log(myArray1)
				document.getElementById("id").value =myArray1[0];
				document.getElementById("name11").innerText =myArray1[1];
				document.getElementById("item_name").value =myArray1[1];
				document.getElementById("item_description").value =myArray1[11];
				document.getElementById("description11").innerText =myArray1[2];
				document.getElementById("output11").src ='../'+myArray1[3];
			//	document.getElementById("output12").src ='../'+myArray1[4];
				document.getElementById("payment_for").value ="Promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("Banner_type11").innerText ="Dummy Banner";//myArray1[7];
				//document.getElementById("Banner_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor").innerText ="Rayen";//myArray1[1];
				//document.getElementById("class_size").value =myArray1[8];
				document.getElementById("c_page").value =currentPage;
    		}
			
  		};	  
		
    	xhttp.open("GET", "../model/get_subject.php?id=" + Id , true);												
  		xhttp.send();//MSK-00105-Ajax End
	 
};

function showModal6(PromoteBannerform){
//MSK-00104

$('#modalViewform').modal('hide');
	var info = $('#example1').DataTable().page.info();
	var currentPage= (info.page + 1);
	
	var Id = $(PromoteBannerform).data("id"); 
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
				document.getElementById("payment_for").value ="Banner_promotions";
				document.getElementById("total_amount").value =myArray1[6];
				document.getElementById("currency").value =myArray1[9];
				document.getElementById("Banner_type111").innerText ="Dummy Banner";//myArray1[7];
				//document.getElementById("Banner_type").value =myArray1[7];
				document.getElementById("index_number").value =myArray1[8];
				document.getElementById("tutor1").innerText ="Rayen";//myArray1[1];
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
		$('#divClassSize').append('<span class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The title is required" ></span>');
			
		$("#class_size1").keydown(function(){
			//MSK-00124-full_name 
			$("#btnSubmit1").attr("disabled",false);
			$('#divClassSize').removeClass('has-error has-feedback');
			$('#divClassSize').children("span").remove();
			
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
	


	if(name1 == '' || description1 == '' || class_size1=='' ){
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
		$('#divSubjectUpdate').append('<span id="spanSubjectUpdate" class="glyphicon glyphicon-remove form-control-feedback set-width-tooltip" data-toggle="tooltip"    title="The Banner Title is required" ></span>');	
			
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
				
					var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
						xhttp1.onreadystatechange = function() {		
				
							if (this.readyState == 4 && this.status == 200) {
										
								document.getElementById('table1').innerHTML = this.responseText;//MSK-000132
								cTablePage(page);//MSK-000133
								Delete_alert(myArray[0]);//MSK-000134	
							
							}
								
						};
						
						xhttp1.open("GET", "show_subject_table.php" , true);												
  						xhttp1.send();//MSK-000131-End Ajax
				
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


  	 		
</div><!-- /.content-wrapper -->  
                          
<?php include_once('footer.php');?>