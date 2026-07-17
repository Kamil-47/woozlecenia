<?php

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';

$url_id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($url_id) {
  $url_id = decryptId($url_id, $saltKey);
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
  <?php 
      require_once 'menu.php'
    ?>

  <main>
    <?php 
        if (isset($user) && $user['id'] == $url_id) {
      ?>
    <section>
      <div class="uk-container-sm m-auto p-6">
        <a href="#" onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'"
          class="flex items-center w-min uk-btn uk-btn-text p-2">
          <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
          <p class="w-max">Wróć</p>
        </a>
      </div>

      <div class="uk-card max-w-2xl md:mx-auto mx-4 rounded-md mb-24 p-6">
        <h2 class="text-2xl mb-2">Edytuj dane</h2>
        <p class="mb-6">Zmień tylko te dane które potrzebujesz. <br> Nie musisz zmieniać hasła - zostanie takie samo, o
          ile nie podałeś nowego.</p>

        <form action="edit_user-process.php" id="edit_user" method="POST" novalidate>
          <div class="mb-4">
            <div class="mb-2">Nazwa użytkownika</div>
            <input class="uk-input" id="name" name="name" type="text" value="<?= htmlspecialchars($user['name']) ?>" />
          </div>

          <div class="mb-4">
            <div class="mb-2">Email</div>
            <input class="uk-input" id="email" name="email" type="email"
              value="<?= htmlspecialchars($user["email"]) ?>" />
          </div>

          <div class="mb-4">
            <div class="mb-2">Hasło</div>
            <input class="uk-input" id="password" name="password" type="password" />
          </div>

          <div class="mb-4">
            <div class="mb-2">Powtórz hasło</div>
            <input class="uk-input" id="password_confirmation" name="password_confirmation" type="password" />
          </div>

          <div class="flex justify-center">
            <button class="uk-btn uk-btn-secondary" type="submit" name="update_user">
              Zapisz zmiany
            </button>
          </div>
        </form>
      </div>
    </section>
    <?php
        } 
        
        else
          {
            echo "Brak dostępu!";
          }
      ?>
  </main>
  <!-- <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js" defer>
    </script>
    <script src="/validate_user_editing.js" defer></script> -->
</body>

</html>