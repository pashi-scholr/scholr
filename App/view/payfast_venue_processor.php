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

             //  }
                }