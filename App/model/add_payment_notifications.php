<?php
include_once('../controller/config.php');
//$index = $_SESSION["index_number"];
$selected_currency = $_SESSION['currency_type'] ?? 'ZAR';

// Fetch exchange rates
$exchange_rates = [];
$sql_currencies = "SELECT currency_code, currency_rate FROM currency";
$result_currencies = mysqli_query($conn, $sql_currencies);

while ($row = mysqli_fetch_assoc($result_currencies)) {
    $exchange_rates[$row['currency_code']] = $row['currency_rate'];
}

if(isset($_GET["do"])&&($_GET["do"]=="add_payment_notifications")){

	$index_number=$_GET['index'];
	$check_institution_account=selectOne('user',['index_number'=>$_GET['index']]);
	if($check_institution_account['type']=="Institution"){
	       $get_instituion_id=selectOne('institution_user',['index_number'=>$index_number]);
		   $owner=$get_instituion_id['institution'];
	       $index_number=$owner;
	}
	$current_year=date("Y");
	$current_month=date("F");
	$current_date=date("Y-m-d");
	$current_date2=date("Y-m-d H:i:s");
	
	$msg=0;
	
	$sql="INSERT INTO payment_notifications (index_number,year,month,date,_status) 
      	  VALUES ( '".$index_number."','".$current_year."','".$current_month."','".$current_date2."',1)";
	  
	 	if(mysqli_query($conn,$sql)){ 
			
			$last_id = $conn->insert_id;
			
			$sql1="INSERT INTO main_notifications(notification_id,_status,_isread,year,month,date) 
     	       	   VALUES ('".$last_id."','Payments',0,'".$current_year."','".$current_month."','".$current_date."')";
		    mysqli_query($conn,$sql1);
	  		$msg+=1;  
			//MSK-000143-3 The record has been successfully inserted into the database.
			
	  	}else{
		 	$msg+=2;  
		  	//MSK-000143-4 Connection problem. 
	  	}
	
	$res=array($msg);
	echo json_encode($res);//MSK-000143-U-13

}
if(isset($_GET['request_payment'])){
	//dd($_GET);
 $index=$_GET['index'];
 $page=$_GET['page'];
 $year=date("Y");
	$month1=date("F");
	$date2=date("Y-m-d H:i:s");
	$date=date("Y-m-d");
	$msg=0;
	$currency=$_GET['currency'];
	$type=$_GET['type'];
	if($type=="Teacher"){
		/*$total="select sum(commission_amount) as total
		from commission_logs 
		join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id 
		join subject on payment_logs.sub_category_type=subject.id 
		where subject.index_number='$index' and payment_logs.currency='$currency' and commission_logs.stakeholder='1' and payment_status='0'";
		$result_total=mysqli_query($conn,$total);
		$row_total=mysqli_fetch_assoc($result_total); 
		$total=$row_total['total'];*/
		// Query to fetch total commission, VAT, and affiliate commission
$total_sql = "SELECT 
SUM(commission_logs.commission_amount) AS total_commission,
SUM(commission_logs.commission_vat) AS total_vat,
SUM(commission_logs.affiliate_commission) AS total_affil_commission,
payment_logs.currency AS paid_currency,
ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency,
ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
FROM commission_logs
JOIN payment_logs ON commission_logs.transaction_id = payment_logs.transaction_id
JOIN subject ON payment_logs.sub_category_type = subject.id
WHERE subject.index_number = '$index' 
AND commission_logs.stakeholder = '1' 
AND commission_logs.payment_status = '0'
GROUP BY payment_logs.currency";

$result_total = mysqli_query($conn, $total_sql);
$total_earnings_converted = 0;

while ($row = mysqli_fetch_assoc($result_total)) {
// Sum of commission, VAT, and affiliate commission
$commission_amount = $row['total_commission'];
$vat_amount = $row['total_vat'];
$affiliate_commission = $row['total_affil_commission'];

// Currency and exchange rate data
$paid_currency = $row['paid_currency'];
$original_currency = $row['original_currency'];
$historical_rate = $row['historical_rate'] ?? 1;

// Convert to original currency if needed
if ($paid_currency !== $original_currency && $historical_rate > 0) {
$total_in_original = $commission_amount * $historical_rate;
$vat_in_original = $vat_amount * $historical_rate;
$affiliate_commission_in_original = $affiliate_commission * $historical_rate;
} else {
$total_in_original = $commission_amount;
$vat_in_original = $vat_amount;
$affiliate_commission_in_original = $affiliate_commission;
}

// Convert to selected session currency
if ($original_currency !== $selected_currency && isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
$total_converted = ($total_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
$vat_converted = ($vat_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
$affiliate_commission_converted = ($affiliate_commission_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
} else {
$total_converted = $total_in_original;
$vat_converted = $vat_in_original;
$affiliate_commission_converted = $affiliate_commission_in_original;
}

// Sum the final converted total earnings
$total_earnings_converted += $total_converted + $vat_converted + $affiliate_commission_converted;
$total=round($total_earnings_converted,2);
$row_total['total']=$total;
}

	}elseif($type=='Affiliator'){
		/*$total="select sum(commission_amount) as total
		from affiliations 
		join payment_logs on affiliations.transaction_id=payment_logs.transaction_id 
		join subject on payment_logs.sub_category_type=subject.id 
		where affiliations.affiliator_user='$index' and payment_logs.currency='$currency' and withdraw_status='open'";
		$result_total=mysqli_query($conn,$total);
		$row_total=mysqli_fetch_assoc($result_total); 
		$total=$row_total['total'];*/
		//dd($total);

// Fetch total commission amounts by currency
$total_sql = "SELECT 
                    SUM(affiliations.commission_amount) AS total_commission, 
                    payment_logs.currency AS paid_currency, 
                    ANY_VALUE(payment_logs.exchange_from_currency) AS original_currency, 
                    ANY_VALUE(payment_logs.exchange_rate) AS historical_rate
              FROM affiliations
              JOIN payment_logs ON affiliations.transaction_id = payment_logs.transaction_id
              JOIN subject ON payment_logs.sub_category_type = subject.id
              WHERE affiliations.affiliator_user = '$index' 
                AND affiliations.withdraw_status = 'open'
              GROUP BY payment_logs.currency";

$result_total = mysqli_query($conn, $total_sql);
$total_earnings_converted = 0;

while ($row = mysqli_fetch_assoc($result_total)) {
    $commission_amount = $row['total_commission'];
    $paid_currency = $row['paid_currency'];
    $original_currency = $row['original_currency'];
    $historical_rate = $row['historical_rate'] ?? 1;

    // Convert to original currency if needed
    if ($paid_currency !== $original_currency && $historical_rate > 0) {
        $total_in_original = $commission_amount * $historical_rate;
    } else {
        $total_in_original = $commission_amount;
    }

    // Convert to selected session currency
    if ($original_currency !== $selected_currency && isset($exchange_rates[$original_currency], $exchange_rates[$selected_currency])) {
        $total_converted = ($total_in_original / $exchange_rates[$original_currency]) * $exchange_rates[$selected_currency];
    } else {
        $total_converted = $total_in_original;
    }

    // Add to total earnings
    $total_earnings_converted += $total_converted;
	$total=round($total_earnings_converted,2);
	$row_total['total']=$total;
}
	}
	elseif($type=='Institution'){
		$check_institution_account=selectOne('user',['index_number'=>$_GET['index']]);
		if($check_institution_account['type']=="Institution"){
			   $get_instituion_id=selectOne('institution_user',['index_number'=>$index_number]);
			   $owner=$get_instituion_id['institution'];
			   $index=$owner;
		}
		$total="select sum(commission_amount) as total
		from commission_logs 
		join payment_logs on commission_logs.transaction_id=payment_logs.transaction_id 
		join venue on payment_logs.sub_category_type=venue.id 
		where venue.index_number='$index' and payment_logs.currency='$currency' and commission_logs.stakeholder='1' and payment_status='0'";
		$result_total=mysqli_query($conn,$total);
		$row_total=mysqli_fetch_assoc($result_total); 
		$total=$row_total['total'];
	}
	$ref=rand(100000,900000);
	$ref=date('d-m')."".$ref;
	$check_ref=selectOne('payment_notifications',['request_reference'=>$ref]);
	if(!empty($check_ref)){
		$ref1=rand(100000,900000);
		$ref1=date('d-m')."".$ref1;
		$ref=$ref1;
	$check_ref1=selectOne('payment_notifications',['request_reference'=>$ref1]);
	if(!empty($check_ref1)){
		$ref2=rand(100000,900000);
		$ref2=date('d-m')."".$ref2;
		$ref=$ref2;
	$check_ref2=selectOne('payment_notifications',['request_reference'=>$ref2]);
	if(!empty($check_ref2)){
		$ref3=rand(100000,900000);
		$ref3=date('d-m')."".$ref3;
		$ref=$ref3;
	$check_ref3=selectOne('payment_notifications',['request_reference'=>$ref3]);
	if(!empty($check_ref3)){
		$msg+=2; 
	}else{
		$sql="INSERT INTO payment_notifications (index_number,year,month,date,_status,request_type,request_reference,request_amount,currency) 
VALUES ( '".$index."','".$year."','".$month1."','".$date2."',0,'".$type."','".$ref."','".$total."','".$currency."')";

if(mysqli_query($conn,$sql)){
 $last_id = $conn->insert_id;
$get_user=selectOne('user',['index_number'=>$index]);
$user_type=$get_user['type'];
$actual_user_id=selectOne($user_type,['index_number'=>$index]);

$message="A payout request of $".$row_total['total']." was made by -".$index;
$sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','Payout-Request',0,'".$user_type."',0,'".$year."','".$month1."','".$date."')";
mysqli_query($conn,$sql1);
  $msg+=1;  
//MSK-000143-3 The record has been successfully inserted into the database.

}else{
 $msg+=2;  
  //MSK-000143-4 Connection problem. 
}
	}
	}else{
		$sql="INSERT INTO payment_notifications (index_number,year,month,date,_status,request_type,request_reference,request_amount,currency) 
VALUES ( '".$index."','".$year."','".$month1."','".$date2."',0,'".$type."','".$ref."','".$total."','".$currency."')";

if(mysqli_query($conn,$sql)){
 $last_id = $conn->insert_id;
$get_user=selectOne('user',['index_number'=>$index]);
$user_type=$get_user['type'];
$actual_user_id=selectOne($user_type,['index_number'=>$index]);

$message="A payout request of $".$row_total['total']." was made by -".$index;
$sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','Payout-Request',0,'".$user_type."',0,'".$year."','".$month1."','".$date."')";
mysqli_query($conn,$sql1);
  $msg+=1;  
//MSK-000143-3 The record has been successfully inserted into the database.

}else{
 $msg+=2;  
  //MSK-000143-4 Connection problem. 
}
	}
	}else{
		$sql="INSERT INTO payment_notifications (index_number,year,month,date,_status,request_type,request_reference,request_amount,currency) 
VALUES ( '".$index."','".$year."','".$month1."','".$date2."',0,'".$type."','".$ref."','".$total."','".$currency."')";

if(mysqli_query($conn,$sql)){
 $last_id = $conn->insert_id;
$get_user=selectOne('user',['index_number'=>$index]);
$user_type=$get_user['type'];
$actual_user_id=selectOne($user_type,['index_number'=>$index]);

$message="A payout request of $".$row_total['total']." was made by -".$index;
$sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','Payout-Request',0,'".$user_type."',0,'".$year."','".$month1."','".$date."')";
mysqli_query($conn,$sql1);
  $msg+=1;  
//MSK-000143-3 The record has been successfully inserted into the database.

}else{
 $msg+=2;  
  //MSK-000143-4 Connection problem. 
}
	}
	}else{
		$sql="INSERT INTO payment_notifications (index_number,year,month,date,_status,request_type,request_reference,request_amount,currency) 
VALUES ( '".$index."','".$year."','".$month1."','".$date2."',0,'".$type."','".$ref."','".$total."','".$currency."')";

if(mysqli_query($conn,$sql)){
 $last_id = $conn->insert_id;
$get_user=selectOne('user',['index_number'=>$index]);
$user_type=$get_user['type'];
$actual_user_id=selectOne($user_type,['index_number'=>$index]);

$message="A payout request of $".$row_total['total']." was made by -".$index;
$sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                        VALUES ('".$last_id."','".$message."','Payout-Request',0,'".$user_type."',0,'".$year."','".$month1."','".$date."')";
mysqli_query($conn,$sql1);
  $msg+=1;  
//MSK-000143-3 The record has been successfully inserted into the database.

}else{
 $msg+=2;  
  //MSK-000143-4 Connection problem. 
}
	}
$res=array($msg,$page);
		echo json_encode($res);//MSK-000128-Del
}

?>