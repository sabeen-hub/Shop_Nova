

<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include 'db.php';

// User info
$userPic = null;
$userName = "Guest";
$isLoggedIn = false;

if (isset($_SESSION['user_id'])) {
    $isLoggedIn = true;
    $uid = (int) $_SESSION['user_id'];
    $sql = "SELECT name, profile_pic, is_subscribed FROM users WHERE user_id = $uid LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userPic = !empty($row['profile_pic']) ? $row['profile_pic'] : null;
        $userName = $row['name'];
        $isSubscribed = $row['is_subscribed'];
    } else {
        $isSubscribed = 0;
    }
} else {
    $isSubscribed = 0;
}

// Current main/sub for dynamic links
$main = isset($_GET['main']) ? urlencode($_GET['main']) : 'all';
$sub  = isset($_GET['sub']) ? urlencode($_GET['sub']) : '';
$search_val = isset($_GET['search']) ? trim($_GET['search']) : '';

// Agar search input me kuch hai, sub reset kar do


?>
<?php
$wishlistCount = 0;
if ($isLoggedIn) {
    $res = $conn->query("SELECT COUNT(*) AS total_wish FROM wishlist WHERE user_id=$uid");
    $row = $res->fetch_assoc();
    $wishlistCount = $row['total_wish'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Header</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"/>

<style>
  /* Logo */
  .navbar-brand img {
    height: 70px;
    width: 150px;
  }

  /* Search bar style */
  .search-input {
    height: 42px;
    width: 420px;
    max-width: 100%;
  }

  /* Dropdown hover */
  .nav-item.dropdown:hover .dropdown-menu {
    display: block;
    margin-top: 0;
  }

  /* Navbar background */
.navbar {
    position:sticky;
 
    width: 100%;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.25); /* thoda transparent */
    backdrop-filter: blur(8px); /* frosted glass effect */
    -webkit-backdrop-filter: blur(8px);
    border-bottom: 1px solid rgba(255,255,255,0.3);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1); /* subtle shadow */
     background: linear-gradient(to right, #ffe6f0, #fff0e6);
     height: 90px;


}


  .nav-link, .dropdown-item {
    color: #111 !important;
    font-weight: 500;
  }

  .nav-link:hover, .dropdown-item:hover {
    color: #ffcc00 !important;
  }

  /* Icons */
  .icon-link {
    color: white;
    font-size: 1.3rem;
    margin-left: 15px;
    text-decoration: none;
  }

  .icon-link:hover {
    color: #ffcc00;
  }

  /* Responsive fixes */
  @media (max-width: 1400px) {
    .search-input {
      width: 300px; /* chhoti screen pr search bar chhota */
    }
  }
  @media (max-width: 1200px) {
    .search-input {
      width: 250px;
    }
  }
  @media (max-width: 992px) {
    .navbar-brand img {
      height: 100px;
    }
    .search-input {
      width: 100%; /* mobile pr full width */
    }
  }
    a{
    text-decoration: none;
    color:#111;
    font-weight: 600;
  }
   ::-webkit-scrollbar{
    width: 0.300rem;

 }
 ::-webkit-scrollbar-track{
    background-color: #F2F2F2;
 }
 ::-webkit-scrollbar-thumb{
    background-color: rgb(129, 22, 40);
 }

/* dropdown by default hidden */
.dropdown-menu {
  display: none !important;
  opacity: 0;
  transition: opacity 0.3s ease-in-out;
}

/* sirf link hover hone par show */
.dropdown:hover > .dropdown-toggle + .dropdown-menu,
.dropdown > .dropdown-toggle:focus + .dropdown-menu {
  display: block !important;
  opacity: 1;
}

/* agar menu ke andar chale jao to bhi open rahe */
.dropdown-menu:hover {
  display: block !important;
  opacity: 1;
}


.nav-link {
  position: relative;
  display: inline-block;
 color: #212529;  text-decoration: none;
  padding: 5px 0;
  background-color: transparent !important;
}

.nav-link:hover,
.nav-link.active {
  color: #111;
  background-color: transparent !important;
}

/* Underline animation */
.nav-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0%;
  height: 2px;
  background-color: darkred;
  transition: width 0.3s ease-in-out;
}
.t-c:hover{
color: skyblue;
}
.t-c2:hover{
  color: rgb(129, 22, 40);
}
.t-c3:hover{
  color: gold;
}
a{
  color: #111;
}

