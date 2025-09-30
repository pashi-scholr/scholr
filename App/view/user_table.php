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
        	<h3 class="box-title">All Users</h3>
        </div><!-- /.box-header -->
        <div class="box-body table-responsive">
        	<table id="example1" class="table table-bordered table-striped">
            	<thead>
                	<th class="col-md-1">ID</th>
                    <th class="col-md-3">Name</th>
                    <th class="col-md-3">Role</th>
                    <th class="col-md-8">Action</th>
                </thead>
                <tbody>
<?php
include_once('../controller/config.php');
$grade_id=$_GET['grade'];
$current_year=date('Y');
if($grade_id=="Active"){
	$sql="select * from user where status='Active'";
	   $state="Active";
}elseif($grade_id=="Inactive"){
	$sql="select * from user where status='Inactive'";
	   $state="Inactive";
}else{
	$state="null";
	$sql="select * from user";
}

	  	  
$result=mysqli_query($conn,$sql);
$count=0;
if(mysqli_num_rows($result) > 0){
	while($row=mysqli_fetch_assoc($result)){
     $id=$row['id'];
		$count++;
?>   
                	<tr>
                    	<td><?php echo $count; ?></td>
                        <td id="td1_<?php echo $row['id']; ?>">
                        	<a href="#modalviewform" onClick="showModal1(this)" class=""  data-id="<?php echo $row["id"]; ?>,<?php echo $grade_id; ?>" data-toggle="modal"><?php echo $row['email']; ?></a>
                        </td>
                        <td id="td1_<?php echo $row['id']; ?>"><?php
						if($row['type']=="Affiliator"){
							$get_affil=selectOne('affiliator',['email'=>$row['email']]);
							if($get_affil['agent']=="Yes"){
								echo "Agent";
							}else{
								 echo "Affiliator";
							}
						 }else{
							echo $row['type'];
						 }
						?>
                        </td>
                        <td> 
<!--MSK-00146 -->
<?php if($state=="Active"){?>
<a href="users.php?student_index_for_status=<?php echo $row["index_number"]?>&status=Inactive&msg=1&do=alert_for_status" class="confirm-status-dwqewchange btn btn-warning btn-xs"  data-id="<?php echo $row["index_number"]; ?>" >Disable</a>
<?php }elseif($state=="Inactive"){?> 
	<a href="users.php?student_index_for_status=<?php echo $row["index_number"]?>&status=Active&msg=1&do=alert_for_status" class="confirm-status-wdfgchange btn btn-warning btn-xs"  data-id="<?php echo $row["index_number"]; ?>" >Approve</a>
                   
              <?php } 
			 //  if($can_edit==1){
			     echo '<a href="#modalAssignUserPermissions" onClick="showUserPermissionsModal(this)" class="btn btn-success btn-xs" data-id="'.$id.'" data-toggle="modal">Assign</a>'; 
				 
				 if($row['type']=="Affiliator"){
					$get_affil=selectOne('affiliator',['email'=>$row['email']]);
					$afil_id=$get_affil['id'];
					echo '<a href="#modalUpdateAffilform" onClick="showModalAffil(this)" class="btn btn-success btn-xs" data-id="'.$afil_id.'" data-toggle="modal">Edit</a>'; 
				 }
			 //  }
			  ?>   
			  </td>  
			</tr>
<?php } } ?>
                </tbody>
         	</table>	
     	</div><!-- /.box-body -->           
	</div><!-- /.box-->
