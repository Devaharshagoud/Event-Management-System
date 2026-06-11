<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
<title>Logging Out...</title>

<style>
body {
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    font-family:'Segoe UI';
    text-align:center;
}
</style>

<script>
setTimeout(function(){
    window.location.href = "Homepage.php";
}, 2000);
</script>

</head>

<body>

<div>
    <h2>👋 Logged Out Successfully</h2>
    <p>Redirecting to homepage...</p>
</div>

</body>
</html>