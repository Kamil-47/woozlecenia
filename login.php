<?php

session_start();
require 'dbcon.php';

$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $mysqli = require __DIR__ . "/dbcon.php";

  $sql = sprintf("SELECT * FROM users WHERE email = '%s'", $mysqli->real_escape_string($_POST["email"]));
  
  $result = $mysqli->query($sql); 
  
  $user = $result->fetch_assoc(); 
  if ($user && $user["user_type"] == "user") { 
    if (password_verify($_POST["password"], $user["password_hash"])) {
      session_start();
      session_regenerate_id();

      $_SESSION["user_id"] = $user["id"]; 

      header("Location: account.php"); 
      exit; 
    }
  } elseif ($user && $user["user_type"] == "admin") {
    if (password_verify($_POST["password"], $user["password_hash"])) {
      session_start();
      session_regenerate_id();

      $_SESSION["user_id"] = $user["id"]; 

      header("Location: account-admin.php"); 
      exit; 
    }
  }
  
  $is_invalid = true; 
  } 
?>

<!DOCTYPE html>
<html lang="pl">

<head>
  <?php
      require_once 'head.php'
    ?>
</head>

<body class="bg-background text-foreground text-base">
  <section>
    <div class="uk-container-xs m-auto p-6">
      <a href="index.php" class="flex items-center w-min uk-btn uk-btn-text p-2">
        <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
        <p class="w-max">Wróć do przeglądania</p>
      </a>
    </div>
  </section>

  <section>
    <div class="uk-card max-w-lg mx-auto rounded-md mb-20 px-6">
      <ul class="my-6" data-uk-tab>
        <li class="w-1/2">
          <a class="px-4 pb-3 pt-2" href="#">Zaloguj się</a>
        </li>
        <li class="w-1/2">
          <a class="px-4 pb-3 pt-2" href="#">Załóż konto</a>
        </li>
      </ul>

      <?php if ($is_invalid): ?>
      <em>Niepoprawny login</em>
      <?php endif; ?>

      <ul class="uk-switcher mt-2">
        <!-- Zaloguj -->
        <li>
          <form method="POST" novalidate>
            <div class="mb-4">
              <div class="mb-2">Email</div>
              <input class="uk-input" name="email" type="email"
                value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" />
            </div>

            <div class="mb-4">
              <div class="mb-2">Hasło</div>
              <input class="uk-input" name="password" type="password" />
            </div>

            <div class="flex justify-center mb-8">
              <button class="uk-btn uk-btn-secondary" type="submit" name="log">
                Zaloguj się
              </button>
            </div>
          </form>
        </li>

        <!-- Załóż konto -->
        <li>
          <form action="process-signup.php" id="signup" method="POST" novalidate>
            <div class="mb-4">
              <div class="mb-2">Nazwa użytkownika</div>
              <input class="uk-input" id="name" name="name" type="text" />
            </div>

            <div class="mb-4">
              <div class="mb-2">Email</div>
              <input class="uk-input" id="email" name="email" type="email" />
            </div>

            <div class="mb-4">
              <div class="mb-2">Hasło</div>
              <input class="uk-input" id="password" name="password" type="password" />
            </div>

            <div class="mb-4">
              <div class="mb-2">Powtórz hasło</div>
              <input class="uk-input" id="password_confirmation" name="password_confirmation" type="password" />
            </div>

            <div class="g-recaptcha mb-4" data-sitekey="6LeedR8rAAAAABotof1cH43NvF1lgctP_PynGKjP"></div>

            <div class="flex justify-center mb-8">
              <button class="uk-btn uk-btn-secondary" type="submit" name="create_account">
                Załóż konto
              </button>
            </div>
          </form>
        </li>
      </ul>
    </div>
  </section>
  <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js" defer>
  </script>
  <script src="/potwierdzenie.js" defer></script>
</body>

</html>