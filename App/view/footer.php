
<!--Modal-Enquiry form-->
<div class="divChat">
<div class="modal msk-fade" id="modalEnquiryForm" tabindex="-1" role="dialog" aria-labelledby="modalEnquiryForm" aria-hidden="true">
  <div class="modal-dialog">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="panel">
            <div class="panel-heading bg-orange">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
              </button>
              <h4 class="modal-title custom_align" id="Heading">Send Enquiry</h4>
            </div>

            <form id="enquiryForm">
              <div class="panel-body">
                <div class="form-group">
                  <label for="enquiryText">Your Message:</label>
                  <textarea id="enquiryText" class="form-control rounded-input" rows="5" placeholder="Type your enquiry here..." required></textarea>
                </div>
                <input type="hidden" id="studentIndex">
                <input type="hidden" id="educatorIndex">
              </div>

              <div class="panel-footer bg-gray-light">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitEnquiryBtn" style="float: right;">
                  <i class="fa fa-paper-plane"></i> Send Enquiry
                </button>
              </div>
            </form>

          </div><!--/.panel-->
        </div><!--/.col-md-6-->
      </div><!--/.row-->
    </div><!-- /.container -->
  </div><!-- /.modal-dialog -->
</div><!--/.Modal-Enquiry form-->
</div>


  <script>
    function showPreviewModal(Previewform){	
//MSK-00147
	var Id = $(Previewform).data("id"); 
	var myArray7 = Id.split(',');
	
	var std_id=myArray7[0];
	var grade=myArray7[1];
	 //console.log(grade);
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00150
				//console.log(xhttp.responseText)
				var myArray9 = eval( xhttp.responseText );
				
				document.getElementById("full_name22").innerHTML =myArray9[1];
				document.getElementById("subject22").innerHTML =myArray9[8];
				document.getElementById("hname22").innerHTML ="Student Perfomance Report";
				document.getElementById("attendance_comment11").innerHTML =myArray9[11];
				document.getElementById("concept_comment11").innerHTML =myArray9[12];
				document.getElementById("practical_comment11").innerHTML =myArray9[13];
				document.getElementById("problem_solving_comment11").innerHTML =myArray9[14];
				document.getElementById("photo33").src ="../"+myArray9[6];
				document.getElementById("communication_comment11").innerHTML =myArray9[15];
				document.getElementById("positive_feedback11").innerHTML =myArray9[16];
				document.getElementById("behavior_comment11").innerHTML =myArray9[17];
				document.getElementById("additional_notes_comment11").innerHTML =myArray9[18];
                document.getElementById("overall_comment11").innerHTML =myArray9[19];
				document.getElementById("focus_areas11").innerHTML =myArray9[20];
                document.getElementById("goals_of_improvement_comment11").innerHTML =myArray9[21];
				document.getElementById("date_created").innerHTML =myArray9[22];
				document.getElementById("areas_of_improvement11").innerHTML =myArray9[24];
				document.getElementById("recommendation_comment11").innerHTML =myArray9[25];

			
				$('#id3').data('id',myArray9[0]);
				$('#id44').data('id',myArray9[0]+','+grade);	
				$('#id43').data('id',myArray9[0]+','+grade);	

                //educator reviews
                var starAarray=myArray9[23];

           var num =0;
		   var num1 =1;
		   var num2 =2;
		   var num3 =3;
		   var num4 =4;
		   var num5 =5;
		   var num6 =6;

		   var value= myArray9[26];
		   var value1= myArray9[27];
		   var value2= myArray9[28];
		   var value3= myArray9[29];
		   var value4= myArray9[30];
		   var value5= myArray9[31];
		   var value6= myArray9[32];

           var roundback1=value;
		   var roundback2=value1;
		   var roundback3=value2;
		   var roundback4=value3;
		   var roundback5=value4;
		   var roundback6=value5;
		   var roundback7=value6;

      document.getElementById("rate"+num).innerText=roundback1;
	  document.getElementById("rate"+num1).innerText=roundback2;
	  document.getElementById("rate"+num2).innerText=roundback3;
	  document.getElementById("rate"+num3).innerText=roundback4;
	  document.getElementById("rate"+num4).innerText=roundback5;
	  document.getElementById("rate"+num5).innerText=roundback6;
	  document.getElementById("rate"+num6).innerText=roundback7;

      if(roundback1==1){
        star11=document.getElementById(num+"star1");
        star11.classList.add("checked");

      }
      if(roundback1==2){
        star11=document.getElementById(num+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num+"star2");
        star12.classList.add("checked");
      }
      if(roundback1==3){
        star11=document.getElementById(num+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num+"star3");
        star13.classList.add("checked");
      }
      if(roundback1==4){
        star11=document.getElementById(num+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num+"star4");
        star14.classList.add("checked");
      }
      if(roundback1==5){
        star11=document.getElementById(num+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num+"star5");
        star15.classList.add("checked");
      }
//222222222222222222222222222
	  if(roundback2==1){
        star11=document.getElementById(num1+"star1");
        star11.classList.add("checked");

      }
      if(roundback2==2){
        star11=document.getElementById(num1+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num1+"star2");
        star12.classList.add("checked");
      }
      if(roundback2==3){
        star11=document.getElementById(num1+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num1+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num1+"star3");
        star13.classList.add("checked");
      }
      if(roundback2==4){
        star11=document.getElementById(num1+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num1+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num1+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num1+"star4");
        star14.classList.add("checked");
      }
      if(roundback2==5){
        star11=document.getElementById(num1+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num1+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num1+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num1+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num1+"star5");
        star15.classList.add("checked");
      }

	  ///33333333333333333333333333333
	  if(roundback3==1){
        star11=document.getElementById(num2+"star1");
        star11.classList.add("checked");

      }
      if(roundback3==2){
        star11=document.getElementById(num2+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num2+"star2");
        star12.classList.add("checked");
      }
      if(roundback3==3){
        star11=document.getElementById(num2+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num2+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num2+"star3");
        star13.classList.add("checked");
      }
      if(roundback3==4){
        star11=document.getElementById(num2+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num2+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num2+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num2+"star4");
        star14.classList.add("checked");
      }
      if(roundback3==5){
        star11=document.getElementById(num2+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num2+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num2+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num2+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num2+"star5");
        star15.classList.add("checked");
      }
	  
	  ///4444444444444444444444444444444444444444

	  if(roundback4==1){
        star11=document.getElementById(num3+"star1");
        star11.classList.add("checked");

      }
      if(roundback4==2){
        star11=document.getElementById(num3+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num3+"star2");
        star12.classList.add("checked");
      }
      if(roundback4==3){
        star11=document.getElementById(num3+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num3+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num3+"star3");
        star13.classList.add("checked");
      }
      if(roundback4==4){
        star11=document.getElementById(num3+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num3+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num3+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num3+"star4");
        star14.classList.add("checked");
      }
      if(roundback4==5){
        star11=document.getElementById(num3+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num3+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num3+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num3+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num3+"star5");
        star15.classList.add("checked");
      }
    
				////555555555555555555555555555555

				if(roundback5==1){
        star11=document.getElementById(num4+"star1");
        star11.classList.add("checked");

      }
      if(roundback5==2){
        star11=document.getElementById(num4+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num4+"star2");
        star12.classList.add("checked");
      }
      if(roundback5==3){
        star11=document.getElementById(num4+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num4+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num4+"star3");
        star13.classList.add("checked");
      }
      if(roundback5==4){
        star11=document.getElementById(num4+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num4+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num4+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num4+"star4");
        star14.classList.add("checked");
      }
      if(roundback5==5){
        star11=document.getElementById(num4+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num4+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num4+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num4+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num4+"star5");
        star15.classList.add("checked");
      }

	  ///6666666666666666666666666666666666666666

	  if(roundback6==1){
        star11=document.getElementById(num5+"star1");
        star11.classList.add("checked");

      }
      if(roundback6==2){
        star11=document.getElementById(num5+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num5+"star2");
        star12.classList.add("checked");
      }
      if(roundback6==3){
        star11=document.getElementById(num5+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num5+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num5+"star3");
        star13.classList.add("checked");
      }
      if(roundback6==4){
        star11=document.getElementById(num5+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num5+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num5+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num5+"star4");
        star14.classList.add("checked");
      }
      if(roundback6==5){
        star11=document.getElementById(num5+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num5+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num5+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num5+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num5+"star5");
        star15.classList.add("checked");
      }
	 
			///7777777777777777777777777777777777777777
	
      var star88=value+value1+value2+value3+value4+value5+value6;
	 // console.log(star88);
      var reviews1=6;
      var rating1=star88/reviews1;
      var roundback7=Math.floor(rating1);
			if(roundback7==1){
        star11=document.getElementById(num6+"star1");
        star11.classList.add("checked");

      }
      if(roundback7==2){
        star11=document.getElementById(num6+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num6+"star2");
        star12.classList.add("checked");
      }
      if(roundback7==3){
        star11=document.getElementById(num6+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num6+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num6+"star3");
        star13.classList.add("checked");
      }
      if(roundback7==4){
        star11=document.getElementById(num6+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num6+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num6+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num6+"star4");
        star14.classList.add("checked");
      }
      if(roundback7==5){
        star11=document.getElementById(num6+"star1");
        star11.classList.add("checked");
        star12=document.getElementById(num6+"star2");
        star12.classList.add("checked");
        star13=document.getElementById(num6+"star3");
        star13.classList.add("checked");
        star14=document.getElementById(num6+"star4");
        star14.classList.add("checked");
        star15=document.getElementById(num6+"star5");
        star15.classList.add("checked");
      }

	  //end educator review

    		}
			
  		};			
    xhttp.open("GET", "../model/get_educator_report.php?id=" + std_id+"&course_id="+grade , true);												
  	xhttp.send();//MSK-00149--End Ajax
	
};

