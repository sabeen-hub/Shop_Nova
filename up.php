<a href="#" id="backToTop" class="back-to-top">
<i class="fa-solid fa-upload"></i>
</a>
<style>.back-to-top {
  position: fixed;
  bottom: 20px;
  right: 20px;
  background: rgb(149, 31, 51);
  color: #fff;
  padding: 10px 14px;
  border-radius: 50%;
  font-size: 20px;
  cursor: pointer;
  display: none; /* shuru me chhupao */
  transition: all 0.3s ease;
}

.back-to-top:hover {
  background: black;
}
</style>
<script>
  // Jab scroll niche ho to icon show karo
  window.onscroll = function() {
    const btn = document.getElementById("backToTop");
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  };

  // Jab icon par click ho to smooth scroll top
  document.getElementById("backToTop").addEventListener("click", function(e){
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
</script>