<?php
session_start();

// 🔒 Only admin allowed
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: Homepage.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
}

/* HEADER */
.header {
    text-align:center;
    padding:20px;
}

.logo {
    width:220px;
}

h2 {
    margin-top:10px;
}

/* GRID */
.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    padding:30px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:25px;
    border-radius:20px;
    text-align:center;
    transition:0.3s;
    cursor:pointer;
}

.card:hover {
    transform: translateY(-8px) scale(1.05);
    background: rgba(255,255,255,0.2);
}

.icon {
    font-size:40px;
    margin-bottom:10px;
}

.card a {
    text-decoration:none;
    color:white;
    font-weight:bold;
}

/* COLORS */
.orange { background:#ff9800; }
.blue { background:#2196f3; }
.green { background:#4caf50; }
.purple { background:#9c27b0; }
.red { background:#e53935; }

/* LOGOUT */
.logout {
    margin:20px auto;
    width:200px;
    text-align:center;
}

.logout a {
    display:block;
    padding:12px;
    background:#e53935;
    border-radius:10px;
    text-decoration:none;
    color:white;
}

.logout a:hover {
    background:#c62828;
}
</style>

</head>

<body>

<div class="header">
    <img src="DK Eventra logo design.png" class="logo">
    <h2>Welcome Admin, <?php echo $user; ?> 👑</h2>
</div>

<div class="grid">

    <div class="card orange">
        <div class="icon">🎉</div>
        <a href="Add_Event.php">Add Event</a>
    </div>

    <div class="card blue">
        <div class="icon">📅</div>
        <a href="Show_Events.php">View Events</a>
    </div>

    <div class="card green">
        <div class="icon">📩</div>
        <a href="Manage_Requests.php">Manage Requests</a>
    </div>

    <div class="card purple">
        <div class="icon">👥</div>
        <a href="View_Registrations.php">View Registrations</a>
    </div>

    <div class="card orange">
        <div class="icon">💳</div>
        <a href="Approve_Payment.php">Approve Payments</a>
    </div>

</div>

<div class="logout">
    <a href="Logout.php">Logout</a>
</div>

</body>
</html>