$(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});

function togglePassword1(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.textContent = "🙈"; // Change to "hide" icon
            } else {
                input.type = "password";
                icon.textContent = "👁️"; // Change back to "show" icon
            }
        }


// Example exchange rates from the database (Replace this with actual API/database call)
        // Exchange rates (Replace with actual API/database call)
       /* const exchangeRates = {
            "USD": { "EUR": 0.92, "ZAR": 18.5, "USD": 1 },
            "EUR": { "USD": 1.09, "ZAR": 20, "EUR": 1 },
            "ZAR": { "USD": 0.054, "EUR": 0.05, "ZAR": 1 }
        };*/
/* remove
        fetch('exchangerates.php')
    .then(response => response.json())
    .then(exchangeRates1 => {
      //  console.log(exchangeRates1); // Use exchangeRates like your previous JS object
      const exchangeRates=exchangeRates1;
   

        // Currency flags
      /*  const currencyFlags = {
            "USD": "https://flagcdn.com/w40/us.png",
            "EUR": "https://flagcdn.com/w40/eu.png",
            "ZAR": "https://flagcdn.com/w40/za.png"
        };*/
   /* remove     fetch('currencyFlags.php')
    .then(response => response.json())
    .then(currencyFlags => {
        //console.log(currencyFlags); // Display currency flags dynamically
   
        // Set stored currency from localStorage (if exists)
        let storedCurrency = localStorage.getItem("selectedCurrency") || "USD";
          $(document).ready(function () {
        $("#currencySelect").on("change", function () {
            let selectedCurrency = $(this).val();
            localStorage.setItem("selectedCurrency", selectedCurrency);

            // Update cookie via AJAX
            $.ajax({
                url: "update_currency.php",
                type: "POST",
                data: { currency: selectedCurrency, set_cookie: true },
                success: function (response) {
                //    console.log("Cookie Updated:", response);
                }
            });
        });
    });
        $("#currencySelect").val(storedCurrency);
        $("#currencyFlag").attr("src", currencyFlags[storedCurrency]);
        updatePrices(storedCurrency);

        // Listen for currency change
        $("#currencySelect").on("change", function() {
            let selectedCurrency = $(this).val();
            localStorage.setItem("selectedCurrency", selectedCurrency); // Save to localStorage
              $(document).ready(function () {
        $("#currencySelect").on("change", function () {
            let selectedCurrency = $(this).val();
            localStorage.setItem("selectedCurrency", selectedCurrency);

            // Update cookie via AJAX
            $.ajax({
                url: "update_currency.php",
                type: "POST",
                data: { currency: selectedCurrency, set_cookie: true },
                success: function (response) {
                    console.log("Cookie Updated:", response);
                }
            });
        });
    });
            updatePrices(selectedCurrency);
        });

        function updatePrices(newCurrency) {
            $("#currencyFlag").attr("src", currencyFlags[newCurrency]); // Update flag

            $(".tab").each(function() {
                let originalPrice = parseFloat($(this).attr("data-original"));
                let originalCurrency = $(this).attr("data-original-currency");

                if (exchangeRates[originalCurrency] && exchangeRates[originalCurrency][newCurrency]) {
                    let convertedPrice = (originalPrice * exchangeRates[originalCurrency][newCurrency]).toFixed(2);
                    $(this).find(".price").text(`${convertedPrice} ${newCurrency}`);
                }
            });
        }

        // Handle enroll button click (open correct modal with price)
        $(".enroll-btn").on("click", function(event) {
            event.preventDefault();
            let selectedCurrency = localStorage.getItem("selectedCurrency") || "USD";
            let course = $(this).closest(".tab");
            let priceText = course.find(".price").text();
            let convertedPrice = priceText.split(" ")[0];

            if (selectedCurrency === "ZAR") {
                $("#total_amount2").text(priceText);
                $("#amount").val(convertedPrice);
                openModal("#modalUpdateform2");
            } else {
                $("#total_amount1").text(priceText);
                $("#total_amount").val(convertedPrice);
                openModal("#modalUpdateform");
            }
        });

        function openModal(modalId) {
            $(".modal").removeClass("active");
            $(".modal-overlay").addClass("active");
            $(modalId).addClass("active");
        }

        function closeModal() {
            $(".modal").removeClass("active");
            $(".modal-overlay").removeClass("active");
        }
      })
      .catch(error => console.error('Error fetching flags:', error));
      })
      .catch(error => console.error('Error fetching exchange rates:', error));*/

    /* PART2 CODE  $(document).ready(function () {
    // Fetch exchange rates and currency flags in parallel
    Promise.all([
        fetch("exchangerates.php").then(response => response.json()),
        fetch("currencyFlags.php").then(response => response.json())
    ])
    .then(([exchangeRates, currencyFlags]) => {
        let storedCurrency = localStorage.getItem("selectedCurrency") || "USD";

        // Initialize currency select and flag
        $("#currencySelect").val(storedCurrency);
        $("#currencyFlag").attr("src", currencyFlags[storedCurrency]);
        updatePrices(storedCurrency);

        // Event listener for currency change
        $("#currencySelect").on("change", function () {
            let selectedCurrency = $(this).val();
            localStorage.setItem("selectedCurrency", selectedCurrency);

            // Update currency cookie via AJAX
            $.post("update_currency.php", { currency: selectedCurrency, set_cookie: true });

            // Update UI
            $("#currencyFlag").attr("src", currencyFlags[selectedCurrency]);
            updatePrices(selectedCurrency);
        });

        // Update prices based on selected currency
        function updatePrices(newCurrency) {
            $(".tab").each(function () {
                let originalPrice = parseFloat($(this).attr("data-original"));
                let originalCurrency = $(this).attr("data-original-currency");

                if (exchangeRates[originalCurrency] && exchangeRates[originalCurrency][newCurrency]) {
                    let convertedPrice = (originalPrice * exchangeRates[originalCurrency][newCurrency]).toFixed(2);
                    $(this).find(".price").text(`${convertedPrice} ${newCurrency}`);
                }
            });
        }

        // Handle enroll button clicks and open the correct modal
        $(".enroll-btn").on("click", function (event) {
            event.preventDefault();
            let selectedCurrency = localStorage.getItem("selectedCurrency") || "USD";
            let course = $(this).closest(".tab");
            let priceText = course.find(".price").text();
            let convertedPrice = priceText.split(" ")[0];

            if (selectedCurrency === "ZAR") {
                $("#total_amount2").text(priceText);
                $("#amount").val(convertedPrice);
                openModal("#modalUpdateform2");
            } else {
                $("#total_amount1").text(priceText);
                $("#total_amount").val(convertedPrice);
                openModal("#modalUpdateform");
            }
        });

        // Modal functions
        function openModal(modalId) {
            $(".modal").removeClass("active");
            $(".modal-overlay").addClass("active");
            $(modalId).addClass("active");
        }

        function closeModal() {
            $(".modal").removeClass("active");
            $(".modal-overlay").removeClass("active");
        }
    })
    .catch(error => console.error("Error fetching data:", error));
});
END OF PART 2 CODE*/

  // Open the modal and set hidden inputs
    // Open modal & inject data
  $(document).on('click', '.right', function () {
    const studentIndex = $(this).data('student-index');
    const educatorIndex = $(this).data('educator-index');
    
    $('#studentIndex').val(studentIndex);
    $('#educatorIndex').val(educatorIndex);
    $('#enquiryText').val('');
    $('#modalEnquiryForm').modal('show');
  });

  // Submit enquiry via AJAX POST
  $('#enquiryForm').on('submit', function (e) {
    e.preventDefault();
    var msg=$('#enquiryText').val().trim();
    var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
    var mailformat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var urlRegex = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
    var mom = $('.divChat');
  if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
       ////////////////////
    const data = {
      studentIndex: $('#studentIndex').val(),
      educatorIndex: $('#educatorIndex').val(),
      message: $('#enquiryText').val().trim()
    };

    if (data.message === '') {
      alert('Please enter your enquiry.');
      return;
    }

    $.ajax({
      url: '../model/handle_enquiry.php',
      method: 'POST',
      data: data,
      success: function (response) {
        try {
          const res = JSON.parse(response);
          if (res.status === 1) {
            $('#modalEnquiryForm').modal('hide');
            alert('Enquiry sent successfully!');
          } else {
            alert('Failed: ' + res.message);
          }
        } catch (e) {
          alert('Unexpected server response.');
        }
      },
      error: function () {
        alert('An error occurred while sending the enquiry.');
      }
    });
    ///////
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }

  });
  </script>
   <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>


  <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 1.0.0
      </div>
        <strong>Copyright &copy; <?php date('Y')?> |  <a href="#">Scholr Knowledge Systems (Pty) Ltd</a>.</strong> All rights reserved.
     </footer>
    
  </body>
 
