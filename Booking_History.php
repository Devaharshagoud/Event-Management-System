<?php
session_start();
include "db.php";

// 🔒 Only user
if(!isset($_SESSION['user']) || $_SESSION['role']!='user'){
    header("Location: Homepage.php");
    exit();
}

// Get user ID
$user = $_SESSION['user'];
$res_user = $conn->query("SELECT * FROM users WHERE username='$user' OR email='$user'");
$data_user = $res_user->fetch_assoc();
$user_id = $data_user['id'];

// Fetch bookings
$res = $conn->query("
SELECT r.*, e.title, e.date, e.event_time, e.location, e.image
FROM registrations r
JOIN events e ON r.event_id = e.id
WHERE r.user_id = '$user_id'
ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>
body {
    font-family:'Segoe UI';
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    text-align:center;
}

h2 {
    margin:20px;
}

/* Card */
.card {
    width:350px;
    margin:15px auto;
    padding:15px;
    background: rgba(255,255,255,0.1);
    border-radius:15px;
    backdrop-filter: blur(10px);
}

/* Image */
img {
    width:100%;
    border-radius:10px;
}

/* Status badges */
.status {
    padding:6px 12px;
    border-radius:8px;
    display:inline-block;
    margin-top:10px;
    font-size:14px;
}

.pending { background:orange; }
.approved { background:green; }
.rejected { background:red; }
</style>

</head>

<body>

<h2>📊 My Booking History</h2>

<?php if($res->num_rows == 0){ ?>
    <p>No bookings yet</p>
<?php } ?>

<?php while($row = $res->fetch_assoc()){ ?>

<div class="card">

    <img src="uploads/<?php echo $row['image']; ?>">

    <h3><?php echo $row['title']; ?></h3>

    <p><b>Date:</b> <?php echo $row['date']; ?></p>
    <p><b>Time:</b> <?php echo $row['event_time']; ?></p>
    <p><b>Location:</b> <?php echo $row['location']; ?></p>

    <p><b>Persons:</b> <?php echo $row['total_persons']; ?></p>

    <div class="status <?php echo $row['payment_status']; ?>">
        <?php echo strtoupper($row['payment_status']); ?>
    </div>

</div>

<?php } ?>

</body>
</html>