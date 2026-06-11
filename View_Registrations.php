<?php
session_start();
include "db.php";

// 🔒 Only admin
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: Homepage.php");
    exit();
}

// Fetch registrations
$res = $conn->query("
SELECT r.*, u.username, u.email, e.title, e.date
FROM registrations r
JOIN users u ON r.user_id = u.id
JOIN events e ON r.event_id = e.id
ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Registrations</title>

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

/* Status badges */
.status {
    padding:6px 10px;
    border-radius:8px;
    font-size:12px;
}

.pending { background:orange; }
.approved { background:green; }
.rejected { background:red; }

/* Button */
.btn {
    padding:6px 10px;
    border:none;
    border-radius:6px;
    background:#2196f3;
    color:white;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="header">
    <img src="DK Eventra logo design.png" class="logo">
    <h2>📊 All Registrations</h2>
</div>

<?php if($res->num_rows == 0){ ?>
    <p style="text-align:center;">No registrations found</p>
<?php } else { ?>

<table>

<tr>
    <th>#</th>
    <th>User</th>
    <th>Email</th>
    <th>Event</th>
    <th>Date</th>
    <th>Persons</th>
    <th>Status</th>
    <th>Participants</th>
</tr>

<?php $i=1; while($row = $res->fetch_assoc()){ ?>

<tr>
    <td><?php echo $i++; ?></td>

    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['date']; ?></td>

    <td><?php echo $row['total_persons']; ?></td>

    <td>
        <span class="status <?php echo $row['payment_status']; ?>">
            <?php echo strtoupper($row['payment_status']); ?>
        </span>
    </td>

    <td>
        <a href="View_Participants.php?registration_id=<?php echo $row['id']; ?>">
            <button class="btn">View</button>
        </a>
    </td>
</tr>

<?php } ?>

</table>

<?php } ?>

</body>
</html>