
<style>
/* notification box */
.notify-box {
  position: fixed;
  bottom: 20px;
  right: 20px;   /* 👈 left ki jagah right */
  width: 360px;
  height: 170px;
  background: #d6336c;
  color: #fff;
  padding: 16px;
  border-radius: 16px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.3);
  opacity: 0;
  transform: translateY(40px);
  transition: all 0.5s ease;
  font-size: 15px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  z-index: 99999;
}

/* show state */
.notify-box.show {
  opacity: 1;
  transform: translateY(0);
}

/* close button */
.notify-close {
  position: absolute;
  top: 8px;
  right: 12px;
  font-size: 18px;
  color: #fff;
  cursor: pointer;
}

/* content row */
.notify-content {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 20px;
}

/* image */
.notify-img {
  width: 60px;
  height: 60px;
  border-radius: 10px;
  object-fit: cover;
  flex-shrink: 0;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

/* button */
.notify-btn {
  margin-top: px;
  background: #fff;
  color: #d6336c;
  font-weight: bold;
  border: none;
  padding: 8px 14px;
  border-radius: 999px;
  cursor: pointer;
  align-self: center;
  transition: background 0.3s;
}
.notify-btn:hover {
  background: #ffe0ec;
}
/* user logo */
.notify-logo {
  width: 100px;
  height: 35px;
  border-radius: 50%;
  object-fit: cover;
  flex-shrink: 0;
  border: 2px solid #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

</style>

<div id="notification" class="notify-box" style="display:none; position:fixed;">
  <span class="notify-close" onclick="hideNotification()">✖</span>
  <h5 style="color:white; display: block;">shop_nova</h5>    

  <div class="notify-content">
    <!-- fixed logo -->
    <!-- product image -->
    <img id="notify-img" class="notify-img" src="" alt="product">
    
    <div id="notify-text"></div>
  </div>
  <button class="notify-btn" onclick="location.href='index2.php'">Shop Now</button>
</div>

<script>
const notifications = [
  { text: "👗 Sana just purchased a Floral Maxi Dress!", img: "https://i.ibb.co/7yR5Q7V/dress1.jpg" },
  { text: "✨ New arrivals: Summer Dress Collection!", img: "https://i.ibb.co/Dw3pcq2/dress2.jpg" },
  { text: "🛍️ Ayesha added Red Party Dress to her cart!", img: "https://i.ibb.co/RBL0fHz/dress3.jpg" },
  { text: "🔥 Hurry! Only 3 Evening Gowns left in stock!", img: "https://i.ibb.co/GdY9C3r/dress4.jpg" },
  { text: "💃 Trending Now: Elegant Black Dress", img: "https://i.ibb.co/SmQjNnb/dress5.jpg" }
];


</script>

<script>

const box = document.getElementById('notification');
const textEl = document.getElementById('notify-text');
const imgEl = document.getElementById('notify-img');
let hideTimeout;

function showOneNotification() {
  const item = notifications[Math.floor(Math.random() * notifications.length)];
  textEl.textContent = item.text;
  imgEl.src = item.img;

  box.style.display = 'flex';
  box.classList.remove('show');
  void box.offsetWidth;
  box.classList.add('show');

  clearTimeout(hideTimeout);
  hideTimeout = setTimeout(hideNotification, 3000);
}

function hideNotification() {
  box.classList.remove('show');
  setTimeout(()=>{ 
    if (!box.classList.contains('show')) box.style.display='none'; 
  }, 500);
}

setTimeout(showOneNotification, 3000);
setInterval(showOneNotification, 80000);


</script>
