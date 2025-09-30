<?php
// Tell Payfast that this page is reachable by triggering a header 200
header( 'HTTP/1.0 200 OK' );
flush();

define( 'SANDBOX_MODE', true );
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


function pfValidServerConfirmation( $pfParamString, $pfHost = 'sandbox.payfast.co.za', $pfProxy = null ) {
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
     }
} else {
} 