<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$reward_type = $_POST['reward_type'] ?? 'none';
$reward_value = $_POST['reward_value'] ?? 'No Prize';

$stmt = $conn->prepare("INSERT INTO rewards (user_id,reward_type,reward_value,status) VALUES (?,?,?, 'unused')");
$stmt->bind_param("iss",$user_id,$reward_type,$reward_value);
$stmt->execute();
$stmt->close();

echo json_encode(['status'=>'success']);
