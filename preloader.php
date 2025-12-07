<style>
#preloader {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  z-index: 99999;
}

.spinner {
  border: 6px solid #eee;
  border-top: 6px solid rgb(149, 31, 51);
  border-radius: 50%;
  width: 60px;
  height: 60px;
  animation: spin 1s linear infinite;
  margin-bottom: 15px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.text {
  font-size: 20px;
  font-weight: 600;
  color: rgb(149, 31, 51);
}

#preloader.fade-out {
  opacity: 0;
  transition: opacity 0.6s ease;
  pointer-events: none;
}
</style>

<body>
  <div id="preloader">
    <div class="spinner"></div>
    <div class="text">Please Wait...</div>
  </div>
</body>

<script>
  window.addEventListener("load", function () {
    let preloader = document.getElementById("preloader");
    preloader.classList.add("fade-out");
    setTimeout(() => {
      preloader.style.display = "none";
    }, 900);
  });
</script>
