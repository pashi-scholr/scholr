<?php  
include('../controller/config.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Scholr Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- jQuery 2.1.4 --> 
    <script src="../plugins/jQuery/jQuery-2.1.4.min.js"></script>
     <link rel="icon" href="../uploads/scholr_logo.png">
  <!---SELECT 2-->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.min.css" />
  <style>
    body {
      background: white;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }
    .multi-step-form {
      max-width: 100%;
      margin: 50px auto;
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .form-step {
      display: none;
    }
    .form-step.active {
      display: block;
      animation: fade 0.5s ease-in-out;
    }
    .form-navigation {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 30px;
    }
    .form-navigation button {
      padding: 10px 25px;
      border-radius: 50px;
      border: none;
      font-size: 16px;
      background-color: #E4E21C;
      color: #1C4463;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: 0.3s;
    }
    .form-navigation button i {
      margin-left: 8px;
    }
    .form-control, select, textarea {
      border-radius: 50px !important;
    }
    @keyframes fade {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .account-type-option {
      border: 5px solid #ccc;
      border-radius: 5px;
      padding: 20px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .account-type-option.selected {
      border-color: hotpink;
      background-color: #ffe6f0;
    }
       .account-type-option:hover {
      border-color: hotpink;
      background-color: #ffe6f0;
    }
    .account-type-option i {
      font-size: 40px;
      color: #1C4463;
    }
    .account-type-label {
      margin-top: 10px;
      color: hotpink;
      font-weight: bold;
      text-transform: uppercase;
    }
    .account-type-description {
      margin-top: 5px;
      font-size: 14px;
      color: #666;
    }
    .step-header {
      text-align: center;
      font-weight: bold;
      font-size: 24px;
      margin-bottom: 30px;
      color: #1C4463;
    }
    .hidden { display: none !important; }
.header-with-label {
  display: flex;
  align-items: center;
  justify-content: center; /* Center horizontally */
  gap: 15px;
  margin-bottom: 30px;
  flex-wrap: wrap; /* Just in case on smaller screens */
}

.step-header {
  margin: 0 0 20px;
  font-size: 24px;
  font-weight: bold;
  color: #1C4463;
}

.icon-border {
  border: 2px solid hotpink;
  border-radius: 6px;
  padding: 6px;
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: hotpink;
  font-size: 18px;
}

.pill-input {
  border-radius: 50px !important;
  padding: 12px 40px 12px 20px; /* room for eye icon */
  background-color: #fff;
  border: 2px solid #ccc;
  font-size: 16px;
  color: #333;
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


  </style>
</head>
<body>
<div class="multi-step-form">
    <form role="form" action="../index.php" method="post" enctype="multipart/form-data"> 
  <!-- Step 1 -->
 <div class="form-step active" id="initial-step">
   <div class="header-with-label">
  <div class="icon-border">
    <i class="fas fa-mouse-pointer"></i> <!-- Click icon -->
  </div>
  <h3 class="step-header">Select Your Profile</h3>
</div>

    <div class="row text-center">
      <div class="col-md-3">
        <div class="account-type-option" data-type="Teacher">
          <i class="fas fa-chalkboard-teacher"></i>
          <div class="account-type-label">CREATOR</div>
          <div class="account-type-description">Creators teach, consult, coach, or sell digital products and content across subjects, skills, hobbies, and professional services.</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="account-type-option" data-type="Student">
          <i class="fas fa-user-graduate"></i>
          <div class="account-type-label">SCHOLR</div>
          <div class="account-type-description">Scholrs learn, explore and grow by accessing courses, booking sessions, and buying content across skills, subjects, and interests.</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="account-type-option" data-type="Institution">
          <i class="fas fa-university"></i>
          <div class="account-type-label">INSTITUTION</div>
          <div class="account-type-description">Institutions, businesses, and universities can train teams, sell accredited or non accredited courses, and manage global digital content in one platform.</div>
        </div>
      </div>
       <div class="col-md-3">
        <div class="account-type-option" data-type="Affiliator">
          <i class="fas fa-users"></i>
          <div class="account-type-label">AFFILIATE</div>
          <div class="account-type-description">Affiliates earn passive income by recruiting creators and students, tracking referrals, sales, and commissions through their dashboard, focusing solely on earnings.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Step 2 - Educator Type (only for Teacher) -->
  <div class="form-step" id="educatorTypeStep">
<div class="header-with-label">
  <div class="icon-border">
    <i class="fas fa-lightbulb"></i> <!-- Click icon -->
  </div>
  <h3 class="step-header">Select Creator Type</h3>
</div>

    <div class="row text-center">
      <div class="col-md-4">
        <div class="account-type-option educator-option" data-educator="ACADEMIC">
          <i class="fas fa-book-reader"></i>
          <div class="account-type-label">ACADEMIC</div>
          <div class="account-type-description">Teach subjects, or offer educational content across all academic levels and specializations.</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="account-type-option educator-option" data-educator="HOBBYIST">
          <i class="fas fa-palette"></i>
          <div class="account-type-label">HOBBYIST</div>
          <div class="account-type-description">Share your passions, teach skills, crafts, or hobbies and sell related content or courses.</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="account-type-option educator-option" data-educator="PROFESSIONAL">
          <i class="fas fa-user-tie"></i>
          <div class="account-type-label">PRACTITIONER</div>
          <div class="account-type-description">Offer expert services, coaching, or consultations and sell digital products in your field.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Step 2 -->
  <div class="form-step">
    <h3 class="step-header">Personal Information</h3>
    <div class="mb-3">
      <input type="text" id="name" name="name" class="form-control rounded-input" placeholder="First Name" autocomplete="off">
    </div>
    <div class="mb-3">
      <input type="text" id="surname" name="surname" class="form-control rounded-input" placeholder="Last Name" autocomplete="off">
    </div>
    <div class="mb-3">
      <input type="email" id="email" name="email" class="form-control rounded-input" placeholder="Email" autocomplete="off">
    </div>
    <div class="mb-3">
      <label for="dob" style="margin-left:13px">Date of birth</label>
      <input type="date" id="dobInput" name="dob" class="form-control rounded-input" min="1900-01-01" max="2099-12-31">
    </div>
  </div>

  <!-- Step 3 - Guardian -->
  <div class="form-step" id="guardianStep">
    <h3 class="step-header">Guardian Details</h3>
    <div class="mb-3">
      <input type="text" id="guardianNameInput" name="guardianName" class="form-control rounded-input" placeholder="Guardian Name" autocomplete="off">
    </div>
    <div class="mb-3">
      <input type="text" id="guardianSurnameInput" name="guardianSurname" class="form-control rounded-input" placeholder="Guardian Surname" autocomplete="off">
    </div>
    <div class="mb-3">
      <input type="email" id="guardianEmailInput" name="guardianEmail" class="form-control rounded-input" placeholder="Guardian Email" autocomplete="off">
    </div>
    <div class="mb-3">
      <input type="date" id="guardianDobInput" name="guardianDob" class="form-control rounded-input" min="1900-01-01" max="2099-12-31">
    </div>
    <div class="mb-3">
      <input type="tel" id="guardianPhoneInput" name="guardianPhone" class="form-control rounded-input" placeholder="Guardian Phone">
    </div>
    <div class="mb-3">
      <select id="guardianGenderInput" name="guardianGender" class="form-control rounded-input">
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </div>
  </div>
<!-- Institution Information Step -->
<div class="form-step" id="institutionStep">
  <h3 class="step-header">Institution Information</h3>
    <div class="mb-3">
      <input type="text" class="form-control rounded-input" placeholder="Enter Institution Name" name="institution_full_name" id="institution_full_name">
    </div>
  
    <div class="mb-3">
      <input type="email" class="form-control rounded-input" placeholder="Enter email address" name="institutionEmail" id="institution_email">
    </div>

</div>

  <!-- Step 4 - Location -->
  <div class="form-step">
    <h3 class="step-header">Location Details</h3>
    <div class="mb-3">
      <input type="text" id="address" name="address" class="form-control rounded-input" placeholder="Address">
    </div>
    <div class="mb-3">
      <input type="tel" id="phone" name="phone" class="form-control rounded-input" placeholder="Phone Number">
    </div>
    <div class="mb-3">
      <select id="country" name="country" class="form-control rounded-input">
        <option value="">Select country</option>
									<?php	
                                                                         //include('../controller/config.php');
									$countrys=selectCountryAllASC('countries_vat');
									foreach ($countrys as $country) {
										$country_name=$country['country_name'];
										$country_code=$country['id'];
										echo '<option value="'.$country_name.'">'.$country_name.'</option>\n';
									}
									?>			
      </select>
    </div>
    <div class="mb-3">
                      			<select type="text" class="form-control rounded-select" id="language"  name="language" autocomplete="off">
                                    <option value="">Select Language</option>
									<?php	
                                                                        // include('../controller/config.php');
									$languages=selectAll('languages');
									foreach ($languages as $language) {
										$language_name=$language['name'];
										$language_code=$language['code'];
										echo "<option value=".$language_code.">$language_name</option>\n";
									}
									?>			
                                </select>
                                	<span><p style="color:grey;"><small>Note:This language will be used for translations within the in app chat only.</small></p></span>
    </div>
  </div>

  <!-- Hidden Account Specific Fields (no visible step) -->
  <div class="d-none">
    <div id="teacherFields">
      <div class="mb-3">
        <label>Do you have a Qualification?</label>
        <div>
          <input type="radio" name="customRadio" id="customRadio1" value="1"> Yes
          <input type="radio" name="customRadio" id="customRadio2" value="0" class="ms-3"> No
        </div>
      </div>
      <div class="mb-3">
        <label>Upload your CV (PDF only, max 1MB)</label>
        <input type="file" id="cv_upload" name="cv_upload" class="form-control rounded-input" accept="application/pdf">
        <small id="cvError" class="text-danger d-block mt-2"></small>
      </div>
      <div class="mb-3">
        <textarea class="form-control rounded-input" id="biography" name="biography" rows="3" maxlength="200" placeholder="Short Bio (max 200 characters)"></textarea>
      </div>
    </div>
    <div id="studentFields">
      <div class="mb-3">
        <label>Select Your Preferences</label>
       <select class="form-control js-example-basic-multiple" name="subject_sub_category[]" multiple="multiple" style="width: 100%;" >
								<option value=""></option>
                                <?php 
								// include('../controller/config.php');
								$categories=selectAll('subject_sub_categories');
								foreach($categories as $cata){
									echo '<option value="'.$cata['id'].'">'.$cata['sub_category_name'].'</option>';
								}
								?>
                                 </select>
								 <span><p><small>Note:You can select one or many preferences.Enter the preferences so we can curate your learning experience.</small></p></span>
      </div>
    </div>
  </div>

  <!-- Step 5 - Password -->
 <div class="form-step">
  <h3 class="step-header">Security</h3>

  <div class="mb-3 password-wrapper">
    <input type="password" id="password" name="password" class="form-control pill-input" placeholder="Enter Password">
    <span class="eye-icon" onclick="togglePassword('password', this)">👁️</span>
  </div>

  <div class="mb-3 password-wrapper">
    <input type="password" id="Vpassword" name="Vpassword" class="form-control pill-input" placeholder="Verify Password">
    <span class="eye-icon" onclick="togglePassword('Vpassword', this)">👁️</span>
  </div>

  <div id="matchMessage" class="text-center"></div>

  <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions" required>
  &nbsp;
  <a href="../uploads/intitution/Scholr terms and conditions.pdf" target="_blank" type="application/pdf">
    Agree to terms and conditions
  </a>

  <div class="g-recaptcha" data-sitekey="6LeXlP4qAAAAAAi4GfMvKEUOpMzYe3SU4kmk0roI"></div>

  <input type="hidden" name="do" value="user_signup" />
  <input type="hidden" name="affiliate" value="<?php if(isset($_GET['c'])){echo $_GET['c'];}else{ echo 0;}?>" />
</div>


  <!-- Navigation -->
  <div class="form-navigation">
<button type="button" id="prevBtn" class="btn btn-primary d-inline-flex align-items-center">
  <i class="fas fa-angles-left me-2"></i> Previous
</button>

<button type="button" id="nextBtn" class="btn btn-primary d-inline-flex align-items-center">
  Next <i class="fas fa-angles-right ms-2"></i>
</button>


    <button type="submit" id="submitBtn" class="hidden">Submit</button>

  </div>
  <input type="hidden" name="account_type" id="account_type">
<input type="hidden" name="educator_type" id="educator_type">
                            </form>                      
</div>

<script>
  let currentStep = 0;
  let selectedAccountType = null;
  let selectedEducatorType = null;
  const steps = document.querySelectorAll('.form-step');
  const nextBtn = document.getElementById('nextBtn');
  const prevBtn = document.getElementById('prevBtn');
  const submitBtn = document.getElementById('submitBtn');
  const accountTypeOptions = document.querySelectorAll('.account-type-option');
function calculateAge(dobString) {
  const today = new Date();
  const dob = new Date(dobString);
  let age = today.getFullYear() - dob.getFullYear();
  const monthDiff = today.getMonth() - dob.getMonth();

  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
    age--;
  }
  return age;
}

function showStep(n) {
  steps.forEach((step, i) => step.classList.remove('active'));

  const educatorStep = document.getElementById('educatorTypeStep');
  const educatorStepIndex = Array.from(steps).indexOf(educatorStep);

  // Handle Educator Step: Only show if account type is Teacher
  if (selectedAccountType === 'Teacher') {
    educatorStep.classList.remove('hidden');
  } else {
    educatorStep.classList.add('hidden');
    if (n === educatorStepIndex) {
      // Skip educator step if current step is it but user is not Teacher
      let nextStep = n + 1;
      while (
        nextStep < steps.length &&
        (steps[nextStep].classList.contains('hidden') || steps[nextStep].style.display === 'none')
      ) {
        nextStep++;
      }
      if (nextStep < steps.length) {
        currentStep = nextStep;
        showStep(currentStep);
        return;
      }
    }
  }

  // Handle Institution account type (replace Personal Info step with Institution Step)
const institutionStep = document.getElementById("institutionStep");

// Find the personal info step by identifying the input field
const personalInfoStep = Array.from(steps).find(step =>
  step.querySelector('#name') && step.querySelector('#surname')
);
const personalInfoStepIndex = Array.from(steps).indexOf(personalInfoStep);
const institutionStepIndex = Array.from(steps).indexOf(institutionStep);

// Hide or show personal and institution steps based on account type
if (selectedAccountType === "Institution") {
  // Show institution info, hide personal info
  institutionStep.classList.remove('hidden');
  personalInfoStep.classList.add('hidden');

  if (n === personalInfoStepIndex) {
    // Skip over personal info step if currently at it
    let nextStep = n + 1;
    while (
      nextStep < steps.length &&
      (steps[nextStep].classList.contains('hidden') || steps[nextStep].style.display === 'none')
    ) {
      nextStep++;
    }

    if (nextStep < steps.length) {
      currentStep = nextStep;
      showStep(currentStep);
      return;
    }
  }
} else {
  // Show personal info, hide institution info
  personalInfoStep.classList.remove('hidden');
  institutionStep.classList.add('hidden');
}


  // Guardian logic (for Students under 18)
  if (steps[n] === guardianStep) {
    const dob = dobInput.value;
    const age = dob ? calculateAge(dob) : null;
    if (selectedAccountType === 'Student' && age !== null && age < 18) {
      guardianStep.classList.remove('hidden');
    } else {
      guardianStep.classList.add('hidden');
      let nextStep = n + 1;
      while (
        nextStep < steps.length &&
        (steps[nextStep].classList.contains('hidden') || steps[nextStep].style.display === 'none')
      ) {
        nextStep++;
      }
      if (nextStep < steps.length) {
        currentStep = nextStep;
        showStep(currentStep);
        return;
      }
    }
  }

  // Activate current step
  steps[n].classList.add('active');

  // Navigation buttons
  prevBtn.style.display = n === 0 ? 'none' : 'inline-flex';
  // Hide nextBtn if it's the Security step
  const currentStepElement = steps[n];
  if (currentStepElement.querySelector('#password')) {
    nextBtn.style.display = 'none';
  } else {
    nextBtn.style.display = n === steps.length - 1 ? 'none' : 'inline-flex';
  }
  submitBtn.classList.toggle('hidden', n !== steps.length - 1);
}



  accountTypeOptions.forEach(option => {
    option.addEventListener('click', () => {
      accountTypeOptions.forEach(opt => opt.classList.remove('selected'));
      option.classList.add('selected');
      selectedAccountType = option.getAttribute('data-type');
      currentStep = 0;
      showStep(currentStep);
    });
  });

 // Existing variables
const accountTypeInput = document.getElementById('account_type');
const educatorTypeInput = document.getElementById('educator_type');

// Step 1: Account type selection
accountTypeOptions.forEach(option => {
  option.addEventListener('click', () => {
    accountTypeOptions.forEach(opt => opt.classList.remove('selected'));
    option.classList.add('selected');
    selectedAccountType = option.getAttribute('data-type');
    
    // ✅ Store in hidden input
    accountTypeInput.value = selectedAccountType;

    currentStep = 0;
    showStep(currentStep);
  });
});

// Step 2: Educator type selection
document.querySelectorAll('.educator-option').forEach(option => {
  option.addEventListener('click', () => {
    document.querySelectorAll('.educator-option').forEach(opt => opt.classList.remove('selected'));
    option.classList.add('selected');
    selectedEducatorType = option.getAttribute('data-educator');
    
    // ✅ Store in hidden input
    educatorTypeInput.value = selectedEducatorType;

    // Move to next step
    let nextStep = currentStep + 1;
    while (nextStep < steps.length && (steps[nextStep].classList.contains('hidden') || steps[nextStep].style.display === 'none')) {
      nextStep++;
    }
    if (nextStep < steps.length) {
      currentStep = nextStep;
      showStep(currentStep);
    }
  });
});



nextBtn.addEventListener('click', () => {
  if (currentStep === 0 && !selectedAccountType) {
    alert('Please select a profile to continue.');
    return;
  }

  let nextStep = currentStep + 1;

  // Skip personal info if Institution is selected
  if (selectedAccountType === 'Institution') {
    const personalInfoStepIndex = Array.from(steps).findIndex(step =>
      step.querySelector('#name') && step.querySelector('#surname')
    );
    if (nextStep === personalInfoStepIndex) {
      nextStep++; // skip personal info step
    }
  }

  while (nextStep < steps.length &&
    (steps[nextStep].classList.contains('hidden') || steps[nextStep].style.display === 'none')
  ) {
    nextStep++;
  }

  if (nextStep < steps.length) {
    currentStep = nextStep;
    showStep(currentStep);
  }
});


  prevBtn.addEventListener('click', () => {
    let prevStep = currentStep - 1;
    while (prevStep >= 0 && (steps[prevStep].classList.contains('hidden') || steps[prevStep].style.display === 'none')) {
      prevStep--;
    }
    if (prevStep >= 0) {
      currentStep = prevStep;
      showStep(currentStep);
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    showStep(currentStep);
  });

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

		 // Function to check password match
		 $(document).ready(function () {
            $("#password").on("input", function () {
                let password = $("#Vpassword").val();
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

  
  $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});/*
 const phoneInputField = document.querySelector("#phone");
   const phoneInput = window.intlTelInput(phoneInputField, {
     utilsScript:
       "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
   });
*/
   const phoneInput = document.querySelector("#phone");
  const countrySelect = document.querySelector("#country");

  // Map country names to country codes
  const countryNameToCode = {
  "Afghanistan": "AF",
  "Albania": "AL",
  "Algeria": "DZ",
  "Andorra": "AD",
  "Angola": "AO",
  "Antigua and Barbuda": "AG",
  "Argentina": "AR",
  "Armenia": "AM",
  "Australia": "AU",
  "Austria": "AT",
  "Azerbaijan": "AZ",
  "Bahamas": "BS",
  "Bahrain": "BH",
  "Bangladesh": "BD",
  "Barbados": "BB",
  "Belarus": "BY",
  "Belgium": "BE",
  "Belize": "BZ",
  "Benin": "BJ",
  "Bhutan": "BT",
  "Bolivia": "BO",
  "Bosnia and Herzegovina": "BA",
  "Botswana": "BW",
  "Brazil": "BR",
  "Brunei": "BN",
  "Bulgaria": "BG",
  "Burkina Faso": "BF",
  "Burundi": "BI",
  "Cabo Verde": "CV",
  "Cambodia": "KH",
  "Cameroon": "CM",
  "Canada": "CA",
  "Central African Republic": "CF",
  "Chad": "TD",
  "Chile": "CL",
  "China": "CN",
  "Colombia": "CO",
  "Comoros": "KM",
  "Congo (Congo-Brazzaville)": "CG",
  "Congo (Congo-Kinshasa)": "CD",
  "Costa Rica": "CR",
  "Croatia": "HR",
  "Cuba": "CU",
  "Cyprus": "CY",
  "Czechia": "CZ",
  "Denmark": "DK",
  "Djibouti": "DJ",
  "Dominica": "DM",
  "Dominican Republic": "DO",
  "Ecuador": "EC",
  "Egypt": "EG",
  "El Salvador": "SV",
  "Equatorial Guinea": "GQ",
  "Eritrea": "ER",
  "Estonia": "EE",
  "Eswatini (Swaziland)": "SZ",
  "Ethiopia": "ET",
  "Fiji": "FJ",
  "Finland": "FI",
  "France": "FR",
  "Gabon": "GA",
  "Gambia": "GM",
  "Georgia": "GE",
  "Germany": "DE",
  "Ghana": "GH",
  "Greece": "GR",
  "Grenada": "GD",
  "Guatemala": "GT",
  "Guinea": "GN",
  "Guinea-Bissau": "GW",
  "Guyana": "GY",
  "Haiti": "HT",
  "Honduras": "HN",
  "Hungary": "HU",
  "Iceland": "IS",
  "India": "IN",
  "Indonesia": "ID",
  "Iran": "IR",
  "Iraq": "IQ",
  "Ireland": "IE",
  "Israel": "IL",
  "Italy": "IT",
  "Jamaica": "JM",
  "Japan": "JP",
  "Jordan": "JO",
  "Kazakhstan": "KZ",
  "Kenya": "KE",
  "Kuwait": "KW",
  "Kyrgyzstan": "KG",
  "Laos": "LA",
  "Latvia": "LV",
  "Lebanon": "LB",
  "Lesotho": "LS",
  "Liberia": "LR",
  "Libya": "LY",
  "Liechtenstein": "LI",
  "Lithuania": "LT",
  "Luxembourg": "LU",
  "Madagascar": "MG",
  "Malawi": "MW",
  "Malaysia": "MY",
  "Maldives": "MV",
  "Mali": "ML",
  "Malta": "MT",
  "Mauritania": "MR",
  "Mauritius": "MU",
  "Mexico": "MX",
  "Moldova": "MD",
  "Monaco": "MC",
  "Mongolia": "MN",
  "Montenegro": "ME",
  "Morocco": "MA",
  "Mozambique": "MZ",
  "Myanmar (Burma)": "MM",
  "Namibia": "NA",
  "Nepal": "NP",
  "Netherlands": "NL",
  "New Zealand": "NZ",
  "Nicaragua": "NI",
  "Niger": "NE",
  "Nigeria": "NG",
  "North Korea": "KP",
  "North Macedonia": "MK",
  "Norway": "NO",
  "Oman": "OM",
  "Pakistan": "PK",
  "Palestine": "PS",
  "Panama": "PA",
  "Papua New Guinea": "PG",
  "Paraguay": "PY",
  "Peru": "PE",
  "Philippines": "PH",
  "Poland": "PL",
  "Portugal": "PT",
  "Qatar": "QA",
  "Romania": "RO",
  "Russia": "RU",
  "Rwanda": "RW",
  "Saudi Arabia": "SA",
  "Senegal": "SN",
  "Serbia": "RS",
  "Seychelles": "SC",
  "Sierra Leone": "SL",
  "Singapore": "SG",
  "Slovakia": "SK",
  "Slovenia": "SI",
  "Solomon Islands": "SB",
  "Somalia": "SO",
  "South Africa": "ZA",
  "South Korea": "KR",
  "South Sudan": "SS",
  "Spain": "ES",
  "Sri Lanka": "LK",
  "Sudan": "SD",
  "Suriname": "SR",
  "Sweden": "SE",
  "Switzerland": "CH",
  "Syria": "SY",
  "Taiwan": "TW",
  "Tajikistan": "TJ",
  "Tanzania": "TZ",
  "Thailand": "TH",
  "Togo": "TG",
  "Trinidad and Tobago": "TT",
  "Tunisia": "TN",
  "Turkey": "TR",
  "Turkmenistan": "TM",
  "Uganda": "UG",
  "Ukraine": "UA",
  "United Arab Emirates": "AE",
  "United Kingdom": "GB",
  "United States": "US",
  "Uruguay": "UY",
  "Uzbekistan": "UZ",
  "Vanuatu": "VU",
  "Vatican City": "VA",
  "Venezuela": "VE",
  "Vietnam": "VN",
  "Yemen": "YE",
  "Zambia": "ZM",
  "Zimbabwe": "ZW"
  }
  /* const iti = window.intlTelInput(phoneInput, {
    initialCountry: "auto",
    geoIpLookup: function(callback) {
      fetch("https://ipwho.is/") // Auto-detect user's country without API key
        .then(response => response.json())
        .then(data => {
          if (data && data.country_code) {
            iti.setCountry(data.country_code); // Set phone input country
            let countryName = Object.keys(countryNameToCode).find(
              key => countryNameToCode[key] === data.country_code
            );
            if (countryName) {
              countrySelect.value = countryName; // Set country name in dropdown
            }
          }
        })
        .catch(() => callback("US")); // Default to US if request fails
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
  });

  // When user selects a country name, update the phone input
  countrySelect.addEventListener("change", function () {
    let countryCode = countryNameToCode[this.value]; // Convert name to code
    if (countryCode) {
      iti.setCountry(countryCode);
    }
  });
*/
</script>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // ----- Form Validation Example -----
    const form = document.querySelector('form');
    if(form){
        form.addEventListener('submit', (e) => {
            let valid = true;

            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            if(emailInput && emailInput.value.trim() === ''){
                emailInput.classList.add('is-invalid');
                valid = false;
            } else if(emailInput){
                emailInput.classList.remove('is-invalid');
            }

            if(passwordInput && passwordInput.value.trim() === ''){
                passwordInput.classList.add('is-invalid');
                valid = false;
            } else if(passwordInput){
                passwordInput.classList.remove('is-invalid');
            }

            if(!valid) e.preventDefault();
        });
    }

    // ----- Show Modal Function -----
    function showModal(id, duration = 0){
        const modalEl = document.getElementById(id);
        if(modalEl){
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
            if(duration > 0){
                setTimeout(() => modal.hide(), duration);
            }
        }
    }

    // ----- PHP-Triggered Modals -----
    <?php if(isset($_GET["do"]) && $_GET["do"] == "login_error"): ?>
        showModal('login_error', 3000);
    <?php endif; ?>

    <?php if(isset($_GET["alert_message"])): ?>
        <?php if($_GET["alert_message"] == 2): ?>
            showModal('signup_file_error', 10000);
        <?php elseif($_GET["alert_message"] == 3): ?>
            showModal('signup_degree_error', 10000);
             <?php elseif($_GET["alert_message"] == 5): ?>
            showModal('signup_email_error', 10000);
        <?php endif; ?>
    <?php endif; ?>

});
</script>

<!-- Modals -->
<div class="modal fade" id="login_error" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">    
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <strong style="color:red">Warning!</strong> Email or Password is Incorrect.
      </div>
    </div>
  </div>
</div>

<!--warning! - Email or Password is Incorrect-->
	<div class="modal fade" id="signup_email_error" tabindex="-1" role="dialog"  aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:red; font-size:14px">Warning!</strong> Account with this mail already exists.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->

<div class="modal fade" id="signup_file_error" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">    
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Warning</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <strong style="color:blue">Error!</strong> Only PDFs are allowed when uploading files.
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="signup_degree_error" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">    
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Warning</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <strong style="color:blue">Error!</strong> Degree is required when applying.
      </div>
    </div>
  </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>
