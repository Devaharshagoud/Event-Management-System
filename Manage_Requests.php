<?php
session_start();
include "db.php";

// 🔒 Only admin
if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: Homepage.php");
    exit();
}

// APPROVE
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);

    $req = $conn->query("SELECT * FROM event_requests WHERE id=$id")->fetch_assoc();

    if($req){
        // Insert into events
        $conn->query("INSERT INTO events
        (title,description,date,event_time,address,duration,language,rules,location,image,is_paid,price,qr_code,status)
        VALUES(
        '{$req['title']}',
        '{$req['description']}',
        '{$req['date']}',
        '{$req['event_time']}',
        '{$req['address']}',
        '{$req['duration']}',
        '{$req['language']}',
        '{$req['rules']}',
        '{$req['location']}',
        '{$req['image']}',
        '{$req['is_paid']}',
        '{$req['price']}',
        '{$req['qr_code']}',
        'approved'
        )");

        // Update request status
        $conn->query("UPDATE event_requests SET status='approved' WHERE id=$id");
    }
}

// REJECT
if(isset($_GET['reject'])){
    $id = intval($_GET['reject']);
    $conn->query("UPDATE event_requests SET status='rejected' WHERE id=$id");
}

// Fetch pending
$res = $conn->query("SELECT * FROM event_requests ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Requests</title>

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
    width:400px;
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

/* Buttons */
.btn {
    padding:10px;
    margin:10px 5px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.approve { background:#4caf50; color:white; }
.reject { background:#f44336; color:white; }

.btn:hover { opacity:0.9; }

/* Status */
.status {
    padding:5px 10px;
    border-radius:6px;
    display:inline-block;
    margin-top:10px;
}

.pending { background:orange; }
.approved { background:green; }
.rejected { background:red; }
</style>

</head>

<body>

<h2>📩 Event Requests</h2>

<?php while($row = $res->fetch_assoc()){ ?>

<div class="card">

    <img src="uploads/<?php echo $row['image']; ?>">

    <h3><?php echo $row['title']; ?></h3>

    <p><b>Date:</b> <?php echo $row['date']; ?></p>
    <p><b>Time:</b> <?php echo $row['event_time']; ?></p>
    <p><b>Location:</b> <?php echo $row['location']; ?></p>

    <p><?php echo $row['description']; ?></p>

    <p><b>Type:</b> 
        <?php echo $row['is_paid'] ? "Paid (₹".$row['price'].")" : "Free"; ?>
    </p>

    <div class="status <?php echo $row['status']; ?>">
        <?php echo strtoupper($row['status']); ?>
    </div>

    <?php if($row['status'] == 'pending'){ ?>

        <a href="?approve=<?php echo $row['id']; ?>">
            <button class="btn approve">Approve</button>
        </a>

        <a href="?reject=<?php echo $row['id']; ?>">
            <button class="btn reject">Reject</button>
        </a>

    <?php } ?>

</div>

<?php } ?>

</body>
</html>