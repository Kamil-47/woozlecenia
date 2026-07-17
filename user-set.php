<?php 

if (isset($_SESSION["user_id"])) {
  $mysqli = require __DIR__ . "/dbcon.php";

  $sql = "SELECT * FROM users WHERE id = ?";
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param("i", $_SESSION["user_id"]);
  $stmt->execute();
  $result = $stmt->get_result();
  
  $user = $result->fetch_assoc();
  
  $stmt->close();
}

?>