<?php
session_start();
include "db.php";

// 🔒 Only admin allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: Homepage.php");
    exit();
}

// Fetch pending payments
$res = $conn->query("
SELECT r.*, e.title 
FROM registrations r
JOIN events e ON r.event_id = e.id
WHERE r.payment_status = 'pending'
ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Approve Payments</title>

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
    width:200px;
}

h2 {
    margin-top:10px;
}

/* GRID */
.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
    gap:20px;
    padding:20px;
}

/* CARD */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:20px;
    border-radius:15px;
    text-align:center;
    transition:0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* Image */
img {
    width:100%;
    border-radius:10px;
    margin:10px 0;
}

/* Buttons */
.btn {
    padding:10px 15px;
    margin:10px 5px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.approve {
    background:#4caf50;
    color:white;
}

.reject {
    background:#f44336;
    color:white;
}

.btn:hover {
    opacity:0.9;
}

/* Empty */
.empty {
    text-align:center;
    margin-top:40px;
    font-size:18px;
}
</style>

</head>

<body>

<div class="header">
    <img src="DK Eventra logo design.png" class="logo">
    <h2>💳 Payment Approvals</h2>
</div>

<?php if($res->num_rows == 0){ ?>
    <div class="empty">No pending payments</div>
<?php } ?>

<div class="grid">

<?php while($row = $res->fetch_assoc()){ ?>

<div class="card">

    <h3><?php echo $row['title']; ?></h3>

    <p><b>Persons:</b> <?php echo $row['total_persons']; ?></p>

    <?php if(!empty($row['payment_screenshot'])){ ?>
        <img src="uploads/<?php echo $row['payment_screenshot']; ?>">
    <?php } ?>

    <div>
        <a href="Approve.php?id=<?php echo $row['id']; ?>&action=approve">
            <button class="btn approve">Approve</button>
        </a>

        <a href="Approve.php?id=<?php echo $row['id']; ?>&action=reject">
            <button class="btn reject">Reject</button>
        </a>
    </div>

</div>

<?php } ?>

</div>

</body>
</html>