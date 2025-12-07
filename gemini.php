<?php
header("Content-Type: application/json");
session_start();

// ✅ Database connect
include "db.php"; // ye cloth_nova_db database se connect karega

// ✅ tumhari API key
$API_KEY = "AIzaSyD8qK_oBmSkOSSUIV5hocxoSsIDMa_9070";

// frontend se data read karo
$input = json_decode(file_get_contents("php://input"), true);
$userMessage = $input["message"] ?? "";

// agar empty message aaya
if (empty($userMessage)) {
    echo json_encode(["error" => "No message provided"]);
    exit;
}

// ✅ Agar user login hai to uski full info nikal lo
$userId = $_SESSION['user_id'] ?? null;
$userDataText = "";

if ($userId) {
    // ✅ Basic info
    $resUser = $conn->query("SELECT name, email FROM users WHERE user_id = $userId LIMIT 1");
    if ($resUser && $resUser->num_rows > 0) {
        $u = $resUser->fetch_assoc();
        $userDataText .= "User ID: $userId, Name: {$u['name']}, Email: {$u['email']}.\n";
    }

    // ✅ Wishlist count
    $resWish = $conn->query("SELECT COUNT(*) as total FROM wishlist WHERE user_id = $userId");
    $wishCount = ($resWish) ? $resWish->fetch_assoc()['total'] : 0;
    $userDataText .= "Wishlist items: $wishCount.\n";

    // ✅ Orders summary
    $resOrders = $conn->query("SELECT order_id, order_code, status, total FROM orders WHERE user_id = $userId");
    if ($resOrders && $resOrders->num_rows > 0) {
        $userDataText .= "Orders Summary:\n";
        while ($o = $resOrders->fetch_assoc()) {
            $userDataText .= "- Order #{$o['order_id']} | Code: {$o['order_code']} | Status: {$o['status']} | Total: {$o['total']}\n";
        }
    } else {
        $userDataText .= "No orders placed yet.\n";
    }

    // ✅ Purchased items count
    $resItems = $conn->query("SELECT SUM(quantity) as total_items 
        FROM order_items oi 
        JOIN orders o ON oi.order_id=o.order_id 
        WHERE o.user_id=$userId");
    $totalItems = ($resItems) ? $resItems->fetch_assoc()['total_items'] : 0;
    $userDataText .= "Total Products Purchased: $totalItems.\n";

    // ✅ Rewards count
    $resRewards = $conn->query("SELECT COUNT(*) as total FROM rewards WHERE user_id = $userId");
    $rewardCount = ($resRewards) ? $resRewards->fetch_assoc()['total'] : 0;
    $userDataText .= "Rewards: $rewardCount.\n";
}

// ✅ Final message banado (AI ko user ka data + user ka actual message bhejna hai)
$finalMessage = $userDataText . "\nUser message: " . $userMessage;

// correct Gemini model
$model = "models/gemini-2.5-flash";  
$url = "https://generativelanguage.googleapis.com/v1beta/$model:generateContent?key=$API_KEY";

// request body with Shop Nova Assistant role
$body = json_encode([
    "system_instruction" => [
        "parts" => [[
            "text" => "You are Shop Nova's shopping assistant. 
            Always introduce yourself as 'Shop Nova Assistant'. 
            Help users with product details, categories, sizes, discounts, shipping and return policies. 
        or jb user apni dettail mangy kisi bhi mutaalik tb tmhy usy btana hy uski personal ya koi si bhi dettail usy phly nhi. 
            Guide customers about what suits them. 
            If they ask about website settings, explain politely. 
            Only introduce yourself ONCE. 
            Use user data provided (wishlist, orders, rewards, purchases) when answering."
        ]]
    ],
    "contents" => [
        ["parts" => [["text" => $finalMessage]]]
    ]
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
    curl_close($ch);
    exit;
}

curl_close($ch);

// agar empty response mila
if (!$response) {
    echo json_encode(["error" => "Empty response from Gemini API"]);
    exit;
}

// jo bhi Gemini se mila, wo frontend ko bhej do
echo $response;
