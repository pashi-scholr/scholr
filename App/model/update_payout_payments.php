<?php
include_once('controller/config.php');
 //dd($_POST);;
if(isset($_POST["do"])&&($_POST["do"]=="update_confirmed_payout")){
   $transaction_id=$_POST['transaction_id'];
   $check_if_tx_exists=selectOne('payment_logs',['transaction_id'=>$transaction_id]);
   if(empty($check_if_tx_exists)){
   // dd($_POST);
   $index=$_POST['index_number'];
   $page=$_POST['current_page'];
   $reference=$_POST['request_reference'];
   $requested_amount=$_POST['requested_amount'];
   $requested_date=$_POST['requested_date'];
   $currency=$_POST['currency'];
   $year=date("Y");
      $month1=date("F");
      $date=date("Y-m-d");
      $msg=0;
      $type=$_POST['requested_by'];
      $get_notification_id=selectOne('payment_notifications',['request_reference'=>$reference]);
$last_id=$get_notification_id['id'];
      if($type=="Teacher"){
        //tables affected payment_notifications
        //,affilitions
        //,payment_logs
        //,commission_logs
        //,main_notifications
//dd($currency);
        //close all payment notifications
        $sql1 = "update payment_notifications set _status='1' where request_reference='$reference' and index_number='$index' and request_amount='$requested_amount'";
		mysqli_query($conn,$sql1);
          

        //close all affiliations and commissions where date is equal or less than the requested payout action was made for confrimation this has to match the total money requested
        $sql2 = "update affiliations set withdraw_status='closed',payment_reference='$reference' where created_at <= '$requested_date' and affiliator_user='$index' and withdraw_status='open' and currency='$currency'";
		    mysqli_query($conn,$sql2);
      
        //close all payment commissions done before this request and update commission logs with the same id
        $payments_done="select * from payment_logs where category_type like '%$index' and created_at <= '$requested_date' and currency='$currency' and transaction_type='CREDITED'";
       // dd($payments_done);
        $result_payments_done=mysqli_query($conn,$payments_done);  
         // dd($result_payments_done);
        while($row_payments_done=mysqli_fetch_assoc($result_payments_done)){
            $txtn_id=$row_payments_done['transaction_id'];
           // dd($row_payments_done);
            $sql3 = "update commission_logs set payment_status='1' ,payment_reference='$reference' where created_at <= '$requested_date' and stakeholder='1' and payment_status='0' and transaction_id='$txtn_id'";
            mysqli_query($conn,$sql3);
           // dd($sql3); 
        }
        //insert a log in payment logs indicating a debit made from the account
        $array=array('type_of_payment'=>'Payout','transaction_id'=>$transaction_id,'amount'=>$requested_amount,'currency'=>$currency,'index_number'=>$index,'category_type'=>0,'sub_category_type'=>0,'transaction_status'=>'COMPLETED','created_at'=>$timestamp,'transaction_type'=>'DEBITED');
        $create_payment_log=create('payment_logs',data: $array);

      }elseif($type=='Affiliator'){
          //tables affected payment_notifications,affilitions,payment_logs,main_notifications
         $get_affiliations_total="select sum(commission_amount) as total
         from affiliations  where affiliator_user='$index' and created_at <= '$requested_date' and withdraw_status='open'";
         $result_total=mysqli_query($conn,$get_affiliations_total);
         $row_total=mysqli_fetch_assoc($result_total); 
         $total=$row_total['total'];
        // dd($total.''.$requested_amount);
         if($requested_amount==$total){
 //close all payment notifications
 $sql1 = "update payment_notifications set _status='1' where request_reference='$reference' and index_number='$index' and request_amount='$requested_amount'";
 mysqli_query($conn,$sql1);

  //close all affiliations and commissions where date is equal or less than the requested payout action was made for confrimation this has to match the total money requested
  $sql2 = "update affiliations set withdraw_status='closed',payment_reference='$reference' where created_at <= '$requested_date' and affiliator_user='$index' and withdraw_status='open' and currency='$currency'";
  mysqli_query($conn,$sql2);

   //insert a log in payment logs indicating a debit made from the account
   $array=array('type_of_payment'=>'Payout','transaction_id'=>$transaction_id,'amount'=>$requested_amount,'currency'=>$currency,'index_number'=>$index,'category_type'=>0,'sub_category_type'=>0,'transaction_status'=>'COMPLETED','created_at'=>$timestamp,'transaction_type'=>'DEBITED');
   $create_payment_log=create('payment_logs',data: $array);
         }
      
      }
      elseif($type=='Institution'){
         //tables affected payment_notifications
        //,payment_logs
        //,commission_logs
        //,main_notifications

        //close all payment notifications
        $sql1 = "update payment_notifications set _status='1' where request_reference='$reference' and index_number='$index' and request_amount='$requested_amount'";
		mysqli_query($conn,$sql1);
          

        //close all affiliations and commissions where date is equal or less than the requested payout action was made for confrimation this has to match the total money requested
        
        
        //close all payment commissions done before this request and update commission logs with the same id
        $payments_done="select * from payment_logs where category_type like '%$index' and created_at <= '$requested_date' and currency='$currency' and type_of_payment='Venue' and transaction_type='CREDITED' ";
        $result_payments_done=mysqli_query($conn,$payments_done);
        while($row_payments_done=mysqli_fetch_assoc($result_payments_done)){
            $txtn_id=$row_payments_done['transaction_id'];
            $sql3 = "update commission_logs set payment_status='1',payment_reference='$reference' where created_at <= '$requested_date' and stakeholder='1' and payment_status='0' and transaction_id='$txtn_id'";
            mysqli_query($conn,$sql3);
        }
        //insert a log in payment logs indicating a debit made from the account
        $array=array('type_of_payment'=>'Payout','transaction_id'=>$transaction_id,'amount'=>$requested_amount,'currency'=>$currency,'index_number'=>$index,'category_type'=>$reference,'sub_category_type'=>$reference,'transaction_status'=>'COMPLETED','created_at'=>$timestamp,'transaction_type'=>'DEBITED');
        $create_payment_log=create('payment_logs',data: $array);

      }

  if($create_payment_log){
  $get_user=selectOne('user',['index_number'=>$index]);
  $user_type=$get_user['type'];
  $actual_user_id=selectOne($user_type,['index_number'=>$index]);
  
  $message="Payment Confirmation of $".$requested_amount." was made by Sholr Pvt Ltd for request REFERENCE: ".$reference;
  $sql1="INSERT INTO main_notifications(notification_id,notification_msg,notification_type,notification_target,_status,_isread,year,month,date) 
                          VALUES ('".$last_id."','".$message."','Payment-Confirmation','".$index."','".$user_type."',0,'".$year."','".$month1."','".$date."')";
  mysqli_query($conn,$sql1);
    $msg+=1;  
  //MSK-000143-3 The record has been successfully inserted into the database.
  
  }else{
   $msg+=2;  
    //MSK-000143-4 Connection problem. 
  }
  $msg+=3;
}
  $res=array($msg,$page);
  header("Location:view/all_payments_payables.php?do=alert_from_payment_insert&msg=$msg");//MSK-000143-5
}

?>