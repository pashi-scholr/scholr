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
body { 
  
	overflow-y:scroll;
}

.modal-content1 {
   position: absolute;
   left: 125px; 
}
.checked {
  color: orange;
}
    /* Styling the arrow */
    .arrow {
      font-size: 3rem; /* Adjust size as needed */
      color: #333; /* Arrow color */
      animation: bounce 1s infinite; /* Bounce animation */
      cursor: pointer; /* Indicate it's clickable */
    }
    .sponsored-badge {
  background-color: #e4e21c;
  color: #1c4463;
  padding: 2px 4px;
  border-radius: 20px;
  font-weight: bold;
  font-size: 10px;
  align-items: center;
  gap: 6px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
}
.sponsored-badge i {
  color: #1c4463;
}

    /* Bounce animation */
    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(10px);
      }
    }

    .category-item {
  transition: all 0.3s ease;
  background-color: #1c4463;
  color: white;
}
.category-item:hover {
  transform: scale(1.05);
  background-color: #1c4463;
  font-weight: bold;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
  cursor: pointer;
}

.sub-category-modal {
  display: none;
  position: fixed;
  z-index: 9999;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.6);
}

.modal-content {
  background-color: #fff;
  margin: 8% auto;
  padding: 20px;
  border-radius: 8px;
  width: 60%;
  max-height: 70%;
  overflow-y: auto;
  color: #1c4463;
  box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}

.modal-content .sub-category-item {
  background: #1c4463;
  padding: 10px;
  margin: 10px 0;
  border-radius: 5px;
  text-align: center;
  color: white;
  font-weight: bold;
}

.close-modal {
  float: right;
  color:red;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}
.close-modal:hover {
  color: white;
}
.category-list {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      padding: 10px;
      scroll-behavior: smooth;
      scrollbar-width: none; /* For Firefox */
    }

  .fa-star.checked {
    color: #e4e21c;
  }

.category-list::-webkit-scrollbar { 
	display: none;
}
    .category-item {
      
      position: relative;
      margin: 10px;
      padding: 10px;
      background-color: #1c4463;
      border: 1px solid #ddd;
      border-radius: 5px;
      text-align: center;
      flex: 0 0 auto;
      min-width: 250px;
      cursor: pointer;
    }







  .category-item {
    position: relative; /* Ensure dropdown aligns properly */
  }
  .category-container {
      display: flex;
      align-items: start;
      overflow-x: hidden;
      position: relative;
    }
  .sub-category-container {
  display: none;
  position: absolute; /* Ensures it overrides */
  top: 100%; /* Places the dropdown below the category */
  left: 0px;
  width: 100%;
  background: #f8f9fa;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
  padding: 15px;
  z-index: 9999; /* High z-index to appear above all elements */
}
.sub-category-container .sub-category-item {
  padding: 5px 10px;
  margin: 5px 0;
  background: #fff;
  color: dark;
  border-radius: 3px;
}

.sub-category-container .sub-category-item:hover {
  background: #495057;
}
  /* Ensure the sub-category is displayed on hover */
.category-item:hosver + .sub-category-container,
.sub-category-container:hosver {
  display: block;
  position: fixed; /* Overrides the normal flow and pins it on the page */
  top: 24%; /* Adjust as needed for vertical alignment */
  left:40%;
  width: 50%; /* Stretches across the page */
  height: auto; /* Adjust to fit the content */
  color:#fff;
  background-color: #fff;
  padding: 10px 20px;
  margin: 0 5px;
}

  .scroll-btn {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 1;
      background: #1c4463;
      color: white;
      border: none;
      padding: 10px;
      cursor: pointer;
    }

    .scroll-left {
      margin-top: -10px;
      left: 0;
    }
    .scroll-right {
      margin-top: -10px;
      right: 0;
    }

     /* Style for currency selection wrapper */
     .currency-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .currency-wrapper img {
            width: 30px;
            height: 20px;
            border-radius: 3px;
        }

        select {
            padding: 5px;
            font-size: 16px;
        }

.button-row {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}

.btn-custom {
  flex: 1;
  text-align: center;
  padding: 2px 0;
  font-size: 16px;
  font-weight: bold;
  border-radius: 8px;
  color: white;
  text-decoration: none;
  transition: background 0.3s ease;
}

.btn-custom.left {
 /* background-color: #1c4463;  Dark Blue */
 color: #1c4463;
}

.btn-custom.right {
 /* background-color: #e4e21c; /* Yellow */
  color: #1c4463;
}

