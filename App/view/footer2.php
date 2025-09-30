                        <!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 800px;">
    <div class="modal-content">
      <div class="modal-body" id="chatModalBody">
        <!-- AJAX content will be loaded here -->
      </div>
    </div>
  </div>
</div>

                        <!-- Chat Modal -->
<div class="modal fade" id="chatModal1" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 800px;">
    <div class="modal-content">
      <div class="modal-headers">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body" id="chatModalBody1">
        <!-- AJAX content will be loaded here -->
      </div>
    </div>
  </div>
</div>
        </div>
    </section> <!-- End of table section --> 

    <div class="row" id="fProfile">
        
    </div>

    <div id="cGMsg"></div>
    
	<div class="modal msk-fade" id="modalInsertMedia" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<input class="form-control rounded-input" type="file" id="file-input" name="msg" />
                                <label for="file-input">
                                 </label>
                                </div><!--/.modal body-->
                                <div class="panel-footer bg-blue-active">
								<input type="hidden" name="conversation_id" id="conversation_id1" >
                                <input type="hidden" name="user_index" id="my_index1">
                               <input type="hidden" name="friend_index" id="friend_index1" v>
                                <input type="hidden" name="user_type" id="my_type1" >
                                    <button type="submit" class="btn btn-info" name="do" value="upload_media" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->


    	<div class="modal msk-fade" id="modalInsertMedia1" tabindex="-1" role="dialog" aria-labelledby="modalInsertMedia1" aria-hidden="true">  
  		<div class="modal-dialog ">
            <div class="container modal-content1 "><!--modal-content --> 
                <div class="row ">	
                    <div class="col-md-3">
                        <div class="panel panel-primary">
                            <div class="panel-heading">               
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                                <h3 class="panel-title">Choose Media file</h3>
                            </div>
                             <form role="form" action="../index.php" method="post" id="form222" enctype="multipart/form-data">
                                <div class="panel-body"> <!-- Start of modal body--> 
								<input class="form-control rounded-input" type="file" id="file-input" name="msg" />
                                <label for="file-input">
                                 </label>
                                </div><!--/.modal body-->
                                <div class="panel-footer bg-blue-active">
								<input type="hidden" name="conversation_id" id="conversation_id1" >
                                <input type="hidden" name="user_index" id="my_index11">
                               <input type="hidden" name="friend_index" id="friend_index11" v>
                                <input type="hidden" name="user_type" id="my_type11" >
                                    <button type="submit" class="btn btn-info" name="do" value="upload_group_media" style="width:100%;">Submit</button>
                                </div>
                            </form>       
                        </div><!--/.panel-->
                    </div><!--/.col-md-3 --> 
                </div><!--/.row-->      
            </div><!-- /.modal-content -->  		 
        </div><!-- /.modal-dialog -->   
    </div><!--/.modal-modalInsertform -->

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
</script>
<div id="minimizedChatsContainer" style="position:fixed; bottom:10px; right:10px; z-index:9999;"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const minimizedContainer = document.getElementById('minimizedChatsContainer');
    const chatButtonContainer = document.getElementById('chatButtonContainer'); 
    // 👆 This should wrap or contain all elements that can have `.minimize-chat` buttons

    function minimizeChat(friendId, friendName, friendImage, myIndex, conversationId, friendIndex, myType, posX = null, posY = null) {
        if (document.querySelector(`#minimized-${friendId}`)) return;

        const icon = document.createElement('div');
        icon.classList.add('minimized-chat-icon');
        icon.id = `minimized-${friendId}`;
        icon.style.backgroundImage = `url(${friendImage})`;
        icon.setAttribute('data-name', friendName);
        icon.setAttribute('data-my-index', myIndex);
        icon.setAttribute('data-convo-id', conversationId);
        icon.setAttribute('data-friend-index', friendIndex);
        icon.setAttribute('data-my-type', myType);

        icon.style.position = 'fixed';
        icon.style.width = '50px';
        icon.style.height = '50px';
        icon.style.borderRadius = '50%';
        icon.style.backgroundSize = 'cover';
        icon.style.cursor = 'grab';

        if (posX !== null && posY !== null) {
            icon.style.left = posX + 'px';
            icon.style.top = posY + 'px';
        } else {
            let bottom = 10 + (document.querySelectorAll('.minimized-chat-icon').length * 60);
            icon.style.left = (window.innerWidth - 60) + 'px';
            icon.style.top = (window.innerHeight - 60 - bottom) + 'px';
        }

        let offsetX, offsetY, isDragging = false;

        icon.addEventListener('mousedown', function (e) {
            isDragging = true;
            offsetX = e.clientX - icon.offsetLeft;
            offsetY = e.clientY - icon.offsetTop;
            icon.style.cursor = 'grabbing';
        });

        document.addEventListener('mousemove', function (e) {
            if (!isDragging) return;
            e.preventDefault();
            icon.style.left = (e.clientX - offsetX) + 'px';
            icon.style.top = (e.clientY - offsetY) + 'px';
        });

        document.addEventListener('mouseup', function () {
            if (isDragging) {
                isDragging = false;
                icon.style.cursor = 'grab';
                saveMinimizedChats();
            }
        });

        // Close button
        const closeBtn = document.createElement('div');
        closeBtn.classList.add('minimized-close-btn');
        closeBtn.innerHTML = '&times;';
        closeBtn.style.position = 'absolute';
        closeBtn.style.top = '-5px';
        closeBtn.style.right = '-5px';
        closeBtn.style.background = 'red';
        closeBtn.style.color = 'white';
        closeBtn.style.width = '20px';
        closeBtn.style.height = '20px';
        closeBtn.style.textAlign = 'center';
        closeBtn.style.lineHeight = '20px';
        closeBtn.style.borderRadius = '50%';
        closeBtn.style.cursor = 'pointer';

        closeBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            icon.remove();
            saveMinimizedChats();
        });

        icon.addEventListener('click', function (e) {
            if (isDragging) return;
            const myIndex = this.getAttribute('data-my-index');
            const convoId = this.getAttribute('data-convo-id');
            const friendIndex = this.getAttribute('data-friend-index');
            const myType = this.getAttribute('data-my-type');

            showModal(myIndex, convoId, friendIndex, myType);
            $('#chatModal').modal('show');
            icon.remove();
            saveMinimizedChats();
        });

        icon.appendChild(closeBtn);
        minimizedContainer.appendChild(icon);

        saveMinimizedChats();
    }

    function saveMinimizedChats() {
        const minimizedData = [];
        document.querySelectorAll('.minimized-chat-icon').forEach(icon => {
            minimizedData.push({
                friendId: icon.id.replace('minimized-', ''),
                friendName: icon.getAttribute('data-name'),
                friendImage: icon.style.backgroundImage.slice(5, -2),
                myIndex: icon.getAttribute('data-my-index'),
                conversationId: icon.getAttribute('data-convo-id'),
                friendIndex: icon.getAttribute('data-friend-index'),
                myType: icon.getAttribute('data-my-type'),
                posX: parseInt(icon.style.left) || 0,
                posY: parseInt(icon.style.top) || 0
            });
        });
        localStorage.setItem('minimizedChats', JSON.stringify(minimizedData));
    }

    function loadMinimizedChats() {
        const data = JSON.parse(localStorage.getItem('minimizedChats') || '[]');
        data.forEach(chat => {
            minimizeChat(chat.friendId, chat.friendName, chat.friendImage, chat.myIndex, chat.conversationId, chat.friendIndex, chat.myType, chat.posX, chat.posY);
        });
    }

    // ✅ Scope the click listener ONLY to chat button container
    if (chatButtonContainer) {
        chatButtonContainer.addEventListener('click', function (e) {
            const btn = e.target.closest('.minimize-chat');
            if (!btn) return;

            const friendId = btn.getAttribute('data-user-id');
            const friendName = btn.getAttribute('data-name');
            const friendImage = btn.getAttribute('data-image');
            const myIndex = btn.getAttribute('data-my-index');
            const conversationId = btn.getAttribute('data-convo-id');
            const friendIndex = btn.getAttribute('data-friend-index');
            const myType = btn.getAttribute('data-my-type');

            $('#chatModal').modal('hide');
            minimizeChat(friendId, friendName, friendImage, myIndex, conversationId, friendIndex, myType);
        });
    }

    loadMinimizedChats();
});

