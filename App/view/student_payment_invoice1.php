<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php include_once("../controller/config.php");?>
	<!--MSK-000136-->
	<div class="modal msk-fade" id="modalINV1" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog"><!--modal-dialog -->  
			<div class="container col-lg-12 "><!--modal-content --> 
      			<div class="row">
          			<div class="panel panel-info"><!--panel -->
                    	<div class="msk-heading">
                    	<button type="button" onClick="scrollDown()" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>	
                        <br>
                        </div>
            			<div class="panel-body"><!--panel-body -->
                        	<div class="row " id="msk12345">
                            	<div class="col-xs-5">
                                	<div class="div-logo">
                                    	<img class="logo" src="../uploads/scholr_logo.png">
                                    </div>
                                </div>
                                <div class="col-xs-4 class-email text-right">
                                	<div class="class-address">
                                    	<?php echo $company_details['street_address']?><br>
									    <?php echo $company_details['city']?>
                                    </div>
                                    	Email: <?php echo $company_details['email']?><br>
                                        Phone: <?php echo $company_details['phone']?> <br> 
                                </div>
                        	</div>
                            <div class="row ">
                                <div class="col-xs-5">
                                   <h4>INVOICE TO:</h4>
                                    <div class="student-address">
<?php
$index=$_GET['index'];
$desc=$_GET['desc'];
$monthly_fee=$_GET['paid'];
$year=$_GET['year'];
$month=$_GET['month'];
$date=$_GET['date'];
$inv_number=$_GET['invoice_number'];
//$date2=$year."-".$month."-".$date;
$date2=$date;
$admission_fee=0;
$desc=str_replace('-', ',', $desc);
$monthly_fee = number_format($monthly_fee, 2, '.', '');

$sql="select * from student where index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$sql1="select * from student_payment_history where index_number='$index' and year='$year' and date='$date2' and invoice_number='$inv_number'";
$result1=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($result1);
$inv_number=$row1['invoice_number'];
$get_currency=selectOne('payment_logs',['transaction_id'=>$inv_number]);
$currency_used=$get_currency['currency'];

$total=$monthly_fee;
$total = number_format($total, 2, '.', '');
$sub_total=number_format($row1['subtotal'], 2, '.', '');
$vat=$total-$sub_total;
$vat=number_format($vat, 2, '.', '');
?>                                    
                                  <span class="std-name"><?php echo $name; ?></span><br>
                                  <?php echo $row['address']; ?>,<br>
									    
                                    </div>
                                </div>
                                <div class="col-xs-5 col-xs-offset-2 text-right msk-t">
                                	<br>
                                    
                                	<h3>INVOICE - #<?php echo $inv_number; ?></h3>
                                    <div class="text-right">
                                    	Year: <?php echo $year; ?><br>
                                        Month: <?php echo $month; ?><br>
                                    	Date: <?php echo $date; ?>
                                    </div>                                
                                </div>
      						</div> <!-- / end client details section -->
                             <table class="table table-bordered">
                                <thead>
                                    <th class="col-md-1">ID</th>
                                    <th class="col-md-1">Description</th>
                                    <th class="col-md-1">Month</th>
                                    <th class="col-md-1">Date</th>
                                    <th class="col-md-1">Amount($)</th>
                                </thead>
								<tbody>
                                	<!--<tr id="tr_adm_fee">
                                    	<td>1</td>
                                       	<td>Admission Fee</td>
                                        <td>$</td>
                                        <td></td>
                                        <td></td>
                                    </tr>-->
                                    <tr>
                                    	<td id="td_monthly_fee_count"> 1</td>
                                       	<td id="td_monthly_fee_desc"><?php echo $desc; ?></td>
                                        <td><?php echo $month; ?></td>
                                        <td><?php echo $date; ?></td>
                                        <td class="text-right"><?php echo $currency_used." "?><?php echo $sub_total; ?></td>
                                    </tr>
                 				</tbody>
                          	</table> 
                             <div class="row">
                                <div class="col-xs-1 text-right pdetail1">
                                      <strong>
                                        <!--<span id="spanaFee"><?php //echo $admission_fee; ?><?php echo $currency_used." "?>/span> -->
                                        <span id="spanmFee"><?php echo $vat; ?><?php echo $currency_used." "?></span> <br>
										<span id="spanTotal"><?php echo $total; ?><?php echo $currency_used." "?></span> <br>
                                        <span id="spanPaid"><?php echo $total; ?><?php echo $currency_used." "?></span> <br>
                                      </strong>
  								</div>
                                <div class="col-xs-3 text-right pdetail2">
    								<p>
                                      <strong>
                                        <!--<span id="spanaFee1">Admission Fee :</span>-->
                                        VAT:<br>
										Total :<br>
                                        Paid :<br>
                                      </strong>
                                    </p>
  								</div>
							</div>
                            <div class="col-xs-6 col-xs-offset-2 text-right">
                            	<h1 id="h1">Thank You!</h1>
                            </div>
                  		</div><!--/.panel-body -->
                        <div class="panel-footer inv-footer text-right" id="msk123456">
                        	<button type="button" class="btn btn-success btn-md"  id="" onClick="window.print()">
                            	<span class="glyphicon glyphicon-print"></span> Print<!--MSK-000137--> 
                            </button>
             			</div>
                	</div><!--/. panel--> 
                </div><!--/.row --> 
            </div><!--/.modal-content -->
        </div><!--/.modal-dialog -->
    </div><!--/.modal -->