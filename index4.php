<link rel="stylesheet" href="style.css">
<section class="hero">
  <div class="left-text text-center" style="width: 400px;">
    <h2 style="margin-bottom: 20px; color: rgb(149, 31, 51); font-weight: 600;">✨ 50% PERCENT OFF</h2>
    <h4 style="font-size: 18.5px; margin-bottom: 50px; color: #000;">
      🔥 Hurry! Grab your favorites before the sale ends. 🛒 Limited stock available – Don’t miss out!
    </h4>

    <!-- thumbnails row -->
    <div class="thumbnails-row">
      <div class="thumbnail">
        <img src="f2.avif" 
             alt="thumb1"
             data-heading="FASHION OF YEAR"
             data-text="🔥 Hurry! Grab your favorites before the sale ends. Limited stock available – Don’t miss out! Elevate your wardrobe with this year’s hottest fashion."
             data-link="index2.php?main_category=women">
      </div>
      <div class="thumbnail">
        <img src="f4.avif" 
             alt="thumb2"
             data-heading="WINTER COLLECTION"
             data-text="❄️ Stay warm and stylish this winter with our exclusive collection. Limited stock available – Don’t miss out!"
             data-link="index2.php?main_category=men">
      </div>
      <div class="thumbnail">
        <img src="f1.webp" 
             alt="thumb3"
             data-heading="SUMMER SPECIAL"
             data-text="☀️ Beat the heat with our trendy summer outfits. Grab yours before the sale ends!"
             data-link="index2.php?main_category=kids">
      </div>
    </div>
  </div>

  <!-- main product image -->
  <div class="main-img-wrapper">
    <img src="f2.avif" class="product main active" alt="Product">
  </div>

  <div class="right-text ms-4" style="margin-bottom:100px;">
    <h2 id="product-heading" style="color: rgb(149, 31, 51); font-weight: 900; font-size: 26px;">FASHION OF YEAR</h2>
    <h6 id="product-text" style="color: #000;">
      🔥 Hurry! Grab your favorites before the sale ends. Limited stock available – Don’t miss out!
      Elevate your wardrobe with this year’s hottest fashion.
    </h6>
    <button id="shopBtn" class="shop-btn">
      <span>Shop Now</span>
    </button>

    <div class="bounce-container">
      <span>G</span><span>L</span><span>A</span>
      <span>M</span><span>O</span><span>U</span><span>R</span>
    </div>
    <div class="cracked-line"></div>
  </div>
</section>

<style>
/* Thumbnail row */
.thumbnails-row {
  display: flex;
  justify-content: center;
  gap: 12px;
  margin-top: 20px;
}
.thumbnail img {
  height: 70px;
  width: 70px;
  border-radius: 50%;
  cursor: pointer;
  transition: transform 0.4s, box-shadow 0.4s, border 0.4s;
  border: 2px solid transparent;
}
.thumbnail img:hover {
  transform: scale(1.1);
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
}
.thumbnail.active img {
  transform: scale(1.2);
  border: 2px solid rgb(149, 31, 51);
  box-shadow: 0 0 15px rgba(149, 31, 51, 0.7);
}

/* Main image wrapper */
.main-img-wrapper {
  position: relative;
  width: 480px;
  height: 420px;
  overflow: hidden;
  border-radius: 12px;
}
.product.main {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
  opacity: 0;
  transform: translateX(100%);
}
.product.main.active {
  opacity: 1;
  transform: translateX(0);
}
.product.main.exit {
  opacity: 0;
  transform: translateX(-100%);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const wrapper = document.querySelector(".main-img-wrapper");
  const thumbs = document.querySelectorAll(".thumbnail img");
  const heading = document.getElementById("product-heading");
  const text = document.getElementById("product-text");
  const shopBtn = document.getElementById("shopBtn");

  let currentImg = document.querySelector(".product.main");

  thumbs.forEach(thumb => {
    thumb.addEventListener("click", () => {
      // thumbnails active state
      thumbs.forEach(t => t.parentElement.classList.remove("active"));
      thumb.parentElement.classList.add("active");

      // new image create
      const newImg = document.createElement("img");
      newImg.src = thumb.src;
      newImg.className = "product main active";
      wrapper.appendChild(newImg);

      // exit animation for old img
      currentImg.classList.remove("active");
      currentImg.classList.add("exit");

      setTimeout(() => {
        wrapper.removeChild(currentImg);
        currentImg = newImg;
      }, 300);

      // update heading, text, and Shop Now button link
      heading.textContent = thumb.dataset.heading;
      text.textContent = thumb.dataset.text;
      shopBtn.setAttribute("onclick", "location.href='" + thumb.dataset.link + "'");
    });
  });

  // default: first thumbnail active
  if (thumbs[0]) {
    thumbs[0].parentElement.classList.add("active");
    shopBtn.setAttribute("onclick", "location.href='" + thumbs[0].dataset.link + "'");
  }
});
</script>
