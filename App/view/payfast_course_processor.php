<?php
// Tell Payfast that this page is reachable by triggering a header 200
header( 'HTTP/1.0 200 OK' );
flush();

define( 'SANDBOX_MODE', false );
$pfHost = SANDBOX_MODE ? 'sandbox.payfast.co.za' : 'www.payfast.co.za';
// Posted variables from ITN
$pfData = $_POST;

// Strip any slashes in data
foreach( $pfData as $key => $val ) {
    $pfData[$key] = stripslashes( $val );
}

// Convert posted variables to a string
foreach( $pfData as $key => $val ) {
    if( $key !== 'signature' ) {
        $pfParamString .= $key .'='. urlencode( $val ) .'&';
    } else {
        break;
    }
}

function pfValidSignature( $pfData, $pfParamString, $pfPassphrase = null ) {
  // Calculate security signature
  if($pfPassphrase === null) {
      $tempParamString = $pfParamString;
  } else {
      $tempParamString = $pfParamString.'&passphrase='.urlencode( $pfPassphrase );
  }

  $signature = md5( $tempParamString );
  return ( $pfData['signature'] === $signature );
}

function pfValidIP() {
  // Variable initialization
  $validHosts = array(
      'www.payfast.co.za',
      'sandbox.payfast.co.za',
      'w1w.payfast.co.za',
      'w2w.payfast.co.za',
      );

  $validIps = [];

  foreach( $validHosts as $pfHostname ) {
      $ips = gethostbynamel( $pfHostname );

      if( $ips !== false )
          $validIps = array_merge( $validIps, $ips );
  }

  // Remove duplicates
  $validIps = array_unique( $validIps );
  $referrerIp = gethostbyname(parse_url($_SERVER['HTTP_REFERER'])['host']);
  if( in_array( $referrerIp, $validIps, true ) ) {
      return true;
  }
  return false;
} 

function pfValidPaymentData( $cartTotal, $pfData ) {
  return !(abs((float)$cartTotal - (float)$pfData['amount_gross']) > 0.01);
}


function pfValidServerConfirmation( $pfParamString, $pfHost = 'www.payfast.co.za', $pfProxy = null ) {
  // Use cURL (if available)
  if( in_array( 'curl', get_loaded_extensions(), true ) ) {
      // Variable initialization
      $url = 'https://'. $pfHost .'/eng/query/validate';

      // Create default cURL object
      $ch = curl_init();
  
      // Set cURL options - Use curl_setopt for greater PHP compatibility
      // Base settings
      curl_setopt( $ch, CURLOPT_USERAGENT, NULL );  // Set user agent
      curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );      // Return output as string rather than outputting it
      curl_setopt( $ch, CURLOPT_HEADER, false );             // Don't include header in output
      curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 2 );
      curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, true );
      
      // Standard settings
      curl_setopt( $ch, CURLOPT_URL, $url );
      curl_setopt( $ch, CURLOPT_POST, true );
      curl_setopt( $ch, CURLOPT_POSTFIELDS, $pfParamString );
      if( !empty( $pfProxy ) )
          curl_setopt( $ch, CURLOPT_PROXY, $pfProxy );
  
      // Execute cURL
      $response = curl_exec( $ch );
      curl_close( $ch );
      if ($response === 'VALID') {
          return true;
      }
  }
  return false;
} 

//$check1 = pfValidSignature($pfData, $pfParamString);
$check2 = pfValidIP();
//$check3 = pfValidPaymentData($cartTotal, $pfData);
$check4 = pfValidServerConfirmation($pfParamString, $pfHost);

