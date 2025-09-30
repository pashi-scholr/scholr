<?php
include_once('../controller/config.php');

$id = intval($_GET["id"]); // sanitize input

$sql = "SELECT * FROM venue WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$amount_with_currency = $row['currency'] . " " . $row['price'];
$get_exchange_rate = selectOne('currency', ['currency_code' => $row['currency']]);
$original_rate = $get_exchange_rate['currency_rate'];
$venue_description = 'ID-' . $row['id'] . '-' . $row['index_number'];

// Decode stored facilities JSON
$venue_facilities_ids = !empty($row['facilities']) ? json_decode($row['facilities'], true) : [];
$venue_facilities = [];

if (!empty($venue_facilities_ids)) {
    $ids = implode(',', array_map('intval', $venue_facilities_ids));
    $sql_facilities = "SELECT id, facility_name, icon_class FROM facilities WHERE id IN ($ids) ORDER BY FIELD(id, $ids)";
    $result_facilities = mysqli_query($conn, $sql_facilities);
    while ($f = mysqli_fetch_assoc($result_facilities)) {
        $venue_facilities[] = $f; // ['id'=>1, 'facility_name'=>'WiFi', 'icon'=>'fa-wifi']
    }
}

// Main array to return
$row1 = array(
    $row['id'], 
    $row['name'], 
    $row['venue_address'], 
    $row['student_count'],
    $row['status'], 
    $row['price'], 
    $row['approved_status'], 
    $row['currency'],
    $amount_with_currency, 
    $venue_description, 
    $row['image'], 
    $row['image1'], 
    $row['image2'],
    $original_rate, 
    $row['venue_type'], 
    $venue_facilities // array of facilities with name & icon
);

echo json_encode($row1);
