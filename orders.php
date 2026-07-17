<?php

session_start();

require 'dbcon.php';
include 'user-set.php';
include 'pagination.php';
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

<?php 
  if (isset($_GET['page_nr'])) {
    $id = $_GET['page_nr'];
  } else {
    $id = 1;
  }
?>

<body id="<?= $id ?>" class="bg-background text-foreground text-base">
  <?php 
      require_once 'menu.php'
    ?>

  <main>
    <section class="px-4 py-10">
      <div class="uk-container-lg lg:container m-auto">
        <h2 class="sm:text-3xl text-2xl font-bold text-center mb-10">
          Przeglądaj ogłoszenia
        </h2>

        <!-- Karty -->
        <!-- <div
            class="grid md:grid-rows-3 md:grid-cols-3 grid-cols-1 grid-rows-9 gap-6 mb-12"
          > -->
        <div class="grid md:grid-cols-3 grid-rows-1 gap-6 mb-12 min-h-[28rem]">
          <?php
            foreach($result as $zlecenie) 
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
          ?>
        </div>
      </div>
    </section>

    <!-- Paginacja -->
    <section>
      <div class="uk-container-sm mx-auto mb-20">
        <nav aria-label="Pagination">
          <ul class="uk-pgn uk-pgn-default uk-pgn-sm justify-center">
            <?php 
                for ($counter = 1; $counter <= $pages; $counter++) {
                  ?>
            <li class="page"><a href="?page_nr=<?= $counter ?>"><?= $counter ?></a></li>
            <?php
                }
              ?>
          </ul>
        </nav>

        <nav>
          <?php if ($pages == 1) { echo ''; }
          else { ?>
          <ul class="uk-pgn uk-pgn-default mt-4 justify-around">
            <!-- Previous -->
            <li>
              <?php 
                  if (isset($_GET['page_nr']) && $_GET['page_nr'] > 1) {
                    ?>
              <a href="?page_nr=<?= $_GET['page_nr'] - 1 ?>">
                <span class="mr-2" data-uk-pgn-previous></span>
                Poprzednia
              </a>
              <?php 
                  } else {}
                ?>
            </li>
            <!-- Next -->
            <li>
              <?php 
                  if (!isset($_GET['page_nr'])) {
                    ?>
              <a href="?page_nr=2">
                Następna
                <span class="ml-2" data-uk-pgn-next></span>
              </a>
              <?php 
                  } else {
                      if ($_GET['page_nr'] >= $pages) {

                  } else {
                      ?>
              <a href="?page_nr=<?= $_GET['page_nr'] + 1 ?>">
                Następna<span class="ml-2" data-uk-pgn-next></span></a>
              <?php 
                    }
                  } 
                ?>
            </li>
          </ul>
          <?php } ?>
        </nav>
      </div>
    </section>
  </main>

  <?php 
      include_once 'footer.php'
    ?>

  <script>
  let links = document.querySelectorAll('.page > a');
  let bodyId = parseInt(document.body.id) - 1;
  links[bodyId].classList.add("uk-active");
  </script>
</body>

</html>