<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'navbar.php';
include "header1.php";
include 'preloader.php';
$user_id = $_SESSION['user_id'];

// ✅ Check if user has unused reward
$reward_sql = "SELECT * FROM rewards WHERE user_id=$user_id AND status='unused' ORDER BY created_at DESC LIMIT 1";
$reward_res = $conn->query($reward_sql);
$reward = null;
if($reward_res && $reward_res->num_rows > 0){
    $reward = $reward_res->fetch_assoc();
    $reward_id = (int)$reward['id']; // ✅ ye id hai, reward mark karne ke liye
}

// Cart items with product + variant price
$sql = "SELECT 
            c.cart_id,
            p.product_id,
            p.name, 
            p.image AS product_image,
            p.price AS base_price,
            v.size, 
            v.color, 
            IFNULL(v.extra_price,0) AS extra_price, 
            c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        LEFT JOIN product_variants v ON c.variant_id = v.variant_id
        WHERE c.user_id = $user_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - Cloth Nova</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
a { text-decoration: none; color: #111; }
.discount-badge {
    background: #ff7675;
    color: #fff;
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 14px;
    margin-left: 5px;
}
footer{
    width:108% ;
    position: relative;
    right: 50px;
    top: 100px;
}
</style>
</head>
<body>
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
<div class="container my-5">
<h2>Your Shopping Cart</h2>
<hr>

<?php if($result->num_rows == 0): ?>
    <p>No items in your cart.</p>
<?php else: ?>

    <?php if($reward): ?>
        <div class="alert" style="background-color: #ff7675;">
            🎉 Congratulations! You have <b><?php echo htmlspecialchars($reward['reward_value']); ?></b> reward. 
            It will be applied on 1 product.
        </div>
    <?php endif; ?>

    <table class="table table-bordered align-middle">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Variant</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php 
        $grand_total = 0;
        $discount_applied = false;
        while($row = $result->fetch_assoc()): 
            $final_price = $row['base_price'] + $row['extra_price'];
            $total = $final_price * $row['quantity'];

            // ✅ Apply reward discount on first product only
            if($reward && !$discount_applied){
                $discount_value = 0;
                $rv = strtolower($reward['reward_value']);
                if(strpos($rv,"10%")!==false) $discount_value = 0.10 * $total;
                if(strpos($rv,"20%")!==false) $discount_value = 0.20 * $total;
                if(strpos($rv,"30%")!==false) $discount_value = 0.30 * $total;

                if($discount_value > 0){
                    $total -= $discount_value;
                    $discount_applied = true;
                }
            }

            $grand_total += $total;
        ?>
        <tr>
            <td><img src="images/<?php echo $row['product_image']; ?>" width="80"></td>
            <td>
                <?php echo $row['name']; ?>
                <?php if(!$discount_applied && $reward): ?>
                    <span class="discount-badge"><?php echo $reward['reward_value']; ?> Applied</span>
                <?php endif; ?>
            </td>
            <td>
                <?php 
                    echo $row['size'] ? "Size: ".$row['size']."<br>" : "";
                    echo $row['color'] ? "Color: ".$row['color'] : "";
                ?>
            </td>
            <td>Rs. <?php echo $final_price; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>Rs. <?php echo $total; ?></td>
            <td>
                <a href="cart_delete.php?id=<?php echo $row['cart_id']; ?>" class="btn btn-sm btn-danger">Remove</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="text-end">
        <button id="placeOrderBtn" class="btn  btn-lg" style="background-color:brown; color: white;">
            Place Order (Rs. <?php echo $grand_total; ?>)
        </button>
    </div>

    <?php
include 'footer.php';
    ?>
<script>
document.getElementById('placeOrderBtn').addEventListener('click', function(){
    Swal.fire({
        title: "Enter Your Details",
        html: `
            <input type="text" id="phone" class="swal2-input" placeholder="Phone Number">
            <input type="text" id="address" class="swal2-input" placeholder="Address">
        `,
        focusConfirm: false,
        preConfirm: () => {
            const phone = document.getElementById("phone").value.trim();
            const address = document.getElementById("address").value.trim();
            if (!phone || !address) {
                Swal.showValidationMessage("Please fill both fields!");
            }
            return { phone: phone, address: address };
        },
        confirmButtonText: "Place Order",
        showCancelButton: true
    }).then((result) => {
        if(result.isConfirmed){
            const data = result.value;
            fetch("place_order.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `phone=${encodeURIComponent(data.phone)}&address=${encodeURIComponent(data.address)}`
            })
            .then(res => res.text())
            .then(msg => {
                msg = msg.trim();
                if(msg==="already_pending"){
                    Swal.fire({
                        title:"Pending Order Found",
                        text:"You already have a pending order. Do you want to place another order?",
                        icon:"warning",
                        showCancelButton:true,
                        confirmButtonText:"Yes, Place Another"
                    }).then((res2)=>{
                        if(res2.isConfirmed){
                            fetch("place_order.php?force=1", {
                                method: "POST",
                                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                                body: `phone=${encodeURIComponent(data.phone)}&address=${encodeURIComponent(data.address)}`
                            }).then(r=>r.text()).then(resp=>{
                                resp = resp.trim();
                                let parts = resp.split("|");
                                if(parts[0]==="success"){
                                    Swal.fire("Order Placed!", `<b>Tracking Code:</b> ${parts[1]}<br><b>Total:</b> Rs. ${parts[2]}`,"success").then(()=>location.href="my_orders.php");
                                } else {
                                    Swal.fire("Error", resp,"error");
                                }
                            });
                        }
                    });
                } else {
                    let parts = msg.split("|");
                    if(parts[0]==="success"){
                        Swal.fire("Order Placed!", `<b>Tracking Code:</b> ${parts[1]}<br><b>Total:</b> Rs. ${parts[2]}`,"success").then(()=>location.href="orders.php");
                    } else {
                        Swal.fire("Error", parts[1]??msg,"error");
                    }
                }
            });
        }
    });
});
</script>

<?php endif; ?>
</div>
</body>
</html>
