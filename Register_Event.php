<?php
session_start();
include "db.php";

// 🔒 Only logged user
if(!isset($_SESSION['user'])){
    header("Location: Homepage.php");
    exit();
}

$event_id = intval($_GET['id']);

// Get event
$event = $conn->query("SELECT * FROM events WHERE id=$event_id")->fetch_assoc();

// Get user id
$user = $_SESSION['user'];
$res = $conn->query("SELECT * FROM users WHERE username='$user' OR email='$user'");
$data = $res->fetch_assoc();
$user_id = $data['id'];

// Upload folder
$uploadDir = "uploads/";
if(!is_dir($uploadDir)){
    mkdir($uploadDir);
}

// Submit
if(isset($_POST['submit'])){

    $persons = intval($_POST['persons']);

    // Payment screenshot
    $screenshot = "";
    if($event['is_paid'] && $_FILES['payment']['name']!=""){
        $screenshot = time()."_".$_FILES['payment']['name'];
        move_uploaded_file($_FILES['payment']['tmp_name'], $uploadDir.$screenshot);
    }

    // Insert registration
    $conn->query("INSERT INTO registrations
    (user_id,event_id,total_persons,payment_screenshot,payment_status)
    VALUES('$user_id','$event_id','$persons','$screenshot','pending')");

    $reg_id = $conn->insert_id;

    // Insert participants
    for($i=0;$i<$persons;$i++){

        $name = $_POST['name'][$i];
        $age = $_POST['age'][$i];
        $mobile = $_POST['mobile'][$i];
        $gender = $_POST['gender'][$i];

        $conn->query("INSERT INTO participants
        (registration_id,name,age,mobile,gender)
        VALUES('$reg_id','$name','$age','$mobile','$gender')");
    }

    echo "<script>alert('Registration Submitted! Waiting for Approval');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Event</title>

<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    color:white;
}

/* Container */
.container {
    width:95%;
    max-width:800px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:25px;
    border-radius:20px;
}

/* Title */
h2 {
    text-align:center;
    margin-bottom:10px;
}

/* Event info */
.info {
    text-align:center;
    margin-bottom:15px;
}

/* Inputs */
input, select {
    width:100%;
    padding:10px;
    margin:6px 0;
    border:none;
    border-radius:8px;
}

/* Button */
button {
    width:100%;
    padding:12px;
    background:#ff9800;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

button:hover {
    background:#e68900;
}

/* Section */
.section {
    margin-top:15px;
}

/* Image */
img {
    width:200px;
    border-radius:10px;
    margin-top:10px;
}
</style>

</head>

<body>

<div class="container">

<h2>🎟️ Register for Event</h2>

<div class="info">
    <h3><?php echo $event['title']; ?></h3>
    <p><?php echo $event['date']; ?> | <?php echo $event['event_time']; ?></p>
    <p><?php echo $event['location']; ?></p>

    <?php if($event['is_paid']){ ?>
        <p><b>Price:</b> ₹<?php echo $event['price']; ?></p>
        <img src="uploads/<?php echo $event['qr_code']; ?>">
    <?php } else { ?>
        <p style="color:lightgreen;">Free Event</p>
    <?php } ?>
</div>

<form method="POST" enctype="multipart/form-data">

<input type="number" name="persons" id="persons" placeholder="Number of Persons" required min="1">

<div id="details"></div>

<?php if($event['is_paid']){ ?>
<div class="section">
    <label>Upload Payment Screenshot</label>
    <input type="file" name="payment" required>
</div>
<?php } ?>

<button name="submit">Submit Registration</button>

</form>

</div>

<script>
document.getElementById("persons").addEventListener("input", function(){

    let n = this.value;
    let html = "";

    for(let i=0;i<n;i++){
        html += `
        <div class="section">
        <h4>Person ${i+1}</h4>
        <input name="name[]" placeholder="Name" required>
        <input name="age[]" type="number" placeholder="Age" required>
        <input name="mobile[]" placeholder="Mobile" required>
        <select name="gender[]">
            <option>Male</option>
            <option>Female</option>
        </select>
        </div>`;
    }

    document.getElementById("details").innerHTML = html;
});
</script>

</body>
</html>