<?php 

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';

if (isset($_POST['update_user'])) {
  $mysqli = require __DIR__ . "/dbcon.php";

  $user_id = $_SESSION['user_id'];
  
  if (!empty($_POST["password"])) {
    if (strlen($_POST["password"]) < 8) {
      die("Hasło musi mieć przynajmniej 8 znaków");
    }
    
    if (!preg_match("/[a-z]/i", $_POST["password"])) {
      die("Hasło musi mieć przynajmniej jedną literę");
    }
    
    if (!preg_match("/[0-9]/", $_POST["password"])) {
      die("Hasło musi mieć przynajmniej jedną cyfrę");
    }

    if ($_POST["password"] !== $_POST["password_confirmation"]) {
      die("Wpisane hasła nie są takie same");
    }
        
    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $sql = "UPDATE users SET name = ?, email = ?, password_hash = ? WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("sssi", $_POST["name"], $_POST["email"], $password_hash, $user_id);
  } else {
      $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
      $stmt = $mysqli->prepare($sql);
      $stmt->bind_param("ssi", $_POST["name"], $_POST["email"], $user_id);
  }

  if ($stmt->execute()) {
      // $_SESSION['message'] = "Dane zostały zaktualizowane.";
      header("Location: account.php");
      exit;
  } else {
      die("Błąd podczas aktualizacji: " . $stmt->error);
  }
}

?>