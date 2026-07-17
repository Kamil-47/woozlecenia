<?php

session_start();
include 'user-set.php';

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
        <a href="orders.php" class="flex items-center w-min uk-btn uk-btn-text p-2">
          <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
          <p class="w-max">Wróć do przeglądania</p>
        </a>
      </div>
    </section>

    <section>
      <div class="uk-card max-w-2xl md:mx-auto mx-4 rounded-md mb-20 px-6">
        <form action="offer-process.php" method="POST">
          <h2 class="text-3xl my-6">Dodaj ogłoszenie</h2>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Rodzaj zlecenia:</div>
            <uk-select name="type" id="type" icon="chevrons-up-down" placeholder="Wybierz"
              cls-custom="button: uk-input-fake w-full flex justify-between; dropdown: w-full">
              <select required hidden>
                <option value="One-Time">One-Time</option>
                <option value="Short-Term">Short-Term</option>
                <option value="Full-Time">Full-Time</option>
              </select>
            </uk-select>
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Tytuł zlecenia:</div>
            <input class="uk-input" name="title" id="title" placeholder="Np. Modernizacja strony internetowej"
              type="text" required />
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Opis:</div>
            <textarea class="uk-textarea"
              placeholder="Opisz zakres wymagań, czego oczekujesz, podaj informacje na temat realizowanego projektu itp."
              rows="4" name="job_description" id="job_description" required></textarea>
          </div>

          <div class="mb-8">
            <div class="mb-2">Budżet:</div>
            <uk-select name="salary" id="salary" icon="chevrons-up-down" placeholder="Wybierz"
              cls-custom="button: uk-input-fake w-full flex justify-between; dropdown: w-full">
              <select hidden>
                <option value="300 - 1000">300 - 1000</option>
                <option value="3000 - 10000">3000 - 10000</option>
                <option value="> 10000">> 10000</option>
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
            <input class="uk-input" name="name" id="name" type="text" required />
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Opis firmy:</div>
            <textarea class="uk-textarea" placeholder="Czym zajmuje się Twoja firma? Na czym polega Twój biznes?"
              rows="4" name="company_description" id="company_description" required></textarea>
          </div>

          <div class="mb-8">
            <div class="mb-2"><span class="text-warning">*</span> Email:</div>
            <input class="uk-input" placeholder="Email" name="email" id="email" type="email"
              value="<?= $user['email'] ?>" required />
          </div>

          <div class="mb-8">
            <div class="mb-2">Telefon:</div>
            <input class="uk-input" placeholder="Telefon" name="phone" id="phone" type="tel" />
          </div>

          <div class="flex justify-center mb-8">
            <button class="uk-btn uk-btn-secondary" type="submit" name="save_order">Dodaj ogłoszenie</button>
          </div>
        </form>
      </div>
    </section>
  </main>
</body>

</html>