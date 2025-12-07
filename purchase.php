<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){
    die("Please login first!");
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Purchase Page</title>
<style>
body {
    display:flex;
    justify-content:center;
    align-items:flex-start;
    min-height:100vh;
    background: linear-gradient(to right, #ffe6f0, #fff0e6);
    font-family:Arial;
    padding:20px;
    flex-wrap:wrap;
}

.container {
    display:flex;
    justify-content:space-around;
    align-items:flex-start;
    max-width:900px;
    width:100%;
    gap:20px;
    flex-wrap:wrap;
}

/* Info div */
/* Info div with glass wall effect */
.info {
    flex: 1;
    min-width: 250px;
    background: rgba(255, 255, 255, 0.2); /* transparent white */
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 30px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);  /* glass blur effect */
    -webkit-backdrop-filter: blur(10px); /* Safari support */
    border: 1px solid rgba(255,255,255,0.3);
    color: #fff; /* text visible on blur */
}

.info h3 {color:#e17055;margin-bottom:10px;}
.info p {font-size:14px;color:#333;line-height:1.5;}

/* QR div */
.qr-box {
    flex:1;
    min-width:250px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.qr-box h2 {color:#e17055;text-align:center;}
.qr-box .qr {width:200px;height:200px;border:5px solid #222;margin-top:20px;}
.qr-box .note {margin-top:15px;font-size:14px;color:#555;text-align:center;}
</style>
</head>
<body>
    <?php

include 'preloader.php';

    ?>
    
<div class="container">

    <div class="info" style="margin-right: 80px; height: 400px; margin-top: 100px;">
        <h3 style="font-size: 29px; color:rgb(149, 31, 51);">Scanner Instructions</h3>
        <p style="font-size: 17px;">1. Open the QR code scanner app on your phone.</p>
        <p style="font-size: 17px;">2. Scan the QR code displayed on the right.</p>
        <p style="font-size: 17px;">3. This is a dummy QR code. For real payment, the actual link will be used in the future.</p>
        <p style="font-size: 17px;">4. After completing payment, you will get the option to claim your reward.</p>
        <p style="font-size: 17px;">5. For any issues, contact support.</p>
    </div>

    <div class="qr-box" style=" height: 400px; margin-top: 100px;">
        <h2 style="color:rgb(149, 31, 51);">Scan QR Code to Pay $10</h2>
        <img class="qr" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=DummyPaymentLink" alt="QR Code">
        <div class="note">This is a dummy QR code. The real payment QR code will be replaced later.</div>
    </div>

</div>
</body>
</html>
