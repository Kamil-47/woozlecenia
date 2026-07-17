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
    <section>
      <?php 
         if ($url_id)
          {
            $zlecenie_id = mysqli_real_escape_string($con, $url_id);
            $query = "SELECT * FROM zlecenia WHERE id='$zlecenie_id'";
            $query_run = mysqli_query($con, $query);

            if (mysqli_num_rows($query_run) > 0) 
            {
              $zlecenie = mysqli_fetch_array($query_run);

              if ($zlecenie['user_id'] == $user['id'])
              {
          ?>
      <div class="uk-container-sm m-auto p-6">
        <a href="#" onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'"
          class="flex items-center w-min uk-btn uk-btn-text p-2">
          <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
          <p class="w-max">Wróć do ogłoszenia</p>
        </a>
      </div>
      <div class="uk-card max-w-2xl md:mx-auto mx-4 rounded-md mb-20 px-6">
        <form action="offer-process.php" method="POST">
          <input name="zlecenie_id" type="hidden" value="<?= $zlecenie_id ?>">

          <h2 class="text-3xl my-6">Edytuj ogłoszenie</h2>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Rodzaj zlecenia:</div>
            <uk-select name="type" id="type" icon="chevrons-up-down" placeholder="Wybierz"
              cls-custom="button: uk-input-fake w-full flex justify-between; dropdown: w-full">
              <select hidden>
                <option value="One-Time" <?php 
                  if ($zlecenie['type'] === "One-Time") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>One-Time</option>
                <option value="Short-Term" <?php 
                  if ($zlecenie['type'] === "Short-Term") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>Short-Term</option>
                <option value="Full-Time" <?php 
                  if ($zlecenie['type'] === "Full-Time") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>Full-Time</option>
              </select>
            </uk-select>
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Tytuł zlecenia:</div>
            <input class="uk-input" name="title" id="title" value="<?= $zlecenie['title']; ?>"
              placeholder="Np. Modernizacja strony internetowej" type="text" required />
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Opis:</div>
            <textarea class="uk-textarea" name="job_description" id="job_description" rows="4"
              placeholder="Opisz zakres wymagań, czego oczekujesz, podaj informacje na temat realizowanego projektu itp."
              required><?= $zlecenie['job_description']; ?></textarea>
          </div>

          <div class="mb-8">
            <div class="mb-2">Budżet:</div>
            <uk-select name="salary" id="salary" icon="chevrons-up-down" placeholder="Wybierz"
              cls-custom="button: uk-input-fake w-full flex justify-between; dropdown: w-full">
              <select hidden>
                <option value="300 - 1000" <?php 
                  if ($zlecenie['salary'] === "300 - 1000") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>300 - 1000</option>
                <option value="3000 - 10000" <?php 
                  if ($zlecenie['salary'] === "3000 - 10000") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>3000 - 10000</option>
                <option value="> 10000" <?php 
                  if ($zlecenie['salary'] === "> 10000") {
                    echo "selected";
                  } else {
                    echo "";
                  }
                  ?>>> 10000 </option>
              </select>
            </uk-select>

            <!-- <div class="p-2 text-sm">lub</div>

            <input name="salary" id="salary" class="uk-input" placeholder="Wpisz" type="number"> -->

            <div class="ml-2 mt-2">
              <p class="text-sm"><span class="text-warning">*</span> Jeżeli budżet nie zostanie wybrany, automatycznie
                pojawi się informacja
                <span class="italic">"Wynagrodzenie do ustalenia"</span>
                .
              </p>
            </div>
          </div>

          <hr class="uk-hr mb-8" />

          <h3 class="text-2xl mb-5">Informacje zleceniodawcy</h3>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Nazwa firmy / Imię i nazwisko:</div>
            <input class="uk-input" name="name" id="name" value="<?= $zlecenie['name']; ?>" type="text" required />
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Opis firmy:</div>
            <textarea class="uk-textarea" name="company_description" id="company_description" rows="4"
              placeholder="Czym zajmuje się Twoja firma? Na czym polega Twój biznes?"
              required><?= $zlecenie['company_description']; ?></textarea>
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Email:</div>
            <input class="uk-input" name="email" id="email" value="<?= $zlecenie['email']; ?>" type="email"
              placeholder="Email" required />
          </div>

          <div class="mb-8">
            <div class="mb-2">Telefon:</div>
            <input class="uk-input" name="phone" id="phone" value="<?= $zlecenie['phone']; ?>" type="tel"
              placeholder="Telefon" />
          </div>

          <div class="flex justify-center mb-8">
            <button class="uk-btn uk-btn-secondary" name="update_order" type="submit">
              Zapisz zmiany
            </button>
          </div>
        </form>
        <?php
            } 
            else {
              ?>
        <h4 class="p-6">Brak dostępu!</h4>
        <?php
            }
          }
            else 
            {
              ?>
        <h4 class="p-6">Brak dostępu!</h4>
        <?php
            }
            }
          ?>
      </div>
    </section>
  </main>
</body>

</html>