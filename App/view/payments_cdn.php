<script>
// Function to load PayPal SDK dynamically
   // Store selected currency and amount in local storage
   document.getElementById("currencySelect").addEventListener("change", function () {
            const selectedCurrency = this.value;

            //Store the selected currency and amount in local storage
            localStorage.setItem('selectedCurrency', selectedCurrency);

            // Call the function to dynamically update PayPal button with new currency
            updatePayPalButton(selectedCurrency, amount);
        });
/*window.onload = function () {
            // Retrieve selected currency and amount from local storage
            const selectedCurrency = localStorage.getItem('selectedCurrency');
            // Set hidden fields for currency and amount
           // document.getElementById('selectedCurrency').value = selectedCurrency;
           console.log('Selected Currency:', selectedCurrency);
            // Load PayPal SDK with the selected currency
            loadPayPalScript(selectedCurrency);
        };

        function loadPayPalScript(currency) {
            let script = document.createElement("script");
            script.src = `https://www.paypal.com/sdk/js?client-id=AXEkOFauDp35KKGI-tbg0k6hkQZozbMKQUMaKc0-ijgG0nNE76yyLiQODjT5Ap6T5uKDeQ0GvObhn4Ed&currency=${currency}`;
            script.onload = function () {
                renderPayPalButtons(currency);
            };
            document.body.appendChild(script);
        }*/
        document.addEventListener("DOMContentLoaded", function ()  {
            // Load PayPal button initially with the currency stored in local storage
            const selectedCurrency = localStorage.getItem('selectedCurrency');
            if (selectedCurrency) {
                updatePayPalButton(selectedCurrency);
              //  loadPayPalButton(selectedCurrency);
            }
       });

       /* function loadPayPalButton(currency) {
            // Dynamically load PayPal SDK with the selected currency
            const existingScript = document.getElementById('paypal-sdk-script');
            if (existingScript) {
                // Remove the existing PayPal SDK script if it exists
                existingScript.remove();
            }

            // Create a new script element for PayPal SDK with dynamic currency
            let script = document.createElement("script");
            script.id = 'paypal-sdk-script';
            script.src = `https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=${currency}`;
            script.onload = function () {
                renderPayPalButtons(currency);
            };
            document.body.appendChild(script);
        }*/

         // Function to dynamically load the PayPal SDK and render the button
         function updatePayPalButton(currency) {
            // Remove any existing PayPal SDK script
            const existingScript = document.getElementById('paypal-sdk-script');
            if (existingScript) {
                existingScript.remove();
            }

            // Dynamically load PayPal SDK with the selected currency
            let script = document.createElement("script");
            script.id = 'paypal-sdk-script';
            script.src = `https://www.paypal.com/sdk/js?client-id=AQTXKeNmbp4ncrMOSovUDP9ieUyBVDIPvEsGyoPwiKlkYdXQmooe1f342HbnL54zlJozlk_fELIQ8_xE&currency=${currency}`;
            script.onload = function () {
                 //console.log('paypa detected');
                renderPayPalButtons(currency);
            };
            document.body.appendChild(script);
        }


