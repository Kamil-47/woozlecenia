<?php 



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
    <section>
      <div class="uk-container-sm m-auto p-6">
        <a href="#" onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'"
          class="flex items-center w-min uk-btn uk-btn-text p-2">
          <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
          <p class="w-max">Wróć</p>
        </a>
      </div>

      <div class="uk-card max-w-2xl md:mx-auto mx-4 rounded-md mb-24 p-6">
        <h2 class="text-2xl mb-2">Wiadomość</h2>
        <p class="mb-6">
          Możesz wysłać wiadomość zleceniodawcy na skrzynkę mailową. <br> Zostanie on poinformowany o
          twojej wiadomości.
        </p>

        <form action="message-process.php" method="POST">
          <div class="mb-4">
            <div class="mb-2">Imię i nazwisko</div>
            <input class="uk-input" id="name" name="name" type="text" required />
          </div>

          <div class="mb-4">
            <div class="mb-2">Twój Email</div>
            <input class="uk-input" id="email" name="email" type="email" required />
          </div>

          <div class="mb-4">
            <div class="mb-2">Temat</div>
            <input class="uk-input" type="text" name="subject" id="subject" required />
          </div>

          <div>
            <div class="mb-2">Wiadomość</div>
            <textarea class="uk-textarea" rows="4" name="message" required></textarea>
          </div>

          <div class="flex justify-center mt-4">
            <button class="uk-btn uk-btn-secondary" type="submit" name="update_user">
              Wyślij
            </button>
          </div>
        </form>
      </div>
    </section>

  </main>
</body>

</html>