<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php
	$pageTitle = 'Billing';
    include_once('../controller/config.php');
     include_once('head.php'); 
     $get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
    if($get_user['type']=="Admin"){
     include_once('header_admin.php'); 
     include_once('sidebar.php'); 
	 $dashboard='dashboard.php';
    }
    elseif($get_user['type']=="Teacher"){
        include_once('header_teacher.php'); 
        include_once('sidebar2.php'); 
		$dashboard='dashboard2.php';
    }elseif($get_user['type']=="Student"){
        include_once('header_student.php'); 
        include_once('sidebar1.php'); 
		$dashboard='dashboard1.php';
    }
	elseif($get_user['type']=="Affiliator"){
        include_once('header_affiliator.php'); 
        include_once('sidebar4.php'); 
		$dashboard='dashboard4.php';
    }elseif($get_user['type']=="Institution"){
        include_once('header_institution.php'); 
        include_once('sidebar5.php');
		$dashboard='dashboard5.php'; 
    }elseif($get_user['type']=="Parents"){
        include_once('header_parents.php'); 
        include_once('sidebar3.php'); 
		$dashboard='dashboard3.php';
    }?>
    <?php include_once('alert.php'); ?>
    
<style>

body { 
	overflow-y:scroll;
}
.msk-scroll{
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}

.set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}
.modal-content1 {
   position: absolute;
   left: 25%; 
}

@media only screen and (max-width: 500px) {
	
	.modal-content1 {
		
	 	width:100%;
	  	position: static;
		
	}

}

.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s

}


/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

</style>

<div class="content-wrapper">
						<!-- Tour Modal -->
<div class="modal fade" id="affiliatorTourModal" tabindex="-1" role="dialog" aria-labelledby="affiliatorTourModalLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="affiliatorTourModalLabel">🎓 Billing Tour</h4>
      </div>
      <div class="modal-body">
        would you like a quick tour of how to edit your Bank account details?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"style="border-radius:50px;">No thanks</button>
        <button type="button" class="btn btn-primary" id="startAffiliatorTour"style="border-radius:50px;">
  Start Tour</button>
      </div>
    </div>
  </div>
</div>
        <div class="col-sm-9 col-md-10">
        <section class="content-header">
    	<h1>
        	My Account
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Accounts</a></li>
    	</ol>
	</section>
          <div class="panel panel-success">
			<div class="panel-heading">
				<div class="panel-title">Bank Account Information</div>
			
  <div class="panel-body" id="add-bank-info">
  <div class="row">
  <div class="col-md-12">
	<form action="../index.php" method="POST" role="form">