// Function to render PayPal buttons and handle order creation
function renderPayPalButtons(currency) {
paypal
    .Buttons({
        createOrder: function (data, actions) {
            // Set the amount dynamically
            const a =$('#total_amount').val();
            const payment_for=$('#payment_for').val();
            
            if(payment_for=='course_payment'){
                var month=1;
                var coupon=$('#coupon_discount').val();
            }else{
                var month = $('#months').val();// Replace with your desired amount
                var coupon=0;
            }
            const amount = a*month; 
            const currency=$('#currency').val();
           
            const user_id = $('#index_number').val();
            const id=$('#id1').val();
            return actions.order.create({
                purchase_units: [
                    {
                         cutom_id:'fgi3897gfbdn',
                         reference_id:'ID-'+id+'-'+user_id,
                         description: payment_for,
                        amount: {
                            value: amount, // Ensure 2 decimal places
                            currency_code: currency, // Change currency as needed
                        },
                    
                       
                    },
                ],
            });
        },
        onApprove: function (data, actions) {
            // Handle when the payment is approved
            return actions.order.capture().then(function (details) {
                // Show a success message to the user
                const transaction = details.purchase_units[0].payments.captures[0];
                const product_id=details.purchase_units[0].reference_id;
                const description=details.purchase_units[0].description;
                //alert(transaction.status + ' => ' + transaction.id)
                //How to insert the response into the database using PHP
                 //can be dynamic incase of user sessions
                // console.log(product_id);
                var start_d='';
                var end_d='';
                var days='';
                var promotion_type='';
                let country1="";
                let region1="";
                let city1="";
 //Get the current Location
 fetch("https://ipapi.co/json/")
 .then(response => response.json())
 .then(data => {
   var country=data.country_name;
   var region=data.region;
   var city=data.city;

  sendDataToServer(country,region,city);
   //console.log("Country:", data.country_name); // United States
   //console.log("State:", data.region); // e.g., California, Texas
   //console.log("City:", data.city); // e.g., Los Angeles, Houston
 })
 .catch(error => {
 showErrorAndReload();
 console.error("Error fetching IP data:", error)
     });
     // Function to alert user and reload the page on error
function showErrorAndReload() {
 alert("An error occurred while fetching your location. Please try again later.");
 location.reload();
}
                if(description != '' && description=='add_booking'){
                    var start_d=$('#start_date').val();
                    var end_d=$('#end_date').val();
                    var category = 1; //can be dynamic incase of payement for venue
                    var sub_category = product_id; //can be dynamic incase of payement for venue
                    var month = $('#months').val();
                     var coupon=0;
                }else if(description != '' && description=='course_payment'){
                    var month='';
                    var category = product_id; //can be dynamic incase of payement for venue
                    var sub_category =  product_id; //can be dynamic incase of payement for 
                     var coupon=$('#coupon_discount').val();
                }else if(description != '' && description=='course_promotions'){
                    var month='';
                    var start_d=$('#start_date').val();
                    var days=$('#days11').val();
                    var promotion_type=$('#promo_type1').val();
                    var category = product_id; //can be dynamic incase of payement for venue
                    var sub_category =  product_id; //can be dynamic incase of payement for 
                    var coupon=0;
                }
                else{

                }
              // console.log(description);
                    function sendDataToServer(country,region,city){
                        var country1=country;
                        var region1=region;
                        var city1=city;
                        $.ajax({
                            // method: "POST",
                            url: "paypal_processor.php",
                            type: "POST",
                            data: {
                                transaction_id: transaction.id,   
                                payment_for_type:description,
                                category_type:category,
                                sub_category_type:sub_category,
                                start_date:start_d,
                                end_date:end_d,
                                total_amount:transaction.amount,
                                transaction_status: transaction.status,
                                dayss:days,
                                promotion:promotion_type,
                                months:month,
                                country:country1,
                                region:region1,
                                city:city1,
                                coupon:coupon
                            },
                            success: function(response) {
                                if(response == 1) {
                                   // console.log(data);
                                   // alert("Payment Successfull. Transaction ID is " + transaction.id)
                                   //console.log(response)  
                                    alert('Transaction completed by ' + details.payer.name.given_name + '. Payment successful');
                                    window.location.reload();
                                } else {
                                   // console.log(response);
                                   // console.log(data);
                                    alert('Transaction completed by ' + details.payer.name.given_name + '. Payment successful');
                                    window.location.reload();
                                    //console.log(response)
                                }
                            }
                        })
                    }
                //alert('Transaction completed by ' + details.payer.name.given_name + '. Payment successful');
            });
        },
        onError: function (error) {
            // Handle errors and display an error message to the user
           // console.log(error);
            alert(error + 'An error occurred while processing the payment. Please try again later.');
            window.location.reload();
        },
    })
    .render('#paypal-button-container'); 
// Render the PayPal button in the specified container
}

/// Currency selection event
/*document.getElementById("currencySelect").addEventListener("change", function () {
    let selectedCurrency = this.value;

    // Update the hidden input field for currency and amount
  //  document.getElementById("selectedCurrency").value = selectedCurrency;
    // No need for the `getCurrencyAmount` function if the amount is already set dynamically
  // document.getElementById("total_amount").value = getConvertedAmount(selectedCurrency); // Already calculated

    // Reload PayPal script with the new currency
    loadPayPalScript(selectedCurrency);
});*/

</script>
