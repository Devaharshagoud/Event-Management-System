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

// Optional: delete image file
$res = $conn->query("SELECT image FROM events WHERE id=$id");
$data = $res->fetch_assoc();

if($data && $data['image']){
    $file = "uploads/" . $data['image'];
    if(file_exists($file)){
        unlink($file);
    }
}

// Delete event
$conn->query("DELETE FROM events WHERE id=$id");

// Redirect
header("Location: Show_Events.php");
exit();
?>