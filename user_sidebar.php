    <?php

include 'db.php';

if(!isset($_SESSION['user_id'])){
  header("Location: login.php");
  exit;
}

$uid = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE user_id = $uid";
$res = $conn->query($sql);
$user = $res->fetch_assoc();

?>
<style>    .sidebar a:hover, .sidebar a.active { background:rgb(149, 31, 51); color:#fff; border-radius:8px; width: 180px; }
</style>

    <div class="col-md-3 sidebar">
      <div class="text-center">
<img src="uploads/<?= $user['profile_pic'] ?: 'default.png' ?>" class="profile-pic" alt="Profile">
        <h5><?= htmlspecialchars($user['name']) ?></h5>
        <p><?= htmlspecialchars($user['email']) ?></p>
      </div>
      <hr>
      <a href="profile.php" class="active1"> Profile</a>
      <a href="my_orders.php" class="active2"> My Orders</a>
      <a href="track.php" class="active3">Track order</a>
      <a href="logout.php" class="active4"> Logout</a>
    </div>