<script>
  
document.addEventListener("DOMContentLoaded", function () {
  function startFilteredTour(steps, tourSeenKey, modalId, startBtnId, onCompleteMessage) {
    const modal = document.getElementById(modalId);
    const startBtn = document.getElementById(startBtnId);

    if (modal && startBtn) {   // !localStorage.getItem(tourSeenKey) &&
      $('#' + modalId).modal('show');

      startBtn.addEventListener('click', function () {
        $('#' + modalId).modal('hide');
      //  localStorage.setItem(tourSeenKey, 'true');

        const validSteps = steps.filter(step => document.querySelector(step.element));

        if (validSteps.length > 0) {
          const intro = introJs();
          intro.setOptions({
            steps: validSteps,
            showProgress: true,
            showBullets: false,
            exitOnOverlayClick: true,
            disableInteraction: false,
            scrollToElement: true,
            scrollTo: 'element',
            hidePrev: false,
            nextLabel: 'Next →',
            prevLabel: '← Back',
            doneLabel: '🎉 Done'
          });

          intro.oncomplete(() => alert(onCompleteMessage));
          intro.onexit(() => console.log(`${modalId} tour exited.`));

          intro.start();
        }
      });
    }
  }

  // === Educator Earnings Tour
  startFilteredTour([
    { element: '#payment-instuction', intro: `💰 <strong>Payment Instructions</strong><br>Learn how we process your payments.`, title: "Payment Instructions" },
    { element: '#view-payments', intro: `📊 <strong>View Earnings</strong><br>Track your payouts, commissions, and earning history here.`, title: "Earnings Report" },
    { element: '#request-payment', intro: `📤 <strong>Request Payment</strong><br>Submit payout requests and choose your preferred method.`, title: "Make Payment Request" }
  ], 'educatorEarningsTourSeen', 'educatorEarningsTourModal', 'startEducatorEarningsTour', '🎓 You’re now ready to manage your earnings!');

  // === Educator Communication Tools
  startFilteredTour([
    { element: '#msg', intro: `💬 <strong>Send Messages</strong><br>Type your message and click the send icon to deliver it.`, title: "Messaging" },
    { element: '#attach-file', intro: `📎 <strong>Attach Files</strong><br>Upload PDFs, images, or documents for students.`, title: "File Sharing" }
  ], 'educatorCommTourSeen', 'educatorCommTourModal', 'startEducatorCommTour', '🎓 You’re now ready to use the communication tools!');

  // === Student Courses Tour
  startFilteredTour([
    { element: '#step-monitoring', intro: `<strong>Monitor Progress</strong><br>View real-time updates on student activity and performance.`, title: "Student Monitoring" },
    { element: '#step-course-material', intro: `<strong>Access Materials</strong><br>Access all course content, lessons, and resources.`, title: "Course Materials" },
    { element: '#step-review-educator', intro: `<strong>Review Educators</strong><br>Rate and provide feedback to instructors.`, title: "Educator Reviews" },
    { element: '#step-cancel-course', intro: `<strong>Cancel Enrollments</strong><br>Unenroll from courses that are no longer needed.`, title: "Manage Enrollments" },
    { element: '#step-report-educator', intro: `<strong>Report Issues</strong><br>Raise concerns about an educator.`, title: "Report Educator" },
    { element: '#step-book-slot', intro: `<strong>Book Slots</strong><br>Select preferred times for live sessions or assessments.`, title: "Class Scheduling" }
  ], 'studentCoursesTourSeen', 'studentCoursesTourModal', 'startStudentCoursesTour', '🎓 You’re now ready to explore your courses!');

  // === Student Timetable
  startFilteredTour([
    { element: '#live-session-join', intro: `📆 <strong>Join Live Sessions</strong><br>Click a scheduled slot to enter the live class.`, title: "Live Sessions" }
  ], 'studentTimetableTourSeen', 'studentTimetableTourModal', 'startStudentTimetableTour', '🎓 You’re now ready to manage your timetable!');

  // === Student Profile
  startFilteredTour([
    { element: '#student-login-help', intro: `🔐 <strong>Login Help</strong><br>Click “Forgot Password” to reset your credentials.`, title: "Login Help" }
  ], 'studentProfileTourSeen', 'studentProfileTourModal', 'startStudentProfileTour', '🎓 You’re now ready to manage your profile!');

  // === Parent Tour
  startFilteredTour([
    { element: '#view-child-profiles', intro: `👨‍👩‍👧 <strong>Child Profiles</strong><br>View and manage your children's educational profiles.`, title: "Profiles" },
    { element: '#child-subjects-timetable', intro: `📘 <strong>Subjects & Schedule</strong><br>Track enrolled subjects and weekly timetables.`, title: "Subjects & Timetable" },
    { element: '#child-performance-reports', intro: `📄 <strong>Performance Reports</strong><br>Review progress reports from instructors.`, title: "Performance Reports" },
    { element: '#step-monitoring', intro: `<strong>Monitor Progress</strong><br>View real-time updates on student activity and performance.`, title: "Student Monitoring" },
    { element: '#child-performance-overal', intro: `📄 <strong>Overal Performance Rating</strong><br>Your child's overal perfomance.`, title: "Overal Performance" }
  ], 'parentTourSeen', 'parentTourModal', 'startParentTour', '🎓 You’re now ready to support your child’s learning!');

  // === Affiliator Tour
  startFilteredTour([
    { element: '#affiliator-login', intro: `🔐 <strong>Affiliator Login</strong><br>Use your credentials or reset password if needed.`, title: "Login" },
    { element: '#btnEdit', intro: `📝 <strong>Edit Profile</strong><br>Update personal and contact information.`, title: "Profile" },
    { element: '#withdrawal-history', intro: `📊 <strong>Withdrawal History</strong><br>Track all past payout transactions.`, title: "Payments" },
    { element: '#get-referral-link', intro: `🔗 <strong>Referral Link</strong><br>Generate and share your unique referral link.`, title: "Referral" },
    { element: '#add-bank-info', intro: `🏦 <strong>Bank Information</strong><br>Ensure payout details are accurate.`, title: "Bank Details" },
    { element: '#save-bank-info', intro: `🏦 <strong>Bank Information</strong><br>Save or Update your payout details .`, title: "Bank Details" },
     { element: '#affil-instruction', intro: `📊 <strong>Instructions</strong><br>Read affiliation instructions.`, title: "Instructions" },
     { element: '#affil-lines', intro: `📊 <strong>Affiliations</strong><br>When your affiliation link is used you will see the details here and the commission you earn per enrollment.`, title: "Affiliations" },
      { element: '#step-share-course', intro: `<strong>Share</strong><br>Copy and share your profile link easily so that students will view your personalized profile only.`, title: "Share", position: 'top' }
  ], 'affiliatorTourSeen', 'affiliatorTourModal', 'startAffiliatorTour', '🎓 You’re now ready to grow your affiliate network!');

  // === Institution Admin Tour
  startFilteredTour([
    { element: '#institution-login', intro: `🏫 <strong>Institution Login</strong><br>Secure login for institution administrators.`, title: "Login" },
    { element: '#edit-institution-profile', intro: `📝 <strong>Edit Profile</strong><br>Update your institution’s information.`, title: "Profile" },
    { element: '#add-venue', intro: `📍 <strong>Add Venue</strong><br>Ensure that clearly defined, attractive physical venue locations are added for purchase or access. Use high-quality, appealing images to increase venue attraction. Under each Venue Type, highlight key features and amenities of the location to aid decision-making and enhance engagement..`, title: "Venues" },
    { element: '#btnSubmit', intro: `📈 <strong>Save Educator</strong><br>When you save the educator they will receive an email with password and username, make sure you put in the correct email.`, title: "Educator" },
     {
    element: '#divVenueAddress',
    intro: `📌 <strong>Physical Location</strong><br>Provide a clear and accurate physical address. Choose locations that are accessible and attractive to students.`,
    title: "Location Details"
  },
  {
    element: '#divVenueType',
    intro: `🏷️ <strong>Venue Type & Features</strong><br>Select the appropriate venue type and highlight key amenities (e.g. seating capacity, Wi-Fi, air conditioning) to help users make informed decisions.`,
    title: "Features & Classification"
  },
  {
    element: '#image-section',
    intro: `🖼️ <strong>Venue Images</strong><br>Upload high-quality, appealing images of the venue. This boosts visibility and increases interest.`,
    title: "Visual Appeal"
  },
  {
    element: '#btnvenueSubmit',
    intro: `✅ <strong>Submit Venue</strong><br>Once submitted, the venue will go through a vetting process. Final pricing and listing approval will be determined after review.`,
    title: "Verification & Pricing"
  }
  , { element: '#edit-approved-venue', intro: `⚙️ <strong>Use Actions to edit,publish and delete Approved Venue</strong><br>Manage satellite or approved locations.`, title: "Manage Venues" },
    { element: '#course-routing', intro: `🔗 <strong>Course Routing</strong><br>Assign the subjects/courses that you have created to your institution educators so that they can able to teach enrolled students.`, title: "COURSE ALLOCATION" },
     { element: '#course-routing-list', intro: `🔗 <strong>Course Routing</strong><br>List of all the courses/subject and the educator that are assigned to the courses.`, title: "COURSE ALLOCATION LISTS" },
    { element: '#add-educator', intro: `🏦 <strong>Add educator</strong><br>Add your institution educators that will be teaching under your institution.`, title: "Educator" }
  ], 'institutionAdminTourSeen', 'institutionAdminTourModal', 'startInstitutionAdminTour', '🎓 You’re now ready to manage your Platform!');

  // === Dashboard Tour
  startFilteredTour([
    { element: '#step-sidebar', intro: `<strong>Sidebar Navigation</strong><br>Access all platform modules from here.`, title: "Navigation", position: 'right' },
    { element: '#step-notifications', intro: `<strong>Notifications</strong><br>Stay updated with system alerts.`, title: "Notifications", position: 'left' },
    { element: '#friend_request', intro: `<strong>Friend Requests</strong><br>View and accept connection requests.`, title: "Connections", position: 'left' },
    { element: '#unread_msg', intro: `<strong>Messages</strong><br>Check and reply to messages.`, title: "Messages", position: 'left' },
    { element: '#step-profile', intro: `<strong>My Profile</strong><br>Access and update personal information.`, title: "Profile", position: 'left' },
    { element: '#step-dashboard', intro: `<strong>Dashboard Overview</strong><br>Quick insights into performance and activities.`, title: "Dashboard", position: 'bottom' },
    { element: '#step-dashboard2', intro: `<strong>Visual Analytics</strong><br>See visual summaries of your metrics.`, title: "Analytics", position: 'right' },
     { element: '#live-session-join', intro: `📆 <strong>Join Live Sessions</strong><br>This is were you will see your timetable and click to join if you are a student have live sessions.`, title: "Live Sessions" }
  ], 'dashboardTourSeen', 'startTourModal', 'startTour', '🎓 You’re now ready to navigate the dashboard!');

  // === Course Creation Tour
  startFilteredTour([
    { element: '#step-create-course-content', intro: `<strong>Course Builder</strong><br>Provide detailed course content here.`, title: "Create Course", position: 'top' },
    { element: '#DivTimetable', intro: `<strong>Timetable</strong><br>Set your teaching availability.`, title: "Scheduling", position: 'top' },
    { element: '#step-preview-course', intro: `<strong>Preview</strong><br>Check how your course will appear to learners.`, title: "Preview", position: 'right' },
    { element: '#step-edit-course', intro: `<strong>Publish</strong><br>Submit your course when ready.`, title: "Publish", position: 'right' },
    { element: '#step-promote-course', intro: `<strong>Promote</strong><br>Use marketing tools to boost visibility.`, title: "Promote", position: 'left' },
    { element: '#step-share-course', intro: `<strong>Share</strong><br>Copy and share your course link easily.`, title: "Share", position: 'top' }
  ], 'courseCreationTourSeen', 'startCourseCreationTourModal', 'startCourseCreationTour', '🎓 Your course is ready for learners!');

  // === Consultation Creation Tour
  startFilteredTour([
    { element: '#step-create-Consultation-content', intro: `<strong>Consultation Builder</strong><br>Provide detailed Consultation content here.`, title: "Create Consultation", position: 'top' },
    { element: '#DivTimetable', intro: `<strong>Booking Schedule</strong><br>Set your consulting availability.`, title: "Scheduling", position: 'top' },
    { element: '#step-preview-Consultation', intro: `<strong>Preview</strong><br>Check how your Consultation will appear to clients.`, title: "Preview", position: 'right' },
    { element: '#step-edit-Consultation', intro: `<strong>Publish</strong><br>Submit your Consultation when ready.`, title: "Publish", position: 'right' },
    { element: '#step-promote-Consultation', intro: `<strong>Promote</strong><br>Use marketing tools to boost visibility.`, title: "Promote", position: 'left' },
    { element: '#step-share-Consultation', intro: `<strong>Share</strong><br>Copy and share your Consultation link easily.`, title: "Share", position: 'top' }
  ], 'ConsultationCreationTourSeen', 'startConsultationCreationTourModal', 'startConsultationCreationTour', '🎓 Your Consultation is ready for clients!');

  // === Explorer Tour
  startFilteredTour([
    { element: '#step-search', intro: `<strong>Search Courses</strong><br>Search by course name, educator, or tag.`, title: "Search", position: 'bottom' },
    { element: '#step-category-list', intro: `<strong>Browse Categories</strong><br>Switch between tabs for different offerings.`, title: "Categories", position: 'top' },
    { element: '#step-courses-link', intro: `<strong>All Courses</strong><br>View all available courses.`, title: "Courses", position: 'bottom' },
    { element: '#step-satellite-link', intro: `<strong>Satellite Campuses</strong><br>Explore courses by alternate campuses.`, title: "Campuses", position: 'bottom' },
    { element: '#step-educators-link', intro: `<strong>Explore Educators</strong><br>View instructor profiles and ratings.`, title: "Educators", position: 'bottom' },
    { element: '#step-practitioners-link', intro: `<strong>Verified Practitioners</strong><br>Connect with professionals.`, title: "Practitioners", position: 'bottom' },
    { element: '#step-students-link', intro: `<strong>Students</strong><br>Explore student profiles and networks.`, title: "Students", position: 'bottom' },
    /*< if ($get_user['type'] == 'Admin2') { ?>
    { element: '#step-institutions-link', intro: `<strong>Manage Institutions</strong><br>Admin-only panel to manage institutions.`, title: "Institutions", position: 'bottom' },
    < } ?>*/
    { element: '#step-currency-selector', intro: `<strong>Currency Selector</strong><br>Change pricing to your preferred currency.`, title: "Currency", position: 'left' },
    { element: '#step-tabs', intro: `<strong>Course Tabs</strong><br>Explore popular, recent, and trending content.`, title: "Tabs", position: 'top' },
    { element: '#step-filter-wrapper', intro: `<strong>Filters</strong><br>Refine search by tags, ratings, and more.`, title: "Filters", position: 'top' }
  ], 'explorerTourSeen', 'explorerTourModal', 'startexplorerTour', '🎓 You’re now ready to explore the platform!');

});


