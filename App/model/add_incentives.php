<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add-tier")){

	$data[]=$_POST['T1id'];
    $data[]=$_POST['T2id'];
    $data[]=$_POST['T3id'];
    $data[]=$_POST['T4id'];
    $data[]=$_POST['T5id'];
    //dd($data);
    $msg=0;
    if(!empty($data)){
        foreach($data as $id){
            $get_tier=selectOne('incentive_tiers',['id'=>$id]);
            if(!empty($get_tier) && $get_tier['id']==1){
                if($get_tier['tier_name']!=$_POST['tier_name'] || $get_tier['lessons_per_day']!=$_POST['lessons_per_day'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month'] || $get_tier['percentage_commission']!=$_POST['percentage_commission']){
                    $total_lessons=$_POST['lessons_per_day']*$_POST['days_of_the_week'];
                 $array=array('tier_name'=>$_POST['tier_name'],'lessons_per_day'=>$_POST['lessons_per_day'],'days_of_the_week'=>$_POST['days_of_the_week'],'days_of_the_month'=>$_POST['days_of_the_month'],'percentage_commission'=>$_POST['percentage_commission'],'created_at'=>$timestamp,'total_lessons'=>$total_lessons,'created_by'=>$_POST['index_number']);
                  $update=update('incentive_tiers',$id,$array);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==2){
                if($get_tier['tier_name']!=$_POST['tier_name2'] || $get_tier['lessons_per_day']!=$_POST['lessons_per_day2'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week2'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month2'] || $get_tier['percentage_commission']!=$_POST['percentage_commission2']){
                    $total_lessons2=$_POST['lessons_per_day2']*$_POST['days_of_the_week2'];
                 $array2=array('tier_name'=>$_POST['tier_name2'],'lessons_per_day'=>$_POST['lessons_per_day2'],'days_of_the_week'=>$_POST['days_of_the_week2'],'days_of_the_month'=>$_POST['days_of_the_month2'],'percentage_commission'=>$_POST['percentage_commission2'],'created_at'=>$timestamp,'total_lessons'=>$total_lessons2,'created_by'=>$_POST['index_number']);
                  $update=update('incentive_tiers',$id,$array2);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==3){
                if($get_tier['tier_name']!=$_POST['tier_name3'] || $get_tier['lessons_per_day']!=$_POST['lessons_per_day3'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week3'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month3'] || $get_tier['percentage_commission']!=$_POST['percentage_commission3']){
                    $total_lessons3=$_POST['lessons_per_day3']*$_POST['days_of_the_week3'];
                 $array3=array('tier_name'=>$_POST['tier_name3'],'lessons_per_day'=>$_POST['lessons_per_day3'],'days_of_the_week'=>$_POST['days_of_the_week3'],'days_of_the_month'=>$_POST['days_of_the_month3'],'percentage_commission'=>$_POST['percentage_commission3'],'created_at'=>$timestamp,'total_lessons'=>$total_lessons3,'created_by'=>$_POST['index_number']);
                  $update=update('incentive_tiers',$id,$array3);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==4){
                if($get_tier['tier_name']!=$_POST['tier_name4'] || $get_tier['lessons_per_day']!=$_POST['lessons_per_day4'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week4'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month4'] || $get_tier['percentage_commission']!=$_POST['percentage_commission4']){
                    $total_lessons4=$_POST['lessons_per_day4']*$_POST['days_of_the_week4'];
                 $array4=array('tier_name'=>$_POST['tier_name4'],'lessons_per_day'=>$_POST['lessons_per_day4'],'days_of_the_week'=>$_POST['days_of_the_week4'],'days_of_the_month'=>$_POST['days_of_the_month4'],'percentage_commission'=>$_POST['percentage_commission4'],'created_at'=>$timestamp,'total_lessons'=>$total_lessons4,'created_by'=>$_POST['index_number']);
                  $update=update('incentive_tiers',$id,$array4);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==5){
                if($get_tier['tier_name']!=$_POST['tier_name5'] || $get_tier['lessons_per_day']!=$_POST['lessons_per_day5'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week5'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month5'] || $get_tier['percentage_commission']!=$_POST['percentage_commission5']){
                    $total_lessons5=$_POST['lessons_per_day5']*$_POST['days_of_the_week5'];
                 $array5=array('tier_name'=>$_POST['tier_name5'],'lessons_per_day'=>$_POST['lessons_per_day5'],'days_of_the_week'=>$_POST['days_of_the_week5'],'days_of_the_month'=>$_POST['days_of_the_month5'],'percentage_commission'=>$_POST['percentage_commission5'],'created_at'=>$timestamp,'total_lessons'=>$total_lessons5,'created_by'=>$_POST['index_number']);
                  $update=update('incentive_tiers',$id,$array5);
                }
            }
           
           }
           $msg+=2;  
    }
    else{
        $msg+=3; 
    }
 
	header("Location: view/Incentives.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}
if(isset($_POST["do"])&&$_POST['do']=="add-affiliation-tier"){

	$data[]=$_POST['T1id'];
    $data[]=$_POST['T2id'];
    $data[]=$_POST['T3id'];
    $data[]=$_POST['T4id'];
    $data[]=$_POST['T5id'];
    //dd($data);
    $msg=0;
    if(!empty($data)){
        foreach($data as $id){
            $get_tier=selectOne('affiliate_tiers',['id'=>$id]);
            if(!empty($get_tier) && $get_tier['id']==1){
                if($get_tier['tier_name']!=$_POST['tier_name'] || $get_tier['total_students']!=$_POST['total_students'] || $get_tier['percentage_commission']!=$_POST['percentage_commission']){
                
                 $array=array('tier_name'=>$_POST['tier_name'],'total_students'=>$_POST['total_students'],'percentage_commission'=>$_POST['percentage_commission'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('affiliate_tiers',$id,$array);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==2){
                if($get_tier['tier_name']!=$_POST['tier_name2'] || $get_tier['total_students']!=$_POST['total_students2'] || $get_tier['days_of_the_week']!=$_POST['days_of_the_week2'] || $get_tier['days_of_the_month']!=$_POST['days_of_the_month2'] || $get_tier['percentage_commission']!=$_POST['percentage_commission2']){
                  
                 $array2=array('tier_name'=>$_POST['tier_name2'],'total_students'=>$_POST['total_students2'],'percentage_commission'=>$_POST['percentage_commission2'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('affiliate_tiers',$id,$array2);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==3){
                if($get_tier['tier_name']!=$_POST['tier_name3'] || $get_tier['total_students']!=$_POST['total_students3']  || $get_tier['percentage_commission']!=$_POST['percentage_commission3']){
                  
                 $array3=array('tier_name'=>$_POST['tier_name3'],'total_students'=>$_POST['total_students3'],'percentage_commission'=>$_POST['percentage_commission3'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('affiliate_tiers',$id,$array3);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==4){
                if($get_tier['tier_name']!=$_POST['tier_name4'] || $get_tier['total_students']!=$_POST['total_students4'] || $get_tier['percentage_commission']!=$_POST['percentage_commission4']){
               
                 $array4=array('tier_name'=>$_POST['tier_name4'],'total_students'=>$_POST['total_students4'],'percentage_commission'=>$_POST['percentage_commission4'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('affiliate_tiers',$id,$array4);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==5){
                if($get_tier['tier_name']!=$_POST['tier_name5'] || $get_tier['total_students']!=$_POST['total_students5']|| $get_tier['percentage_commission']!=$_POST['percentage_commission5']){
        
                 $array5=array('tier_name'=>$_POST['tier_name5'],'total_students'=>$_POST['total_students5'],'percentage_commission'=>$_POST['percentage_commission5'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('affiliate_tiers',$id,$array5);
                }
            }
           
           }
           $msg+=2;  
    }
    else{
        $msg+=3; 
    }
 
	header("Location: view/affiliations.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}