</div>

    <!--Modal-View Attchement  //MSK-00114-->  
	<div class="modal msk-fade" id="modalAssignUserPermissions" tabindex="-1" role="dialog" aria-labelledby="modalAssignUserPermissions" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-8">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Permissions</h4>
                			</div>
							<form action="../index.php" method="post">
                				<div class="panel-body"><!-- Start of the modal body--> 
								<h4 id="user_name"></h4>
								<?php 
				//$permissions = mysqli_query($conn,"SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE table_name = 'user_permissions'");
				$columns = mysqli_query($conn,"show columns from user_permissions");
				$row_columns = mysqli_fetch_assoc($columns);
				//dd($row_columns['Field']);
				$num_columns = mysqli_num_rows($columns);
				$user_to_edit= rand(1,100);//$_COOKIE['edituser'];
				//dd($user_to_edit);
				$permissions = mysqli_query($conn,"select * from user_permissions where user_id = '$user_to_edit'");
				if(mysqli_num_rows($permissions)>0){
					?>
					<table class="table table-condensed table-bordered">
					<thead>
					<?php foreach($columns as $col){?>
					
						<th>
							<?php
								$field = str_replace('_',' ',$col['Field']);
								echo $field;
							?>
						</th>
					<?php 
					
					$data[]=$col['Field'];}?>
					</thead>
					<tbody>
					<tr>
				<?php
				$count=1;
				$count1=0;
				$end_of_count=mysqli_num_rows($permissions);
				//dd($end_of_count);
				  while($count<=$num_columns){
					foreach($permissions as $permission){
						//dd($data);
						$perm=$data[$count1];
						$p=$permission[$perm];
				?>
					<td><input type='checkbox' name='fieldname[]' value='<?php  echo $perm; ?>' <?php if(!empty($p)){ echo 'checked';} ?> <?php if($perm == 'permission_id' || $perm =='user_id'){ echo 'onclick="return false;"';}  ?>></td>
					<?php
					}
					$count++;
					$count1++;
					}?>
					</tr>
			<?php	} 
			?>
			</tbody>
			</table>
			<div class='form-group'>
				<div class='col-md-12'>
				<hr/>
				<input  type='hidden' name='do' value='update_permissions' />
				<input  type='hidden' name='edit_user' value='1' />
					<input class='btn btn-primary' type='submit' name='permissions' value='Save Changes' />
				</div>
			</div>           				
							</div><!--/.modal body-->
							</form>
                                <div class="panel-footer bg-gray-light">
                                
                            	</div><!--/.panel-footer-->
                    
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-view attachement f -->  


	<!--Modal-Update form //MSK-00114-->  
	<div class="modal msk-fade" id="modalUpdateAffilform" tabindex="-1" role="dialog" aria-labelledby="modalUpdateAffilform" aria-hidden="true">  
  		<div class="modal-dialog">
    		<div class="container">
            	<div class="row ">
            		<div class="col-md-6">
                		<div class="panel">
        					<div class="panel-heading bg-orange">               
                    			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                    			<h4 class="modal-title custom_align" id="Heading">Edit Affiliator</h4>
                			</div>
                			<form action="../index.php" method="post" enctype="multipart/form-data" id="form2">
                				<div class="panel-body"><!-- Start of the modal body--> 
                                    <div class="form-group" id="divFullNameUpdate">
                                        <label for="">Full Name</label>
                                        <input class="form-control rounded-input" type="text" id="full_name12" name="full_name" autocomplete="off">
                                    </div>
                                    
                                    <div class="form-group" id="divINameUpdate">
                                        <label for="">Name With Initials</label>
                                        <input class="form-control " type="text" id="i_name12" name="i_name" autocomplete="off">
                                    </div>
                                    
                                    <div class="form-group" id="divAddressUpdate">
                                        <label for="">Address</label>
                                        <input class="form-control " type="text" id="address12" name="address" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Gender</label>
                                        <select type="text" class="form-control rounded-select" style="width:200px;" id="gender12" name="gender">
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                    <div class="form-group" id="divPhoneUpdate">
                                        <label for="">Phone Number</label>
                                        <input class="form-control rounded-input" type="text" id="phone12" name="phone" autocomplete="off">
                                    </div>
                                    <div class="form-group" id="divEmailUpdate">
                                        <label for="">Email</label>
                                        <input class="form-control " type="text" id="email12" name="email" autocomplete="off">
                                    </div>
									<div class="form-group">
                                        <label for="">Agent Status</label>
                                        <select type="text" class="form-control rounded-select" style="width:200px;" id="status12" name="status">
                                            <option value="Yes">Active</option>
                                            <option value="no">Disable</option>
                                        </select>
                                    </div>
                				</div><!--/.modal body-->
                                <div class="panel-footer bg-gray-light">
                                    <input type="hidden" id="c_page"  name="c_page" value="" />
                                    <input type="hidden" id="id12"  name="id" value="" />
                                    <input type="hidden" name="do" value="update_affiliator">
                                    <button type="submit" class="btn btn-info" id="btnSubmit12" style="width: 100%;"><span class="glyphicon glyphicon-ok-sign"></span> Update</button>
                            	</div><!--/.panel-footer-->
                        	</form> 
            			</div><!--/.panel--> 
            		</div><!--/.col-md-6-->
            	</div><!--/.row-->                                    
        	</div><!-- /.modal-content -->  		 
  		</div><!-- /.modal-dialog -->        
	</div><!--/.Modal-Update form -->