</script>
<script>
function checkOnlineStatus() {
    const userIds = Array.from(document.querySelectorAll('[data-user-id]')).map(el => el.dataset.userId);
     //console.log(userIds);
fetch('../model/check_status.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'user_ids=' + encodeURIComponent(JSON.stringify(userIds))
})
.then(res => res.text()) // Use .text() to inspect raw response
.then(raw => {
    //console.log("Raw response from PHP:", raw);
    try {
        const onlineIds = JSON.parse(raw);
        //console.log("Parsed online IDs:", onlineIds);

        document.querySelectorAll('[data-user-id]').forEach(el => {
            const dot = el.querySelector('.status-dot');
            if (onlineIds.includes(parseInt(el.dataset.userId))) {
                dot.style.display = 'inline-block';
            } else {
                dot.style.display = 'none';
            }
        });
    } catch (e) {
        //console.error("Failed to parse JSON:", e);
    }
});

}

// Run on load and then every 15 sec
checkOnlineStatus();
setInterval(checkOnlineStatus, 15000);

// Update session activity
setInterval(() => fetch('../model/update_status.php'), 60000);

document.querySelectorAll('.image-upload-box').forEach((box, index) => {
  const input = box.querySelector('.file-input');
  const preview = box.querySelector('.preview-img');
  const browseBtn = box.querySelector('.upload-btn');
  const errorText = box.querySelector('.error-text');

  const placeholderIcon = "../uploads/drag_and_drop_image.png";
  const maxSize = 800 * 1024;
  const allowedTypes = ['image/jpeg', 'image/png'];

  // Initial placeholder image
  preview.src = "../uploads/drag_and_drop_image.png";
  preview.style.backgroundImage = `url(${placeholderIcon})`;

  // Button click opens file input
  browseBtn.addEventListener('click', () => input.click());

  // File selected via browse
  input.addEventListener('change', () => handleFile(input.files[0]));

  // Drag & Drop events
  ['dragenter', 'dragover'].forEach(eventName => {
    box.addEventListener(eventName, (e) => {
      e.preventDefault();
      box.style.borderColor = 'hotpink';
    });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    box.addEventListener(eventName, (e) => {
      e.preventDefault();
      box.style.borderColor = '#ccc';
    });
  });

  // Handle dropped file
  box.addEventListener('drop', (e) => {
    const file = e.dataTransfer.files[0];
    input.files = e.dataTransfer.files; // keep for form submission
    handleFile(file);
  });

  // File validation and preview
  function handleFile(file) {
    errorText.textContent = '';

    if (!file) return;

    if (!allowedTypes.includes(file.type)) {
      errorText.textContent = 'Only JPG and PNG files are allowed.';
      preview.src = "../uploads/drag_and_drop_image.png";
      preview.style.backgroundImage = `url(${placeholderIcon})`;
      return;
    }

    if (file.size > maxSize) {
      errorText.textContent = 'Image size should not exceed 800KB.';
      preview.src = "../uploads/drag_and_drop_image.png";
      preview.style.backgroundImage = `url(${placeholderIcon})`;
      return;
    }

    const reader = new FileReader();
    reader.onload = (e) => {
      preview.src = e.target.result;
      preview.style.backgroundImage = 'none'; // remove icon bg
    };
    reader.readAsDataURL(file);
  }
});

