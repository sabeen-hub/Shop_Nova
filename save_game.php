<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$status = $_POST['status'] ?? '';
$game_type = $_POST['game_type'] ?? 'free';

if(!in_array($status,['win','lose'])){
    echo json_encode(['status'=>'error','message'=>'Invalid status']);
    exit;
}

// Save to user_games table
$stmt = $conn->prepare("INSERT INTO user_games (user_id,status,game_type,created_at) VALUES (?,?,?,NOW())");
$stmt->bind_param("iss",$user_id,$status,$game_type);
if($stmt->execute()){
    echo json_encode(['status'=>'success']);
}else{
    echo json_encode(['status'=>'error','message'=>$stmt->error]);
}
$stmt->close();
?>
