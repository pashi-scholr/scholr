<?php
	require_once('../controller/config.php');
	$pageTitle = 'Scholr | ';
	$subTitle = 'Preview';
	require_once('header_print.php');
    ?>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom d-print-none">
<h1 class="h5">
<img src="../uploads/scholr_logo.png" alt="No Logo" width="200" height="100">	
<?php echo $pageTitle . $subTitle;?></small></h5>
<div class="btn-toolbar mb-2 mb-md-0">
  <div class="btn-group me-2">
		<button type="button" class="btn btn-outline-dark btn-sm" onclick="javascript:window.print();" data-abc="true">
		  <i class="bi bi-printer"></i> Print
		</button>
		<a type="button" class="btn btn-outline-dark btn-sm" href="" data-abc="true">
		  <i class="bi bi-x-circle"></i> Close
		</a>
  </div>
</div>
</div>
<style>
.card {
margin-bottom: 1.5rem
}
.card {
position: relative;
display: -ms-flexbox;
display: flex;
-ms-flex-direction: column;
flex-direction: column;
min-width: 0;
word-wrap: break-word;
background-color: #fff;
background-clip: border-box;
border: 1px solid #c8ced3;
border-radius: .25rem
}
.card-header:first-child {
border-radius: calc(0.25rem - 1px) calc(0.25rem - 1px) 0 0
}
.card-header {
padding: .75rem 1.25rem;
margin-bottom: 0;
background-color: #0c807f;
border-bottom: 1px solid #fad02c
}
</style>
<?php if(isset($_GET["c"])):
	$get_preview_course=selectOne('subject_preview',['id'=>$_GET['c']]);
	?>
	
    <?php //foreach($transfers as $key=>$value){ ?>
<div class="container">
<div id="ui-view" data-select2-id="ui-view">
<div>
<div class="card" style="border:0px;">

<div class="card-body">
	<?php
		//if($value['initial_receipt'] > $inactive){
			$background = 'bg-warning';
			$textColor = 'text-white';
			$padding = 'p-2';
			$subTitle = 'Preview';
	//	}
	?>
		<h4 class="mb-3 text-center <?php echo $background . ' ' . $textColor . ' ' . $padding;?>">
			<?php echo $pageTitle . $subTitle ;?>
		</h4>
		<hr/>
<div class="row mb-4">
	<div class="col-sm-6">
	<strong><?php echo $get_preview_course['name']; ?></strong><br>
	<strong>Amount:</strong><?php echo ' '.$get_preview_course['currency'].' '.$get_preview_course['price']; ?><br>
		<strong>Created:</strong> <?php echo $timestamp; ?><br>
		<strong><?php if($get_preview_course['class_size']==3){ echo "Consultant";}else{ echo "Tutor";}?>:</strong> <?php  $get_tutor=selectOne('teacher',['index_number'=>$get_preview_course['index_number']]); if(!empty($get_tutor)){echo $get_tutor['full_name']; }else{ echo "Scholr";}?><br>
		<h6 class="mb-1"><?php if($get_preview_course['class_size']==3){ echo "Consultation";}elseif($get_preview_course['class_size']==5){ echo "Product";}else{ echo "Course";}?></h6>
		<!--<div>
		<strong>-</strong>
		</div>-->
	</div>
	</div>

	<div class="col-sm-6">
	</div>
</div>
<div class="row mb-4">
	<div class="col-sm-4">
		
	</div>