//------------------------------------Multiple FILE UPLOAD FUNCTION-------------------------
document.querySelectorAll('.file-upload-box').forEach((box) => {
  const input = box.querySelector('.file-input');
  const preview = box.querySelector('.preview-img'); // This should be a <div> now
  const browseBtn = box.querySelector('.upload-btn');
  const errorText = box.querySelector('.error-text');

  const placeholderIcon = "../uploads/drag_and_drop_image.png";
  const fileIcons = {
    pdf: "../uploads/icons/pdf_icon.png",
    doc: "../uploads/icons/word_icon.png",
    docx: "../uploads/icons/word_icon.png",
    xls: "../uploads/icons/excel_icon.png",
    xlsx: "../uploads/icons/excel_icon.png",
    ppt: "../uploads/icons/ppt_icon.png",
    pptx: "../uploads/icons/ppt_icon.png",
    zip: "../uploads/icons/zip_icon.png",
    csv: "../uploads/icons/csv_icon.png",
    txt: "../uploads/icons/text_icon.png",
    default: "../uploads/icons/file_icon.png"
  };

  const maxSize = 80000 * 1024; // 80MB
  const blockedTypes = ['video/mp4', 'video/webm', 'video/ogg'];

  // Initialize preview
  preview.style.backgroundImage = `url(${placeholderIcon})`;
  preview.innerHTML = ''; // clear any content

  // Button click triggers file input
  browseBtn.addEventListener('click', () => input.click());
  input.addEventListener('change', () => handleFile(input.files[0]));

  // Drag & Drop styles
  ['dragenter', 'dragover'].forEach(eventName => {
    box.addEventListener(eventName, (e) => {
      e.preventDefault();
      box.style.borderColor = 'hotpink';
    });
  });

  ['dragleave', 'drop'].forEach(eventName => {
    box.addEventListener(eventName, (e) => {
      e.preventDefault();
      box.style.borderColor = '#ccc';
    });
  });

  // Drop file
  box.addEventListener('drop', (e) => {
    const file = e.dataTransfer.files[0];
    input.files = e.dataTransfer.files;
    handleFile(file);
  });

  function handleFile(file) {
    errorText.textContent = '';
    preview.innerHTML = '';
    preview.style.backgroundImage = `url(${placeholderIcon})`;
    preview.style.border = '1px solid #ccc';
    preview.style.padding = '5px';
    preview.style.whiteSpace = 'pre-wrap';
    preview.style.fontFamily = 'monospace';
    preview.style.fontSize = '12px';
    preview.style.color = '#333';

    if (!file) return;

    if (blockedTypes.includes(file.type)) {
      errorText.textContent = 'Video files are not allowed.';
      return;
    }

    if (file.size > maxSize) {
      errorText.textContent = 'File size should not exceed 80MB.';
      return;
    }

    const ext = file.name.split('.').pop().toLowerCase();

    if (file.type.startsWith('image/')) {
      // Preview image
      const reader = new FileReader();
      reader.onload = (e) => {
        preview.style.backgroundImage = 'none';
        preview.innerHTML = `<img src="${e.target.result}" style="max-width:100%; max-height:100%;">`;
      };
      reader.readAsDataURL(file);

    } else if (file.type.startsWith('text/') || ext === 'csv' || ext === 'txt') {
      // Preview text/CSV
      const reader = new FileReader();
      reader.onload = (e) => {
        const text = e.target.result.split('\n').slice(0, 5).join('\n'); // first 5 lines
        preview.style.backgroundImage = 'none';
        preview.innerText = text;
      };
      reader.readAsText(file);

    } else {
      // Show icon for other file types
      preview.innerHTML = '';
      preview.style.backgroundImage = `url(${fileIcons[ext] || fileIcons.default})`;
      preview.style.backgroundSize = 'contain';
      preview.style.backgroundRepeat = 'no-repeat';
      preview.style.backgroundPosition = 'center';
    }
  }
});


