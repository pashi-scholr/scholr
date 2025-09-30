<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php
	$pageTitle = 'company';
    include_once('../controller/config.php');
     include_once('head.php'); 
     $get_user=selectOne('user',['index_number'=>$_SESSION['index_number']]);
    if($get_user['type']=="Admin"){
     include_once('header_admin.php'); 
     include_once('sidebar.php'); 
    }
    elseif($get_user['type']=="Teacher"){
        include_once('header_teacher.php'); 
        include_once('sidebar2.php'); 
    }elseif($get_user['type']=="Student"){
        include_once('header_student.php'); 
        include_once('sidebar1.php'); 
    }
	elseif($get_user['type']=="Affiliator"){
        include_once('header_affiliator.php'); 
        include_once('sidebar4.php'); 
    }elseif($get_user['type']=="Institution"){
        include_once('header_institution.php'); 
        include_once('sidebar5.php'); 
    }elseif($get_user['type']=="Parents"){
        include_once('header_parents.php'); 
        include_once('sidebar3.php'); 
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
        <div class="col-sm-9 col-md-10">
        <section class="content-header">
    	<h1>
        	My Company
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Company</a></li>
    	</ol>
	</section>
          <div class="panel panel-success">
			<div class="panel-heading">
				<div class="panel-title">Company Information</div>
			
  <div class="panel-body">
  <div class="row">
  <div class="col-md-12">
	<form action="../index.php" method="POST" role="form">
    <?php $company=selectOne('company_details',['id'=>1]);?>
<div class="panel-group" id="accordion">
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#receiverdetails">
				Company Details</a>
			</h4>
		</div>
		<div id="receiverdetails" class="panel-collapse collapse in">
			<div class="panel-body">           
					<div class="form-group col-md-5">
						<label>Company Name:</label>						
						<input class="form-control input-sm" type="text" name="company_name" value="<?php if(isset($company)) {echo $company['company_name'];} ?>" placeholder="Company Name.." />
					</div>
					<div class="form-group col-md-5">
						<label>Street Address</label>
						<input class="form-control input-sm" type="text" name="street_address" value="<?php if(isset($company)) {echo $company['street_address'];} ?>" placeholder="Address.." required />
					</div>
                    <div class="form-group col-md-5">
						<label>City</label>
						<input class="form-control input-sm" type="text" name="city" value="<?php if(isset($company)) {echo $company['city'];} ?>" placeholder="City.." required />
					</div>
                    <div class="form-group col-md-5">
						<label>State</label>
						<input class="form-control input-sm" type="text" name="state" value="<?php if(isset($company)) {echo $company['state'];} ?>" placeholder="Sate..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Zip Code</label>
						<input class="form-control input-sm" type="text" name="zip_code" value="<?php if(isset($company)) {echo $company['zip_code'];} ?>" placeholder="Zip code..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Phone</label>
						<input class="form-control input-sm" type="text" name="phone" value="<?php if(isset($company)) {echo $company['phone'];} ?>" placeholder="Phone..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Email</label>
						<input class="form-control input-sm" type="email" name="email" value="<?php if(isset($company)) {echo $company['email'];} ?>" placeholder="Email..." required />
					</div>
			</div>
		</div>
	</div>
    <div class="panel-group" id="accordion">
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#senderdetails">
				VAT</a>
			</h4>
		</div>
		<div id="senderdetails" class="panel-collapse collapse in">
			<div class="panel-body">
            <div class="remittance-receiver-section">
            <div class="form-group col-md-5">
						<label>VAT Number</label>						
						<input class="form-control input-sm" type="text" name="vat_number" value="<?php if(isset($company)) {echo $company['vat_number'];} ?>" placeholder="Enter VAT Number..." />
					</div>
					<div class="form-group col-md-5">
						<label>Percentage VAT</label>						
						<input class="form-control input-sm" type="text" name="percentage_vat" value="<?php if(isset($company)) {echo $company['percentage_vat'];} ?>" placeholder="Enter VAT Percentange..." />
					</div>
<!--CLOSE RETRIEVE T1 HERE-->
					</div>
			</div>
		</div>
	</div>
<div class="">
<hr/>
<input type="hidden" name="do" value="add-company" />
<input type="hidden" name="id" value="<?php echo $company['id'];?>" />
		<a href="dashboard.php" type="button" name="" class="btn btn-default btn-sm">Cancel</a>
	<button type="submit" name="set_company" class="btn btn-primary btn-sm">Save</button>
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
			
			var myModal = $('#company_duplicate');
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