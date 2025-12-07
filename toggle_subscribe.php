<?php
session_start();
include 'db.php';

header('Content-Type: application/json'); // Force JSON

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','msg'=>'Not logged in']);
    exit;
}

$uid = $_SESSION['user_id'];
$res = $conn->query("SELECT is_subscribed FROM users WHERE user_id=$uid");
$row = $res->fetch_assoc();
$current = $row['is_subscribed'];

// Toggle
$new = $current ? 0 : 1;
$conn->query("UPDATE users SET is_subscribed=$new WHERE user_id=$uid");

echo json_encode([
    'status' => 'success',
    'subscribed' => $new
]);
exit;
