<?php
include_once('../controller/config.php');

$country=$_GET["country"];
$region=$_GET['region'];
$city=$_GET['city'];
$get_country=selectOne('countries_vat',['country_name'=>$region]);
if(empty($get_country)){
    $get_country=selectOne('countries_vat',['country_name'=>$country]);
    if(empty($get_country)){
        $get_country=selectOne('countries_vat',['country_name'=>$city]);
    }
}
if(!empty($get_country)){
    $vat_rate=$get_country['vat_rate'];
    $NotExempted=$get_country['vat_on_digital_education'];
}else{
    $vat_rate=0;
    $NotExempted='no';
}
$currency=$_COOKIE['selected_currency'];
$get_exchange_rate=selectOne('currency',['currency_code'=>$currency]);
$exchange_rate=$get_exchange_rate['currency_rate'];
$res=array($vat_rate,$NotExempted,$exchange_rate,$currency);
echo json_encode($res);//MSK-00106








