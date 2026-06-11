<?php
session_start();
include "db.php";

// 🔒 Admin only
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: Homepage.php");
    exit();
}

// Validate input
if(!isset($_GET['registration_id'])){
    die("Invalid Request");
}

$registration_id = intval($_GET['registration_id']);

// Get registration + event + user info
$info = $conn->query("
SELECT r.*, e.title, e.date, e.event_time, e.location, u.username
FROM registrations r
JOIN events e ON r.event_id = e.id
JOIN users u ON r.user_id = u.id
WHERE r.id = $registration_id
")->fetch_assoc();

// Fetch participants
$res = $conn->query("
SELECT * FROM participants
WHERE registration_id = $registration_id
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Participants</title>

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
    padding:20px;
}

/* Header */
.header {
    text-align:center;
    margin-bottom:20px;
}

.logo {
    width:200px;
}

/* Info */
.info {
    text-align:center;
    margin-bottom:20px;
}

/* Table */
table {
    width:100%;
    border-collapse:collapse;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius:10px;
    overflow:hidden;
}

th, td {
    padding:12px;
    text-align:center;
}

th {
    background:#ff9800;
}

tr:nth-child(even){
    background: rgba(255,255,255,0.05);
}

/* Empty */
.empty {
    text-align:center;
    margin-top:30px;
    font-size:18px;
}

/* Back button */
.back {
    display:inline-block;
    margin-bottom:20px;
    padding:10px 15px;
    background:#2196f3;
    color:white;
    border-radius:8px;
    text-decoration:none;
}
</style>

</head>

<body>

<a href="View_Registrations.php" class="back">⬅ Back</a>

<div class="header">
    <img src="DK Eventra logo design.png" class="logo">
    <h2>👥 Participants List</h2>
</div>

<div class="info">
    <h3><?php echo $info['title']; ?></h3>
    <p>📅 <?php echo $info['date']; ?> | ⏰ <?php echo $info['event_time']; ?></p>
    <p>📍 <?php echo $info['location']; ?></p>
    <p>👤 Booked by: <b><?php echo $info['username']; ?></b></p>
</div>

<?php if($res->num_rows == 0){ ?>
    <div class="empty">No participants found</div>
<?php } else { ?>

<table>
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Age</th>
    <th>Mobile</th>
    <th>Gender</th>
</tr>

<?php $i=1; while($row = $res->fetch_assoc()){ ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><?php echo $row['mobile']; ?></td>
    <td><?php echo $row['gender']; ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</body>
</html>