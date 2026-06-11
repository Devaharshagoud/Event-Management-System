<?php

$host = "localhost";
$user = "root";
$pass = "Mysqldeva@123"; // default empty in XAMPP
$db   = "event_db"; // your database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");

?>