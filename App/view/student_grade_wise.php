<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>
<?php
session_start();
include_once('../controller/config.php');

$index=$_SESSION["index_number"];

$sql="SELECT * FROM admin WHERE index_number='$index'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['full_name'];//changed from i name
$image=$row['image_name'];
$get_user_id=selectOne('user',['index_number'=>$index]);
$user_id=$get_user_id['id'];
$get_all_permissions=selectOne('user_permissions',['user_id'=>$user_id]);
$can_create=$get_all_permissions['can_create'];
$can_edit=$get_all_permissions['can_edit'];
$can_view=$get_all_permissions['can_view'];
$can_delete=$get_all_permissions['can_delete'];
$can_approve=$get_all_permissions['can_approve'];
?> 
<div class="col-md-12">
	<div class="box">
    	<div class="box-header">
        	<h3 class="box-title">All Student</h3>
        </div><!-- /.box-header -->
        <div class="box-body table-responsive">
        	<table id="example1" class="table table-bordered table-striped">
            	<thead>
                	<th class="col-md-1">ID</th>
					<th class="col-md-1">Reg-Number</th>
                    <th class="col-md-3">Name</th>
                    <th class="col-md-7">Action</th>
                </thead>
                <tbody>
<?php
include_once('../controller/config.php');
$grade_id=$_GET['grade'];
$current_year=date('Y');
if($grade_id=="Active"){
	$sql="select student.i_name as std_name,student.id as std_id,student.index_number as std_index,user.status
	from student
	   inner join user on student.index_number=user.index_number
	   where status='Active'";
	   $state="Active";
}elseif($grade_id=="Inactive"){
	$sql="select student.i_name as std_name,student.id as std_id,student.index_number as std_index,user.status
	from student
	   left join user on student.index_number=user.index_number
	   WHERE user.status IS NULL || user.status='Inactive'";
	   $state="Inactive";
}else{
	$state="null";
	$sql="select student.i_name as std_name,student.id as std_id,student.index_number as std_index 
	from student";
}

	  	  
$result=mysqli_query($conn,$sql);
$count=0;
if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
		$count++;
?>   
                	<tr>
                    	<td><?php echo $count; ?></td>
						<td><?php echo $row["std_index"]; ?></td>
                        <td id="td1_<?php echo $row['std_id']; ?>">
                        	<a href="#modalviewform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["std_id"]; ?>,<?php echo $grade_id; ?>" data-toggle="modal"><?php echo $row['std_name']; ?></a>
                        </td>
                        <td> 
<!--MSK-00113 -->  
<?php if($can_edit==1 ){?>                                   
<a href="edit_student.php?std_index=<?php echo $row["std_index"]; ?>&grade_id=<?php echo $grade_id; ?>" onClick="" class="btn btn-info btn-xs" data-id="<?php echo $row["std_id"]; ?>" data-toggle="modal">Edit</a>
<!--MSK-00128 -->
<!--<a href="#" class="confirm-delete btn btn-danger btn-xs" data-id="">Leave</a>
<a href="#" class="btn btn-success btn-xs" onClick="editSubject(this)"  data-id="" >Edit Subject</a>
<a href="#" class="confirm-upgrade btn btn-danger btn-xs"  data-id="" >Upgrade Grade</a>-->  
<?php }?>
<!--MSK-00146 --> 
<!--<a href="#" onClick="showModal2(this)" class="btn btn-success btn-xs"  data-id="">Add Payment</a>-->
<a href="#" onClick="viewPayments(this)" class="btn btn-info btn-xs"  data-id="<?php echo $row["std_index"]; ?>">View Payments</a>
<?php if($can_approve==1){?>
<?php if($state=="Active"){?>
<a href="all_student.php?student_index_for_status=<?php echo $row["std_index"]?>&status=Inactive&msg=1&do=alert_for_status" class="confirm-status-dwqewchange btn btn-warning btn-xs"  data-id="<?php echo $row["std_index"]; ?>" >Disable</a>
<?php }elseif($state=="Inactive"){?> 
	<a href="all_student.php?student_index_for_status=<?php echo $row["std_index"]?>&status=Active&msg=1&do=alert_for_status" class="confirm-status-wdfgchange btn btn-warning btn-xs"  data-id="<?php echo $row["std_index"]; ?>" >Approve</a>
                     </td>
              <?php }}?>      </tr>
<?php } } ?>
                </tbody>
         	</table>	
     	</div><!-- /.box-body -->           
	</div><!-- /.box-->
</div>