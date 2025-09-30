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
}
elseif($get_user['type']=="Affiliator"){
	include_once('header_affiliator.php'); 
	include_once('sidebar4.php'); 
}
elseif($get_user['type']=="Institution"){
	include_once('header_institution.php'); 
	include_once('sidebar5.php'); 
}?>

<?php include_once('alert.php'); ?>

<style>
body { 
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}
.faq-section {
            margin: 20px;
        }
        .panel-heading {
            font-weight: bold;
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

@media only screen and (max-width: 500px) {
	
.content {
	width:100% !important;
}

#example1{
	width:100% !important;
}
}

</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Content Header (Page header) -->
    <section class="content-header">
    	<h1>
        	FAQs
            <small>Preview</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">FAQs</a></li>
        </ol>
	</section>



    <section class="content">
  <div class="panel-body">
  <div class="container faq-section"><!--START FAQs-->
  <!--<div class="row">
  <div class="col-md-12 col-lg-8 col-xl-9">-->
    <h2 class="text-center">Frequently Asked Questions</h2>
    <div class="panel-group" id="faqAccordion">
    <?php if($get_user['type'] =="Admin"):?>
        <!-- Admin FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#adminFAQs">Admin FAQs</a>
                </h4>
            </div>
            <div id="adminFAQs" class="panel-collapse collapse-in">
                <div class="panel-body">
                    <ul>
                        <li><strong>How can I manage user accounts?</strong> <br> As an Admin, you can add, edit, or deactivate user accounts via the "User Management" section in the Admin Dashboard.</li>
                        <li><strong>Can I assign roles to users?</strong> <br> Yes, roles can be assigned during account creation or by editing an existing user's profile.</li>
                        <li><strong>How is secure payment processing handled?</strong> <br> The system integrates with a secure payment gateway to ensure that all transactions are encrypted and compliant with industry standards.</li>
                        <li><strong>How are commissions managed?</strong> <br> Automated commission deductions are applied based on predefined rules, and reports are available in the "Settings" section.</li>
                        <li><strong>How are venue payments processed?</strong> <br> Payments for venue bookings are processed through the same secure payment gateway, ensuring timely and accurate transactions.</li>
                        <li><strong>How do I approve new profile registrations?</strong> <br> Check your email for notifications of new profile registrations. Approve these under their respective modules, such as "Students," "Institutions," or "Educators" in the Admin Dashboard.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, educators, students, venues, and practitioners available in the system. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($get_user['type'] =="Teacher" || $get_user['type'] =="Admin"):?>
        <!-- Educators FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#educatorFAQs">Educators FAQs</a>
                </h4>
            </div>
            <div id="educatorFAQs" class="panel-collapse <?php if($get_user['type'] == "Admin"){ echo "collapse";}else{ echo "collapse-in";}?>">
                <div class="panel-body">
                    <ul>
                        <li><strong>How do I create a new course?</strong> <br> Navigate to your profile dashboard, select "Create Course," fill out the required details, and publish it.</li>
                        <li><strong>Can I promote my courses?</strong> <br> Yes, you can create ads within your profile by selecting "Promote Course" and setting up an ad campaign.</li>
                        <li><strong>How do I interact with students?</strong> <br> Use the in-app chat system to communicate with students who have enrolled in your courses.</li>
                        <li><strong>Why can't some words or statements be sent in chat?</strong> <br> The chat application contains AI that filters inappropriate speech, such as vulgar language or hate speech, ensuring a safe environment for users.</li>
                        <li><strong>Can I send attachments in the chat?</strong> <br> Yes, you can share plain text, documents, and images, but emails or external links are not allowed in the chat system.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, students, venues, and other educators available in the system. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($get_user['type'] =="Student" || $get_user['type'] =="Admin"):?>
        <!-- Students FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#studentFAQs">Students FAQs</a>
                </h4>
            </div>
            <div id="studentFAQs" class="panel-collapse <?php if($get_user['type'] == "Admin"){ echo "collapse";}else{ echo "collapse-in";}?>">
                <div class="panel-body">
                    <ul>
                        <li><strong>How do I enroll in a course?</strong> <br> Browse the course catalog, select your desired course, and click "Enroll."</li>
                        <li><strong>Can I book a satellite campus?</strong> <br> Yes, navigate to the "Venues" section, select a campus, and complete the booking process.</li>
                        <li><strong>How do I join online classes?</strong> <br> Access the course details and click on the "Join Online Class" link at the scheduled time.</li>
                        <li><strong>What happens if I cancel a class within 48 hours?</strong> <br> Classes canceled within 48 hours' notice to educators are nonrefundable, and fees are still charged.</li>
                        <li><strong>Are my payments secure?</strong> <br> Yes, all payments are processed through an integrated secure payment gateway to ensure your transactions are safe.</li>
                        <li><strong>How do virtual classrooms work?</strong> <br> Virtual classrooms use an embedded video conferencing system for remote lessons. You can join through the course details page.</li>
                        <li><strong>Why can't some words or statements be sent in chat?</strong> <br> The chat application contains AI that filters inappropriate speech, such as vulgar language or hate speech, ensuring a safe environment for users.</li>
                        <li><strong>Can I send attachments in the chat?</strong> <br> Yes, you can share plain text, documents, and images, but emails or external links are not allowed in the chat system.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, educators, venues, and practitioners available in the system. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($get_user['type'] =="Institution" || $get_user['type'] =="Admin"):?>
        <!-- Institutions FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#institutionFAQs">Institutions FAQs</a>
                </h4>
            </div>
            <div id="institutionFAQs" class="panel-collapse <?php if($get_user['type'] == "Admin"){ echo "collapse";}else{ echo "collapse-in";}?>">
                <div class="panel-body">
                    <ul>
                        <li><strong>How do I create a satellite venue?</strong> <br> Use the "Manage Venues" section in your profile to add and configure a new venue.</li>
                        <li><strong>Can I monitor users under my institution?</strong> <br> Yes, you can view and manage all users affiliated with your institution in the "User Management" section.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, educators, students, and venues available in the system. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($get_user['type'] =="Parent" || $get_user['type'] =="Admin"):?>
        <!-- Parents FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#parentFAQs">Parents FAQs</a>
                </h4>
            </div>
            <div id="parentFAQs" class="panel-collapse <?php if($get_user['type'] == "Admin"){ echo "collapse";}else{ echo "collapse-in";}?>">
                <div class="panel-body">
                    <ul>
                        <li><strong>How can I view my child’s courses?</strong> <br> Go to your dashboard and select "Children's Profiles." Here, you can view their courses and progress.</li>
                        <li><strong>Can I see my child's performance reports?</strong> <br> Yes, visit the "Report Booklets" section under your child’s profile to access performance details.</li>
                        <li><strong>Can I view payments made through my child's profile?</strong> <br> Yes, payment history is accessible under the "Payments" section of your child’s profile, detailing completed transactions and amounts.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, educators, and venues available in the system. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif;?>
        <?php if($get_user['type'] =="Affiliator" || $get_user['type'] =="Admin"):?>
        <!-- Affiliators FAQs -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">
                    <a data-toggle="collapse" data-parent="#faqAccordion" href="#affiliateFAQs">Affiliators FAQs</a>
                </h4>
            </div>
            <div id="affiliateFAQs" class="panel-collapse <?php if($get_user['type'] == "Admin"){ echo "collapse";}else{ echo "collapse-in";}?>">
                <div class="panel-body">
                    <ul>
                        <li><strong>How do I generate affiliate links?</strong> <br> Navigate to the "Affiliate Dashboard," select a course, and click "Generate Link."</li>
                        <li><strong>Where can I track my referrals?</strong> <br> Use the "Referral Stats" section to monitor clicks, enrollments, and commissions.</li>
                        <li><strong>How can I explore content in the system?</strong> <br> Use the "Explore" section on the sidebar to view all courses, venues, and available practitioners. Filters are available for easy navigation.</li>
                        <li><strong>How can I edit my profile details or upload an image?</strong> <br> Go to the "My Profile" section on the sidebar and click the orange edit icon. You can also reset your password here.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div><!--END OF FAQs-->
<!--<div class="adverts col-lg-2 col-md-3 col-sm-10 col-xs-10" style="boroder: 1px solid black;">
       <?php $banners= selectAll('banner',['status'=>1]);
         foreach($banners as $banner):
       ?>
       
       <img src="<?php  echo "../".$banner['image'];?>" alt="no image" width="110%" height="250px">
       <hr>
       <?php endforeach;?>
     </div>
</div>-->

</div>
</div>
	</section>
	<?php endif;?>


</div><!-- /.content-wrapper -->  
<?php //include_once('payments_cdn.php');?>                
<?php include_once('footer.php');?>
