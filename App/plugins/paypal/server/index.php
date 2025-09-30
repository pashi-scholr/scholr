<?php
require __DIR__ . "/../vendor/autoload.php";

use GuzzleHttp\Client;

$env = parse_ini_file(".env");

$PAYPAL_CLIENT_ID = $env["PAYPAL_CLIENT_ID"];
$PAYPAL_CLIENT_SECRET = $env["PAYPAL_CLIENT_SECRET"];
$base = "https://api-m.sandbox.paypal.com";

/**
 * Generate an OAuth 2.0 access token for authenticating with PayPal REST APIs.
 * @see https://developer.paypal.com/api/rest/authentication/
 */
function generateAccessToken()
{
    global $PAYPAL_CLIENT_ID, $PAYPAL_CLIENT_SECRET, $base;

    if (!$PAYPAL_CLIENT_ID || !$PAYPAL_CLIENT_SECRET) {
        throw new Exception("MISSING_API_CREDENTIALS");
    }

    $auth = base64_encode($PAYPAL_CLIENT_ID . ":" . $PAYPAL_CLIENT_SECRET);

    // Disabling certificate validation for local development
    $client = new Client(["verify" => false]);
    $response = $client->post("$base/v1/oauth2/token", [
        "form_params" => [
            "grant_type" => "client_credentials",
        ],
        "headers" => [
            "Authorization" => "Basic $auth",
        ],
    ]);

    $data = json_decode($response->getBody(), true);
    return $data["access_token"];
}

function handleResponse($response)
{
    $jsonResponse = json_decode($response->getBody(), true);
    return [
        "jsonResponse" => $jsonResponse,
        "httpStatusCode" => $response->getStatusCode(),
    ];
}

$endpoint = $_SERVER["REQUEST_URI"];
if ($endpoint === "/") {
    try {
        $html = file_get_contents("checkout.html");
        $html = str_replace("clientId", $PAYPAL_CLIENT_ID, $html);
        header("Content-Type: text/html");
        echo $html;
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
        http_response_code(500);
    }
}

/**
 * Create an order to start the transaction.
 * @see https://developer.paypal.com/docs/api/orders/v2/#orders_create
 */
function createOrder($cart)
{
    global $base;

    $accessToken = generateAccessToken();
    $client = new Client(["verify" => false]);

    $payload = [
        "intent" => "CAPTURE",
        "purchase_units" => [
            [
                "amount" => [
                    "currency_code" => "USD",
                    "value" => "100",
                ],
            ],
        ],
    ]; 

    $response = $client->post("$base/v2/checkout/orders", [
        "headers" => [
            "Content-Type" => "application/json",
            "Authorization" => "Bearer $accessToken",
        ],
        "json" => $payload,
    ]);

    return handleResponse($response);
}

if ($endpoint === "/api/orders") {
    $data = json_decode(file_get_contents("php://input"), true);
    $cart = $data["cart"];
    header("Content-Type: application/json");
    try {
        $orderResponse = createOrder($cart);
        echo json_encode($orderResponse["jsonResponse"]);
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
        http_response_code(500);
    }
}



/**
 * Capture payment for the created order to complete the transaction.
 * @see https://developer.paypal.com/docs/api/orders/v2/#orders_capture
 */
function captureOrder($orderID)
{
    global $base;

    $accessToken = generateAccessToken();
    // Disabling certificate validation for local development
    $client = new Client(["verify" => false]);
    $response = $client->post("$base/v2/checkout/orders/$orderID/capture", [
        "headers" => [
            "Content-Type" => "application/json",
            "Authorization" => "Bearer $accessToken",
        ],
    ]);

    return handleResponse($response);
}

if (str_ends_with($endpoint, "/capture")) {
    $urlSegments = explode("/", $endpoint);
    end($urlSegments); // Will set the pointer to the end of array
    $orderID = prev($urlSegments);
    header("Content-Type: application/json");
    try {
        $captureResponse = captureOrder($orderID);
        echo json_encode($captureResponse["jsonResponse"]);
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
        http_response_code(500);
    }
}

/**
 * Authorize payment for the created order to complete the transaction.
 * @see https://developer.paypal.com/docs/api/orders/v2/#orders_authorize
 */

function authorizeOrder($orderId)
{
    global $base;

    $accessToken = generateAccessToken();
    // Disabling certificate validation for local development
    $client = new Client(["verify" => false]);

    $response = $client->post("$base/v2/checkout/orders/$orderId/authorize", [
        "headers" => [
            "Content-Type" => "application/json",
            "Authorization" => "Bearer $accessToken",
        ],
    ]);

    return handleResponse($response);
}

if (str_ends_with($endpoint, "/authorize")) {
    $urlSegments = explode("/", $endpoint);
    end($urlSegments); // Will set the pointer to the end of array
    $orderId = prev($urlSegments);
    header("Content-Type: application/json");
    try {
        $authorizeResponse = authorizeOrder($orderId);
        http_response_code($authorizeResponse["httpStatusCode"]);
        echo json_encode($authorizeResponse["jsonResponse"]);
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
        http_response_code(500);
    }
}

/**
 * Captures an authorized payment, by ID.
 * @see https://developer.paypal.com/docs/api/payments/v2/#authorizations_capture
 */

function captureAuthorize($authorization_id)
{
    global $base;

    $accessToken = generateAccessToken();
    // Disabling certificate validation for local development
    $client = new Client(["verify" => false]);

    $response = $client->post(
        "$base/v2/payments/authorizations/$authorization_id/capture",
        [
            "headers" => [
                "Content-Type" => "application/json",
                "Authorization" => "Bearer $accessToken",
            ],
        ]
    );

    return handleResponse($response);
}

// captureAuthorize route
if (str_ends_with($endpoint, "/captureAuthorize")) {
    $urlSegments = explode("/", $endpoint);
    end($urlSegments); // Will set the pointer to the end of array
    $authorization_id = prev($urlSegments);
    header("Content-Type: application/json");
    try {
        $captureAuthorizeResponse = captureAuthorize($authorization_id);
        http_response_code($captureAuthorizeResponse["httpStatusCode"]);
        echo json_encode($captureAuthorizeResponse["jsonResponse"]);
    } catch (Exception $e) {
        echo json_encode(["error" => $e->getMessage()]);
        http_response_code(500);
    }
}



?>