<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Secure query
    $stmt = $conn->prepare("SELECT * FROM users WHERE (email=? OR username=?) AND role='admin'");
    $stmt->bind_param("ss", $user, $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();

        // Check password (plain OR hashed)
        if($pass == $data['password'] || password_verify($pass, $data['password'])){

            $_SESSION['user'] = $data['username'];
            $_SESSION['role'] = 'admin';

            header("Location: Dashboard.php");
            exit();

        } else {
            echo "<script>alert('Wrong Password');</script>";
        }

    } else {
        echo "<script>alert('Admin not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login - DK Eventra</title>

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#000428,#004e92);
}

/* Card */
.container {
    width:350px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:40px;
    border-radius:20px;
    text-align:center;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* Logo */
.logo {
    width:180px;
    margin-bottom:15px;
}

/* Title */
h2 {
    margin-bottom:20px;
}

/* Inputs */
input {
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    outline:none;
}

/* Button */
button {
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    background: linear-gradient(45deg,#e53935,#b71c1c);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover {
    transform:scale(1.05);
}

/* Back */
.back {
    margin-top:15px;
    display:block;
    color:#ccc;
    text-decoration:none;
}

.back:hover {
    color:white;
}

/* Footer */
.footer {
    margin-top:20px;
    font-size:12px;
    opacity:0.8;
}
</style>

</head>

<body>

<div class="container">

<img src="DK Eventra logo design.png" class="logo">

<h2>🔐 Admin Login</h2>

<form method="POST">
    <input name="user" placeholder="Admin Username or Email" required>
    <input type="password" name="pass" placeholder="Password" required>

    <button name="login">Login as Admin</button>
</form>

<a href="Homepage.php" class="back">← Back to User Login</a>

<div class="footer">
    © 2026 DK Eventra | Admin Panel
</div>

</div>

</body>
</html>