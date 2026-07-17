<?php

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';
include 'time-map.php';

?>

<!DOCTYPE html>
<html lang="pl">

<head>
  <?php
    require_once 'head.php'
  ?>
</head>

<body class="bg-background text-foreground text-base">

  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5V8QQ7PR" height="0" width="0"
      style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->


  <?php 
    require_once 'menu.php'
  ?>
  <div class="flex items-center flex-col py-12 text-center">
    <p class="md:text-6xl sm:text-5xl text-4xl font-extrabold mb-2">
      Wszystko się da :)
    </p>
    <h1 class="text-xl">
      Zlecenia dla top majstrów z WordPress i WooCommerce.
    </h1>
  </div>
  <hr class="uk-hr" />

  <main>
    <section class="px-4 py-10">
      <div class="uk-container-lg lg:container m-auto">
        <h2 class="sm:text-3xl text-2xl font-bold mb-8 text-center">
          Przeglądaj ogłoszenia
        </h2>

        <!-- Karty -->
        <div class="grid md:grid-rows-3 md:grid-cols-3 grid-cols-1 grid-rows-9 gap-6 mb-12">
          <?php 
          $query = "SELECT * FROM zlecenia WHERE validator = 1 ORDER BY id DESC LIMIT 9";
          $query_run = mysqli_query($con, $query);

          if (mysqli_num_rows($query_run) > 0)
          {
            foreach($query_run as $zlecenie) 
            {
              ?>
          <div class="uk-card uk-card-secondary p-4">
            <a class="pointer" href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
              <div class="pb-4">
                <div class="my-2 text-light-gray">
                  <?= $zlecenie['type']; ?>
                </div>
                <h3 class="text-xl font-bold">
                  <?= $zlecenie['title']; ?>
                </h3>
              </div>
            </a>

            <p class="mb-5">
              <?= mb_strimwidth($zlecenie['job_description'], 0, 125, '...'); ?>
            </p>
            <?php 
              if ($zlecenie['salary']) { ?>
            <h3 class="text-warning">
              <?= $zlecenie['salary'] . " PLN" ?>
            </h3>
            <?php
              }
              else { ?>
            <h3 class="text-warning italic">Wynagrodzenie do ustalenia</h3>
            <?php } ?>

            <div class="flex justify-between mt-4">
              <div>
                <a class="uk-btn uk-btn-primary uk-btn-sm"
                  href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">Więcej
                </a>
              </div>
              <div class="flex self-end uk-card uk-card-secondary py-1 px-2 text-sm">
                <?= formatPolskaData($zlecenie['date']) ?></div>
            </div>
          </div>
          <?php
            }
            if (mysqli_num_rows($query_run) > 9) {
            ?>
          <div class="flex justify-center">
            <a class="uk-btn uk-btn-default uk-btn-lg text-lg" href="orders.php">
              Pokaż więcej
            </a>
          </div>
          <?php
            }
          } else 
          {
           ?>
          <div class="mx-auto">
            <h5>Nie mamy jeszcze żadnych zleceń. <br> Bądź pierwszym który je doda ;)</h5>
          </div>
          <?php
          }
          ?>
        </div>
      </div>
    </section>

    <?php 
      include_once 'footer.php'
    ?>
  </main>
</body>

</html>