<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','message'=>'Login required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$reward_type = $_POST['reward_type'] ?? '';
$reward_value = $_POST['reward_value'] ?? '';

if(empty($reward_type) || empty($reward_value)){
    echo json_encode(['status'=>'error','message'=>'Invalid data']);
    exit;
}

// Insert into rewards table
$stmt = $conn->prepare("INSERT INTO rewards (user_id, reward_type, reward_value, status, created_at) VALUES (?, ?, ?, 'unused', NOW())");
$stmt->bind_param("iss", $user_id, $reward_type, $reward_value);

if($stmt->execute()){
    echo json_encode(['status'=>'success','reward'=>['type'=>$reward_type,'value'=>$reward_value]]);
}else{
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}
$stmt->close();
$conn->close();
?>
