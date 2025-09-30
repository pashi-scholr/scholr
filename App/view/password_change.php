<?php include_once('head.php'); ?>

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
.password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-container input {
            width: 100%;
            padding-right: 40px; /* Space for the icon */
        }

        .password-container .eye-icon {
            position: absolute;
            right: 10px;
            cursor: pointer;
        }

        .match-message {
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
</style>
<body onLoad="login()">

	<!--<img src="../uploads/login_background.webp" class="bg" />-->
	
	<!--Success! - Insert-->
  	<div class="modal fade" id="loginFrom" tabindex="-1" role="dialog" aria-labelledby="loginFrom" aria-hidden="true">
    	<div class="modal-dialog">    
        	<div class="modal-content ">
			<div class="modal-header" style="background:white">
          		<img src="../uploads/scholr_logo.png" style="max-width: 170px;"/>
				    <!-- Profile Icon -->
        		</div>
        		<div class="modal-body bgColorWhite">
        			<form role="form" action="../index.php" method="post">                    
                  		<div class="box-body">
						  
                          <div class="form-group password-container" id="divPassword">
                      			<input type="password" class="form-control rounded-input" id="password" placeholder="Enter password" value="" name="password" autocomplete="off">
								  <span class="eye-icon" onclick="togglePassword('password', this)">👁️</span>
                    		</div>
                            <div class="form-group password-container" id="divVPassword">
                      			<input type="password" class="form-control rounded-input" id="Vpassword" placeholder="Verify password" value="" name="Vpassword" autocomplete="off">
								  <span class="eye-icon" onclick="togglePassword('Vpassword', this)">👁️</span>
                    		</div>
							<div id="matchMessage" class="match-message"></div>
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
                          <input type="hidden" name="email" value="<?php if(isset($_GET['email'])){ echo $_GET['email'];}?>" />
                  			<input type="hidden" name="do" value="password_change" />
							  <center><button type="submit" class="btn btn-block text-white" style="background: rgb(28,68,99);
background: -moz-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: -webkit-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);" id="btnSubmit">Change Password</button></center>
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
        // Function to toggle password visibility
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.textContent = "🙈"; // Change icon
            } else {
                input.type = "password";
                icon.textContent = "👁️"; // Revert icon
            }
        }

        // Function to check password match
        $(document).ready(function () {
            $("#Vpassword").on("input", function () {
                let password = $("#password").val();
                let confirmPassword = $(this).val();
                let message = $("#matchMessage");

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        message.text("✅ Passwords match").css("color", "green").fadeIn();
                    } else {
                        message.text("❌ Passwords do not match").css("color", "red").fadeIn();
                    }
                } else {
                    message.fadeOut();
                }
            });
        });
$("form").submit(function (e) {
//MSK-000098-form submit	

	var Vpassword = $('#Vpassword').val();
	var password = $('#password').val();
	
	if(Vpassword == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divVPassword').addClass('has-error has-feedback');	
		$('#divVPassword').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The password is required" ></span>');	
			
		$("#Vpassword").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divVPassword').removeClass('has-error has-feedback');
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
	
	
	if(Vpassword == '' || password == ''){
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
        			<strong style="color:blue; font-size:14px">Success!</strong> Password changed successfully.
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
		
	}
?>

</body>