</div>
<div class="table-responsive-sm">
<table class="table table-striped">
	<thead>
		<tr>
			<th colspan=2>Details:</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<th width="20%">Title</th>
			<td><?php echo $get_preview_course['name'];?></td>
		</tr>
        <tr>
			<th width="20%"><?php if($get_preview_course['class_size']==3){ echo "Consultation";}elseif($get_preview_course['class_size']==5){ echo "Product";}else{ echo "Course";}?> Type</th>
			<td><p class="cut-off-2lines" style="margin: 10px 5px;"><?php echo $get_preview_course['course_type'];?></p></td>
		</tr>
		<tr>
			<th width="20%">Incentive Tier</th>
			<td><?php 
			$countMonday="";
			$countTuesday="";
			$countWednesday="";
			$countThursday="";
			$countFriday="";
			$countSaturday="";
			$countSunday="";
			$days_of_week=[];
			$Monday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Monday']);
			if(!empty($Monday)){
				$countMonday=count($Monday);
				$days_of_week[]=+1;
			}
			$Tuesday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Tuesday']);
			if(!empty($Tuesday)){
				$countTuesday=count($Tuesday);
				$days_of_week[]=+1;
			}

			$Wednesday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Wednesday']);
			if(!empty($Wednesday)){
				$countWednesday=count($Wednesday);
				$days_of_week[]=+1;
			}

			$Thursday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Thursday']);
			if(!empty($Thursday)){
				$countThursday=count($Thursday);
				$days_of_week[]=+1;
			}
			
			$Friday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Friday']);
			if(!empty($Friday)){
				$countFriday=count($Friday);
				$days_of_week[]=+1;
			}

			$Saturday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Saturday']);
			if(!empty($Saturday)){
				$countSaturday=count($Saturday);
				$days_of_week[]=+1;
			}

			$Sunday=selectAll('timetable',['teacher_id'=>$get_preview_course['index_number'],'day'=>'Sunday']);
			if(!empty($Sunday)){
				$countSunday=count($Sunday);
				$days_of_week[]=+1;
			}
             $numberOfDays=count($days_of_week);
			 $numberOfLessonsPerDay=(int)$countSunday+(int)$countSaturday+(int)$countFriday+(int)$countThursday+(int)$countWednesday+(int)$countTuesday+(int)$countMonday;
			 $total=$numberOfLessonsPerDay;//*(int)$numberOfDays;
			// dd($total);
			 $check_tier=selectOne('incentive_tiers',['total_lessons'=>$total]);
			 if(!empty($check_tier)){
				echo $check_tier['tier_name'];
				$nearest=$total;
			 }else{
				$get_all_tiers=selectAll('incentive_tiers');
				foreach($get_all_tiers as $all){
					$array[]=$all['total_lessons'];
				}
				$array[]=0;
				//dd($array);
               function getArrayRoundDown($array, $number) {

               sort($array);
                foreach ($array as $a) {

              if ($a <= $number) return $a;
                       }
               return end($array);
               }

              $value = $numberOfLessonsPerDay;
            $nearest = getArrayRoundDown($array, $value);
			//dd($nearest);
			if($nearest==0){
            echo "Tier 0";
			}else{
             //the expect result will be 1000
			 $check_tier2=selectOne('incentive_tiers',['total_lessons'=>$nearest]);
			
			 echo $check_tier2['tier_name'];
			}

			 }
			?></td>
		</tr>
		<!--<tr>
			<th width="20%">Course Base Price</th>
			<td></td>
		</tr>-->
		<tr>
			<th width="20%">Scholr Commission</th>
			<td><?php 
				if($nearest==0){
					$get_commission=selectOne('commission_settings',['commission_type'=>'Courses']);
					$comm=$get_commission['percentage_commission'];
					echo $get_commission['percentage_commission']."%";
					}else{
					 $check_tier2=selectOne('incentive_tiers',['total_lessons'=>$nearest]);
					 $comm=$check_tier2['percentage_commission'];
					 echo $check_tier2['percentage_commission'];
					}
			?></td>
		</tr>
		<tr>
			<th width="20%"><?php if($get_preview_course['class_size']==3){ echo "Consultant's";}else{ echo "Tutor's";}?> Commission</th>
			<td><?php 
			echo 100-$comm."%";?></td>
		</tr>
		<!--<tr>
			<th width="20%">Tutor's Valued Earnings</th>
			<td></td>
		</tr>-->
		<tr>
			<th width="20%"> <?php if($get_preview_course['class_size']==3){ echo "Consultation";}elseif($get_preview_course['class_size']==5){ echo "Product";}else{ echo "Course";}?> Description</th>
			<td><?php echo $get_preview_course['description'];?></td>
		</tr>
		
	</tbody>
</table>
<p class="cut-off-2lines" style="margin: 10px 5px;">By Clicking you are agreeing to the terms and conditions of Scholr.</p>
</div>
<?php if($get_preview_course['class_size']==3):?>
<a href="consultations.php?accept=true&c=<?php echo $_GET['c'];?>"><button class="btn btn-success ">I Agree</button></a>
<a href="consultations.php?accept=false&c=<?php echo $_GET['c'];?>"><button class="btn btn-danger ">I Decline</button></a>
<?php elseif($get_preview_course['class_size']==5):?>
<a href="product.php?accept=true&c=<?php echo $_GET['c'];?>"><button class="btn btn-success ">I Agree</button></a>
<a href="product.php?accept=false&c=<?php echo $_GET['c'];?>"><button class="btn btn-danger ">I Decline</button></a>
<?php else:?>
<a href="subject.php?accept=true&c=<?php echo $_GET['c'];?>"><button class="btn btn-success ">I Agree</button></a>
<a href="subject.php?accept=false&c=<?php echo $_GET['c'];?>"><button class="btn btn-danger ">I Decline</button></a>
<?php endif;?>
</div>
</div>
</div>
</div>
</div>
	

</div>
<?php 

endif;?>