if($check2 && $check4) {
  include_once('../controller/config.php');
  $date = date('Y-m-d');
  //dd($ITN_Payload);
  $type=$pfData['custom_int2'];
  if($type=="001"){
    if ($pfData['payment_status'] === 'REFUNDED') {
      $transaction_id = $pfData['m_payment_id'];
      $get_payment=selectOne('payment_logs',['transaction_id'=>$transaction_id]);
      if(!empty($get_payment)){
        $user=$get_payment['index_number'];
        $course=$get_payment['sub_category_type'];
        $sql="UPDATE course_logs SET progress_status=2 where index_number='$user' and course_id='$course'";
        $refund=mysqli_query($conn,$sql);
        if($refund){
          return http_response_code(200);
        }
      }
  
      
  }elseif($pfData['payment_status'] === 'COMPLETE'){
    $transaction_id = $pfData['pf_payment_id']; 
    $transaction_status = $pfData['payment_status'];
    $product_id=explode('-',$pfData['item_description']);
    $sub_category_type=$product_id[1];
    $category_type=$pfData['item_description'];
    $user = $pfData['custom_int1'];
    $type=$pfData['custom_int2'];
    $coupon=$pfData['custom_str1'];
    $currency='ZAR';
    $amount=$pfData['amount_gross'];
    $tax_percentage=$company_details['percentage_vat'];
   /* data: {transaction_id: transaction.id, user: user_id, payment_for_type: payment_for,category_type:category,sub_category_type:sub_category,total_amount:amount,currency_code:currency,transaction_status: transaction.status}*/
   $check_for_cost_before_tax=selectOne('subject',['id'=>$sub_category_type]);
   $amount_without_tax=$check_for_cost_before_tax['price'];
       /*
         //and if conversion is need do that
       $amount_without_tax= $check_for_cost_before_tax['price'];
       $get_currency_rate=selectOne('currency',['currency_code'=>$currency]);
       $currency_rate=$get_currency_rate['currency_rate'];
       $amount_without_tax = round($amount_without_tax*($currency_rate/$exchange_rate),2);
        */
       $teacher_tax_value=$amount-$amount_without_tax;
    //Payment Log get venue currency to get the rate to record
    $get_subject=selectOne('subject',['id'=>$sub_category_type]);
    $subject_currency=$get_subject['currency'];
    $get_exchange_rate=selectOne('currency',['currency_code'=>$subject_currency]);
    $exchange_rate=$get_exchange_rate['currency_rate'];
        $array=array('type_of_payment'=>'Course','transaction_id'=>$transaction_id,'amount'=>$amount,'currency'=>$currency,'index_number'=>$user,'category_type'=>$category_type,'sub_category_type'=>$sub_category_type,'transaction_status'=>$transaction_status,'created_at'=>$timestamp,'transaction_type'=>'CREDITED','vat'=>$tax_percentage,'tax_included'=>'yes','exchange_rate'=>$exchange_rate,'exchange_from_currency'=>$subject_currency);
        $create_payment_log=create('payment_logs',$array);


        // Record a coupon if not zero
if ($coupon > 0) {
    // Use JSON_CONTAINS to check if $sub_category_type exists in subject_ids JSON
    $sql = "SELECT id, subject_id, percentage_discount 
            FROM coupons 
            WHERE JSON_CONTAINS(subject_id, '\"$sub_category_type\"') 
            LIMIT 1";

    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $couponData = mysqli_fetch_assoc($res);

        // Insert record into coupon_usage table
        $coupon_id = (int)$couponData['id'];
        $percentage = (float)$couponData['percentage_discount'];
        $now = date('Y-m-d H:i:s');

        $sql_insert = "INSERT INTO coupon_usage (coupon_id, user_id, subject_id, coupon_percentage, created_at,transaction_id)
                       VALUES ($coupon_id, $user, $sub_category_type, $percentage, '$now','$transaction_id')";

        if (mysqli_query($conn, $sql_insert)) {
          
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to record coupon usage']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No applicable coupon for this subject']);
    }
}

         //creating a course log
         $get_course=selectOne('subject',['id'=>$sub_category_type]);
         $get_name=$get_course['name'];
         $teacher_id=$get_course['index_number'];
        $array2=array('course_id'=>$sub_category_type,'course_name'=>$get_name,'index_number'=>$user,'progress_status'=>0,'registerd_at'=>$date);//zero for none completed course
        create('course_logs',$array2);


        //Update student history
         $status=$transaction_status;
         $current_year=date('Y');
         $current_month=date('F');
       $current_date=date('Y-m-d');
/*
       // Update job_enquiries with accepted_by and status = 'closed'
       $response_sql = "SELECT * FROM job_responses 
                 WHERE subject_id = $sub_category_type 
                 AND teacher_index_number = '$teacher_id' 
                 AND quote = '$amount' 
                 LIMIT 1";

        $response_result = mysqli_fetch_assoc(mysqli_query($conn, $response_sql));
         $job_id=$response_result['job_id'];

$update_sql = "UPDATE job_enquiries 
               SET accepted_by = '$teacher_id', 
                   status = 'closed' 
               WHERE id = $job_id 
               AND student_index = '$user' 
               LIMIT 1";

mysqli_query($conn, $update_sql); */
        
        $sql4="INSERT INTO student_payment_history (index_number,grade_id,subject_id,teacher_id,subject_fee,subtotal,_status,invoice_number,month,year,date,vat) 
         VALUES ( '".$user."',1,'".$sub_category_type."','".$teacher_id."','".$amount."','".$amount_without_tax."','".$status."','".$transaction_id."','".$current_month."','".$current_year."','".$current_date."','".$tax_percentage."')";	  
    mysqli_query($conn,$sql4);

        //deduct comissions across all stakeholders
        //1.check tier commissions
        $countMonday="";
      $countTuesday="";
      $countWednesday="";
      $countThursday="";
      $countFriday="";
      $countSaturday="";
      $countSunday="";
      $days_of_week=[];
      $Monday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Monday']);
      if(!empty($Monday)){
        $countMonday=count($Monday);
        $days_of_week[]=+1;
      }
      $Tuesday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Tuesday']);
      if(!empty($Tuesday)){
        $countTuesday=count($Tuesday);
        $days_of_week[]=+1;
      }

      $Wednesday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Wednesday']);
      if(!empty($Wednesday)){
        $countWednesday=count($Wednesday);
        $days_of_week[]=+1;
      }

      $Thursday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Thursday']);
      if(!empty($Thursday)){
        $countThursday=count($Thursday);
        $days_of_week[]=+1;
      }
      
      $Friday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Friday']);
      if(!empty($Friday)){
        $countFriday=count($Friday);
        $days_of_week[]=+1;
      }

      $Saturday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Saturday']);
      if(!empty($Saturday)){
        $countSaturday=count($Saturday);
        $days_of_week[]=+1;
      }

      $Sunday=selectAll('timetable',['teacher_id'=>$teacher_id,'day'=>'Sunday']);
      if(!empty($Sunday)){
        $countSunday=count($Sunday);
        $days_of_week[]=+1;
      }
       $numberOfDays=count($days_of_week);
       $numberOfLessonsPerDay=(int)$countSunday+(int)$countSaturday+(int)$countFriday+(int)$countThursday+(int)$countWednesday+(int)$countTuesday+(int)$countMonday;
       $total=$numberOfLessonsPerDay;  //*(int)$numberOfDays;
       //dd($numberOfLessonsPerDay);
       $check_tier=selectOne('incentive_tiers',['total_lessons'=>$total]);
       if(!empty($check_tier)){
                $commission= $check_tier['percentage_commission'];
       }else{
        $get_all_tiers=selectAll('incentive_tiers');
        foreach($get_all_tiers as $all){
          $array[]=$all['total_lessons'];
        }
        $array[]=0;
        //dd($array);
               function getArrayRoundDown($array, $number) {

               sort($array);
                foreach ($array as $a) {

              if ($a <= $number) return $a;
                       }
               return end($array);
               }

              $value = $numberOfLessonsPerDay;
            $nearest = getArrayRoundDown($array, $value);
      if($nearest==0){
                 $get_commission=selectOne('commission_settings',['id'=>1]);
                 $commission=$get_commission['percentage_commission'];
            }else{
             //the expect result will be 1000
       $check_tier2=selectOne('incentive_tiers',['total_lessons'=>$nearest]);
       $commission= $check_tier2['percentage_commission'];
      }
       }
                     if($coupon>0){
                       $teachers_commission=100-$commission;
        $result = ($teachers_commission * $coupon) / 100;
        $commission=$commission+$result;
         $teachers_commission=100-$commission;
       }

             //2.Split commissions against all 3 stackholder
             //2.1 solution1 get all affiliate commisssions and deduuct them from edubridges comission
            //mari ikutorwa pama lessons and affliliators will get the percentage right there
            //get afilliate commisssion
            //check if the affilator is an agent or not
            $get_student=selectOne('student',['index_number'=>$user]);
            if($get_student['affiliate'] != 0){
              $affiliate=$get_student['affiliate'];
              $slq11="select count(student.id) as total from student join course_logs on student.index_number=course_logs.index_number where student.affiliate=$affiliate and progress_status=0";
              $result=mysqli_query($conn,$slq11);
              $row=mysqli_fetch_array($result);
               $value22=$row['total'];
               //check if its an agent or a general affiliate to know which tier to use
               $get_affilator_detail=selectOne('affiliator',['index_number'=>$affiliate]);
               if($get_affilator_detail['agent'] == 'Yes'){
                $get_all_affiliate_tiers=selectAll('agent_tiers');
                foreach($get_all_affiliate_tiers as $all_a){
                  $array2[]=$all_a['monthly_lessons'];
                }
                $array2[]=0;
                function getArrayRoundDown1($array2, $number) {
        
                  sort($array2);
                   foreach ($array2 as $a) {
        
                 if ($a <= $number) return $a;
                          }
                  return end($array2);
                  }
        
                 $value2 = $value22;
               $nearest2 = getArrayRoundDown1($array2, $value2);
                         if($nearest2!=0){
                          $get_affiliate_commission=selectOne('agent_tiers',['monthly_lessons'=>$nearest2]);
                          $affiliate_commission=$get_affiliate_commission['commission_rate'];
                          
                         }
                         else{
                          $get_affiliate_commission=selectOne('agent_tiers',['id'=>1]);
                          $affiliate_commission=$get_affiliate_commission['commission_rate'];
                         }
               }else{
                $get_all_affiliate_tiers=selectAll('affiliate_tiers');
                foreach($get_all_affiliate_tiers as $all_a){
                  $array2[]=$all_a['total_students'];
                }
                $array2[]=0;
                function getArrayRoundDown1($array2, $number) {
        
                  sort($array2);
                   foreach ($array2 as $a) {
        
                 if ($a <= $number) return $a;
                          }
                  return end($array2);
                  }
        
                 $value2 = $value22;
               $nearest2 = getArrayRoundDown1($array2, $value2);
                         if($nearest2!=0){
                          $get_affiliate_commission=selectOne('affiliate_tiers',['total_students'=>$nearest2]);
                          $affiliate_commission=$get_affiliate_commission['percentage_commission'];
                          
                         }
                         else{
                          $get_affiliate_commission=selectOne('affiliate_tiers',['id'=>1]);
                          $affiliate_commission=$get_affiliate_commission['percentage_commission'];
                         }
                          //Insert into affilitions table
                   $affiliation_amount=$amount_without_tax*($affiliate_commission/100);
                   $array_affil=array('transaction_id'=>$transaction_id,'commission_amount'=>$affiliation_amount,'percentage_commission'=>$affiliate_commission,'affiliated_user'=>$user,'withdraw_status'=>'open','affiliator_user'=>$affiliate,'created_at'=>$timestamp,'course_id'=>$sub_category_type,'currency'=>$currency);
                   create('affiliations',$array_affil);
               }
            }else{
              $affiliate_commission=0;
            }
            //3.Now calculate edubridges commission and agent if applicable
            $edubridges_commission=$commission-$affiliate_commission;
            $edubdige_total_commission_without_subtractions=$amount_without_tax*($commission/100);
            $total_commission_value=$amount_without_tax*($edubridges_commission/100);
            $edubirdges_tax_on_commission_earned= $total_commission_value*($tax_percentage/100);
            if($get_affilator_detail['agent']=='Yes'){
               //Insert into affilitions table
               $affiliation_amount=$edubdige_total_commission_without_subtractions*($affiliate_commission/100);
               $array_affil=array('transaction_id'=>$transaction_id,'commission_amount'=>$affiliation_amount,'percentage_commission'=>$affiliate_commission,'affiliated_user'=>$user,'withdraw_status'=>'open','affiliator_user'=>$affiliate,'created_at'=>$timestamp,'course_id'=>$sub_category_type,'currency'=>$currency);
               create('affiliations',$array_affil);
            }

              $array_edu=array('transaction_id'=>$transaction_id,'transaction_amount'=>$amount_without_tax,'commission_rate'=>$edubridges_commission,'affiliate_commission'=>$affiliate_commission,'commission_amount'=>$total_commission_value,'commission_vat'=>$edubirdges_tax_on_commission_earned,'stakeholder'=>0,'created_at'=>$timestamp);
              create('commission_logs',$array_edu);
          //4Now get teachers commission
           
            $total_teacher_commission_value=(($teachers_commission/100)*$amount_without_tax)-$edubirdges_tax_on_commission_earned;
            //check if that affiliator is affiliator as well
            $get_teacher_details=selectOne('affiliator',['index_number'=>$teacher_id]);
            if(empty($get_teacher_details)){
              $affiliate_commission=0;
            }
            $array_teacher=array('transaction_id'=>$transaction_id,'transaction_amount'=>$amount_without_tax,'commission_rate'=>$teachers_commission,'affiliate_commission'=>$affiliate_commission,'commission_amount'=>$total_teacher_commission_value,'commission_vat'=>$teacher_tax_value,'stakeholder'=>1,'created_at'=>$timestamp);
           $finale= create('commission_logs',$array_teacher);
          if($finale){
            return http_response_code(200);
          }
            //5 everyones else commission            

            if ($pfData['payment_status'] === 'REFUNDED' && $pfData['custom_int2']=="001") {
              $transaction_id = $pfData['m_payment_id'];
              $get_payment=selectOne('payment_logs',['transaction_id'=>$transaction_id]);
              if(!empty($get_payment)){
                $user=$get_payment['index_number'];
                $course=$get_payment['sub_category_type'];
                $sql="UPDATE course_logs SET progress_status=2 where index_number='$user' and course_id='$course'";
                $refund=mysqli_query($conn,$sql);
                if($refund){
                  return http_response_code(200);
                }
              }
          
              
          }
  }
}
  elseif($type=="003"){
    if ($pfData['payment_status'] === 'REFUNDED') {
      $transaction_id = $pfData['m_payment_id'];
      $get_payment=selectOne('payment_logs',['transaction_id'=>$transaction_id]);
      if(!empty($get_payment)){
        $user=$get_payment['index_number'];
        $course=$get_payment['sub_category_type'];
        $sql="UPDATE booking_logs SET status=2 where index_number='$user' and type_id='$course'";
        $refund=mysqli_query($conn,$sql);
        if($refund){
          return http_response_code(200);
        }
      }
  
      
  }elseif($pfData['payment_status'] === 'COMPLETE'){
    $date = date('Y-m-d');
    $transaction_id = $pfData['pf_payment_id'];  
    $transaction_status = $pfData['payment_status'];
    $payment_for_type='Venue';
    $product_id=explode('-',$pfData['item_description']);
    $sub_category_type=$product_id[1];
    $category_type=$pfData['item_description'];
    $start_date=$timestamp;
    $end_date=$timestamp;
    $user = $pfData['custom_int1'];
    $months=$pfData['custom_str2'];
    $type=$pfData['custom_int2'];
    $currency='ZAR';
    $amount=$pfData['amount_gross'];
    $get_user=selectOne('user',['index_number'=>$user]);
    $email=$get_user['email'];
    $username="";
           //Payment Log get venue currency to get the rate to record
           $get_venue=selectOne('venue',['id'=>$sub_category_type]);
           $venue_currency=$get_venue['currency'];
           $get_exchange_rate=selectOne('currency',['currency_code'=>$venue_currency]);
           $exchange_rate=$get_exchange_rate['currency_rate'];
        $array=array('type_of_payment'=>'Venue','transaction_id'=>$transaction_id,'amount'=>$amount,'currency'=>$currency,'index_number'=>$user,'category_type'=>$category_type,'sub_category_type'=>$sub_category_type,'transaction_status'=>$transaction_status,'created_at'=>$timestamp,'transaction_type'=>'CREDITED','exchange_rate'=>$exchange_rate,'exchange_from_currency'=>$venue_currency);
        $create_payment_log=create('payment_logs',$array);
        if($create_payment_log){
            //alculate commissions
            $commission=selectOne('commission_settings',['commission_type'=>'Venue','currency'=>'ZAR']);
           //calculate_commission
            $commission_rate=0;
            if(!empty($commission)){
                $commission_rate=$commission['percentage_commission'];
            }
            //3.Now calculate edubridges commission
            $edubridges_commission=$commission_rate;
            $total_commission_value=$amount*($edubridges_commission/100);
            $array_edu=array('transaction_id'=>$transaction_id,'transaction_amount'=>$amount,'commission_rate'=>$edubridges_commission,'affiliate_commission'=>0,'commission_amount'=>$total_commission_value,'stakeholder'=>0,'created_at'=>$timestamp);
            create('commission_logs',$array_edu);

        //4Now get teachers commission
          $institution_commission=100-$edubridges_commission;
          $total_institution_commission_value=($institution_commission/100)*$amount;
          $array_institution=array('transaction_id'=>$transaction_id,'transaction_amount'=>$amount,'commission_rate'=>$institution_commission,'affiliate_commission'=>0,'commission_amount'=>$total_institution_commission_value,'stakeholder'=>1,'created_at'=>$timestamp);
          create('commission_logs',$array_institution);
        }
        //Now we should create a booking log
        $_POST['status']=0;
        $get_value=selectOne('venue',['id'=>$sub_category_type]);
        if(!empty($get_value)){
            $_POST['type']=1;
            $_POST["type_id"]=$get_value['id'];
        }
        else{
            $get_value=selectOne('class_room',['name'=>$_POST["type"],]);
        }
        
        $msg=0;//for alerts
          //dd($_POST);
            //MSK-000143-2
  require_once 'phpqrcode/qrlib.php';
	$path='../uploads/qr_codes/';
	//$path='images/';
	$qrcode=$path.time().$user.".png";
	QRcode :: png($user,$qrcode,', QR_ECLEVEL_H',4,4);
          $qr_text=$user;
          $qr_image_name=$qrcode;
          $array2=array('start_date'=>$start_date,'end_date'=>$end_date,'type'=>$_POST['type'],'type_id'=>$sub_category_type,'index_number'=>$user,'created_at'=>$timestamp,'status'=>1,'transaction_id'=>$transaction_id,'qr_text'=>$qr_text,'qr_image_name'=>$qr_image_name,'months'=>$months);
          $sql=create('booking_logs',$array2);
          
                  if($sql){
                    $get_venue=selectOne('venue',['id'=>$sub_category_type]);
                    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
            $baseUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];
		    $generated_code= $baseUrl."/app/view/login.php";
                    $venue=$get_venue['name']."located at ".$get_venue['venue_address']." has been booked successfully, to view more details login into your profile.";
                    $generated_code=$venue;
				$type="Payment-Booking-Notification";
				$sendmail= sendMail($username,$generated_code,$email,$type);
                    $msg+=2;  
                    //MSK-000143-3 The record has been successfully inserted into the database.
                  }else{
                    $msg+=3;  
                    //MSK-000143-4 Connection problem.	
                  }
                  return http_response_code(200);
             //  }
                }
  }
  elseif($type="002"){
    if ($pfData['payment_status'] === 'REFUNDED') {
      $transaction_id = $pfData['m_payment_id'];
      $get_payment=selectOne('payment_logs',['transaction_id'=>$transaction_id]);
      if(!empty($get_payment)){
        $user=$get_payment['index_number'];
        $course=$get_payment['sub_category_type'];
        $sql="UPDATE subject SET promotion_type=0 where course_id='$course'";
        $refund=mysqli_query($conn,$sql);
        if($refund){
          return http_response_code(200);
        }
      }
  
      
  }elseif($pfData['payment_status'] === 'COMPLETE'){
  //dd($ITN_Payload);
  $transaction_id = $pfData['pf_payment_id']; 
  $transaction_status = $pfData['payment_status'];
  $product_id=explode('-',$pfData['item_description']);
  $sub_category_type=$product_id[1];
  $category_type=$pfData['item_description'];
  $user = $pfData['custom_int1'];
  $type=$pfData['custom_int2'];
  $currency='ZAR';
  $amount=$pfData['amount_gross'];
 /* data: {transaction_id: transaction.id, user: user_id, payment_for_type: payment_for,category_type:category,sub_category_type:sub_category,total_amount:amount,currency_code:currency,transaction_status: transaction.status}*/

      $array=array('type_of_payment'=>'Promotion','transaction_id'=>$transaction_id,'amount'=>$amount,'currency'=>$currency,'index_number'=>$user,'category_type'=>$category_type,'sub_category_type'=>$sub_category_type,'transaction_status'=>$transaction_status,'created_at'=>$timestamp,'transaction_type'=>'CREDITED');
      $create_payment_log=create('payment_logs',$array);

  //creating a advertisement/promotion log
  $get_course=selectOne('subject',['id'=>$sub_category_type]);
  $get_name=$get_course['name'];
  $teacher_id=$get_course['index_number'];
  $days=$pfData['custom_int2'];
  $date=$pfData['item_name'];
   $iddd=$get_course['id'];
  $promotion_type=$_POST['promotion'];
  $end_date= date('Y-m-d', strtotime($date. ' +'.$days.' days')); 
 $array2=array('advertisement_type'=>'promotion','name'=>$get_name,'subject_id'=>$sub_category_type,'promotion_type'=>$promotion_type,'start_date'=>$start_date,'days'=>$days,'end_date'=>$end_date,'transaction_id'=>$transaction_id,'status'=>0);//zero for not running prmotions
 $done=create('advertisements',$array2);      
 if($done){
  update('subject',$iddd,['promotion_type'=>$promotion_type]);
  return http_response_code(200);
 }
}
  }
}