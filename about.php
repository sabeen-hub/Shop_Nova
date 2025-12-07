<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BAG BAG WEB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="style.css">

<style>
  footer{
    margin-top: 100px;
  }
  .btn1 {
  position: relative;
  overflow: hidden;
  border: none;
  color: #fff;
  font-weight: 600;
  padding: 12px 28px;
  border-radius: 8px;
  background: #811d2d; /* default color */
  cursor: pointer;
  transition: color 0.3s ease;
  z-index: 1;
  border: 1px solid  #811d2d;;
}

/* white water overlay */
.btn1::before {
  content: "";
  position: absolute;
  top: 0;
  right: -100%;     /* 👉 ab right se start hoga */
  width: 100%;
  height: 100%;
  background: #fff; /* pani ka rang */
  z-index: -1;
  transition: right 0.6s ease;
}

.btn1:hover::before {
  right: 0; /* jaise pani right → left aa raha ho */
}

.btn1:hover {
  color: #811d2d; /* hover pe text ka color change */
}

</style>
</head>
  <body>
  <?php
include 'navbar.php';
include 'header1.php';
include 'preloader.php';
?>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar" aria-labelledby="cartSidebarLabel" style="background: linear-gradient(to right, #ecc5d5ee, #fff0e6); 
">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="cartSidebarLabel">Shopping Cart</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <?php
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
        $cartQuery = $conn->query("SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id=p.product_id WHERE c.user_id=$user_id");
        $total = 0;
        if($cartQuery->num_rows > 0){
            while($item = $cartQuery->fetch_assoc()){
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                echo "<div class='d-flex justify-content-between mb-2'>
                        <div>
                            <img src='images/{$item['image']}' width='50'>
                            {$item['name']} x {$item['quantity']}
                        </div>
                        <div>Rs. {$subtotal}</div>
                      </div>";
            }
        } else {
            echo "<p>Your cart is empty</p>";
        }
    } else {
        echo "<p>Please login to see your cart.</p>";
    }
    ?>
        <hr>
    <p>Total: <b>Rs. <?php echo $total ?? 0; ?></b></p>
    <a href="cart.php" class="btn btn-dark w-100" style="background-color: rgb(149, 31, 51);">Go to Cart</a>
  </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="heartSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Wishlist</h5>
    <button class="btn-close" dass="offcanvas"></button>
  </div>
  <div class="offcanvas-body">No items in wishlist.</div>
</div>

<div class="offcanvas offcanvas-end" tabindex="-1" id="searchSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Search</h5>
    <button class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <input type="text" class="form-control" placeholder="Search...">
  </div>
</div>

   <div class="container-fluid mt-5">
    <div class="row justify-content-around ">
      <div class="col-md-5">
        <img src="images/pexels-photo-7289710.jpeg" alt="" height="400px;" style="border-radius: 10px;" class="mt-5">
      </div>
      <div class="col-md-5 mt-2 content">
        <p style="font-family:  Script MT; font-size: 30px; ">about us*****</p>
        <h2 style="color: rgb(129, 22, 40); font-weight: 700;" class="mb-5">WELCOME OUR ABOUT PAGE!</h2>
        <p>Welcome to Our Bag Store!

          Discover a world of stylish and high-quality bags designed for everyone. We offer a wide range of bags for boys and girls, perfect for school, travel, work, and everyday use. Our collection combines fashion with function, ensuring you always carry your essentials in style.
          
          Why Shop With Us?
          
          Trendy Designs: Stay ahead with our latest bag collections, featuring modern and unique styles.
          
          Premium Quality: Made from durable materials to ensure long-lasting use.
          
          Affordable Prices: Enjoy the best quality at prices that fit your budget.
          
          Fast Delivery: Get your favorite bags delivered quickly to your doorstep.
          
      </p>
        <h3 style="color: brown;">| 53 <span>year  of experiance</span></h3>
        <div class="row">
          <div class="col-md-5">
            <button class="btn1 mt-4">ORDER IT NOW</button>
          </div>
        
          </div>
        </div>

   

      </div>
    </div>
   
<?php

include 'footer.php'

?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
<script src="navbar.js"></script>
<script src="footer.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
