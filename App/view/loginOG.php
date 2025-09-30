<?php include_once('head.php');
// Save redirect info in session if it's a shared link
if (isset($_GET['redirect']) && isset($_GET['id'])) {
    $_SESSION['shared_redirect'] = [
        'redirect' => $_GET['redirect'],
        'id' => (int) $_GET['id']
    ];
}
?>

<style>

.form-control-feedback {
  
   pointer-events: auto;
  
}


.msk-set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.bg{
	width:100%;
	height:100%;
}

#loginFrom{
	opacity:1;	
}

body{
	background-color:#fff;
}

</style>
<body onLoad="login()">

	<img src="../uploads/login_background.webp" class="bg" />
	
	<!--Success! - Insert-->
  	<div class="modal fade" id="loginFrom" tabindex="-1" role="dialog" aria-labelledby="loginFrom" aria-hidden="true">
    	<div class="modal-dialog">    
        	<div class="modal-content ">
			<div class="modal-header" style="background: rgb(255,255,255);
background: -moz-linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
background: linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff',endColorstr='#1c4463',GradientType=1);">
          		<img src="../uploads/scholr_logo.png" style="max-width: 170px;"/>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<form role="form" action="../index.php" method="post">                    
                  		<div class="box-body">
						  
                    		<div class="form-group" id="divEmail">
                      			<label for="">Email</label>
                      			<input type="email" class="form-control rounded-input" id="email" placeholder="name@email.com" name="email" autocomplete="off">
                    		</div>
                            <div class="form-group" id="divPassword">
                      			<label for="">Password</label>
                      			<input type="password" class="form-control rounded-input" id="password" placeholder="Enter password" name="password" autocomplete="off">
                    		</div>
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
                  			<input type="hidden" name="do" value="user_login" />
							  <center><button type="submit" class="btn btn-block text-white" style="background: rgb(28,68,99);
background: -moz-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: -webkit-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);" id="btnSubmit">Login</button></center>
							 <a href="forgot_password.php"><p>Forgot Password?</p></a>
							 <p>Don't have an account? <a href="login2.php">Register</a></p>
							 <center>		
							<!-- <a href="<// echo $client->createAuthUrl()"><img  width="50%" src="../uploads/web_light_sq_ctn@4x.png" alt=""></a></center>-->
                  		</div>
                	</form>
        		</div>
      		</div>      
		</div>
	</div><!--/.Modal--> 
<?php //}?>
<script>

function login(){
//document.ready(function{	
	
	$('#loginFrom').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#loginFrom').modal('show');
};

$("form").submit(function (e) {
//MSK-000098-form submit	

	var uname = $('#email').val();
	var password = $('#password').val();
	
	if(uname == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divEmail').addClass('has-error has-feedback');	
		$('#divEmail').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The user name is required" ></span>');	
			
		$("#email").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divEmail').removeClass('has-error has-feedback');
			$('#spanEmail').remove();
			
		});	
		
	}
	
	if(password == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divPassword').addClass('has-error has-feedback');	
		$('#divPassword').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The password is required" ></span>');	
			
		$("#password").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divPassword').removeClass('has-error has-feedback');
			$('#spanPassword').remove();
			
		});	
		
	}
	
	
	if(uname == '' || password == ''){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
	}


});
</script>

<!--warning! - Email or Password is Incorrect-->
	<div class="modal fade" id="login_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:red; font-size:14px">Warning!</strong> Email or Password is Incorrect.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->


	<!--warning! - Email or Password is Incorrect-->
	<div class="modal fade" id="signup_success" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-primary">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:blue; font-size:14px">Success!</strong> Account created you will receive your login information after account verification
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->

		<!--warning! - Email or Password is Incorrect-->
		<div class="modal fade" id="reset_success" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-primary">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:blue; font-size:14px">Success!</strong> Password changed successfully, you can now login.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->


<?php
if(isset($_GET["do"])&&($_GET["do"]=="login_error")){
//MSK-000143-6-PHP-JS-INSERT
 
	$msg=$_GET['msg'];
	
	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#login_error');
			myModal.modal('show');
			
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
						
			</script>
		";
	
	}
	
}

if(isset($_GET["alert_message"])){
	//MSK-000143-6-PHP-JS-INSERT
	 
		$msg=$_GET['alert_message'];
		
		if($msg==1){
			echo"
				<script>
				
				var myModal = $('#signup_success');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		if($msg==2){
			echo"
				<script>
				
				var myModal = $('#reset_success');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		
		
	}
?>

</body>
