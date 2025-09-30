<?php
if (isset($_POST['currency'])) {
    $selectedCurrency = $_POST['currency'];

    // Update Cookie
    if (isset($_POST['set_cookie'])) {
        setcookie("selected_currency", $selectedCurrency, time() + (86400 * 30), "/"); // 30 days
        echo "Cookie updated to: " . $selectedCurrency;
    }
}
?>