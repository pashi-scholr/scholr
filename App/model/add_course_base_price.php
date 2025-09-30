<?php 
include_once('controller/config.php');
if(isset($_POST["do"])&&$_POST['do']=="add-base_course_price-tier"){

	$data[]=$_POST['T1id'];
    $data[]=$_POST['T2id'];
    $data[]=$_POST['T3id'];
    $data[]=$_POST['T4id'];
    $data[]=$_POST['T5id'];
    //dd($data);
    $msg=0;
    if(!empty($data)){
        foreach($data as $id){
            $get_tier=selectOne('base_prices',['id'=>$id]);
            if(!empty($get_tier) && $get_tier['id']==1){
                if($get_tier['price_name']!=$_POST['price_name'] || $get_tier['minutes']!=$_POST['minutes'] || $get_tier['amount']!=$_POST['amount']){
                
                 $array=array('price_name'=>$_POST['price_name'],'minutes'=>$_POST['minutes'],'amount'=>$_POST['amount'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('base_prices',$id,$array);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==2){
                if($get_tier['price_name']!=$_POST['price_name2'] || $get_tier['minutes']!=$_POST['minutes2'] || $get_tier['amount']!=$_POST['amount2']){
                  
                 $array2=array('price_name'=>$_POST['price_name2'],'minutes'=>$_POST['minutes2'],'amount'=>$_POST['amount2'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('base_prices',$id,$array2);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==3){
                if($get_tier['price_name']!=$_POST['price_name3'] || $get_tier['minutes']!=$_POST['minutes3']  || $get_tier['amount']!=$_POST['amount3']){
                  
                 $array3=array('price_name'=>$_POST['price_name3'],'minutes'=>$_POST['minutes3'],'amount'=>$_POST['amount3'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('base_prices',$id,$array3);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==4){
                if($get_tier['price_name']!=$_POST['price_name4'] || $get_tier['minutes']!=$_POST['minutes4'] || $get_tier['amount']!=$_POST['amount4']){
               
                 $array4=array('price_name'=>$_POST['price_name4'],'minutes'=>$_POST['minutes4'],'amount'=>$_POST['amount4'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('base_prices',$id,$array4);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==5){
                if($get_tier['price_name']!=$_POST['price_name5'] || $get_tier['minutes']!=$_POST['minutes5']|| $get_tier['amount']!=$_POST['amount5']){
        
                 $array5=array('price_name'=>$_POST['price_name5'],'minutes'=>$_POST['minutes5'],'amount'=>$_POST['amount5'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('base_prices',$id,$array5);
                }
            }
           
           }
           $msg+=2;  
    }
    else{
        $msg+=3; 
    }
 
	header("Location: view/price_controllers.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}
?>