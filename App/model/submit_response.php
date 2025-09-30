<?php
session_start();
include_once('../controller/config.php');
//include_once('../controller/functions.php'); // if insert/selectOne/etc. are in functions.php

if (!isset($_POST['submit_response'])) {
    header('location: ../view/tender_view.php');
    exit;
}

// Ensure user is logged in and is a teacher
if (!isset($_SESSION['index_number'])) {
    header('location: ../index.php');
    exit;
}

$teacher_index = $_SESSION['index_number'];
$job_id = intval($_POST['job_id']);
$message = trim($_POST['message']);
$quote = floatval($_POST['quote']);
$delivery_date = date('Y-m-d');
$subject_id=$_POST['subject_id'];

// Validate inputs
if (!$job_id || empty($message) || !$quote || empty($delivery_date)) {
    header("Location: ../view/tender_view.php?id=$job_id&error=invalid_input");
    exit;
}

// Prevent duplicate responses
$existing = selectOne('job_responses', [
    'job_id' => $job_id,
    'teacher_index_number' => $teacher_index
]);

if ($existing) {
    header("Location: ../view/tender_view.php?id=$job_id&error=already_submitted");
    exit;
}

// Insert response
$response_data = [
    'job_id' => $job_id,
    'teacher_index_number' => $teacher_index,
    'message' => $message,
    'quote' => $quote,
    'subject_id'=>$subject_id,
    'delivery_date' => $delivery_date,
    'created_at' => date('Y-m-d H:i:s')
];

$insert = create('job_responses', $response_data);

if ($insert) {
    // Update job_enquiries status
    $status_update_sql = "UPDATE job_enquiries SET status = 'matched' 
                          WHERE id = $job_id AND (status IS NULL OR status = '' OR status = 'open')";
    
    mysqli_query($conn, $status_update_sql);

    header("Location: ../view/tender_view.php?id=$job_id&success=1");
    exit;
} else {
    header("Location: ../view/tender_view.php?id=$job_id&error=insert_failed");
    exit;
}
