<?php
session_start();
include 'db.php';
if(!isset($_SESSION['user_id'])){
    die("Please login first!");
}
$user_id = $_SESSION['user_id'];

// Check agar user ne already spinner reward claim kiya
$check = $conn->query("SELECT COUNT(*) as cnt FROM rewards WHERE user_id=$user_id AND reward_type='spinner'");
$data = $check->fetch_assoc();
$hasSpinner = ($data['cnt'] > 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lucky Wheel Game</title>
<style>
body {display:flex;justify-content:center;align-items:center;height:100vh;    background: linear-gradient(to right, #ffe6f0, #fff0e6);
font-family:Arial;}
.wrapper {position:relative;width:400px;height:400px;}
.wheel {width:100%;height:100%;border-radius:50%;border:8px solid  rgb(129, 22, 40);position:relative;transition:transform 4s ease-out;
background: conic-gradient(
#ff7675 0deg 60deg,#74b9ff 60deg 120deg,#55efc4 120deg 180deg,#ffeaa7 180deg 240deg,#a29bfe 240deg 300deg,#fd79a8 300deg 360deg);}
.label {position:absolute;width:50%;height:50%;top:50%;left:50%;transform-origin:0% 0%;display:flex;justify-content:center;align-items:center;font-size:18px;font-weight:bold;color:#000;text-align:center;}
.l1 {transform:rotate(30deg) translate(-100%,-100%);} .l2 {transform:rotate(90deg) translate(-100%,-100%);}
.l3 {transform:rotate(150deg) translate(-100%,-100%);} .l4 {transform:rotate(210deg) translate(-100%,-100%);}
.l5 {transform:rotate(270deg) translate(-100%,-100%);} .l6 {transform:rotate(330deg) translate(-100%,-100%);}
.arrow {position:absolute;top:-20px;left:50%;transform:translateX(-50%);width:0;height:0;border-left:20px solid transparent;border-right:20px solid transparent;border-bottom:40px solid red;z-index:10;}
#spinBtn {position:relative;top:20px;left:50%;transform:translateX(-50%);padding:8px 10px;background: rgb(129, 22, 40);color:#fff;border:none;border-radius:5px;font-size:18px;cursor:pointer;}
.reward {
  width: 100px;
  height: 100px;
}

</style>

</head>
<body>
  <?php
  include 'preloader.php'
  ?>
<div class="wrapper">
  <div class="arrow"></div>
  <div class="wheel" id="wheel">
    <div class="label l1">10% OFF</div>
    <div class="label l2">20% OFF</div>
    <div class="label l3">Free Ship</div>
    <div class="label l4">No Luck</div>
    <div class="label l5">Gift</div>
    <div class="label l6">30% OFF</div>
  </div>
  <button id="spinBtn" <?= $hasSpinner ? "disabled" : "" ?>>
    
<?= $hasSpinner 
    ? "<h4 style='cursor:pointer;' onclick=\"window.location.href='purchase.php';\">Premium Required - just purchase for $10</h4>" 
    : "Spin" 
?>
    
  </button>
</div>

<script>
const wheel = document.getElementById("wheel");
const spinBtn = document.getElementById("spinBtn");
let deg = 0;
const prizes = ["10% OFF","20% OFF","Free Ship","No Luck","Gift","30% OFF"];

<?php if(!$hasSpinner): ?>
spinBtn.addEventListener("click", () => {
    spinBtn.disabled = true; // one spin only
    const extra = Math.floor(Math.random() * 360);
    deg += 2000 + extra;
    wheel.style.transform = `rotate(${deg}deg)`;

    setTimeout(() => {
        let actualDeg = deg % 360;
        let correctedDeg = (360 - actualDeg + 90) % 360;
        let slice = Math.floor(correctedDeg / 60);
        let prize = prizes[slice];
       if (prize.toLowerCase() === "no luck") {
    Swal.fire({
        title: "😢 Oops!",
        text: "Better luck next time!",
        icon: "error",
        confirmButtonText: "Try Again",
        background: "#1e1e2f",
        color: "gold",
        confirmButtonColor: "gold"
    });
} else {
    Swal.fire({
        title: "🎉 Congratulations!",
        text: "You got: " + prize,
        icon: "success",
        confirmButtonText: "Awesome!",
        background: "#1e1e2f",
        color: "gold",
        confirmButtonColor: "gold"
    });
}


        // Determine reward type/value
        let prizeText = prize.trim().toLowerCase();
        let rewardType = "spinner"; // spinner reward
        let rewardValue = prize;

        fetch("save_prize.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "reward_type=" + encodeURIComponent(rewardType) + "&reward_value=" + encodeURIComponent(rewardValue)
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === "success") console.log("✅ Prize Saved:", data.reward);
        })
        .catch(err => console.error("❌ Fetch error:", err));
    }, 4500);
});
<?php endif; ?>
</script>
</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
