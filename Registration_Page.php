<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

$error = "";

if(isset($_POST['register'])){

    // Sanitize
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation
    if(empty($name) || empty($email) || empty($username) || empty($password)){
        $error = "All fields are required!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email!";
    }
    elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters!";
    }
    else {

        // Check existing user
        $check = $conn->prepare("SELECT id FROM users WHERE email=? OR username=?");
        if(!$check){
            die("DB Error: " . $conn->error);
        }

        $check->bind_param("ss", $email, $username);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $error = "User already exists!";
        } 
        else {

            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users(email,username,password,role) VALUES(?,?,?, 'user')");
            if(!$stmt){
                die("DB Error: " . $conn->error);
            }

            $stmt->bind_param("sss", $email, $username, $hashed);
            if($stmt->execute()){
                echo "<script>alert('Registration Successful!'); window.location='Homepage.php';</script>";
                exit();
            } else {
                $error = "Registration failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account - DK Eventra</title>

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

/* Card */
.container {
    width:350px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:40px;
    border-radius:20px;
    text-align:center;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Logo */
.logo {
    width:180px;
    margin-bottom:10px;
}

/* Title */
h2 {
    margin-bottom:15px;
}

/* Inputs */
input {
    width:100%;
    padding:12px;
    margin:8px 0;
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
    background:#ff9800;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover {
    background:#e68900;
    transform:scale(1.05);
}

/* Error */
.error {
    color:#ff4d4d;
    margin-top:10px;
}

/* Back */
.back {
    margin-top:10px;
    display:block;
    color:#ccc;
    text-decoration:none;
}

.back:hover {
    color:white;
}
</style>
</head>

<body>

<div class="container">

<img src="DK Eventra logo design.png" class="logo">

<h2>Create Account</h2>

<form method="POST" autocomplete="off">

<input name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password (min 6 chars)" required>

<button name="register">Register</button>

</form>

<?php if($error){ ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<a href="Homepage.php" class="back">← Back to Login</a>

</div>

</body>
</html>