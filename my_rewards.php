<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
  die("Please login to view rewards");
}
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT * FROM user_rewards WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Rewards</title>
</head>
<body>
  <h2>My Rewards</h2>
  <ul>
    <?php while($row = mysqli_fetch_assoc($res)){ ?>
      <li><?php echo $row['prize']." (".$row['created_at'].")"; ?></li>
    <?php } ?>
  </ul>
</body>
</html>
