<?php 

require 'dbcon.php';
include 'user-set.php';


if (isset($_POST["reset"])) {
  $stmt = $con->prepare("UPDATE users SET message_counter = 0 WHERE id = ?");
  $stmt->execute([$user['id']]);

  header("Location: account.php");
  exit(0);
}
?>