</script>
<?php if(isset($_SESSION['type']) && $_SESSION['type'] !="Student"):?>
  <script>
//MSK-00147
function showModal222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id1").value =conversation_id;
		document.getElementById("my_index1").value =my_index;
		document.getElementById("friend_index1").value =friend_index;
		document.getElementById("my_type1").value =my_type;
        
};

function friendProfile(friend_type,friend_index){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp.onreadystatechange = function() {
																	
			if (this.readyState == 4 && this.status == 200) {
																		
				document.getElementById('fProfile').innerHTML = this.responseText;
				$('#modalviewFriend').modal('show');														
			}
		};
																
		xhttp.open("GET", "friend_profile.php?friend_type=" + friend_type + "&friend_index="+friend_index, true);												
		xhttp.send();	
	
	
};

var timer1=0;
var myVar;
var intervalID;
var intervalID1;

function showModal(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal').modal('show');
    $('#chatModalBody').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "conversation_history_teacher.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread();
            //scrollToBottom();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}

 		
function sendMessage() {
    var mom = $('.Divchat');
    var msg = document.getElementById('msg').value;
    var language = document.getElementById('language').value;
    var language1 = document.getElementById('language1').value;
    var my_index = document.getElementById('my_index').value;
    var conversation_id = document.getElementById('conversation_id').value;
    var friend_index = document.getElementById('friend_index').value;
    var my_type = document.getElementById('my_type').value;

    var user_type = "Student";
    var do1 = "add_message";
    var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
    var mailformat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var urlRegex = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
if(language==language1){
	                  if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                    showCurrentmsg(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                    timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                }
                            };
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index=" + my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();

                            if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_teacher1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    }
else{
    const options1 = {
        method: 'POST',
        headers: {
            accept: 'application/json',
            'content-type': 'application/json',
            authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
        },
        body: JSON.stringify({
            response_as_dict: true,
            attributes_as_list: false,
            show_base_64: true,
            show_original_response: false,
            providers: 'google',
            text: msg,
            source_language: language1,
            target_language: language
        })
    };

    fetch('https://api.edenai.run/v2/translation/automatic_translation', options1)
        .then(res => res.json())
        .then((res) => {
            var msg = res.google.text;

            const options = {
                method: 'POST',
                headers: {
                    accept: 'application/json',
                    'content-type': 'application/json',
                    authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
                },
                body: JSON.stringify({
                    response_as_dict: true,
                    attributes_as_list: false,
                    show_base_64: true,
                    show_original_response: false,
                    providers: "google",
                    language: language1,
                    text: msg,
                })
            };

            fetch('https://api.edenai.run/v2/text/moderation', options)
                .then(response => response.json())
                .then((response) => {
                    if (response.google.nsfw_likelihood_score < 0.5) {
                        if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                    showCurrentmsg(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                    timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                }
                            };
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index=" + my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();

                            if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_teacher1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } else {
                        mom.removeClass('has-success has-feedback');
                        mom.children("span").remove();
                        mom.addClass('has-error has-feedback');
                        mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Offensive text detected!" ></span>');
                    }
                })
                .catch(err => console.error(err));
        })
        .catch(err => console.error(err));
}

}

