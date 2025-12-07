<?php
session_start();
include 'db.php'; // DB connection

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Free attempts
$free_attempts = 5;

// User ke last games check karna
$game_check = $conn->query("SELECT COUNT(*) as cnt, SUM(status='win') as wins FROM user_games WHERE user_id=$user_id AND game_type='free'");
$game_data = $game_check->fetch_assoc();

$played = $game_data['cnt'];
$won = $game_data['wins'];

// Agar 5 free attempts use ho gaye aur win nahi hua
if($played >= $free_attempts && $won == 0){
    echo "<script>alert('You used all free attempts. Premium game required.'); window.location='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bubble Game</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:sans-serif;}
body{
  display:flex;
  justify-content:center;
  align-items:flex-start;
  min-height:100vh;
  background: linear-gradient(135deg, rgb(129,22,40), gold);
  color: gold;
}
.game{
  width: 80%;
  margin-top:50px;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(0,0,0,0.3);
  overflow:hidden;
}
.header{
  display:flex;
  justify-content:space-around;
  align-items:center;
  background: rgb(129,22,40);
  padding:15px;
  color: gold;
}
.header .box{
  background: gold;
  color: rgb(129,22,40);
  padding: 10px 25px;
  border-radius:10px;
  font-weight:bold;
  min-width:50px;
  text-align:center;
}
#game-status{ text-align:center; margin:15px; font-size:18px; color:green; }
.bubble-sec{
  position:relative;
  height:400px;
  background:#f5f5f5;
  overflow:hidden;
}
.bubble{
  position:absolute;
  width:50px;
  height:50px;
  border-radius:50%;
  background: rgb(129,22,40);
  color: gold;
  display:flex;
  justify-content:center;
  align-items:center;
  font-weight:bold;
  font-size:18px;
  cursor:pointer;
  animation: floatUp 6s linear forwards;
  box-shadow: 0 0 10px gold;
  transition: transform 0.2s;
}
.bubble:hover{
  transform: scale(1.2);
}
@keyframes floatUp{
  0%{transform: translateY(400px);}
  100%{transform: translateY(-60px);}
}
#game-over{
  display:none;
  text-align:center;
  padding:20px;
  background: rgb(129,22,40);
  color: gold;
}
button{
  padding:10px 20px;
  border:none;
  border-radius:10px;
  background: gold;
  color: rgb(129,22,40);
  cursor:pointer;
  font-weight:bold;
}
#goToSpinner{ 
  margin-top:15px; 
  display:none; 
  text-align:center; 
}
</style>
</head>
<body>
  <?php
include 'preloader.php';
  ?>


<div class="game" style=" background-color:rgb(129,22,40);">
  <h2 style="text-align:center; font-family:Arial; margin-bottom:20px; color:gold;">
  🎮 Play the Game First, then Unlock Your Lucky Spinner 🎡
</h2>
  <div class="header">
    <div>Hit: <span class="box" id="hit">0</span></div>
    <div>Time: <span class="box" id="timer">30</span></div>
    <div>Score: <span class="box" id="score">0</span></div>
  </div>


  <div class="bubble-sec" id="bubble-sec"></div>

  <div id="game-over">
    <h2>Game Over!</h2>
    <button id="restartBtn">Start Again</button>
  </div>

  <!-- Button to redirect to spinner.php -->
  <div id="goToSpinner">
    <button id="spinnerBtn">🎉 Go to Spinner</button>
  </div>
</div>

<script>
let timer = 30;
let score = 0;
let hitNumber = null;
const bubbleSec = document.getElementById("bubble-sec");
let bubbleInterval;

// New target number
function newHit(){
  hitNumber = Math.floor(Math.random()*10);
  document.getElementById("hit").textContent = hitNumber;
}

// Create bubble
function createBubble(){
  const bubble = document.createElement('div');
  bubble.classList.add('bubble');
  bubble.textContent = hitNumber;
  bubble.style.left = Math.random()*(bubbleSec.clientWidth-50) + 'px';
  bubbleSec.appendChild(bubble);

  bubble.addEventListener('click', ()=>{
    if(Number(bubble.textContent) === hitNumber){
        score += 10;
        document.getElementById("score").textContent = score;
        bubble.remove();
        newHit();
        createBubble();

        if(score >= 100){
            clearInterval(bubbleInterval);
            bubbleSec.style.pointerEvents = 'none';
Swal.fire({
    title: '🎉 Congratulations!',
    text: `Your score is ${score}. Spinner unlocked!`,
    icon: 'success',
    confirmButtonText: 'Go to Spinner',
    background: '#1e1e2f',
    color: 'gold',
    confirmButtonColor: 'gold'
}).then((result) => {
    if (result.isConfirmed) {
        document.getElementById("goToSpinner").style.display = 'block';
    }
});
            document.getElementById("goToSpinner").style.display = 'block';

            fetch('save_game.php',{
                method:'POST',
                headers:{"Content-Type":"application/x-www-form-urlencoded"},
                body:"status=win&game_type=free"
            });
        }
    }
  });

  setTimeout(()=>{ if(bubble.parentElement) bubble.remove(); },8000);
}

// Timer
function startTimer(){
  const interval = setInterval(()=>{
    timer--;
    document.getElementById("timer").textContent = timer;
    if(timer <= 0){
        clearInterval(interval);
        endGame();
        if(score < 100){
Swal.fire({
    title: '❌ You Lose!',
    text: `Your score is ${score}. Try again.`,
    icon: 'error',
    confirmButtonText: 'Restart',
    background: '#1e1e2f',
    color: 'gold',
    confirmButtonColor: 'gold'
}).then((result) => {
    if (result.isConfirmed) {
        startGame(); // restart karega
    }
});
            fetch('save_game.php',{
                method:'POST',
                headers:{"Content-Type":"application/x-www-form-urlencoded"},
                body:"status=lose&game_type=free"
            });
        }
    }
  },1000);
}

// Start game
function startGame(){
  score = 0; timer = 30;
  document.getElementById("score").textContent = score;
  document.getElementById("timer").textContent = timer;
  document.getElementById("game-over").style.display = 'none';
  bubbleSec.style.pointerEvents = 'auto';
  bubbleSec.innerHTML = '';
  document.getElementById("goToSpinner").style.display = 'none';
  newHit();
  createBubble();
  bubbleInterval = setInterval(()=>{ if(timer>0) createBubble(); },1200);
  startTimer();
}

// Game over
function endGame(){
  bubbleSec.style.pointerEvents = 'none';
  clearInterval(bubbleInterval);
  document.getElementById("game-over").style.display = 'block';
}

// Restart
document.getElementById("restartBtn").addEventListener("click", startGame);

// Spinner button redirect
document.getElementById("spinnerBtn").addEventListener("click", ()=>{
    window.location.href = "spinner.php";
});

// Auto start
startGame();
</script>
</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