</style>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid d-flex align-items-center justify-content-between">
    
    <!-- Logo -->
    <a class="navbar-brand" href="#">
      <img src="logo3.png" style="height: 230px; width: 200px;" alt="Logo">
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu Items -->
    <div class="collapse navbar-collapse" id="navbarNav">
<a href="index.php" class=" text-dark">Home</a>
     <div class="dropdown me-3" >
  <a href="#" class="text-dark dropdown-toggle  ms-3" data-bs-toggle="dropdown" >Men</a>
  <div class="dropdown-menu p-3" style="width:600px; height: 300px;">
    <div style="display:flex; gap:50px; align-items:flex-start;">
      
      <!-- Left: Images -->
      <div style="display:flex; gap:10px;">
        <img src="images/kurta.webp" alt="Pic 1" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
        <img src="images/kurta2.webp" alt="Pic 2" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
      </div>

      <!-- Right: Categories -->
      <div style="display:flex; flex-direction:column;">
        <h6 class="fw-bold mb-2" style="color: skyblue;">Categories</h6>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <?php
          $men_sql = "SELECT DISTINCT category FROM products WHERE main_category='Men'";
          $men_result = $conn->query($men_sql);
          while($cat = $men_result->fetch_assoc()):
          ?>
            <a class="dropdown-item px-0 t-c" 
               href="index2.php?main=Men&category=<?php echo urlencode($cat['category']); ?>">
              <?php echo htmlspecialchars($cat['category']); ?>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- Women Categories -->
<div class="dropdown me-3">
  <a href="#" class="text-dark dropdown-toggle" data-bs-toggle="dropdown">Women</a>
  <div class="dropdown-menu p-3" style="width:600px; height: 300px;">
    <div style="display:flex; gap:50px; align-items:flex-start;">

      <!-- Left: Images -->
      <div style="display:flex; gap:20px;">
        <img src="images/girl2.webp" alt="Pic 1" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
        <img src="images/girl1.webp" alt="Pic 2" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
      </div>

      <!-- Right: Categories -->
      <div style="display:flex; flex-direction:column;">
        <h6 class="fw-bold mb-2" style="color: rgb(129, 22, 40);">Categories</h6>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <?php
          $women_sql = "SELECT DISTINCT category FROM products WHERE main_category='Women'";
          $women_result = $conn->query($women_sql);
          while($cat = $women_result->fetch_assoc()):
          ?>
            <a class="dropdown-item px-0 t-c2 " 
               href="index2.php?main=Women&category=<?php echo urlencode($cat['category']); ?>">
              <?php echo htmlspecialchars($cat['category']); ?>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

    </div>
  </div>
</div>




<!-- Kids Categories -->
<div class="dropdown me-3">
  <a href="#" class="text-dark dropdown-toggle" data-bs-toggle="dropdown" >Kids</a>
  <div class="dropdown-menu p-3" style="width:600px; height: 300px;">
    <div style="display:flex; gap:50px; align-items:flex-start;">

      <!-- Left: Images -->
      <div style="display:flex; gap:20px;">
        <img src="images/kid1.webp" alt="Pic 1" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
        <img src="images/kid2.webp" alt="Pic 2" 
             style="width:200px; height:100%; object-fit:cover; border-radius:8px;">
      </div>

      <!-- Right: Categories -->
      <div style="display:flex; flex-direction:column;">
        <h6 class="fw-bold mb-2" style="color:gold;">Categories</h6>
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
          <?php
          $kids_sql = "SELECT DISTINCT category FROM products WHERE main_category='Kids'";
          $kids_result = $conn->query($kids_sql);
          while($cat = $kids_result->fetch_assoc()):
          ?>
            <a class="dropdown-item px-0 t-c3" 
               href="index2.php?main=Kids&category=<?php echo urlencode($cat['category']); ?>">
              <?php echo htmlspecialchars($cat['category']); ?>
            </a>
          <?php endwhile; ?>
        </div>
      </div>

    </div>
  </div>
