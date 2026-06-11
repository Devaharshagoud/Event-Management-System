<?php
session_start();
include "db.php";

// Fetch approved events
$search = isset($_GET['search']) ? $_GET['search'] : "";

$query = "SELECT * FROM events WHERE status='approved'";

if($search != ""){
    $query .= " AND title LIKE '%$search%'";
}

$query .= " ORDER BY date ASC";

$res = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Events</title>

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

/* Header */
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

/* Search */
.search {
    text-align:center;
    margin:20px;
}

.search input {
    padding:10px;
    width:250px;
    border-radius:10px;
    border:none;
}

.search button {
    padding:10px;
    border:none;
    border-radius:10px;
    background:#ff9800;
    color:white;
    cursor:pointer;
}

/* Grid */
.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(280px,1fr));
    gap:20px;
    padding:20px;
}

/* Card */
.card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    border-radius:15px;
    padding:15px;
    transition:0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* Image */
.card img {
    width:100%;
    border-radius:10px;
}

/* Title */
.card h3 {
    margin:10px 0;
}

/* Buttons */
.btn {
    padding:8px 12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
}

.register { background:#4caf50; }
.delete { background:#f44336; }

/* Status */
.price {
    font-weight:bold;
    margin-top:5px;
}
</style>

</head>

<body>

<div class="header">
    <img src="DK Eventra logo design.png" class="logo">
    <h2>🎉 Explore Events</h2>
</div>

<div class="search">
    <form>
        <input name="search" placeholder="Search events..." value="<?php echo $search; ?>">
        <button>Search</button>
    </form>
</div>

<div class="grid">

<?php if($res->num_rows == 0){ ?>
    <h3 style="text-align:center;">No events found</h3>
<?php } ?>

<?php while($row = $res->fetch_assoc()){ ?>

<div class="card">

    <img src="uploads/<?php echo $row['image']; ?>">

    <h3><?php echo $row['title']; ?></h3>

    <p><?php echo $row['date']; ?> | <?php echo $row['event_time']; ?></p>
    <p><?php echo $row['location']; ?></p>

    <p class="price">
        <?php echo $row['is_paid'] ? "₹".$row['price'] : "Free"; ?>
    </p>

    <!-- USER BUTTON -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='user'){ ?>
        <a href="Register_Event.php?id=<?php echo $row['id']; ?>">
            <button class="btn register">Register</button>
        </a>
    <?php } ?>

    <!-- ADMIN BUTTON -->
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'){ ?>
        <a href="Delete_Event.php?id=<?php echo $row['id']; ?>" 
           onclick="return confirm('Delete this event?')">
            <button class="btn delete">Delete</button>
        </a>
    <?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>