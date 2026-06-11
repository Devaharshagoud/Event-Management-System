<?php
session_start();
include "db.php";

/* 🔐 FORCE HTTPS */
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === "off") {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit();
}

/* 🔐 LOGIN LOGIC */
if(isset($_POST['login'])){

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Secure query
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
    $stmt->bind_param("ss", $user, $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();

        // Password check
        if(password_verify($pass, $data['password']) || $pass == $data['password']){

            $_SESSION['user'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            // Role redirect
            if($data['role'] == 'admin'){
                header("Location: Dashboard.php");
            } else {
                header("Location: User_Dashboard.php");
            }
            exit();

        } else {
            $error = "Wrong Password";
        }

    } else {
        $error = "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>DK Eventra</title>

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
    background: linear-gradient(135deg,#1e3c72,#2a5298);
}

/* Container */
.container {
    width:350px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:40px;
    border-radius:20px;
    text-align:center;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    animation: fadeIn 1s ease-in-out;
}

/* Animation */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(20px);}
    to {opacity:1; transform: translateY(0);}
}

/* Logo */
.logo {
    width:200px;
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

/* Buttons */
.btn {
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

/* Login */
.login-btn {
    background:#ff9800;
    color:white;
}

.login-btn:hover {
    background:#e68900;
    transform:scale(1.05);
}

/* Create */
.create-btn {
    background:transparent;
    border:2px solid #ff9800;
    color:#ff9800;
}

.create-btn:hover {
    background:#ff9800;
    color:white;
}

/* Admin */
.admin-btn {
    background:#e53935;
    color:white;
}

.admin-btn:hover {
    background:#c62828;
}

/* Error */
.error {
    margin-top:10px;
    color:#ffcccb;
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

<h2>Welcome to DK Eventra</h2>

<form method="POST">
    <input name="user" placeholder="Username or Email" required>
    <input type="password" name="pass" placeholder="Password" required>

    <button type="submit" name="login" class="btn login-btn">Login</button>
</form>

<?php if(isset($error)){ ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<a href="Registration_Page.php">
    <button class="btn create-btn">Create Account</button>
</a>

<a href="Admin_Login.php">
    <button class="btn admin-btn">Admin Login</button>
</a>

<div class="footer">
    © 2026 DK Eventra | Event Management Platform
</div>

</div>

</body>
</html>