<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $secretKey = "6LeedR8rAAAAABa3i3XkTQxvunC6zzbB2BCi6b4E";
  $response = $_POST['g-recaptcha-response'] ?? '';
  $remoteIp = $_SERVER['REMOTE_ADDR'] ?? '';

  if (empty($response)) {
      echo "⚠️ Proszę potwierdzić, że nie jesteś robotem.";
      exit;
  }

  $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$response}&remoteip={$remoteIp}");
  $captchaSuccess = json_decode($verify);


  if ($captchaSuccess->success) {
  
    if (empty($_POST["name"])) {
      die ("Wymagana jest nazwa użytkownika");
    }

if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
  die("Wymagany jest poprawny adres email");
}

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

$mysqli = require __DIR__ . "/dbcon.php";

$sql = "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)";

$stmt = $mysqli->stmt_init();

if (!$stmt->prepare($sql)) {
  die("SQL error: " . $mysqli->error);
}

$stmt->bind_param("sss", 
                  $_POST["name"],
                  $_POST["email"],
                  $password_hash);

if ($stmt->execute()) {
  header("Location: signup-success.php");
  exit;
  
} else {
    if ($mysqli->errno === 1062) {
      die("Podany adres email jest przypisany do istniejącego konta. Wpisz inny adres email.");
    } else {
      die($mysqli->error . " " . $mysqli->errno);
    }
}
} else  {
  echo "Weryfikacja reCAPTCHA nie powiodła się.";
}
}