<?php
include_once('../controller/config.php');
  /*      $currencies=selectAll('currency');
        // Create the exchange rates array
$exchangeRates1 = [];

// Convert the fetched data into a nested array
foreach ($currencies as $baseCurrency) {
    $baseCode = $baseCurrency['currency_code'];
    $baseRate = $baseCurrency['currency_rate'];

    // Initialize array for this currency
    $exchangeRates1[$baseCode] = [];

    // Calculate conversion rates to all other currencies
    foreach ($currencies as $targetCurrency) {
        $targetCode = $targetCurrency['currency_code'];
        $targetRate = $targetCurrency['currency_rate'];
        // Conversion formula: target = (1/baseRate) * targetRate
        $exchangeRates1[$baseCode][$targetCode] = round(($targetRate / $baseRate), 4);
    }
}

// Output the result
header('Content-Type: application/json');
echo json_encode($exchangeRates1, JSON_PRETTY_PRINT);

*/
// Function to get exchange rates from the database
if (isset($_SESSION['exchange_rates'])) {
    // Use cached exchange rates
    $exchangeRates1 = $_SESSION['exchange_rates'];
} else {
    // Fetch currencies from database if session is not set
    $currencies = selectAll('currency');

    // Create the exchange rates array
    $exchangeRates1 = [];

    // Convert the fetched data into a nested array
    foreach ($currencies as $baseCurrency) {
        $baseCode = $baseCurrency['currency_code'];
        $baseRate = $baseCurrency['currency_rate'];

        // Initialize array for this currency
        $exchangeRates1[$baseCode] = [];

        // Calculate conversion rates to all other currencies
        foreach ($currencies as $targetCurrency) {
            $targetCode = $targetCurrency['currency_code'];
            $targetRate = $targetCurrency['currency_rate'];

            // Conversion formula: target = (1/baseRate) * targetRate
            $exchangeRates1[$baseCode][$targetCode] = round(($targetRate / $baseRate), 4);
        }
    }

    // Store exchange rates in session for future use
    $_SESSION['exchange_rates'] = $exchangeRates1;
}

// Output the result
header('Content-Type: application/json');
echo json_encode($exchangeRates1, JSON_PRETTY_PRINT);
 ?>