// Global modal handler to prevent stuck backdrops/z-index issues
// Handle multiple modals cleanly
$(document).on('show.bs.modal', '.modal', function () {
    var zIndex = 1050 + (10 * $('.modal:visible').length);
    $(this).css('z-index', zIndex);
    setTimeout(() => {
        $('.modal-backdrop').not('.stacked').css('z-index', zIndex - 1).addClass('stacked');
    }, 0);
});

$(document).on('hidden.bs.modal', '.modal', function () {
    if ($('.modal:visible').length) {
        // Keep body scroll lock if another modal is still open
        $('body').addClass('modal-open');
    } else {
        // No modals open → remove leftovers
        $('.modal-backdrop').remove();
    }
});


function timeAgo(dateString) {
    const now = new Date();
    const past = new Date(dateString);
    const seconds = Math.floor((now - past) / 1000);

    if (seconds < 60) return `${seconds} seconds ago`;
    const minutes = Math.floor(seconds / 60);
    if (minutes < 60) return `${minutes} minutes ago`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} hours ago`;
    const days = Math.floor(hours / 24);
    if (days === 1) return 'Yesterday';
    if (days < 30) return `${days} days ago`;
    const months = Math.floor(days / 30);
    if (months < 12) return `${months} month${months > 1 ? 's' : ''} ago`;
    const years = Math.floor(months / 12);
    return `${years} year${years > 1 ? 's' : ''} ago`;
}

// Apply to all review-time elements
document.querySelectorAll('.review-time').forEach(el => {
    el.textContent = timeAgo(el.dataset.time);
});

// JS toggle
document.getElementById("scheduleToggle").addEventListener("click", function (e) {
  const options = this.querySelectorAll(".option");
  const indicator = this.querySelector(".indicator");

  options.forEach(opt => opt.classList.remove("active"));
  
  if (indicator.style.left === "50%") {
    // Switch to Manual
    indicator.style.left = "0";
    options[0].classList.add("active");
    document.getElementById("timetableManual").style.display = "none";
    document.getElementById("autotimetable").style.display = "block";
  } else {
    // Switch to Auto
    indicator.style.left = "50%";
    options[1].classList.add("active");
    document.getElementById("timetableManual").style.display = "block";
    document.getElementById("autotimetable").style.display = "none";
  }
});

$(document).ready(function() {
// Put this near the top inside $(document).ready()
function updateHiddenTimetableInput() {
  // Collect all events from FullCalendar
  let events = calendar.getEvents().map(ev => {
    return {
      title: ev.title,
      date: ev.start.toISOString().split("T")[0],
      start: ev.start.toISOString().substring(11, 19), // HH:mm:ss
      end: ev.end ? ev.end.toISOString().substring(11, 19) : null
    };
  });

  // Store in hidden input
  let hiddenInput = document.getElementById("auto_timetable_data");
  if (hiddenInput) {
    hiddenInput.value = JSON.stringify(events);
  }
}


  var errorDays = {}; // store days with validation errors

  // Enable Bootstrap tooltips
  $('[data-toggle="tooltip"]').tooltip();

  var selectedDate = null;
  var calendarEl = document.getElementById('calendar');

  // Initialize FullCalendar
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    selectable: true,
    editable: true,
    nowIndicator: true,
    slotMinTime: "06:00:00",
    slotMaxTime: "22:00:00",
    selectMirror: true,

    dateClick: function(info) {
      selectedDate = info.dateStr;
      openDayModal(selectedDate);
    },

    eventClick: function(info) {
      selectedDate = info.event.startStr.split('T')[0];
      openDayModal(selectedDate);
    },

    eventDrop: function(info) {
      // Copy event instead of moving
      calendar.addEvent({
        title: info.event.title,
        start: info.event.start,
        end: info.event.end,
        allDay: info.event.allDay
      });
      updateHiddenTimetableInput(); // update after resizing
      info.revert();
    },

    eventResize: function(info) {
      // Update if needed for backend or display
      updateHiddenTimetableInput(); // update after resizing
    },

    eventDidMount: function(info) {
      info.el.setAttribute('title', info.event.title);
      info.el.style.borderRadius = '6px';
      info.el.style.boxShadow = '1px 1px 3px rgba(0,0,0,0.2)';
    }
  });

  calendar.render();

  // -------------------- Modal Functions --------------------
  function openDayModal(dateStr) {
    selectedDate = dateStr;
    $('#modalDayName').text(selectedDate);
    $("#timeSlotsContainer").html('');

    // Prefill existing events for that day
    var dayEvents = calendar.getEvents().filter(ev => ev.startStr.startsWith(selectedDate));
    dayEvents.forEach(ev => {
      var startVal = ev.start.toISOString().split('T')[1].substring(0,5);
      var endVal = ev.end ? ev.end.toISOString().split('T')[1].substring(0,5) : '';
      addTimeSlotToModal(startVal, endVal);
    });

    $('#dayScheduleModal').modal('show');
  }

  function addTimeSlotToModal(start='', end='') {
    var slotHtml = `
      <div class="time-slot form-inline" style="margin-bottom:10px; padding:10px; border-radius:6px; background:#f7f7f7;">
        <label>Slot:</label>
        <input type="time" class="form-control input-sm" name="start_time[]" style="width:120px;" value="${start}">
        <span class="mx-1">-</span>
        <input type="time" class="form-control input-sm" name="end_time[]" style="width:120px;" value="${end}">
        <button type="button" class="btn btn-danger btn-xs removeSlot" data-toggle="tooltip" title="Remove Slot">
          <i class="fa fa-trash"></i>
        </button>
      </div>
    `;
    $("#timeSlotsContainer").append(slotHtml);
    $('[data-toggle="tooltip"]').tooltip();
  }

  // Add / Remove slots
  $("#addMoreSlots").on("click", function() { addTimeSlotToModal(); });
  $(document).on("click", ".removeSlot", function() { $(this).closest(".time-slot").remove(); });

  // Save modal slots
  $("#saveDaySchedule").on("click", function() {
    // Mark the day with error if validation fails
errorDays[selectedDate] = true;

// Add a small red dot or icon to the day cell on the calendar
var dayCell = calendarEl.querySelector(`[data-date="${selectedDate}"]`);
if(dayCell && !dayCell.querySelector('.error-indicator')){
    var indicator = document.createElement('span');
    indicator.className = 'error-indicator';
    indicator.style.cssText = 'color:red; font-size:16px; margin-left:5px;';
    indicator.innerHTML = '<i class="fa fa-exclamation-circle"></i>';
    dayCell.querySelector('.fc-daygrid-day-number').appendChild(indicator);
}

    var startTimes = $("input[name='start_time[]']").map(function(){ return this.value; }).get();
    var endTimes = $("input[name='end_time[]']").map(function(){ return this.value; }).get();

    // Validation
    /*
    for (var i=0; i<startTimes.length; i++) {
      if (!startTimes[i] || !endTimes[i]) { alert("Fill both start and end times."); return; }
      if (startTimes[i] >= endTimes[i]) { alert("Start time must be before end time."); return; }
      for (var j=i+1; j<startTimes.length; j++) {
        if (!(endTimes[i]<=startTimes[j] || startTimes[i]>=endTimes[j])) { alert("Slots cannot overlap."); return; }
      }
    }
*/
    // Save to calendar
    for (var i=0; i<startTimes.length; i++) {
      if (startTimes[i] && endTimes[i]) {
        calendar.addEvent({
          title: "Lesson",
          start: selectedDate + "T" + startTimes[i],
          end: selectedDate + "T" + endTimes[i],
          allDay: false
        });
      }
    }
    // Remove error if previously marked
if(errorDays[selectedDate]){
    errorDays[selectedDate] = false;
    var dayCell = calendarEl.querySelector(`[data-date="${selectedDate}"]`);
    if(dayCell){
        var indicator = dayCell.querySelector('.error-indicator');
        if(indicator) indicator.remove();
    }
}

updateHiddenTimetableInput();
    $("#dayScheduleModal").modal("hide");
  });

  // -------------------- Copy / Remove All --------------------
  $("#copyAllDay").on("click", function() {
    var startDate = new Date(selectedDate);
    var numDays = 30;
    var container = $("#copyDatesContainer");
    container.empty();

    for (var i=1; i<=numDays; i++) {
      var nextDate = new Date(startDate);
      nextDate.setDate(startDate.getDate()+i);
      var formattedDate = nextDate.toISOString().split('T')[0];
      var displayDate = nextDate.toDateString();

      // Disable if events exist
      var events = calendar.getEvents().filter(e=>e.startStr.startsWith(formattedDate));
      var disabled = events.length>0?'disabled':'';

      container.append(`
        <div class="checkbox">
          <label>
            <input type="checkbox" class="copy-date-checkbox" value="${formattedDate}" ${disabled}>
            ${displayDate} ${disabled?'(Already Booked)':''}
          </label>
        </div>
      `);
    }
    $("#copyDatesModal").modal("show");
  });

  $("#confirmCopyDates").on("click", function() {
    var selectedDates = $(".copy-date-checkbox:checked").map(function(){ return $(this).val(); }).get();
    var startTimes = $("input[name='start_time[]']").map(function(){ return this.value; }).get();
    var endTimes = $("input[name='end_time[]']").map(function(){ return this.value; }).get();
    var skippedDates = [];

    selectedDates.forEach(function(date) {
      var conflict = false;
      startTimes.forEach(function(start, idx){
        var end = endTimes[idx];
        if (!start || !end) return;
        if (calendar.getEvents().some(e => e.startStr<date+"T"+end && e.endStr>date+"T"+start)) conflict=true;
      });

      if (conflict) skippedDates.push(date);
      else {
        for (var i=0; i<startTimes.length; i++){
          if(startTimes[i] && endTimes[i]){
            calendar.addEvent({title:"Lesson", start:date+"T"+startTimes[i], end:date+"T"+endTimes[i], allDay:false});
          }
        }
      }
    });

    if (skippedDates.length>0) alert("Slots not copied due to conflicts:\n"+skippedDates.join("\n"));
    updateHiddenTimetableInput();

    $("#copyDatesModal").modal("hide");
  });

  // Remove all slots for selected day
  $("#removeAllDay").on("click", function(){
    calendar.getEvents().forEach(ev => { if(ev.startStr.startsWith(selectedDate)) ev.remove(); });
    updateHiddenTimetableInput();
    $("#timeSlotsContainer").html('');
  });
});


</script>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>
</html>
