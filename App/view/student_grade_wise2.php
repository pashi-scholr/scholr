<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<div class="col-md-12">
	<div class="box">
    	<div class="box-header">
        	<h3 class="box-title">My Student</h3>
        </div><!-- /.box-header -->
        <div class="box-body table-responsive">
        	<table id="example1" class="table table-bordered table-striped">
            	<thead>
                	<th class="col-md-1">ID</th>
                    <th class="col-md-4">Name</th>
					<th class="col-md-4">Course/Subject</th>
                    <th class="col-md-7">Action</th>
                </thead>
                <tbody>
<?php
include_once('../controller/config.php');
$grade_id="all";

if($grade_id=="all"){
	$sql="select student.i_name as std_name,student.id as std_id,student.index_number as std_index,subject.index_number as t_index,subject.name as s_name,subject.id as grade_id
	from course_logs
	inner join student
	on course_logs.index_number=student.index_number
	join subject
	on course_logs.course_id=subject.id
	where subject.index_number='$index'";
	
}else{
	$sql="select student.i_name as std_name,student.id as std_id,student.index_number as std_index,subject.name as s_name
	from course_logs
	inner join student
	on course_logs.index_number=student.index_number
	join subject
	on course_logs.course_id=subject.id
	where course_logs.course_id='$grade_id'";
}

//dd($sql);  	  
$result=mysqli_query($conn,$sql);
$count=0;

if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
		$count++;
		if($grade_id=="all"){
			$grade_id=$row['grade_id'];
		}
		
?>   
                	<tr>
                    	<td><?php echo $count; ?></td>
                        <td id="td1_<?php echo $row['std_id']; ?>">
                        	<a href="#modalviewform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["std_id"]; ?>,<?php echo $grade_id; ?>" data-toggle="modal"><?php echo $row['std_name']; ?></a>
                        </td>
						<td><?php echo $row['s_name']; ?></td>
                        <td> 
<!--MSK-00113 -->                                     
<!--<a href="edit_student2.php?std_index=<?php echo $row["std_index"]; ?>&grade_id=<?php echo $grade_id; ?>" onClick="" class="btn btn-info btn-xs">Edit</a>-->
<!--MSK-00128 -->
<?php $get_previews=selectOne('educator_report_preview',['subject'=>$grade_id,'student'=>$row['std_id']]);?>

<?php if(empty($get_previews)){?>
<a href="#modalviewPerfomanceform" onClick="showModal123(this)" class="btn btn-success btn-xs" data-id="<?php echo $row["std_id"];?>,<?php echo $grade_id; ?>,<?php echo $row["std_index"];?>" data-toggle="modal">Create Report</a>
<?php }else{?>
	<a href="#modalPreviewform" onClick="showPreviewModal(this)" class="btn btn-warning btn-xs"  data-id="<?php echo $row["std_id"]; ?>,<?php echo $grade_id; ?>" data-toggle="modal">View Report</a>
	<?php }?>
                       </td>
                    </tr>
<?php } } ?>
                </tbody>
         	</table>	
     	</div><!-- /.box-body -->           
	</div><!-- /.box-->
</div>