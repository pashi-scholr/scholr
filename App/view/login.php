<?php if(isset($_GET['redirect'])){
  session_start();
  $_SESSION['shared_redirect']=array('redirect'=>$_GET['redirect'],'id'=>$_GET['id']);
  //echo $_SESSION;
}?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Scholr Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="../uploads/scholr_logo.png">
  <style>
    body {
      background-color: #fff;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      width: 100%;
      max-width: 400px;
      padding: 30px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      border-radius: 15px;
      background: #fff;
      text-align: center;
    }

    .login-container img {
      max-width: 140px;
    }

    .profile-icon {
      font-size: 40px;
      color: hotpink;
      margin-bottom: 10px;
    }

.pill-input {
  border-radius: 50px !important;
  padding: 12px 40px 12px 20px; /* extra right padding for the icon */
  background-color: #fff;
  border: 2px solid #ccc;
  font-size: 16px;
  color: #333;
  margin-bottom: 20px;
}

.pill-input::placeholder {
  color: #aaa;
}

.password-wrapper {
  position: relative;
}

.eye-icon {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  font-size: 18px;
}


    .forgot-link {
      font-size: 14px;
      color: hotpink;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 25px;
    }

    .forgot-link:hover {
      text-decoration: underline;
    }

    .login-btn {
      background-color: #E4E21C;
      color: #1C4463;
      border-radius: 50px;
      padding: 12px;
      font-weight: 600;
      font-size: 16px;
      border: none;
      width: 100%;
      margin-bottom: 15px;
    }

    .register-btn {
      background-color:  rgb(28,68,99);
      color: white;
      border-radius: 50px;
      padding: 10px;
      font-size: 14px;
      border: none;
      width: 100%;
    }

  </style>
</head>
<body>

  <div class="login-container">
    <!-- Scholr Logo -->
  <img src="../uploads/SCHOLR logo.svg" style="max-width: 170px;"/>

    <!-- Profile Icon -->
    <div class="profile-icon">
      <i class="fas fa-user-circle"></i>
    </div>

    <!-- Login Form -->
   <form role="form" action="../index.php" method="post">  

  <input type="email" class="form-control pill-input" placeholder="Email" id="email" name="email" required>

  <div class="password-wrapper">
    <input type="password" class="form-control pill-input" placeholder="Password" id="password" name="password" required>
    <span class="eye-icon" onclick="togglePassword('password', this)">👁️</span>
  </div>

  <div class="text-end">
    <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
  </div>

  <input type="hidden" name="do" value="user_login" />
  <button type="submit" class="btn login-btn">Login</button>
  <a href="signup.php"><button type="button" class="btn register-btn">Register Now</button></a>
</form>

  </div>


<?php //}?>
<!-- Bootstrap Bundle (CSS already included in <head>) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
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
document.addEventListener('DOMContentLoaded', () => {

    // ----- Password Toggle -----
    const togglePasswordIcons = document.querySelectorAll('.eye-icon');
    togglePasswordIcons.forEach(icon => {
        icon.addEventListener('click', () => {
            const input = document.getElementById(icon.dataset.target);
            if(input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁️';
            }
        });
    });

    // ----- Form Validation -----
    const form = document.querySelector('form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const btnSubmit = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', (e) => {
        let valid = true;

        if(emailInput.value.trim() === '') {
            emailInput.classList.add('is-invalid');
            valid = false;
        } else {
            emailInput.classList.remove('is-invalid');
        }

        if(passwordInput.value.trim() === '') {
            passwordInput.classList.add('is-invalid');
            valid = false;
        } else {
            passwordInput.classList.remove('is-invalid');
        }

        if(!valid) {
            e.preventDefault();
        }
    });

    // ----- Bootstrap 5 Modal Handling -----
    function showModal(id, duration = 0) {
        const modalEl = document.getElementById(id);
        if(modalEl) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
            if(duration > 0) {
                setTimeout(() => modal.hide(), duration);
            }
        }
    }

	

    // ----- Show modals based on PHP GET parameters -----
    <?php if(isset($_GET["do"]) && $_GET["do"] == "login_error") : ?>
        showModal('login_error', 3000);
    <?php endif; ?>

    <?php if(isset($_GET["alert_message"])) : ?>
        <?php if($_GET["alert_message"] == 1) : ?>
            showModal('signup_success', 10000);
        <?php elseif($_GET["alert_message"] == 2) : ?>
            showModal('reset_success', 10000);
        <?php endif; ?>
    <?php endif; ?>

});
</script>


<!--warning! - Email or Password is Incorrect-->
	<div class="modal fade" id="login_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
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
	
	if($msg==2){
		//dd($msg);
		echo "
<script>
const myModal = new bootstrap.Modal(document.getElementById('login_error'));
myModal.show();

setTimeout(() => {
  myModal.hide();
}, 3000);
</script>";

	
	}
	
}

if(isset($_GET["alert_message"])) {
    $msg = $_GET['alert_message'];

    if($msg == 1) {
        // Show signup success modal
        echo "
        <script>
            const signupModalEl = document.getElementById('signup_success');
            if(signupModalEl) {
                const signupModal = new bootstrap.Modal(signupModalEl);
                signupModal.show();
                setTimeout(() => signupModal.hide(), 10000); // auto-hide after 10s
            }
        </script>
        ";
    }

    if($msg == 2) {
        // Show reset success modal
        echo "
        <script>
            const resetModalEl = document.getElementById('reset_success');
            if(resetModalEl) {
                const resetModal = new bootstrap.Modal(resetModalEl);
                resetModal.show();
                setTimeout(() => resetModal.hide(), 10000); // auto-hide after 10s
            }
        </script>
        ";
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>