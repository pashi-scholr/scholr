<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add-company")){
  
    $msg=0;
    $id=$_POST['id'];
    unset($_POST['add-company']);
    unset($_POST['do']);
    unset($_POST['set_company']);
    //unset($_POST['created_at']);

            $company=selectOne('company_details',['id'=>$id]);
                //dd($company);
            if(!empty($company)){
              
                $id=$_POST['id'];
                 $array=array('email'=>$_POST['email'],'percentage_vat'=>$_POST['percentage_vat'],'company_name'=>$_POST['company_name'],'street_address'=>$_POST['street_address'],'city'=>$_POST['city'],'state'=>$_POST['state'],'zip_code'=>$_POST['zip_code'],'phone'=>$_POST['phone'],'vat_number'=>$_POST['vat_number']);
                // dd($array);
                  $update=update('company_details',$id,$array);
                 
                  $msg+=2; 
                }else{
                    //dd($_POST);//echeck if email already exist 
                    $check_existing_company=selectOne('company_details',['id'=>$id]);
                    if(empty($check_existing_company)){
                        unset($_POST['id']);
                       // dd($_POST);
                        $done=create('company_details',$_POST);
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
	header("Location: view/my_company.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}
?>