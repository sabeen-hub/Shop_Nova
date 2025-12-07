<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    echo "error|Please login first.";
    exit;
}

$user_id = $_SESSION['user_id'];
$phone   = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';

if(!$phone || !$address){
    echo "error|Phone and address required.";
    exit;
}

// Check if user already has a pending order
$check = $conn->query("SELECT order_id FROM orders WHERE user_id=$user_id AND status='Pending' LIMIT 1");
if($check->num_rows > 0 && !isset($_GET['force'])) {
    echo "already_pending";
    exit;
}

// Fetch cart items with variant prices
$cart_sql = "SELECT c.cart_id, c.product_id, c.variant_id, c.quantity, 
             p.price AS base_price, IFNULL(v.extra_price,0) AS variant_price
             FROM cart c
             JOIN products p ON c.product_id = p.product_id
             LEFT JOIN product_variants v ON c.variant_id = v.variant_id
             WHERE c.user_id=$user_id";
$cart_res = $conn->query($cart_sql);

if(!$cart_res || $cart_res->num_rows == 0){
    echo "error|Cart is empty.";
    exit;
}

// Check for unused reward
$reward_sql = "SELECT * FROM rewards WHERE user_id=$user_id AND status='unused' ORDER BY created_at DESC LIMIT 1";
$reward_res = $conn->query($reward_sql);
$reward = null;
if($reward_res && $reward_res->num_rows > 0){
    $reward = $reward_res->fetch_assoc();
}

$total = 0;
$discount_applied = false;
$cart_items = [];

// Calculate totals and apply reward on first eligible item
while($row = $cart_res->fetch_assoc()){
    $price = $row['base_price'] + $row['variant_price'];
    $qty = (int)$row['quantity'];
    $subtotal = $price * $qty;

    if($reward && !$discount_applied){
        $discount_value = 0;
        $rv = strtolower($reward['reward_value']);
        if(strpos($rv, "10%") !== false) $discount_value = 0.10 * $subtotal;
        if(strpos($rv, "20%") !== false) $discount_value = 0.20 * $subtotal;
        if(strpos($rv, "30%") !== false) $discount_value = 0.30 * $subtotal;

        if($discount_value > 0){
            $subtotal -= $discount_value;
            $discount_applied = true;
        }
    }

    $row['final_price'] = $subtotal / $qty; // price per unit after discount
    $total += $subtotal;
    $cart_items[] = $row;
}

if($total <= 0){
    echo "error|Cart is empty.";
    exit;
}

// Generate order code
$order_code = "ORD".time().rand(100,999);

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, order_code, phone, address) VALUES (?, ?, 'Pending', ?, ?, ?)");
$stmt->bind_param("idsss", $user_id, $total, $order_code, $phone, $address);
$stmt->execute();
$order_id = $stmt->insert_id;

// Insert order items and check stock
foreach($cart_items as $item){
    $variant_id = $item['variant_id'] ?: null;
    $product_id = $item['product_id'];
    $qty = (int)$item['quantity'];
    $price = (float)$item['final_price'];

    // Stock check
    if($variant_id){
        $stock_res = $conn->query("SELECT stock FROM product_variants WHERE variant_id=$variant_id LIMIT 1");
        if($stock_res && $stock_res->num_rows > 0){
            $stock_row = $stock_res->fetch_assoc();
            if($stock_row['stock'] < $qty){
                echo "error|Not enough stock for variant ID: $variant_id";
                exit;
            }
            $conn->query("UPDATE product_variants SET stock = stock - $qty WHERE variant_id = $variant_id");
        }
    } else {
        $stock_res = $conn->query("SELECT stock FROM products WHERE product_id=$product_id LIMIT 1");
        if($stock_res && $stock_res->num_rows > 0){
            $stock_row = $stock_res->fetch_assoc();
            if($stock_row['stock'] < $qty){
                echo "error|Not enough stock for product ID: $product_id";
                exit;
            }
            $conn->query("UPDATE products SET stock = stock - $qty WHERE product_id = $product_id");
        }
    }

    // Insert order items
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, variant_id, quantity, price) VALUES (?, ?, ?, ?, ?)");
    $stmt2->bind_param("iiiid", $order_id, $product_id, $variant_id, $qty, $price);
    $stmt2->execute();
}

// Mark reward as used
// Mark reward as used
if($reward){
    $reward_id = (int)$reward['id'];
    $conn->query("UPDATE rewards SET status='used' WHERE id=$reward_id");

    // ✅ fresh check after update
    $checkReward = $conn->query("SELECT status FROM rewards WHERE id=$reward_id");
    if($checkReward && $checkReward->num_rows > 0){
        $row = $checkReward->fetch_assoc();
        error_log("Reward #$reward_id status after update: ".$row['status']);
    }
}


// Clear cart
$conn->query("DELETE FROM cart WHERE user_id=$user_id");

// Return success for SweetAlert
echo "success|$order_code|$total";
exit;
?>
