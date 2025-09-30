<?php define('MAIN_INCLUDED', 1); ?>
<?php
$_arguments = array();
if(count($_POST) > 0){
	$_arguments = $_POST;
}else if(count($_GET) > 0){
	$_arguments = $_GET;
}

if(isset($_arguments["do"])&& ($_arguments["do"] != "")){
	if(($_arguments["do"] == "add_classroom")){//MSK-000143-add_classroom
		$page = "model/add_classroom.php";
	}else if(($_arguments["do"] == "add_grade")){//MSK-000143-add_grade
		$page = "model/add_grade.php";
	}else if(($_arguments["do"] == "add_currency")){//MSK-000143-add_currency
		$page = "model/add_currency.php";
	}
	else if(($_arguments["do"] == "get_filtered_subject")){//MSK-000143-get subject
		$page = "model/get_filter_sub.php";
	}
	else if(($_arguments["do"] == "add_sub_category")){//MSK-000143-add_sub category
		$page = "model/add_sub_category.php";
	}else if(($_arguments["do"] == "password_request_email")){//MSK-000143-add_sub category
		$page = "model/password_request_email.php";
	}
	else if(($_arguments["do"] == "password_change")){//MSK-000143-add_sub category
		$page = "model/password_change.php";
	}
		else if(($_arguments["do"] == "post_tender")){//MSK-000143-add_sub category
		$page = "model/post_tender.php";
	}
	else if(($_arguments["do"] == "add_subject")){//MSK-000143-add_subject
		$page = "model/add_subject.php";
	}
	else if(($_arguments["do"] == "upload_media")){//MSK-000143-upload media
		$page = "model/add_message.php";
	}
		else if(($_arguments["do"] == "upload_group_media")){//MSK-000143-upload media
		$page = "model/add_group_message.php";
	}
	else if(($_arguments["do"] == "upload_community_group_media")){//MSK-000143-upload media
		$page = "model/add_community_group_message.php";
	}
	
		else if(($_arguments["do"] == "create_exam")){//MSK-000143-upload media
		$page = "model/exam_model.php";
	}
	else if(($_arguments["do"] == "update_exam")){//MSK-000143-upload media
		$page = "model/exam_model.php";
	}
	else if(($_arguments["do"] == "save_questions")){//MSK-000143-upload media
		$page = "model/exam_model.php";
	}
	else if(($_arguments["do"] == "submitExam")){//MSK-000143-upload media
		$page = "model/exam_model.php";
	}
	else if(($_arguments["do"] == "educator_report")){//MSK-000143-add_educator report
		$page = "model/add_educator_report.php";
	}
	else if(($_arguments["do"] == "update_educator_report")){//MSK-000143-add_subject
		$page = "model/update_educator_report.php";
	}
	else if(($_arguments["do"] == "update_confirmed_payout")){//MSK-000143-add_subject
		$page = "model/update_payout_payments.php";
	}
	else if(($_arguments["do"] == "update_permissions")){//MSK-000143-add_subject
		$page = "model/update_permissions.php";
	}else if(($_arguments["do"] == "update_institution_profile")){//MSK-000143-add_subject
		$page = "model/update_institution.php";
	}
	else if(($_arguments["do"] == "preview_course")){//MSK-000143-add_subject
		$page = "view/preview.php";
	}else if(($_arguments["do"] == "add_teacher")){//MSK-000143-add_teacher
		$page = "model/add_teacher.php";
	}
	else if(($_arguments["do"] == "add_institution")){//MSK-000143-add_teacher
		$page = "model/add_institution.php";
	}else if(($_arguments["do"] == "add_institution_user")){//MSK-000143-add_teacher
		$page = "model/add_institution.php";
	}else if(($_arguments["do"] == "update_teacher")){//MSK-000143-update_teacher
		$page = "model/update_teacher.php";
	}else if(($_arguments["do"] == "add_subject_routing")){//MSK-000143-add_subject_routing
		$page = "model/add_subject_routing.php";
	}else if(($_arguments["do"] == "add_timetable")){//MSK-000143-add_timetable
		$page = "model/add_timetable.php";
	}else if(($_arguments["do"] == "update_timetable")){//MSK-000143-update_timetable
		$page = "model/update_timetable.php";
	}else if(($_arguments["do"] == "add_student")){//MSK-000143-add_student
		$page = "model/add_student.php";
	}
	else if(($_arguments["do"] == "add-base_course_price-tier")){//MSK-000143-add_price base
		$page = "model/add_course_base_price.php";
	}
	else if(($_arguments["do"] == "update_institution")){//MSK-000143-update institution
		$page = "model/update_institution.php";
	}else if(($_arguments["do"] == "update_student")){//MSK-000143-update_student
		$page = "model/update_student.php";
	}else if(($_arguments["do"] == "add_student_payment")){//MSK-000143-add_student_payment
		$page = "model/add_student_payment.php";
	}else if(($_arguments["do"] == "add_exam")){//MSK-000143-add_exam
		$page = "model/add_exam.php";
	}else if(($_arguments["do"] == "add_emarks_range_grade")){//MSK-000143-add_emarks_range_grade
		$page = "model/add_emarks_range_grade.php";
	}else if(($_arguments["do"] == "add_exam_timetable")){//MSK-000143-add_exam_timetable
		$page = "model/add_exam_timetable.php";
	}else if(($_arguments["do"] == "update_exam_timetable")){//MSK-000143-update_exam_timetable 
		$page = "model/update_exam_timetable.php";
	}else if(($_arguments["do"] == "add_student_exam_mark")){//MSK-000143-add_student_exam_mark 
		$page = "model/add_student_exam_mark.php";
	}else if(($_arguments["do"] == "add_student_exam_mark1")){//MSK-000143-add_student_exam_mark1 
		$page = "model/add_student_exam_mark1.php";
	}else if(($_arguments["do"] == "update_student_exam_mark")){//MSK-000143-update_student_exam_mark
		$page = "model/update_student_exam_mark.php";
	}else if(($_arguments["do"] == "update_student_exam_mark2")){//MSK-000143-update_student_exam_mark2
		$page = "model/update_student_exam_mark2.php";
	}else if(($_arguments["do"] == "add_teacher_salary")){//MSK-000143-add_teacher_salary add_attendents
		$page = "model/add_teacher_salary.php";
	}else if(($_arguments["do"] == "add_attendance")){//MSK-000143-add_attendance
		$page = "model/add_attendance.php";
	}else if(($_arguments["do"] == "user_login")){//MSK-000143-user_login
		$page = "model/user_login.php";
	}
	else if(($_arguments["do"] == "user_signup")){//MSK-000143-user_login
		$page = "model/user_signup.php";
	}else if(($_arguments["do"] == "add_petty_cash")){//MSK-000143-add_petty_cash
		$page = "model/add_petty_cash.php";
	}else if(($_arguments["do"] == "add_events")){//MSK-000143-add_events 
		$page = "model/add_events.php";
	}else if(($_arguments["do"] == "update_events")){//MSK-000143-update_events
		$page = "model/update_events.php";
	}else if(($_arguments["do"] == "update_admin_profile")){//MSK-000143-update_admin_profile  
		$page = "model/update_admin_profile.php";
	}else if(($_arguments["do"] == "update_teacher_profile")){//MSK-000143-update_teacher_profile
		$page = "model/update_teacher_profile.php";
	}else if(($_arguments["do"] == "update_student_profile")){//MSK-000143-update_student_profile
		$page = "model/update_student_profile.php";
	}else if(($_arguments["do"] == "update_parents_profile")){//MSK-000143-update_parents_profile
		$page = "model/update_parents_profile.php";
	}
	else if(($_arguments["do"] == "update_affiliator_profile")){//MSK-000143-update_admin_profile  
		$page = "model/update_affiliator_profile.php";
	}	
	else if(($_arguments["do"] == "update_affiliator")){//MSK-000143-update_admin_profile  
		$page = "model/update_affiliator.php";
	}
	else if(($_arguments["do"] == "update_banner")){//MSK-000143-update_admin_profile  
		$page = "model/update_banner.php";
	}
	else if(($_arguments["do"] == "add_group_message")){//MSK-000143-add_group_message
		$page = "model/add_group_message.php";
	}	
	else if(($_arguments["do"] == "add_venue")){//Addd venue
		$page = "model/add_venue.php";
	}		
	else if(($_arguments["do"] == "add_booking")){//Addd venue
		$page = "model/add_booking.php";
	}	
	else if(($_arguments["do"] == "update_subject")){//Addd update subject module
		$page = "model/update_subject.php";
	}	
	else if(($_arguments["do"] == "add-tier")){//Addd incentive tiers
		$page = "model/add_incentives.php";
	}
	else if(($_arguments["do"] == "add-affiliation-tier")){//Addd Affiliation tiers
		$page = "model/add_incentives.php";
	}	
	else if(($_arguments["do"] == "add-agent-tier")){//Addd Affiliation tiers
		$page = "model/add_agent_incentives.php";
	}		
	else if(($_arguments["do"] == "add_commission")){//Ad commisiion
		$page = "model/add_commission.php";
	}	
	else if(($_arguments["do"] == "add_feedback")){//Ad feedback
		$page = "model/feedback.php";
	}
	else if(($_arguments["do"] == "add_report")){//Ad feedback
		$page = "model/feedback.php";
	}	
	else if(($_arguments["do"] == "add-billing")){//Ad feedback
		$page = "model/add_billing.php";
	}	
	else if(($_arguments["do"] == "add-company")){//Ad feedback
		$page = "model/add_company.php";
	}
	else if(($_arguments["do"] == "add_promotion")){//Ad feedback
		$page = "model/add_promotion.php";
	}	
	else if(($_arguments["do"] == "add_banner")){//Ad feedback
		$page = "model/add_banner.php";
	}																
}else{
	header("Location: view/login.php");
}
require $page;

?>


