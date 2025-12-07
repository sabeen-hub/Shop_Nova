<style>
     #saleTab {
    position: fixed;
    top: 200px;
    right: -400px; /* hidden by default */
    width: 400px;
    height: 250px;
    background: linear-gradient(135deg, #ff0077, #ff3333);
    color: white;
    border-radius: 12px 0 0 12px;
    box-shadow: -4px 4px 12px rgba(0,0,0,0.3);
    transition: right 0.5s ease;
    z-index: 5000;
  }

  #saleTab.open {
    right: 0;
  }

  /* Handle = prchi */
  #saleHandle {
    position: absolute;
    top: 0;
    left: -40px; /* sirf 50px bahar dikh rahi */
    width: 40px;
    height: 100%;
    background: gold;
    color: black;
    font-weight: bold;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    writing-mode: vertical-rl;  /* vertical likhne ke liye */
    text-orientation: mixed;
    cursor: pointer;
    border-radius: 8px 0 0 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
  }

  #saleHandle span {
    transform: rotate(180deg); /* 50% seedha dikhega */
  }

  #saleContent {
    padding: 20px;
    margin-top: 20px;
  }
  .shop-btn {
    position: relative;
    display: inline-block;
    padding: 12px 30px;
    font-size: 16px;
    font-weight: bold;
    color: rgb(149, 31, 51); /* default text color */
    background: transparent;
    border: 2px solid rgb(149, 31, 51);
    border-radius: 8px;
    cursor: pointer;
    overflow: hidden;
    transition: color 0.4s ease;
}
.brand-logo {
  width: 80px;
  height: 80px;
    filter: brightness(0) saturate(100%) 
          invert(86%) sepia(12%) 
          saturate(2100%) hue-rotate(300deg) 
          brightness(105%) contrast(98%);
}

.shop-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgb(149, 31, 51); /* pani color */
    transition: all 0.5s ease;
    z-index: 0;
}

.shop-btn:hover::before {
    left: 0; /* slide left to right */
}

/* .shop-btn:hover {
    color: #fff; 
}

.shop-btn span {
    position: relative;
    z-index: 1; 
} */
    .shop-btn {
  position: relative;
  padding: 12px 30px;
  font-size: 18px;
  font-weight: bold;
  color: rgb(149, 31, 51);
background: linear-gradient(to right, pink, #fff0e6); 
  border: none;
  border-radius: 8px;
  cursor: pointer;
  overflow: hidden;
  z-index: 1;
  transition: background 0.4s, color 0.4s;
  
}

/* border snake effect */
.shop-btn::before {
  content: "";
  position: absolute;
  top: -2px; left: -2px; right: -2px; bottom: -2px;
  border-radius: 10px;
  background: linear-gradient(270deg, #ff0066, #ffcc00, pink, #ff0066);
  background-size: 400% 400%;
  z-index: -1;
  animation: snake 2s linear infinite;
  /* transparent center */
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
          mask-composite: exclude;
  padding: 3px; /* border width */
  box-sizing: border-box;

}

/* hover -> fill background */
.shop-btn:hover {
  background: linear-gradient(270deg, #ff0066, #ffcc00,pink, #ff0066);
  background-size: 400% 400%;
  color: gold;  /* dark text for contrast */
  font-weight: bold;
}

@keyframes snake {
  0%   { background-position: 0% 50%; }
  50%  { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}


.btn-store {
  display:flex;
  align-items:center;
  padding:0 20px;
  height:60px; /* button height */
  border: 2px solid gold;
  border-radius:10px;
  background: transparent;
  color: black;
  text-decoration:none;
  font-family: Arial, sans-serif;
  transition: all 0.3s ease;
}

.btn-store:hover{
  background: linear-gradient(90deg, #00b4ff, #00fff7);
  color:white;
  border-color: #00fff7;
}

.btn-icon{
  font-size:28px;
  margin-right:10px;
  display:flex;
  align-items:center;
}

.btn-text small{
  display:block;
  font-size:10px;
}

.btn-text strong{
  font-size:14px;
}
.gradient-text {
  font-size: 2.2rem; /* apni zarurat ke hisaab se */
  font-weight: bold;
  background: linear-gradient(90deg, #FFD700, #FFB800, #FFD700); /* gold gradient */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-align: center;
}
.gradient-bg {
  background: linear-gradient(135deg, #fff8e1, #ffe57f); /* light golden gradient */
  border-radius: 5px;
  height: 240px;
  
}
.gradient-bg img{
  height: 260px;
}
  .glass-box {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
  }

.nav-link:hover::after,
.nav-link.active::after {
  width: 100%;
}
#saleContent{
  height: 170px;
}
#saleContent button{
  width: 150px;
  height: 35px;
  border: 1px solid rgb(149, 31, 51);
  border-radius: 15px;
  background-color: rgb(149, 31, 51);
  color: white;
  margin-top: 20px;
}
</style>

<div id="saleTab">
  <div id="saleHandle">
    <span>upto 50% discount</span>
  </div>
       <h2>🔥 Big Sale is Live!</h2>

  <div id="saleContent" class="d-flex">
   <div class="timer">
    <p>Flat 50% OFF on all products.</p>
    <div id="saleTimer" style="font-size: 20px; font-weight: 900;"></div>
<?php if(isset($_SESSION['user_id'])): ?>
  <?php
    $uid = $_SESSION['user_id'];
    $res = $conn->query("SELECT is_subscribed FROM users WHERE user_id=$uid");
    $row = $res->fetch_assoc();
    $isSubscribed = $row['is_subscribed'];
  ?>
<button id="subscribeBtn">
  <?php echo ($isSubscribed ? 'Unsubscribe' : 'Subscribe'); ?> 
  <i class="fa-solid fa-bell-concierge" style="color: gold;"></i>
</button>
<?php else: ?>
  <p class="text-light">Please login to subscribe.</p>
<?php endif; ?>

   </div>
   <img src="istockphoto-2149680141-612x612-fotor-bg-remover-20250921114211.png" alt="">
  </div>
</div>
svr<script>
document.getElementById("subscribeBtn")?.addEventListener("click", function(){
    const btn = this;
    fetch("toggle_subscribe.php")
      .then(res => res.json())
      .then(data => {
          if(data.status === "success"){
              if(data.subscribed == 1){
                  btn.innerHTML = 'Unsubscribe <i class="fa-solid fa-bell-concierge" style="color: gold;"></i>';
                  Swal.fire({
                      icon: 'success',
                      title: 'Subscribed!',
                      text: 'You will now receive notifications.',
                      timer: 1500,
                      showConfirmButton: false
                  });
              } else {
                  btn.innerHTML = 'Subscribe <i class="fa-solid fa-bell-concierge" style="color: gold;"></i>';
                  Swal.fire({
                      icon: 'info',
                      title: 'Unsubscribed!',
                      text: 'You will no longer receive notifications.',
                      timer: 1500,
                      showConfirmButton: false
                  });
              }
          } else {
              Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: data.msg
              });
          }
      })
      .catch(() => Swal.fire({
          icon: 'error',
          title: 'Oops!',
          text: 'Something went wrong.'
      }));
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
