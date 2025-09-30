<?php
session_start();
include '../controller/config.php';

if (isset($_SESSION['audit_id'])) {
    $audit_id = $_SESSION['audit_id'];
    $sql = "UPDATE audit_trail 
            SET logout_time = NOW(), status='offline' 
            WHERE id='$audit_id'";
    $conn->query($sql);
}

session_destroy();
header("Location: ../view/login.php");