<div class="panel-group" id="accordion">
	<div class="panel panel-default">
		<div class="panel-heading">
			<p style="color:white;"><strong>Please ensure your bank details are correct and up to date , failure to do so will result in delayed and / or non payment.</strong></p>
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#senderdetails">
				1.Account Details</a>
			</h4>
		</div>
		<div id="senderdetails" class="panel-collapse collapse in">
			<div class="panel-body">
            <div class="remittance-receiver-section">

            <?php  
			if($get_user['type']=="Institution"){
				$get_instituion_id=selectOne('institution_user',['index_number'=>$_SESSION['index_number']]);
				$owner=$get_instituion_id['institution'];
				$billing=selectOne('billing_details',['index_number'=>$owner]);
			}else{
				$billing=selectOne('billing_details',['index_number'=>$_SESSION['index_number']]);
			}
			?><div class="form-group col-md-5">
						<label>Bank Name:</label>						
						<input class="form-control input-sm" type="text" name="bank_name" value="<?php if(isset($billing)) {echo $billing['bank_name'];} ?>" placeholder="Enter bank name..." required />
					</div>
					<div class="form-group col-md-5">
						<label>Account Number:</label>						
						<input class="form-control input-sm" type="text" name="card_number" value="<?php if(isset($billing)) {echo $billing['card_number'];} ?>" placeholder="Enter account number..." required />
					</div>
					<div class="form-group col-md-5">
						<label>Swift Code</label>
						<input class="form-control input-sm" type="text" name="cvc" value="<?php if(isset($billing)) {echo $billing['cvc'];} ?>" placeholder="Enter swift code..."  required/>
					</div>
					<div class="form-group col-md-5" id="divCurrency">
                      			<label for="">Currency</label>
                      			<select name="prefered_currency" class="form-control input-sm" id="currency" placeholder="Select Currency Type" required>
									<?php if(empty($billing['prefered_currency'])){?>
                                  <option value="">Select Currency Type</option>
								  <?php }else{?>
									<option value="<?php echo $billing['prefered_currency']; ?>"><?php echo $billing['prefered_currency']; ?></option>
									<?php }?>
                                  <?php $currency=selectAll('currency');
								 foreach($currency as $c){
									echo "<option value=".$c['currency_code'].">".$c['currency_code']."</option>";
								 } 
								  ?>
                                </select>
                    		</div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#receiverdetails">
				2.Address Details</a>
			</h4>
		</div>
		<div id="receiverdetails" class="panel-collapse collapse in">
			<div class="panel-body">           
					<div class="form-group col-md-5">
						<label>First Name:</label>						
						<input class="form-control input-sm" type="text" name="first_name" value="<?php if(isset($billing)) {echo $billing['first_name'];} ?>" placeholder="First Name.."  required/>
					</div>
					<div class="form-group col-md-5">
						<label>Last Name:</label>
						<input class="form-control input-sm" type="text" name="last_name" value="<?php if(isset($billing)) {echo $billing['last_name'];} ?>" placeholder="Last Name.."  required/>
					</div>
					<div class="form-group col-md-5">
						<label>Street Address</label>
						<input class="form-control input-sm" type="text" name="street_address" value="<?php if(isset($billing)) {echo $billing['street_address'];} ?>" placeholder="Address.." required />
					</div>
                    <div class="form-group col-md-5">
						<label>City</label>
						<input class="form-control input-sm" type="text" name="city" value="<?php if(isset($billing)) {echo $billing['city'];} ?>" placeholder="City.." required />
					</div>
                    <div class="form-group col-md-5">
						<label>State</label>
						<input class="form-control input-sm" type="text" name="state" value="<?php if(isset($billing)) {echo $billing['state'];} ?>" placeholder="State..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Zip Code</label>
						<input class="form-control input-sm" type="text" name="zip_code" value="<?php if(isset($billing)) {echo $billing['zip_code'];} ?>" placeholder="Zip code..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Phone</label>
						<input class="form-control input-sm" type="text" name="phone" value="<?php if(isset($billing)) {echo $billing['phone'];} ?>" placeholder="Phone..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Email</label>
						<input class="form-control input-sm" type="email" name="email" value="<?php if(isset($billing)) {echo $billing['email'];} ?>" placeholder="Email..." required />
					</div>
			</div>
		</div>
	</div>
<div class="">
<hr/>
<input type="hidden" name="do" value="add-billing" />
<input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number'];?>" />
<input type="hidden" name="id" value="<?php echo $billing['id'];?>" />
		<a href="<?php echo $dashboard; ?>" class="btn btn-default btn-sm">Cancel</a>
	<button type="submit" name="set_billing" class="btn btn-primary btn-sm" id="save-bank-info">Save</button>
</div>
</form>

</div>
</div>
</div>
          </div>
        </div>
        </div>    
        </div> 
        <?php
if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
//MSK-000143-6-PHP-JS-INSERT
	
	$msg=$_GET['msg'];

	if($msg==4){
		echo"
			<script>
			
			var myModal = $('#billing_duplicate');
			myModal.modal('show');
			
    		
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
				
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
}
?>	 	   
        <?php //include('footer.php'); ?>