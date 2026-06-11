<?php
session_start();
include "db.php";

if($_SESSION['role']!='admin') die("Access Denied");

$uploadDir = "uploads/";
if(!is_dir($uploadDir)) mkdir($uploadDir);

// Detect paid/free for UI
$is_paid = isset($_POST['is_paid']) ? $_POST['is_paid'] : 0;

if(isset($_POST['add'])){

$title=$_POST['title'];
$desc=$_POST['desc'];
$date=$_POST['date'];
$time=$_POST['time'];
$address=$_POST['address'];
$duration=$_POST['duration'];
$language=$_POST['language'];
$rules=$_POST['rules'];
$loc=$_POST['loc'];

$is_paid=$_POST['is_paid'];

// Fix price
if($is_paid == 0){
    $price = 0;
} else {
    $price = $_POST['price'];
}

// Upload image
$img="";
if($_FILES['img']['name']!=""){
    $img=time()."_".$_FILES['img']['name'];
    move_uploaded_file($_FILES['img']['tmp_name'],$uploadDir.$img);
}

// Upload QR
$qr="";
if($is_paid == 1 && $_FILES['qr']['name']!=""){
    $qr=time()."_".$_FILES['qr']['name'];
    move_uploaded_file($_FILES['qr']['tmp_name'],$uploadDir.$qr);
}

$conn->query("INSERT INTO events
(title,description,date,event_time,address,duration,language,rules,location,image,is_paid,price,qr_code,status)
VALUES('$title','$desc','$date','$time','$address','$duration','$language','$rules','$loc','$img','$is_paid','$price','$qr','approved')");

echo "<script>alert('Event Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Event</title>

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
}

/* Card */
.container {
    width:95%;
    max-width:1000px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding:30px;
    border-radius:20px;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Title */
h2 {
    text-align:center;
    margin-bottom:20px;
}

/* Grid */
.form-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.full {
    grid-column:span 2;
}

/* Inputs */
input, textarea, select {
    padding:12px;
    border:none;
    border-radius:10px;
    outline:none;
    width:100%;
}

/* File */
input[type="file"] {
    background:white;
}

/* Button */
button {
    grid-column:span 2;
    padding:14px;
    border:none;
    border-radius:12px;
    background: linear-gradient(45deg,#ff9800,#ff5722);
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover {
    transform:scale(1.05);
}

/* Label */
label {
    font-size:14px;
}

/* Responsive */
@media(max-width:768px){
    .form-grid {
        grid-template-columns:1fr;
    }
}
</style>

</head>

<body>

<div class="container">

<h2>🎉 Add New Event</h2>

<form method="POST" enctype="multipart/form-data">

<div class="form-grid">

<input name="title" placeholder="Event Title" required>
<input type="date" name="date" required>

<textarea name="desc" class="full" placeholder="Description" required></textarea>

<input type="time" name="time" required>
<input name="duration" placeholder="Duration">

<input name="address" class="full" placeholder="Full Address" required>
<input name="loc" placeholder="City / Location">

<input name="language" placeholder="Language">

<textarea name="rules" class="full" placeholder="Rules (if any)"></textarea>

<label>Event Type</label>
<select name="is_paid" onchange="this.form.submit()">
    <option value="0" <?php if($is_paid==0) echo "selected"; ?>>Free</option>
    <option value="1" <?php if($is_paid==1) echo "selected"; ?>>Paid</option>
</select>

<?php if($is_paid == 1){ ?>

<input type="number" name="price" placeholder="Enter Price" required>

<label>Upload QR Code</label>
<input type="file" name="qr" required>

<?php } else { ?>

<input type="hidden" name="price" value="0">

<?php } ?>

<label>Upload Event Image</label>
<input type="file" name="img" required>

<button name="add">Add Event</button>

</div>

</form>

</div>

</body>
</html>