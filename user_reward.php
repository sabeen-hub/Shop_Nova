<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM user_rewards WHERE user_id=$user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>My Rewards</title></head>
<body>
<h2>My Rewards</h2>
<ul>
<?php while($row = $res->fetch_assoc()){ ?>
    <li><?php echo $row['reward_type']." - ".$row['reward_value']." (".$row['status'].")"; ?></li>
<?php } ?>
</ul>
</body>
</html>