.btn-custom i {
  margin-right: 8px;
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

.cut-off-1line {
  overflow: hidden;
  max-width: 100%;
  text-overflow: ellipsis;
  width: fit-content;
  white-space: nowrap;
}
/*
.cut-off-2lines {
  -webkit-box-orient: vertical;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  overflow: hidden;
}*/
.cut-off-2lines {
      display: -webkit-box; /* Enables the multi-line ellipsis behavior */
      -webkit-box-orient: vertical; /* Specifies vertical text orientation */
      overflow: hidden; /* Hides overflowing text */
      text-overflow: ellipsis; /* Adds the ellipsis for overflowed text */
      -webkit-line-clamp: 2; /* Limits text to 2 lines */
      height: 3em; /* Ensures proper height for 2 lines */
      line-height: 1.5em; /* Matches the line height for correct spacing */
    }

    .cut-off-2lines p, #output ul, #output h1 {
      margin: 0; /* Prevent overlapping caused by margins */
    }
.form-control-feedback {
  
   pointer-events: auto;
  
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}
.fa {
  padding-right:10px;
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
					<!-- Tour Modal -->
<div class="modal fade" id="affiliatorTourModal" tabindex="-1" role="dialog" aria-labelledby="affiliatorTourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="affiliatorTourModalLabel">🎓 Profile Tour</h4>
      </div>
      <div class="modal-body">
        would you like a quick tour of how to edit your profile and change passwords?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startAffiliatorTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	My Profile
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">My Profile</a></li>
    	</ol>
	</section>
    
<?php 
include_once('../controller/config.php');

$index=$_SESSION["index_number"];
$org=$index;
$sql="SELECT * FROM teacher WHERE index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$full_name=$row['full_name'];
$i_name=$row['i_name'];
$gender=$row['gender'];
$address=$row['address'];
$phone=$row['phone'];
$email=$row['email'];
$image=$row['image_name'];
$id=$row['id'];

?>
    
	<section class="content"> 
    	<div class="row">
        	<div class="col-md-12">
            	<div class="panel"><!--panel bg-maroon--> 
                	<div class="panel-heading bg-aqua-active">	
                    	<h4 class="panel-title" id="hname"><?php echo $i_name; ?></h4>
                    </div>				
                    <div class="panel-body"><!--panel-body -->
                    	<div class="row"  id="my_profile">
                			<div class="col-md-3"> 
                				<img id="photo2" alt="User Pic" src="../<?php echo $image; ?>" class="img-circle img-responsive"> 
                			</div>
                			<div class=" col-md-9"> 
                  				<table class="table table-bordered table-striped">
                    				<tbody>
                      					<tr>
                        					<td class="col-md-4">Full Name</td>
                        					<td id="full_name"><?php echo $full_name; ?></td>
                      					</tr>
                      					
                             			<tr>
                        					<td>Address</td>
                        					<td id="address"><?php echo $address; ?> </td>
                      					</tr>
                        				<tr>
                        					<td>Gender</td>
                        					<td id="gender"><?php echo $gender; ?> </td>
                      					</tr>
                      					<tr>
                        					<td>Email</td>
                        					<td id="email"><?php echo $email; ?> </td>
                      					</tr>
                                        <tr>
                        					<td>Phone Number</td>
                        					<td id="phone"><?php echo $phone; ?> </td>
                      					</tr>
                    				</tbody>
                  				</table>
                  			</div>
                   		</div>
                         <p class="alert-info" id="note1"><strong></strong></p>
                     </div>
                     <div class="panel-footer text-right" id="panel_footer">
                    	<a href="#" onClick="editMyProfile('<?php echo $index; ?>')" type="button" class="btn btn-sm btn-warning" id="btnEdit">Edit &nbsp;&nbsp;<i class="glyphicon glyphicon-edit"></i></a><!--MSK-00151-->
                        <span class="pull-right" id="spanEdit"></span>
						
		<a href="educator_details.php?id=<?php echo $index;?>" class="btn btn-primary btn-sm"  data-id="<?php echo $id;?>" id="step-share-course">Share&nbsp;&nbsp;<i class="fa fa-share"></i></a>
			
                    </div>
            	</div><!--/. panel--> 
        	</div>
		</div><!--/.row --> 
	</section><!-- /.section -->

	<section class="content"> 
    	<div class="row">
        	<div class="col-md-12">
            	<div class="panel"><!--panel bg-maroon--> 
                	<div class="panel-heading bg-aqua-active">	
                    	<h4 class="panel-title" id=""><!-- Rating -->
							
    <p style="margin: 0 0 10px;">
    Profile Rating
      <?php
	  $courses = selectAll('subject', ['index_number'=>$org, 'status'=>1]);
      // Calculate average rating
$sum = array_sum(array_column($courses,'ratings'));
$count = count($courses);
$avg = $count ? round($sum/$count,1) : 0;
      for ($i = 1; $i <= 5; $i++): ?>
        <span class="fa fa-star <?= $i <= floor($avg) ? 'checked' : '' ?>"></span>
      <?php endfor; ?>
      <small><strong>(<?= $avg ?>/5)</strong></small>
    </p></h4>
                    </div>				
                    <div class="panel-body"><!--panel-body -->
                    	<div class="row"  id="my_profile">
                			<div class="col-md-2"> 
                			<p style="margin: 0 0 10px;"><em><?= htmlspecialchars($row['education']) ?></em></p>
							    <!-- Intro Video (autoplay muted loop) -->
    <?php if (!empty($row['introduction_video'])): ?>
      <video controls style="width: 100%; max-height: 180px; margin-bottom: 10px; border-radius: 8px;">
        <source src="<?= htmlspecialchars($row['introduction_video']) ?>" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    <?php endif; ?>

    <!-- Biography -->
    <div style="text-align: left; margin-top: 10px;">
      <h5><strong>Biography</strong></h5>
      <p style="font-size: 15px;"><?= nl2br(htmlspecialchars($row['biography'])) ?></p>
    </div>
                			</div>
                			<div class=" col-md-10">
                             <div class="panel panel-default">
  <div class="panel-heading">
    <strong>Content</strong>
  </div>
  <div class="panel-body">
  
        <?php
$get_query=	mysqli_query($conn,"SELECT * FROM subject WHERE status='1' and index_number= '$org' ORDER BY promotion_type DESC");
        while($row=mysqli_fetch_array($get_query)){
//dd($row);
$amountwithoutvat=$row['price'];
// Access the session data on the included page
if (isset($_SESSION['ip_data'])) {
  $ipData = $_SESSION['ip_data'];
 // dd($ipData);
 // echo "Country: " . $ipData['country'];
 // echo "Region: " . $ipData['region'];
 // echo "City: " . $ipData['city'];
  $country=$ipData['country'];
$region=$ipData['region'];
$city=$ipData['city'];
$get_country=selectOne('countries_vat',['country_name'=>$region]);
if(empty($get_country)){
    $get_country=selectOne('countries_vat',['country_name'=>$country]);
    if(empty($get_country)){
        $get_country=selectOne('countries_vat',['country_name'=>$city]);
    }
}
if(!empty($get_country)){
    $vat_rate=$get_country['vat_rate'];
    $NotExempted=$get_country['vat_on_digital_education'];
}else{
    $vat_rate=0;
    $NotExempted='no';
}
$amountwithoutvat=$row['price'];
if($NotExempted=='Yes'){
  $vat_amount=   ($amountwithoutvat*($vat_rate/100));
  $amountwithVat= (($amountwithoutvat*1)+$vat_amount);
  $amountwithVat=round($amountwithVat,3);
}else{
$amountwithVat = round($amountwithoutvat,3);

}
}

          if($row['course_type']=="Instant"){
            $check_if_course_timetable_is_set=selectOne('timetable',['subject_id'=>$row['id']]);
            if(!empty($check_if_course_timetable_is_set)){?>
				     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                      <div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                      <video  width="326" height="125" controls> <source src="<?php echo $row['video']?>"></video>
                          </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
                <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']?></h6>
                                 <p style="margin: 0px 7px;">
                <?php   
                  
       $stars1=$row['ratings'];
       $reviews1=$row['rate_contribution'];
       if($stars1 >=1 && $reviews1 >= 1){
        $rating1=$stars1/$reviews1;
        $roundback1=floor($rating1);
       }else{
        $roundback1=0;
       }
      
       if($roundback1==1){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 

      }
      elseif($roundback1==2){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==3){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==4){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==5){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star checked" id="star15"></span>';            
      }else{
        echo '<span class="fa fa-star " id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
       ?></p>
       <?php if($row['promotion_type']!=0){?><span class="sponsored-badge"><i class="fa fa-bullhorn"></i>&nbsp;&nbsp;Sponsored<?php } ?></span>
                <h4 style="margin: 10px 10px;"><small><?php $get_tutor=selectOne('teacher',['index_number'=>$row['index_number']]);echo $get_tutor['full_name'];?></small></h4>
                </div>
                <?php if($row['course_type']=="Instant"):?>
                <p class="cut-off-1line" style="margin: 10px 5px;"> <small>Scheduled Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php else:?>
                  <p class="cut-off-1line" style="margin: 10px 5px;"><small>Self-Paced Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php endif;?>
              
								<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
            <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="course_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
        <i class="fa fa-share-alt"></i> Share
      </a>
      
    ';
  ?>
</div>

						</div>
					</div>        <?php   }

          }else{
        ?>
								     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                      <div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                      <div style="height: 120px; overflow: hidden;" class="col-12 px-0">
                      <video  width="326" height="125" controls> <source src="<?php echo $row['video']?>"></video>
                          </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
                <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']?></h6>
                                 <p style="margin: 0px 7px;">
                <?php   
                  
       $stars1=$row['ratings'];
       $reviews1=$row['rate_contribution'];
       if($stars1 >=1 && $reviews1 >= 1){
        $rating1=$stars1/$reviews1;
        $roundback1=floor($rating1);
       }else{
        $roundback1=0;
       }
      
       if($roundback1==1){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 

      }
      elseif($roundback1==2){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==3){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==4){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==5){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star checked" id="star15"></span>';            
      }else{
        echo '<span class="fa fa-star " id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
       ?></p><?php if($row['promotion_type']!=0){?><span class="sponsored-badge"><i class="fa fa-bullhorn"></i>&nbsp;&nbsp;Sponsored<?php } ?></span>
                <h4 style="margin: 10px 10px;"><small><?php $get_tutor=selectOne('teacher',['index_number'=>$row['index_number']]);echo $get_tutor['full_name'];?></small></h4>
                </div>
                <?php if($row['course_type']=="Instant"):?>
                <p class="cut-off-1line" style="margin: 10px 5px;"> <small>Scheduled Course<?php 				                            $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo $class_size_name['class_name'];
										   }else{
											echo " N/A ";
										   }?></small></p>
                <?php else:?>
                  <p class="cut-off-1line" style="margin: 10px 5px;"><small>Self-Paced Course[<?php $class_size_name=selectOne('class_size',['id'=>$row['class_size']]);
                                           if(!empty($class_size_name)){
											echo " ".$class_size_name['class_name']." ";
										   }else{
											echo " N/A ";
										   }?>]</small></p>
                <?php endif;?>
               
								<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
               <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="course_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
        <i class="fa fa-share-alt"></i> Share
      </a>
      
    ';
  ?>
</div>
						</div>
					</div><?php }}
          ?></div></div>
                  			</div>
                   		</div>
                    
                      <div class="row col-md-12">
                        <div class="col-md-2">
                        </div>
             <div class="tabs col-md-10">
              <div class="panel panel-default">
  <div class="panel-heading">
    <strong><i class="fa fa-university"></i>   Venues</strong>
  </div>
  <div class="panel-body">
        <?php

 $get_query=	mysqli_query($conn,"SELECT * FROM venue WHERE institution='$org'AND approved_status='1'");
 
 // $get_All_Courses=selectAllDesc('venue',['approved_status'=>1]);

        while($row=mysqli_fetch_array($get_query)){

$amountwithoutvat=$row['price'];
// Access the session data on the included page
if (isset($_SESSION['ip_data'])) {
  $ipData = $_SESSION['ip_data'];
 // dd($ipData);
 // echo "Country: " . $ipData['country'];
 // echo "Region: " . $ipData['region'];
 // echo "City: " . $ipData['city'];
  $country=$ipData['country'];
$region=$ipData['region'];
$city=$ipData['city'];
$get_country=selectOne('countries_vat',['country_name'=>$region]);
if(empty($get_country)){
    $get_country=selectOne('countries_vat',['country_name'=>$country]);
    if(empty($get_country)){
        $get_country=selectOne('countries_vat',['country_name'=>$city]);
    }
}
if(!empty($get_country)){
    $vat_rate=$get_country['vat_rate'];
    $NotExempted=$get_country['vat_on_digital_education'];
}else{
    $vat_rate=0;
    $NotExempted='no';
}
$amountwithoutvat=$row['price'];
if($NotExempted=='Yes'){
  $vat_amount=   ($amountwithoutvat*($vat_rate/100));
  $amountwithVat= (($amountwithoutvat*1)+$vat_amount);
  $amountwithVat=round($amountwithVat,3);
}else{
$amountwithVat = round($amountwithoutvat,3);

}
}
?>
				     <div class="col-xs-12 col-sm-6 col-md-3 tab" data-original="<?php echo $amountwithVat;?>" data-original-currency="<?php echo $row['currency'];?>" style="margin-bottom: 15px;">
						<div class="" style="box-shadow: 1px 3px 5px; border-radius:25px !important;">
                <?php if(!empty($row['image'])){?>
                      <div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }else{?>
                    <div style="height: 100px; overflow: hidden;" class="col-12 px-0">
                        <img style="width: 100%;" src="<?php echo "../".$row['image1']?>" alt="no image" class="img-fluid">
                      </div>
                <?php }?>
								<div style="width: 100%; padding-right: 20px;">
               <h6 class="cut-off-1line" style="margin: 10px 7px;"><?php echo $row['name']." [ ". $row['venue_type']." ]";?></h6>
                <?php   
             $one=1;     
      /* $stars1=$row['ratings'];
       $reviews1=$row['rate_contribution'];
       if($stars1 >=1 && $reviews1 >= 1){
        $rating1=$stars1/$reviews1;
        $roundback1=floor($rating1);
       }else{
        $roundback1=0;
       }
      
       if($roundback1==1){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 

      }
      elseif($roundback1==2){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==3){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==4){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }
      elseif($roundback1==5){
        echo '<span class="fa fa-star checked" id="star11" ></span>';
        echo '<span class="fa fa-star checked" id="star12"></span>';
        echo '<span class="fa fa-star checked" id="star13"></span>';
         echo '<span class="fa fa-star checked" id="star14"></span>';
          echo '<span class="fa fa-star checked" id="star15"></span>';            
      }else{
        echo '<span class="fa fa-star " id="star11" ></span>';
        echo '<span class="fa fa-star " id="star12"></span>';
        echo '<span class="fa fa-star " id="star13"></span>';
         echo '<span class="fa fa-star " id="star14"></span>';
          echo '<span class="fa fa-star " id="star15"></span>'; 
      }*/
       ?>
                </div>              
				<p class="cut-off-2lines price"  style="margin: 10px 5px;"><?php echo $amountwithVat." ".$row['currency'];?></p>
                 <div class="button-row">
  <?php
    $id = $row['id'];
    $teacherindex=$row['index_number'];
    $studentindex=$_SESSION['index_number'];
    echo '
      <a href="venue_details.php?id='.$id.'" class="btn-custom left" data-id="'.$id.'">
        <i class="fa fa-share-alt"></i> Share
      </a>
    ';
  ?>
</div>
                <div class="text-center">

              </div>
						</div>
					</div>        
    <?php }?>
		</div>
       </div></div>
                <div class="col-md-12">
                  <!-- Main Content -->
  <div class="row">
    <div class="col-md-2">

    </div>
    <!-- Left Column: Posts -->
    <div class="col-md-10">
      <div class="panel panel-default">
  <div class="panel-heading">
    <strong><i class="fa fa-users"></i>   Groups</strong>
  </div>
  <div class="panel-body" style="overflow-x: auto; white-space: nowrap; padding: 10px;">
    <?php 
    $get_user=selectOne('user',['index_number'=>$index]);
    $user_id=$get_user['id'];
    $your_groups = runQuery("SELECT g.* FROM community_group g 
  JOIN group_members gm ON g.id = gm.group_id 
  WHERE gm.user_id = $user_id");
    foreach ($your_groups as $g): ?>
      <div class="group-tile" style="display: inline-block; width: 200px; margin-right: 10px; vertical-align: top;">
        <div class="panel panel-info" style="margin-bottom: 0;">
          <div class="panel-body" style="padding: 10px;">
            <img src="../<?= $g['image']; ?>" class="img-responsive" style="height:100px; width:100%; object-fit:cover;">
            <h5 style="margin-top:10px; font-size: 14px;">
    <?= (strlen($g['name']) > 26) ? substr($g['name'], 0, 26) . '...' : $g['name']; ?>
</h5>

<p style="font-size:12px; height: 36px; overflow: hidden;">
    <?= (strlen($g['description']) > 33) ? substr($g['description'], 0, 33) . '...' : $g['description']; ?>
</p>
            <a href="view_group.php?id=<?= $g['id']; ?>" class="btn btn-primary btn-xs">Open</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
                </div>

                     <div class="col-md-2">

                     </div>
                     <div class="col-md-10">
                                                   <div class="panel panel-default">
  <div class="panel-heading">
    <strong><i class="fa fa-briefcase"></i>   Jobs</strong>
  </div>
  <div class="panel-body">
                        <div class="row">
    <?php
    // 1. Get all subject sub-categories for this educator
    $subject_subs = selectAll('subject', ['index_number' => $_SESSION['index_number']]);
    $sub_ids = [];

    foreach ($subject_subs as $subj) {
        if (!empty($subj['subject_sub_category'])) {
            $sub_ids[] = $subj['subject_sub_category'];
        }
    }

    // 2. Build a query to fetch only matching jobs
    if (!empty($sub_ids)) {
        $sub_id_list = implode(',', array_map('intval', $sub_ids));
        $query = "SELECT * FROM job_enquiries WHERE category IN ($sub_id_list) ORDER BY created_at DESC";
        $jobs = mysqli_query($conn, $query);

        if (mysqli_num_rows($jobs) > 0) {
            while ($job = mysqli_fetch_assoc($jobs)) {
    ?>
    <div class="col-xs-12 col-sm-6 col-md-3 tab" style="margin-bottom: 15px;">
      <div class="card" style="box-shadow: 1px 3px 5px; padding: 10px; background-color: #f8f9fa;">
        <h5 class="cut-off-1line"><b><?= htmlspecialchars($job['title']) ?></b></h5>
        <p class="cut-off-2lines"><?= htmlspecialchars($job['description']) ?></p>
        <p><b>Budget:</b> <?= htmlspecialchars($job['currency']." ".$job['proposed_price']) ?></p>
        <p><b>Deadline:</b> <?= htmlspecialchars(date("F j, Y", strtotime($job['deadline']))) ?></p>
      <a href="tender_view.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-primary">View Details</a>
      <!--<button class="btn btn-sm btn-success" data-toggle="modal" data-target="#respondModal$job['id'] ?>">Respond</button>-->

      </div>
    </div>
    <?php
            } // end while ?>
            <!-- Respond Modal -->
<div class="modal fade" id="respondModal<?= $job['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="respondModalLabel<?= $job['id'] ?>" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form method="POST" action="../model/submit_response.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="respondModalLabel<?= $job['id'] ?>">Respond to: <?= htmlspecialchars($job['title']) ?></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
          <div class="form-group">
            <label for="message<?= $job['id'] ?>">Message to Client</label>
            <textarea name="message" id="message<?= $job['id'] ?>" class="form-control rounded-input" rows="4" required></textarea>
          </div>
          <div class="form-group">
            <label for="quote<?= $job['id'] ?>">Your Price (USD)</label>
            <input type="number" name="quote" id="quote<?= $job['id'] ?>" class="form-control rounded-input" required>
          </div>
          <div class="form-group">
            <label for="delivery<?= $job['id'] ?>">Estimated Delivery Date</label>
            <input type="date" name="delivery_date" id="delivery<?= $job['id'] ?>" class="form-control rounded-input" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="submit_response" class="btn btn-success">Send Proposal</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php
        } else {
            echo "<div class='col-md-12'><p>No matching jobs available for your subjects.</p></div>";
        }
    } else {
        echo "<div class='col-md-12'><p>You do not have any subjects assigned yet.</p></div>";
    }
    ?>
  </div></div></div>
                     </div>
                         <p class="alert-info" id="note1"><strong></strong></p>
                     </div>
                     <div class="panel-footer text-right" id="panel_footer">
                    <a href="#" onClick="editMyProfile('<?php echo $index; ?>')" type="button" class="btn btn-sm btn-warning" id="btnEdit">Edit &nbsp;&nbsp;<i class="glyphicon glyphicon-edit"></i></a><!--MSK-00151-->
                        <span class="pull-right" id="spanEdit"></span>
						
		<a href="educator_details.php?id=<?php echo $index;?>" class="btn btn-primary btn-sm"  data-id="<?php echo $id;?>" id="step-share-course">Share&nbsp;&nbsp;<i class="fa fa-share"></i></a>
                    </div>
            	</div><!--/. panel--> 
        	</div>
		</div><!--/.row --> 
	</section><!-- /.section -->
    
<script>

function editMyProfile(my_index){
	
	var xhttp = new XMLHttpRequest();//MSK-000131-Start Ajax  
		xhttp.onreadystatechange = function() {		
				
			if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('my_profile').innerHTML = this.responseText;//MSK-000132
										
				var xhttp1 = new XMLHttpRequest();//MSK-000131-Start Ajax  
					xhttp1.onreadystatechange = function() {		
							
						if (this.readyState == 4 && this.status == 200) {
													
							var myArray = eval(xhttp1.responseText);
							
							document.getElementById("id1").value =myArray[0];
							document.getElementById("full_name1").value =myArray[1];//MSK-000114
							//document.getElementById("i_name1").value =myArray[2];//MSK-000114
							document.getElementById("gender2").value =myArray[3];//MSK-000114
							document.getElementById("address1").value =myArray[4];//MSK-000114
							document.getElementById("phone1").value =myArray[5];//MSK-000114
							document.getElementById("email1").value =myArray[6];//MSK-000114
							document.getElementById("profile_pic1").src ="../"+myArray[7];
							document.getElementById("user_name1").innerHTML =myArray[8];//MSK-000114
							document.getElementById("password1").value =myArray[9];//MSK-000114
							document.getElementById("intro_video").src =myArray[10];//MSK-000114

              document.getElementById("biography1").value =myArray[11];//MSK-000114
							document.getElementById("education1").value =myArray[12];//MSK-000114
							document.getElementById("cv_upload1").value =myArray[13];//MSK-000114
							
							$("#panel_footer").hide();
							$("#note1").hide();
							
							$('[type="fileToUpload"]').change(function (){
								
								var fileSize = this.files[0].size;	
								var maxSize = 1000000;// bytes
								var ext = $('#fileToUpload').val().split('.').pop().toLowerCase();
								var imageNoError = 0;
								
								if($.inArray(ext, ['png','jpg','jpeg']) == -1) {
									//MSK-00099
									profile_pic1.src="../uploads/error.png";
									$("#btnUpdate").attr("disabled", true);
									$('#divPhoto').addClass('has-error has-feedback');
									$('#divPhoto').append('<span id="spanPhoto" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file type is not allowed" ></span>');
									
								}else{
							
									if(fileSize > maxSize) {
										//MSK-00100
										profile_pic1.src="../uploads/error.png";
										$("#btnUpdate").attr("disabled", true);
										$('#divPhoto').addClass('has-error has-feedback');
										$('#divPhoto').append('<span id="spanPhoto1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large" ></span>');		
										
									}else{
										// MSK-00101
										profile_pic1.src = URL.createObjectURL(this.files[0]);	
										$('#divPhoto').removeClass('has-error has-feedback');
										$('#spanPhoto').remove();// MSK-00101
										$('#spanPhoto1').remove();// MSK-00101
										$("#btnUpdate").attr("disabled", false);
										$("#i_path1").val()=profile_pic1.src;
										
									}
								}

							});

							$('[name="videoFileToUpload"]').change(function (){
								
								var fileSizeVideo = this.files[0].size;	
								var maxSizeVideo = 30000000;// bytes
								var ext = $('#videoFileToUpload').val().split('.').pop().toLowerCase();
								var videoNoError = 0;
								
								if($.inArray(ext, ['mp4','avi']) == -1) {
									//MSK-00099
									intro_video.src="../uploads/error.png";
									$("#btnUpdate").attr("disabled", true);
									$('#divVideo').addClass('has-error has-feedback');
									$('#divVideo').append('<span id="spanVideo" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file type is not allowed" ></span>');
									
								}else{
							
									if(fileSizeVideo > maxSizeVideo) {
										//MSK-00100
										intro_video.src="../uploads/error.png";
										$("#btnUpdate").attr("disabled", true);
										$('#divVideo').addClass('has-error has-feedback');
										$('#divVideo').append('<span id="spanVideo1" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip" title="The file size is too large must not be greater than 30MB." ></span>');		
										
									}else{
										// MSK-00101
										intro_video.src = URL.createObjectURL(this.files[0]);
										//console.log(intro_video);
										$('#divVideo').removeClass('has-error has-feedback');
										$('#spanVideo').remove();// MSK-00101
										$('#spanVideo1').remove();// MSK-00101
										$("#btnUpdate").attr("disabled", false);
										//$("#v_path1").val()=intro_video.src;
										
									}
								}

							});
							
							$("form").submit(function (e){
							
								var full_name = document.getElementById("full_name1").value;
								var i_name = document.getElementById("i_name1").value;
								var address = document.getElementById("address1").value;
								var phone = document.getElementById("phone1").value;
								var email = document.getElementById("email1").value;
								
								var password = document.getElementById("password1").value;
								
								var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;	
								var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
								
								if(full_name == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdFullName1').addClass('has-error has-feedback');
									$('#tdFullName2').addClass('has-error has-feedback');
									$('#tdFullName2').append('<span id="spanFullName" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"    title="The full name is required" ></span>');	
										
									$("#full_name1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdFullName2').removeClass('has-error has-feedback');
										$('#spanFullName').remove();
										
									});
							
								}else{
									
								}
	
								if(i_name == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdIName1').addClass('has-error has-feedback');
									$('#tdIName2').addClass('has-error has-feedback');
									$('#tdIName2').append('<span id="spanIName" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"    title="The intial name is required" ></span>');	
										
									$("#i_name1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdIName2').removeClass('has-error has-feedback');
										$('#spanIName').remove();
										
									});
							
								}else{
									
								}
	
								if(address == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdAddress1').addClass('has-error has-feedback');
									$('#tdAddress2').addClass('has-error has-feedback');
									$('#tdAddress2').append('<span id="spanAddress" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The address is required" ></span>');	
										
									$("#address1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdAddress2').removeClass('has-error has-feedback');
										$('#spanAddress').remove();
										
									});
							
								}else{
									
								}
	
								if(phone == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdPhone1').addClass('has-error has-feedback');
									$('#tdPhone2').addClass('has-error has-feedback');
									$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The phone number is required" ></span>');	
										
									$("#phone1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdPhone2').removeClass('has-error has-feedback');
										$('#spanPhone').remove();
										
									});
							
								}/*else{
									
									if (telformat.test(phone) == false){ 
										//MSK-00104-phone
										$('#tdPhone2').addClass('has-error has-feedback');
										$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid phone number" ></span>');
										
										$("#phone1" ).keydown(function() {
											//MSK-00105-phone
											var $field = $(this);
											var beforeVal = $field.val();// this is the value before the keypress
								
											setTimeout(function() {
								
												var afterVal = $field.val();// this is the value after the keypress
												
													if (telformat.test(afterVal) == true){
														//MSK-00106-phone
														$("#btnUpdate").attr("disabled", false);
														$('#tdPhone2').removeClass('has-error has-feedback');
														$('#spanPhone').remove();
														$('#spanPhone').remove();
														$('#tdPhone2').addClass('has-success has-feedback');
														$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-ok form-control-feedback"></span>');
														
													}else{
														//MSK-00107-phone
														$("#btnUpdate").attr("disabled", true);
														$('#spanPhone').remove();
														$('#tdPhone2').addClass('has-error has-feedback');
														$('#tdPhone2').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid phone number" ></span>');
												
													}
												
											}, 0);
													
										});
										
									}else{
										
									}
									
								}*/
	
								if(email == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('#tdEmail1').addClass('has-error has-feedback');
									$('#tdEmail2').addClass('has-error has-feedback');
									$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The email address is required" ></span>');	
										
									$("#email1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdEmail2').removeClass('has-error has-feedback');
										$('#spanEmail').remove();
										
									});
							
								}else{
									
									if (mailformat.test(email) == false){ 
										//MSK-00108-email
										$('#tdEmail2').addClass('has-error has-feedback');
										$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid email address" ></span>');
										
										$("#email1").keydown(function(){
											//MSK-00109-email
											var $field = $(this);// this is the value before the keypress
											var beforeVal = $field.val();
								
											setTimeout(function() {
								
												var afterVal = $field.val();// this is the value after the keypress
												
													if (mailformat.test(afterVal) == true){
														//MSK-00110-email
														$("#btnUpdate").attr("disabled", false);
														$('#tdEmail2').removeClass('has-error has-feedback');
														$('#spanEmail').remove();
														$('#tdEmail2').addClass('has-success has-feedback');
														$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-ok form-control-feedback"></span>');
														
													}else{
														//MSK-00111-email
														$("#btnUpdate").attr("disabled", true);
														$('#spanEmail').remove();
														$('#tdEmail2').addClass('has-error has-feedback');
														$('#tdEmail2').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Enter valid email address" ></span>');
													
													}
												
											}, 0);
													
										});
										
									}else{
										
									}
			  
								}
	
								if(password == ''){
									//MSK-00102-full_name 
									$("#btnUpdate").attr("disabled", true);
									//$('tdPassword1').addClass('has-error has-feedback');
									$('#tdPassword2').addClass('has-error has-feedback');
									$('#tdPassword2').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-width-tooltip" data-toggle="tooltip"   title="The password is required" ></span>');	
										
									$("#password1").keydown(function(){
										//MSK-00103-full_name 
										$("#btnUpdate").attr("disabled",false);	
										$('#tdPassword2').removeClass('has-error has-feedback');
										$('#spanPassword').remove();
										
									});
							
								}else{
									
								}
							
								if(full_name == '' || i_name == '' || address == '' || phone == '' || email == '' || mailformat.test(email) == false || password == ''){
								
									$("#btnUpdate").attr("disabled",true);	
									
									e.preventDefault();
									return false;
									
								}else{
									//We submit the form.		
								}
							});
						}
											
					};
						
					xhttp1.open("GET", "../model/get_teacher_profile.php?my_index=" + my_index , true);												
					xhttp1.send();//MSK-000131-End Ajax
							
			}
								
		};
						
		xhttp.open("GET", "my_profile_update_form2.php" , true);												
  		xhttp.send();//MSK-000131-End Ajax
		
};

</script> 

<?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_update")){
//MSK-000143-6-PHP-JS-INSERT
  
	$msg=$_GET['msg'];

	if($msg==1){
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

<!--redirect your own url when clicking browser back button -->

     		
</div><!-- /.content-wrapper -->  
             
<?php include_once('footer.php');?>