<?php
include "navbar.php";
include "header1.php";
include "db.php";

$message = "";

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $msg = htmlspecialchars(trim($_POST['message']));
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : "";
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : "";

    $name_ok = preg_match("/^[A-Za-z ]{3,}$/", $name);

    if (empty($name) || empty($email) || empty($msg)) {
        $message = "⚠️ Please fill all required fields.";
    } elseif (!$name_ok) {
        $message = "⚠️ Name must be only letters (min 3 characters).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "⚠️ Invalid email format.";
    } elseif (!empty($phone) && !preg_match("/^[0-9]{10,15}$/", $phone)) {
        $message = "⚠️ Phone must be 10–15 digits.";
    } else {
        $sql = "INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $msg);

        if ($stmt->execute()) {
            $message = "✅ Message sent successfully!";
        } else {
            $message = "❌ Error: " . $conn->error;
        }
    }
}
?>

<?php if ($message): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  Swal.fire({
    icon: "<?php echo (strpos($message, '✅') !== false) ? 'success' : ((strpos($message, '⚠️') !== false) ? 'warning' : 'error'); ?>",
    title: "<?php echo addslashes($message); ?>",
    showConfirmButton: false,
    timer: 2000
  });
});
</script>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css"> 
<style>
body {
    background: linear-gradient(to right, #ffe6f0, #fff0e6);
    min-height: 100vh;
    margin: 0;               /* remove default margin */
    padding: 0;              /* remove extra padding */
    font-family: Arial, sans-serif;
}

/* Navbar ko full width fix karo */
.navbar, header {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Agar Bootstrap ka container use kiya hai to container-fluid use karo */
.container,
.container-fluid {
    max-width: 100% !important;
}

h1 { text-transform: uppercase; text-align: center; margin-bottom:5px; }
h5 { text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin-bottom: 30px; color:#e17055; }

.container-contact {
    display: flex;
    justify-content: space-around;
    gap: 30px;
    flex-wrap: wrap;
    max-width: 100%;
}

.info-div, .form-div {
    width: 460px;  /* increased width */
    height: 490px;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.35);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    margin-top: 20px;
}

.info-div h3 { color:#e17055; margin-bottom:10px; }
.info-div p { font-size:14px; line-height:1.5; margin-bottom:10px; }

.info-div ul {
    list-style:none;
    padding:0;
}
.info-div ul li {
    display:flex;
    align-items:center;
    margin-bottom:10px;
}
.info-div ul li .icon-circle {
    width:30px;
    height:30px;
    border-radius:50%;
    background:#e17055;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:16px;
    margin-right:10px;
}

.form-div h3 { color:#e17055; margin-bottom:15px; }
.form-div .form-control {
    border: none;
    border-bottom: 2px solid #ccc;
    border-radius: 0;
    box-shadow: none;
    background: transparent;
    height: 38px;
    font-size: 14px;
}
.form-div .form-control:focus {
    border-bottom: 2px solid #ff6699;
    outline: none;
    box-shadow: none;
}
.form-div .form-floating>label { color:#555; font-size:14px; transition:0.3s ease; }
.form-div .form-floating>.form-control:focus~label,
.form-div .form-floating>.form-control:not(:placeholder-shown)~label {
    transform: scale(.85) translateY(-1rem);
    opacity:0.8;
}
.form-div button {
    margin-top:15px;
    background:#e17055;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:5px;
}

a{
  text-decoration: none;
  color: #555;
}
</style>
</head>
<body>
  <?php
include 'preloader.php'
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
<h1 class="mt-5" style="font-weight: 700;">GET IN TOUCH</h1>
<h5 style="color: rgb(129, 22, 40)">Send us a message and our <span style="border-bottom: 3px solid pink; padding-bottom: 20px;"> team will get back</span> to you as soon as possible.</h5>

<center><div class="container-contact" style="margin-right: 30px;" >

  <!-- Left: Info Div -->
  <div class="info-div" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="0">
    <h3 style="font-weight: 700; margin-bottom: 30px; color: rgb(129, 22, 40);">Contact Information</h3>
<p style="font-size: 16px;">Have questions or need assistance? We’re always here to help you. Whether you want to know more about our services, products, or just want to share your feedback, feel free to reach out to us.</p>

    <ul class="mt-4">
      <li><div class="icon-circle">📧</div><div><h6 style="font-weight: 600;">Email</h6><p>info@example.com</p></div></li>
      <li><div class="icon-circle">📍</div><div><h6 style="font-weight: 600;">Location</h6><p>New York, USA</p></div></li>
      <li><div class="icon-circle">⏱️</div><div><h6 style="font-weight: 600;">Response Time</h6><p>24 Hours</p></div></li>
    </ul>
  </div>

  <!-- Right: Form Div -->
  <div class="form-div" style="margin-left: 30px;" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="0">
    <h3 style="font-weight: 700; color: rgb(129, 22, 40);">Contact Form</h3>
    <form method="post">
      <div class="row g-3">
        <div class="col-md-6 form-floating">
          <input type="text" class="form-control" name="name" id="name" placeholder="Name" required pattern="[A-Za-z\s]{3,}" minlength="3" title="Only letters and spaces allowed, at least 3 characters">
          <label for="name" style="font-weight: 900;">Name <span style="font-size: 20px;">*</span></label>
        </div>
        <div class="col-md-6 form-floating">
          <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
          <label for="name" style="font-weight: 900;">Email <span style="font-size: 20px;">*</span></label>
        </div>
        <div class="col-md-6 form-floating">
          <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone" pattern="[0-9]{10,15}">
          <label for="name" style="font-weight: 900;">Phone <span style="font-size: 20px;">*</span></label>
        </div>
        <div class="col-md-6 form-floating">
          <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject">
          <label for="name" style="font-weight: 900;">Subject <span style="font-size: 20px;">*</span></label>
        </div>
        <div class="col-12 form-floating">
          <textarea class="form-control" name="message" id="message" placeholder="Your message" style="height:100px" required></textarea>
          <label for="name" style="font-weight: 900;">Message <span style="font-size: 20px;">*</span></label>
        </div>
      </div>
      <button type="submit">Send Message</button>
    </form>
  </div>

</div></center>
<div class="container-fluid">
  <div class="row">
        <div class="col-md-12 mt-4 mt-md-0">
      <div class="site-map-title text-center" style="color: rgb(129, 22, 40); "><h2 style="font-weight: 700; margin-top: 100px;">Our Site Map</h2></div>
      <div class="map-box">
        <iframe  style="width: 100%; height: 300px;"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9999238577583!2d2.2933083156741884!3d48.858844079287616!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66fdf4b0e2db3%3A0xdda1f771a53e8bb!2sEiffel%20Tower!5e0!3m2!1sen!2sfr!4v1600000000000!5m2!1sen!2sfr" 
          allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>
  </div>
</div>
<?php
include 'footer.php';
?>

</body>
</html>
