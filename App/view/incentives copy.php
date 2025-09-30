<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php
	$pageTitle = 'Incentives';
    include('head.php');
	include('header_admin.php');
     include_once('sidebar.php');
?>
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
        	Incentives
        	<small>Preview</small>
        </h1>
        <ol class="breadcrumb">
        	<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Incentives</a></li>
    	</ol>
	</section>
          <div class="panel panel-success">
			<div class="panel-heading">
				<div class="panel-title">Incentives</div>

				
	<section class="content">
  <div class="panel-body">
  <div class="row">
  <div class="col-md-12">
	<form action="../index.php" method="POST" role="form">

<div class="panel-group" id="accordion">
	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#senderdetails">
				T1.Details</a>
			</h4>
		</div>
		<div id="senderdetails" class="panel-collapse collapse in">
			<div class="panel-body">
            <div class="remittance-receiver-section">
            <?php $get_tier1=selectOne('incentive_tiers',['id'=>1]);?>
					<div class="form-group col-md-5">
						<label>Tier Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T1id" value="<?php if(isset($get_tier1)) {echo $get_tier1['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="tier_name" value="<?php if(isset($get_tier1)) {echo $get_tier1['tier_name'];} ?>" placeholder="Tier Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>#Lessons/Day:</label>
						<input class="form-control input-sm" type="text" name="lessons_per_day" value="<?php if(isset($get_tier1)) {echo $get_tier1['lessons_per_day'];} ?>" placeholder="Number of Lessons Per Day..."  />
					</div>
					<div class="form-group col-md-5">
						<label>#Days/Week:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_week" value="<?php if(isset($get_tier1)) {echo $get_tier1['days_of_the_week'];} ?>" placeholder="Number of Days Per Week..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>#/Month:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_month" value="<?php if(isset($get_tier1)) {echo $get_tier1['days_of_the_month'];} ?>" placeholder="Number of Months..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Percentage Commission:</label>
						<input class="form-control input-sm" type="text" name="percentage_commission" value="<?php if(isset($get_tier1)) {echo $get_tier1['percentage_commission'];} ?>" placeholder="Commission..." required />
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
				T2.Details</a>
			</h4>
		</div>
		<div id="receiverdetails" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                    <?php $get_tier2=selectOne('incentive_tiers',['id'=>2]);?>
					<div class="form-group col-md-5">
						<label>Tier Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T2id" value="<?php if(isset($get_tier2)) {echo $get_tier2['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="tier_name2" value="<?php if(isset($get_tier2)) {echo $get_tier2['tier_name'];} ?>" placeholder="Tier Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>#Lessons/Day:</label>
						<input class="form-control input-sm" type="text" name="lessons_per_day2" value="<?php if(isset($get_tier2)) {echo $get_tier2['lessons_per_day'];} ?>" placeholder="Number of Lessons Per Day..."  />
					</div>
					<div class="form-group col-md-5">
						<label>#Days/Week:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_week2" value="<?php if(isset($get_tier2)) {echo $get_tier2['days_of_the_week'];} ?>" placeholder="Number of Days Per Week..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>#/Month:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_month2" value="<?php if(isset($get_tier2)) {echo $get_tier2['days_of_the_month'];} ?>" placeholder="Number of Months..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Percentage Commission:</label>
						<input class="form-control input-sm" type="text" name="percentage_commission2" value="<?php if(isset($get_tier2)) {echo $get_tier2['percentage_commission'];} ?>" placeholder="Commission..." required />
					</div>
<!--CLOSE RETRIEVE T2 HERE-->
					</div>
			</div>
		</div>
	</div>

	<div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#transactiondetails">
				T3.Details</a>
			</h4>
		</div>
		<div id="transactiondetails" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier3=selectOne('incentive_tiers',['id'=>3]);?>
					<div class="form-group col-md-5">
						<label>Tier Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T3id" value="<?php if(isset($get_tier3)) {echo $get_tier3['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="tier_name3" value="<?php if(isset($get_tier3)) {echo $get_tier3['tier_name'];} ?>" placeholder="Tier Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>#Lessons/Day:</label>
						<input class="form-control input-sm" type="text" name="lessons_per_day3" value="<?php if(isset($get_tier3)) {echo $get_tier3['lessons_per_day'];} ?>" placeholder="Number of Lessons Per Day..."  />
					</div>
					<div class="form-group col-md-5">
						<label>#Days/Week:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_week3" value="<?php if(isset($get_tier3)) {echo $get_tier3['days_of_the_week'];} ?>" placeholder="Number of Days Per Week..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>#/Month:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_month3" value="<?php if(isset($get_tier3)) {echo $get_tier3['days_of_the_month'];} ?>" placeholder="Number of Months..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Percentage Commission:</label>
						<input class="form-control input-sm" type="text" name="percentage_commission3" value="<?php if(isset($get_tier3)) {echo $get_tier3['percentage_commission'];} ?>" placeholder="Commission..." required />
					</div>
					</div>
			</div>
		</div>
	</div>


    <div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#T4Details">
				T4.Details</a>
			</h4>
		</div>
		<div id="T4Details" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier4=selectOne('incentive_tiers',['id'=>4]);?>
					<div class="form-group col-md-5">
						<label>Tier Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T4id" value="<?php if(isset($get_tier4)) {echo $get_tier4['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="tier_name4" value="<?php if(isset($get_tier4)) {echo $get_tier4['tier_name'];} ?>" placeholder="Tier Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>#Lessons/Day:</label>
						<input class="form-control input-sm" type="text" name="lessons_per_day4" value="<?php if(isset($get_tier4)) {echo $get_tier4['lessons_per_day'];} ?>" placeholder="Number of Lessons Per Day..."  />
					</div>
					<div class="form-group col-md-5">
						<label>#Days/Week:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_week4" value="<?php if(isset($get_tier4)) {echo $get_tier4['days_of_the_week'];} ?>" placeholder="Number of Days Per Week..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>#/Month:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_month4" value="<?php if(isset($get_tier4)) {echo $get_tier4['days_of_the_month'];} ?>" placeholder="Number of Months..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Percentage Commission:</label>
						<input class="form-control input-sm" type="text" name="percentage_commission4" value="<?php if(isset($get_tier4)) {echo $get_tier4['percentage_commission'];} ?>" placeholder="Commission..." required />
					</div>
					</div>
			</div>
		</div>
	</div>


    <div class="panel panel-default">
		<div class="panel-heading">
			<h4 class="panel-title">
				<a data-toggle="collapse" data-parent="#accordion" href="#T5Details">
				T5.Details</a>
			</h4>
		</div>
		<div id="T5Details" class="panel-collapse collapse">
			<div class="panel-body">
				<div class="remittance-receiver-section">
                <?php $get_tier5=selectOne('incentive_tiers',['id'=>5]);?>
					<div class="form-group col-md-5">
						<label>Tier Name:</label>						
						<input class="form-control input-sm" type="hidden" name="T5id" value="<?php if(isset($get_tier5)) {echo $get_tier5['id'];} ?>" />
						<input class="form-control input-sm" type="text" name="tier_name5" value="<?php if(isset($get_tier5)) {echo $get_tier5['tier_name'];} ?>" placeholder="Tier Name..." />
					</div>
					<div class="form-group col-md-5">
						<label>#Lessons/Day:</label>
						<input class="form-control input-sm" type="text" name="lessons_per_day5" value="<?php if(isset($get_tier5)) {echo $get_tier5['lessons_per_day'];} ?>" placeholder="Number of Lessons Per Day..."  />
					</div>
					<div class="form-group col-md-5">
						<label>#Days/Week:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_week5" value="<?php if(isset($get_tier5)) {echo $get_tier5['days_of_the_week'];} ?>" placeholder="Number of Days Per Week..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>#/Month:</label>
						<input class="form-control input-sm" type="text" name="days_of_the_month5" value="<?php if(isset($get_tier5)) {echo $get_tier5['days_of_the_month'];} ?>" placeholder="Number of Months..." required />
					</div>
                    <div class="form-group col-md-5">
						<label>Percentage Commission:</label>
						<input class="form-control input-sm" type="text" name="percentage_commission5" value="<?php if(isset($get_tier5)) {echo $get_tier5['percentage_commission'];} ?>" placeholder="Commission..." required />
					</div>
					</div>
			</div>
		</div>
	</div>
</div>

<div class="">
<hr/>
<input type="hidden" name="do" value="add-tier" />
<input type="hidden" name="index_number" value="<?php echo $_SESSION['index_number'];?>" />
		<a href="dashbaord.php" type="button" name="" class="btn btn-default btn-sm">Cancel</a>
	<button type="submit" name="set_incentives" class="btn btn-primary btn-sm">Save</button>
</div>
</form>

</div>
</div>
</div>
</section>		
          </div>
        </div>
        </div>
        </div>    
<?php include('footer.php'); ?>