</div>

        <!-- Normal links -->
<div style="display: flex; gap: 10px;">
                 <a href="about.php" style="color: #111;">about</a>
          <a href="blogs.php" style="color: #111;">blog</a>
          <a href="contact.php" style="color: #111;">contact</a>
</div>
      <!-- Search bar -->
<form class="d-flex mb-3 position-relative ms-5" method="GET" action="index2.php" 
      style="width:420px; height: 45px;background-color: whitesmoke; border-radius: 8px; border: 1px solid #ccc;">
    <input type="text" name="search" class="form-control ps-5"
           placeholder="Search products..." 
           value="<?php echo htmlspecialchars($search_val); ?>">

    <i class="bi bi-search position-absolute" 
       style="left: 12px; top: 50%; transform: translateY(-50%); color: #555;"></i>

    <!-- preserve sort & main -->
    <input type="hidden" name="sort" value="<?php echo isset($sort) ? htmlspecialchars($sort) : ''; ?>">
    <input type="hidden" name="main" value="<?php echo htmlspecialchars($main); ?>">
</form>

      <!-- Icons/Links -->
  <a href="game.php" class="ms-4"><i class="fa-solid fa-gift" style="font-size: 28px; color: orange;" ></i></a>

      <!-- Right: Icons -->
      <div class="d-flex align-items-center gap-3 ">
        <!-- User -->

        <div class="dropdown ms-3" >
          <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
            <?php if ($isLoggedIn && $userPic): ?>
              <img src="uploads/<?php echo htmlspecialchars($userPic); ?>" alt="profile" class="rounded-circle" width="35" height="35" style="object-fit:cover;">
            <?php else: ?>
              <i class="fa-solid fa-user-circle fa-2x" style="font-size: 26px; margin-left: 20px;" ></i>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <?php if ($isLoggedIn): ?>
              <li><h6 class="dropdown-header">Hi, <?php echo htmlspecialchars($userName); ?></h6></li>
              <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                              <li><a class="dropdown-item"  href="ai.php" class="chat-link"> Chat with Us</a>

              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="login.php">Login</a></li>
                <li><a class="dropdown-item" href="register.php">sigup</a></li>
                <li><a class="dropdown-item"  href="ai.php" class="chat-link"> Chat with Us</a>
</li>

            <?php endif; ?>
          </ul>
        </div>

        <!-- Wishlist -->
<a href="wishlist_show.php" class="btn position-relative text-dark fs-9">
  <i class="fa-solid fa-heart" style="font-size: 23px; " ></i>
  <?php if($wishlistCount > 0): ?>
<span class="position-absolute top-0 start-100 translate-middle rounded-circle bg-danger d-flex justify-content-center align-items-center"
      style="width:18px; height:18px; font-size:0.7rem; color: white;">
  <?php echo $wishlistCount; ?>
</span>

  <?php endif; ?>
</a>
<!-- <a href="whisper.php" class="text-dark text-decoration-none ms-3">
  <i class="fa-solid fa-comment-dots"></i> Whisper
</a> -->

        <!-- Cart -->
        <button class="btn  position-relative" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar">
         <i class="fa-solid fa-cart-shopping" style="font-size: 23px;"></i>
          <?php
          $cartCount = 0;
          if ($isLoggedIn) {
              $res = $conn->query("SELECT SUM(quantity) AS total_qty FROM cart WHERE user_id=$uid");
              $row = $res->fetch_assoc();
              $cartCount = $row['total_qty'] ?? 0;
          }
          ?>
          <?php if($cartCount > 0): ?>
          <span class="position-absolute top-0 start-100 translate-middle rounded-circle bg-danger d-flex justify-content-center align-items-center"
      style="width:18px; height:18px; font-size:0.7rem; color: white;">
  <?php echo $cartCount; ?>
</span>

          <?php endif; ?>
        </button>
      </div>

      <!-- Mobile Hamburger -->
      <a href="#" class="btn btn-light d-lg-none ms-2" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="bi bi-list fs-4"></i>
      </a>

    </div>
  </div>
    </div>
  </div>
</nav>


</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>