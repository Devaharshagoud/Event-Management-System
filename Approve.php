<?php
session_start();
include "db.php";

// 🔒 Only admin allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    die("Access Denied");
}

// Validate inputs
if(!isset($_GET['id']) || !isset($_GET['action'])){
    die("Invalid Request");
}

$id = intval($_GET['id']);
$action = $_GET['action'];

// Validate action
if($action !== 'approve' && $action !== 'reject'){
    die("Invalid Action");
}

// Determine status
$status = ($action === 'approve') ? 'approved' : 'rejected';

// OPTIONAL: delete screenshot if rejected
if($status === 'rejected'){
    $stmt = $conn->prepare("SELECT payment_screenshot FROM registrations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();

    if($data && !empty($data['payment_screenshot'])){
        $file = "uploads/" . $data['payment_screenshot'];
        if(file_exists($file)){
            unlink($file);
        }
    }
}

// Update payment status
$stmt = $conn->prepare("UPDATE registrations SET payment_status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

// Redirect back
header("Location: Approve_Payment.php");
exit();
?>