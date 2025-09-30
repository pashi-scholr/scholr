<?php
ob_start();
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add-billing")){
    $msg=0;
    $id=$_POST['id'];
    unset($_POST['add-billing']);
    unset($_POST['do']);
    unset($_POST['set_billing']);
    $user_index=$_POST['index_number'];
    $_POST['created_at']=$timestamp;
 $check_institution_billing=selectOne('user',['index_number'=>$_POST['index_number']]);
 if($check_institution_billing['type']=="Institution"){
    $get_instituion_id=selectOne('institution_user',['index_number'=>$_POST['index_number']]);
		$owner=$get_instituion_id['institution'];
        $_POST['index_number']=$owner;
  
 }
            $billing=selectOne('billing_details',['id'=>$id]);
                //dd($billing);
            if(!empty($billing)){
               // dd($_POST);
                $id=$_POST['id'];
                 $array=array('email'=>$_POST['email'],'card_number'=>$_POST['card_number'],'cvc'=>$_POST['cvc'],'last_name'=>$_POST['last_name'],'first_name'=>$_POST['first_name'],'created_at'=>$timestamp,'street_address'=>$_POST['street_address'],'city'=>$_POST['city'],'state'=>$_POST['state'],'zip_code'=>$_POST['zip_code'],'phone'=>$_POST['phone'],'prefered_currency'=>$_POST['prefered_currency'],'bank_name'=>$_POST['bank_name']);
                  $update=update('billing_details',$id,$array);
                  $msg+=2; 
                }else{
                    //dd($_POST);//echeck if email already exist 
                    $check_existing_billing=selectOne('billing_details',['card_number'=>$_POST['card_number'],'cvc'=>$_POST['cvc']]);
                    if(empty($check_existing_billing)){
                     //   $_POST['index_number']=$user_index;
                        $get_user=selectOne('user',['index_number'=>$user_index]);
                        $_POST['user_type']=$get_user['type'];
                        $_POST['user_id']=$get_user['id'];
                        unset($_POST['id']);
                       
                       // dd($_POST);
                        $done=create('billing_details',$_POST);
                        if($done){
                            $msg+=2; 
                        }else{
                            $msg+=3; 
                        }
                    }
                    else{
                        $msg+=4;   
                    }
                }        
	header("Location: view/billing.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}
ob_end_flush();
?>