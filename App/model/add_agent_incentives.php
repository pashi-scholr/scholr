<?php
include_once('controller/config.php');
if(isset($_POST["do"])&&($_POST["do"]=="add-agent-tier")){

	$data[]=$_POST['T1id'];
    $data[]=$_POST['T2id'];
    $data[]=$_POST['T3id'];
    $data[]=$_POST['T4id'];
    $data[]=$_POST['T5id'];
    $data[]=$_POST['T6id'];
    $data[]=$_POST['T7id'];
    $data[]=$_POST['T8id'];
    $data[]=$_POST['T9id'];
    $data[]=$_POST['T10id'];
    //dd($data); 
    $msg=0;
    if(!empty($data)){
        foreach($data as $id){
            $get_tier=selectOne('agent_tiers',['id'=>$id]);
            if(!empty($get_tier) && $get_tier['id']==1){
                if($get_tier['tier_name']!=$_POST['tier_name'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons'] || $get_tier['cumulative_sign_ups']!=$_POST['cumulative_sign_ups'] || $get_tier['commission_rate']!=$_POST['commission_rate']){
                    $total_lessons=$_POST['annual_sign_ups']*$_POST['monthly_lessons'];
                 $array=array('tier_name'=>$_POST['tier_name'],'annual_sign_ups'=>$_POST['annual_sign_ups'],'monthly_lessons'=>$_POST['monthly_lessons'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups'],'commission_rate'=>$_POST['commission_rate'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==2){
                if($get_tier['tier_name']!=$_POST['tier_name2'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups2'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons2'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups2'] || $get_tier['commission_rate']!=$_POST['commission_rate2']){
                    $total_lessons2=$_POST['annual_sign_ups2']*$_POST['monthly_lessons2'];
                 $array2=array('tier_name'=>$_POST['tier_name2'],'annual_sign_ups'=>$_POST['annual_sign_ups2'],'monthly_lessons'=>$_POST['monthly_lessons2'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups2'],'commission_rate'=>$_POST['commission_rate2'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array2);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==3){
                if($get_tier['tier_name']!=$_POST['tier_name3'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups3'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons3'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups3'] || $get_tier['commission_rate']!=$_POST['commission_rate3']){
                    $total_lessons3=$_POST['annual_sign_ups3']*$_POST['monthly_lessons3'];
                 $array3=array('tier_name'=>$_POST['tier_name3'],'annual_sign_ups'=>$_POST['annual_sign_ups3'],'monthly_lessons'=>$_POST['monthly_lessons3'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups3'],'commission_rate'=>$_POST['commission_rate3'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array3);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==4){
                if($get_tier['tier_name']!=$_POST['tier_name4'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups4'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons4'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups4'] || $get_tier['commission_rate']!=$_POST['commission_rate4']){
                    $total_lessons4=$_POST['annual_sign_ups4']*$_POST['monthly_lessons4'];
                 $array4=array('tier_name'=>$_POST['tier_name4'],'annual_sign_ups'=>$_POST['annual_sign_ups4'],'monthly_lessons'=>$_POST['monthly_lessons4'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups4'],'commission_rate'=>$_POST['commission_rate4'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array4);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==5){
                if($get_tier['tier_name']!=$_POST['tier_name5'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups5'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons5'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups5'] || $get_tier['commission_rate']!=$_POST['commission_rate5']){
                    $total_lessons5=$_POST['annual_sign_ups5']*$_POST['monthly_lessons5'];
                 $array5=array('tier_name'=>$_POST['tier_name5'],'annual_sign_ups'=>$_POST['annual_sign_ups5'],'monthly_lessons'=>$_POST['monthly_lessons5'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups5'],'commission_rate'=>$_POST['commission_rate5'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array5);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==6){
                if($get_tier['tier_name']!=$_POST['tier_name6'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups6'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons6'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups66'] || $get_tier['commission_rate']!=$_POST['commission_rate6']){
                    $total_lessons6=$_POST['annual_sign_ups6']*$_POST['monthly_lessons6'];
                 $array6=array('tier_name'=>$_POST['tier_name6'],'annual_sign_ups'=>$_POST['annual_sign_ups6'],'monthly_lessons'=>$_POST['monthly_lessons6'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups6'],'commission_rate'=>$_POST['commission_rate6'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array6);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==7){
                if($get_tier['tier_name']!=$_POST['tier_name7'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups7'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons7'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups7'] || $get_tier['commission_rate']!=$_POST['commission_rate7']){
                    $total_lessons7=$_POST['annual_sign_ups7']*$_POST['monthly_lessons7'];
                 $array7=array('tier_name'=>$_POST['tier_name7'],'annual_sign_ups'=>$_POST['annual_sign_ups7'],'monthly_lessons'=>$_POST['monthly_lessons7'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups7'],'commission_rate'=>$_POST['commission_rate7'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array7);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==8){
                if($get_tier['tier_name']!=$_POST['tier_name8'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups8'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons8'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups8'] || $get_tier['commission_rate']!=$_POST['commission_rate8']){
                    $total_lessons8=$_POST['annual_sign_ups8']*$_POST['monthly_lessons8'];
                 $array8=array('tier_name'=>$_POST['tier_name8'],'annual_sign_ups'=>$_POST['annual_sign_ups8'],'monthly_lessons'=>$_POST['monthly_lessons8'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups8'],'commission_rate'=>$_POST['commission_rate8'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array8);
                }
            }
            elseif(!empty($get_tier) && $get_tier['id']==9){
                if($get_tier['tier_name']!=$_POST['tier_name9'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups9'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons9'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups9'] || $get_tier['commission_rate']!=$_POST['commission_rate9']){
                    $total_lessons9=$_POST['annual_sign_ups9']*$_POST['monthly_lessons9'];
                 $array9=array('tier_name'=>$_POST['tier_name9'],'annual_sign_ups'=>$_POST['annual_sign_ups9'],'monthly_lessons'=>$_POST['monthly_lessons9'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups9'],'commission_rate'=>$_POST['commission_rate9'],'created_at'=>$timestamp,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array9);
                }
            }

            elseif(!empty($get_tier) && $get_tier['id']==10){
                if($get_tier['tier_name']!=$_POST['tier_name10'] || $get_tier['annual_sign_ups']!=$_POST['annual_sign_ups10'] || $get_tier['monthly_lessons']!=$_POST['monthly_lessons10'] || $get_tier['cumulative_sign_ups6']!=$_POST['cumulative_sign_ups10'] || $get_tier['commission_rate']!=$_POST['commission_rate10']){
                    $total_lessons10=$_POST['annual_sign_ups10']*$_POST['monthly_lessons10'];
                 $array10=array('tier_name'=>$_POST['tier_name10'],'annual_sign_ups'=>$_POST['annual_sign_ups10'],'monthly_lessons'=>$_POST['monthly_lessons10'],'cumulative_sign_ups'=>$_POST['cumulative_sign_ups10'],'commission_rate'=>$_POST['commission_rate10'],'created_at'=>$timestamp0,'created_by'=>$_POST['index_number']);
                  $update=update('agent_tiers',$id,$array10);
                }
            }
           
           }
           $msg+=2;  
    }
    else{
        $msg+=3; 
    }
 
	header("Location: view/agent.php?do=alert_from_insert&msg=$msg");//MSK-000143-9
}