document.onkeydown = function (evt) {
    var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
    if (keyCode == 13 && !evt.shiftKey) { // allow Shift+Enter for newline
        evt.preventDefault(); // prevent default form submission or newlines
        sendMessage();
    }
};

    
function showCurrentmsg(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom').innerHTML = this.responseText;
				$("#msg").focus();	
				$('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "conversation_history_teacher1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

};

function msgRead(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index + "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
		
		intervalID1 = setInterval(function(){
										
			$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.
		
};

function scrollToBottom() {
    const chatBody = document.getElementById("conversation-panel-body");
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

function scrollToFirstUnread() {
    const unreadMessage = document.querySelector('#conversation-panel-body .unread-marker');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}
function scrollToFirstUnreadsent() {
    const unreadMessage = document.querySelector('#conversation-panel-body .unread-marker');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

</script>
  <?php else:?>
    <script>



function cNewMessage(my_index, my_type){
   // console.log("WORKING");
    var xhttp = new XMLHttpRequest();  
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
           // console.log(this.responseText);
            document.getElementById('cGMsg').innerHTML = this.responseText;
            $('#modalcNewMessage').modal('show');
        }
    };	
    xhttp.open("GET", "create_group.php?my_index=" + my_index + "&my_type=" + my_type, true);													
    xhttp.send();
}
//MSK-00147
function showModal222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id1").value =conversation_id;
		document.getElementById("my_index1").value =my_index;
		document.getElementById("friend_index1").value =friend_index;
		document.getElementById("my_type1").value =my_type;  
};

function showModal2222(my_index,conversation_id,friend_index,my_type){
          var my_index=my_index;
		  var conversation_id=conversation_id;
		  var friend_index=friend_index;
		  var my_type=my_type;
		 //console.log(conversation_id)
		document.getElementById("conversation_id11").value =conversation_id;
		document.getElementById("my_index11").value =my_index;
		document.getElementById("friend_index11").value =friend_index;
		document.getElementById("my_type11").value =my_type;  
};

function friendProfile(friend_type,friend_index){
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp.onreadystatechange = function() {
																	
			if (this.readyState == 4 && this.status == 200) {
																		
				document.getElementById('fProfile').innerHTML = this.responseText;
				$('#modalviewFriend').modal('show');														
			}
		};
																
		xhttp.open("GET", "friend_profile.php?friend_type=" + friend_type + "&friend_index="+friend_index, true);												
		xhttp.send();	
	
	
};

var timer1=0;
var myVar;
var intervalID;
var intervalID1;

function showModal(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal').modal('show');
    msgRead(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "conversation_history_student.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread();
                //scrollToBottom();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}

function showModal333(my_index, conversation_id, friend_index, my_type) {
    $('#chatModal1').modal('show');
    msgRead1(conversation_id, friend_index, my_index, my_type);
    $('#chatModalBody1').html('<div style="text-align:center;"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');

    $.ajax({
        url: "group_conversation_history_student.php",
        method: "GET",
        data: {
            my_index: my_index,
            conversation_id: conversation_id,
            friend_index: friend_index,
            my_type: my_type
        },
        success: function(data){
            $('#chatModalBody1').html(data);
            // Use a short timeout to wait for DOM render, then scroll
            setTimeout(function () {
                scrollToFirstUnread1();
            }, 100); // small delay to allow DOM update
        },
        error: function(err){
            $('#chatModalBody1').html('<p class="text-danger">Failed to load chat.</p>');
        }
    });
}
/*
function showModal333(my_index,conversation_id,my_type){
	
	timer1-=timer1;
	clearInterval(intervalID);
	
	var xhttp = new XMLHttpRequest();//MSK-00149-Start Ajax  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				
				document.getElementById('showMsg1').innerHTML = this.responseText;
				$('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
				 
    		}
			
  		};	
		
    	xhttp.open("GET", "group_conversation_history_student.php?my_index=" + my_index + "&my_type="+my_type + "&conversation_id="+conversation_id, true);												
  		xhttp.send();//MSK-00149--End Ajax
								
};*/
 		
function sendMessage() {
    var mom = $('.Divchat');
    var msg = document.getElementById('msg').value;
    var language = document.getElementById('language').value;
    var language1 = document.getElementById('language1').value;
    var my_index = document.getElementById('my_index').value;
    var conversation_id = document.getElementById('conversation_id').value;
    var friend_index = document.getElementById('friend_index').value;
    var my_type = document.getElementById('my_type').value;
 // console.log(friend_index,my_type);
    var user_type = "Student";
    var do1 = "add_message";
    var telformat = /\d{3}[\-]\d{3}[\-]\d{4}$/;
    var mailformat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    var urlRegex = /(\b(https?|ftp|file):\/\/[-A-Z0-9+&@#\/%?=~_|!:,.;]*[-A-Z0-9+&@#\/%=~_|])/ig;
    if(language==language1){
                 if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                     if(friend_index=="group"){
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                    timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                         showCurrentmsg(my_index, conversation_id, friend_index);
                                    $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                    timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();
                            }
                            

                            if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } 
					
	else{
 const options1 = {
        method: 'POST',
        headers: {
            accept: 'application/json',
            'content-type': 'application/json',
            authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
        },
        body: JSON.stringify({
            response_as_dict: true,
            attributes_as_list: false,
            show_base_64: true,
            show_original_response: false,
            providers: 'google',
            text: msg,
            source_language: language1,
            target_language: language
        })
    };

	//console.log(options1);

    fetch('https://api.edenai.run/v2/translation/automatic_translation', options1)
        .then(res => res.json())
        .then((res) => {
            var msg = res.google.text;

            const options = {
                method: 'POST',
                headers: {
                    accept: 'application/json',
                    'content-type': 'application/json',
                    authorization: 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyX2lkIjoiNzdlOTY0N2UtNTFhNi00MTVhLWFlYWQtM2I3N2Y0ZDIwM2MyIiwidHlwZSI6ImFwaV90b2tlbiJ9.Z_eRXUo4ENJg4cSgu4klqyF8VC8FyjxpJeJqB7Jib6g'
                },
                body: JSON.stringify({
                    response_as_dict: true,
                    attributes_as_list: false,
                    show_base_64: true,
                    show_original_response: false,
                    providers: "google",
                    language: language1,
                    text: msg,
                })
            };

            fetch('https://api.edenai.run/v2/text/moderation', options)
                .then(response => response.json())
                .then((response) => {
                    if (response.google.nsfw_likelihood_score < 0.5) {
                        if (msg !== "" && mailformat.test(msg) == false && urlRegex.test(msg) == false) {
                            var xhttp1 = new XMLHttpRequest();
                            xhttp1.onreadystatechange = function () {
                                if (this.readyState == 4 && this.status == 200) {
                                    document.getElementById('msg').value = '';
                                     if(friend_index=="group"){
                                    showCurrentmsg1(my_index, conversation_id, friend_index);
                                     $('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
                                     timer1++;
                                    msgRead1(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount1(my_index, my_type);
                                     }else{
                                        showCurrentmsg(my_index, conversation_id, friend_index);
                                         $('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
                                         timer1++;
                                    msgRead(conversation_id, friend_index, my_index, my_type);
                                    unreadMsgCount(my_index, my_type);
                                     }
                                   
                                    
                                }
                            };
                            if(friend_index=="group"){
                            xhttp1.open("GET", "../model/add_group_message.php?group_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();


                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom1').load("group_conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }else{
                            xhttp1.open("GET", "../model/add_message.php?conversation_id=" + conversation_id + "&user_index="+ my_index + "&msg=" + msg + "&user_type=" + user_type + "&do=" + do1, true);
                            xhttp1.send();

                                 if (timer1 == 0) {
                                intervalID = setInterval(function () {
                                    $('#chatRoom').load("conversation_history_student1.php?my_index=" + my_index + "&conversation_id=" + conversation_id + "&friend_index=" + friend_index + "");
                                }, 1000);
                            }
                            }

                       
                        } else {
                            mom.removeClass('has-success has-feedback');
                            mom.children("span").remove();
                            mom.addClass('has-error has-feedback');
                            mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Cannot send Link or email detected in message!" ></span>');
                        }
                    } else {
                        mom.removeClass('has-success has-feedback');
                        mom.children("span").remove();
                        mom.addClass('has-error has-feedback');
                        mom.append('<span id="spanChatSend" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip" title="Offensive text detected!" ></span>');
                    }
                })
                .catch(err => console.error(err));
        })
        .catch(err => console.error(err));
	}
   
}

document.onkeydown = function (evt) {
    var keyCode = evt ? (evt.which ? evt.which : evt.keyCode) : event.keyCode;
    if (keyCode == 13 && !evt.shiftKey) { // allow Shift+Enter for newline
        evt.preventDefault(); // prevent default form submission or newlines
        sendMessage();
    }
};

    
function showCurrentmsg(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom').innerHTML = this.responseText;
				$("#msg").focus();	
				$('#conversation-panel-body').scrollTop($('#conversation-panel-body')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "conversation_history_student1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

};

function showCurrentmsg1(my_index,conversation_id,friend_index){

	var xhttp2 = new XMLHttpRequest();//MSK-00149-Start Ajax  
		xhttp2.onreadystatechange = function() {
																																								
			if (this.readyState == 4 && this.status == 200) {	
																											
				document.getElementById('chatRoom1').innerHTML = this.responseText;
				$("#msg1").focus();	
				$('#conversation-panel-body1').scrollTop($('#conversation-panel-body1')[0].scrollHeight);
					
			}
															
		};
														
		xhttp2.open("GET", "group_conversation_history_student1.php?my_index=" + my_index + "&conversation_id="+conversation_id + "&friend_index="+friend_index, true);												
		xhttp2.send();

};

function msgRead(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
		
    	xhttp.open("GET", "../model/confirm_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index + "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
		
		intervalID1 = setInterval(function(){
										
			$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.
		
};

function msgRead1(conversation_id,friend_index,my_index,my_type){
	
	var do1 = "confirm_msg_read";
	
	var xhttp = new XMLHttpRequest();//MSK-000127-Ajax Start  
  		xhttp.onreadystatechange = function() {
			  
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-000129
                // console.log(xhttp.responseText);
				var myArray = eval( xhttp.responseText );
				
    		}
			
  		};	
xhttp.open("GET", "../model/confirm_group_msg_read.php?conversation_id=" + conversation_id + "&friend_index="+friend_index +"&my_index="+my_index+ "&do="+do1 , true);												
  		xhttp.send();//MSK-000127-Ajax End
        intervalID1 = setInterval(function(){
										
			$('#unread_msg').load("unread_msg.php?my_index="+my_index+"&my_type="+my_type+"");
																		   
		}, 1000); // 1000 milliseconds = 1 second.	
		
};
function scrollToBottom() {
    const chatBody = document.getElementById("conversation-panel-body");
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}
function scrollToBottom1() {
    const chatBody = document.getElementById("conversation-panel-body1");
    if (chatBody) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

// Wait until document is fully loaded
function scrollToFirstUnread() {
    const unreadMessage = document.querySelector('#conversation-panel-body .unread-marker');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}

function scrollToFirstUnread1() {
    const unreadMessage = document.querySelector('#conversation-panel-body1 .unread-marker1');
    if (unreadMessage) {
        unreadMessage.scrollIntoView({ behavior: "smooth", block: "start" });
    } else {
        // Fallback: scroll to bottom if no unread message
        const chatBody = document.getElementById("conversation-panel-body1");
        chatBody.scrollTop = chatBody.scrollHeight;
    }
}


</script>
    <?php endif;?>

    <?php
if(isset($_GET["do"])&&($_GET["do"]=="showChatBox")){///meeka mokadda
	
	$my_index=$_GET['my_index'];
	$my_type=$_GET['my_type'];
	$conversation_id=$_GET['conversation_id'];
	$friend_index=$_GET['friend_index'];

	echo '<script>','showModal('.$my_index.','.$conversation_id.','.$friend_index.',"'.$my_type.'");','</script>';
	echo '<script>','msgRead('.$conversation_id.','.$friend_index.','.$my_index.',"'.$my_type.'");','</script>';

	
}

if(isset($_GET["do"])&&($_GET["do"]=="alert_from_insert")){
  
	$msg=$_GET['msg'];
	
		if($msg==1){
	$my_index=$_GET['my_index'];
	$my_type=$_GET['my_type'];
	$conversation_id=$_GET['conversation_id'];
	$friend_index=$_GET['friend_index'];
//dd($_GET);
	echo '<script>','showModal('.$my_index.','.$conversation_id.','.$friend_index.',"'.$my_type.'");','</script>';
	echo '<script>','msgRead('.$conversation_id.','.$friend_index.','.$my_index.',"'.$my_type.'");','</script>';
			 
		}
		
		if($msg==2){
			echo"
					<script>
					
					var myModal = $('#connection_Problem');
					myModal.modal('show');
					
					myModal.data('hideInterval', setTimeout(function(){
						myModal.modal('hide');
					}, 3000));
								
					</script>
				";
			 
		}
		if($msg==3){
			echo"
					<script>
					
					var myModal = $('#FileTypeError');
					myModal.modal('show');
					
					myModal.data('hideInterval', setTimeout(function(){
						myModal.modal('hide');
					}, 3000));
								
					</script>
				";
			 
		}
	}
?>

<!--run Insert alert using PHP & JS/jQuery  -->     
<?php
if(isset($_GET["do"])&&($_GET["do"]=="msg")){
//MSK-000143-6-PHP-JS-INSERT
  
	$msg=$_GET['msg'];

	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#subject_Duplicated  ');
			myModal.modal('show');
    		
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
				
    		}, 3000));
						
			</script>
		";
	
	}

	if($msg==2){
		echo"
			<script>
			
			var myModal = $('#insert_Success');
			myModal.modal('show');

			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}

	if($msg==3){
		echo"
			<script>
			
			var myModal = $('#connection_Problem');
			myModal.modal('show');
			
			clearTimeout(myModal.data('hideInterval'));
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
			
			</script>
		";
	
	}
}
?>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>
</html>
