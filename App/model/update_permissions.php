<?php 
include('controller/config.php');
if(isset($_POST['do']) && $_POST['do']=="update_permissions"){
		$id=$_POST['edit_user'];
		//dd($_POST);
	  $array1=$_POST['fieldname'];
	$columns = mysqli_query($conn,"show columns from user_permissions");
	foreach($columns as $col){
		if($col['Field'] != 'permission_id' && $col['Field'] !='user_id' && $col['Field'] !='id'){
			$col=$col['Field'];
					$queryUpdateUserPermissions = mysqli_query($conn,"UPDATE user_permissions SET ".$col."='' WHERE user_id='$id'");
					//dd($queryUpdateUserPermissions);
			}
	}
		foreach($array1 as $r){
			$perm=$r;
			if($perm != 'permission_id' && $perm !='user_id'){
					$queryUpdateUserPermissions = mysqli_query($conn,"UPDATE user_permissions SET ".$perm."=1 WHERE user_id='$id'");
					//dd($queryUpdateUserPermissions);
			}
		}
        header("Location: view/users.php");
		
	}