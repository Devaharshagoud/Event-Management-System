<?php
session_start();
include "db.php";

// 🔒 Only admin allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    die("Access Denied");
}

// Validate ID
if(!isset($_GET['id'])){
    die("Invalid Request");
}

$id = intval($_GET['id']);

// Optional: delete payment screenshot (clean storage)
$res = $conn->query("SELECT payment_screenshot FROM registrations WHERE id=$id");
$data = $res->fetch_assoc();

if($data && $data['payment_screenshot']){
    $file = "uploads/" . $data['payment_screenshot'];
    if(file_exists($file)){
        unlink($file);
    }
}

// Update status
$conn->query("UPDATE registrations SET payment_status='rejected' WHERE id=$id");

// Redirect back
header("Location: Approve_Payment.php");
exit();
?>