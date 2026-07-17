<?php

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';

if (isset($user)) {
  $sql = "SELECT * FROM zlecenia";

  $stmt = $mysqli->stmt_init();

  if (!$stmt->prepare($sql)) {
    die("SQL error: " . $mysqli->error);
  }

  $stmt->execute();
  $result = $stmt->get_result();

  $zlecenia = [];

  while ($row = $result->fetch_assoc()) {
    $zlecenia[] = $row;
  }
  
  $zlecenia_niezatwierdzone = array_filter($zlecenia, function ($zlecenie) {
    return $zlecenie['validator'] == 0;
  });
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <?php
      require_once 'head.php'
    ?>
</head>

<body class="bg-background text-foreground text-base">
  <?php 
      require_once 'menu.php'
    ?>

  <?php include_once('message.php'); ?>

  <?php 
    if (isset($user) && $user['user_type'] == "admin") {
    ?>
  <section>
    <div class="flex flex-row justify-between uk-container-sm m-auto p-6">
      <div>
        <h2 class="text-3xl mb-2">Witaj w panelu administratora.</h2>
        <p class="mb-3 sm:mb-0">Możesz tutaj zarządzać swoim kontem jak i wszystkimi ogłoszeniami dostępnymi w serwisie.
        </p>

        <div class="flex justify-between items-center">
          <div class="block sm:hidden">
            <button class="uk-btn uk-btn-default py-1 px-3" type="button">
              Wybierz
              <uk-icon class="ml-2" icon="chevron-down"></uk-icon>
            </button>

            <div data-uk-dropdown>
              <ul class="uk-dropdown-nav p-1 text-sm" data-uk-switcher="connect: #resp-nav; animation: uk-anmt-fade">
                <p class="uk-nav-header text-base">Zlecenia:</p>
                <li>
                  <a href="#">Aktywne</a>
                </li>
                <li>
                  <a href="#">Nieaktywne</a>
                </li>
                <hr class="uk-hr" />
                <li>
                  <a href="#">Konto</a>
                </li>
              </ul>
            </div>
          </div>

          <!-- Resp WYLOGUJ -->
          <div class="flex justify-end sm:hidden">
            <button class="uk-btn uk-btn-secondary uk-btn-sm p-3">
              <a href="logout.php">Wyloguj</a>
            </button>
          </div>
        </div>
      </div>
      <div class="hidden sm:block">
        <button class="uk-btn uk-btn-default uk-btn-md p-3">
          <a href="logout.php">Wyloguj</a>
        </button>
      </div>
    </div>
  </section>

  <section>
    <!-- Main -->
    <div class="hidden sm:flex uk-card max-w-3xl md:mx-auto mx-4 mb-20 p-6 rounded-md">
      <div>
        <ul class="uk-nav uk-nav-default mr-16 text-base"
          data-uk-switcher="connect: #component-nav; animation: uk-anmt-fade">
          <p class="ml-2 font-medium">Zlecenia:</p>
          <li class="ml-4">
            <a href="#">Aktywne</a>
          </li>
          <li class="ml-4">
            <a href="#">Nieaktywne</a>
          </li>
          <li class="mb-1">
            <a href="#">Konto</a>
          </li>
        </ul>
      </div>

      <div class="flex-1">
        <ul id="component-nav" class="uk-switcher pr-2">
          <!-- Aktywne -->
          <li>
            <?php
              if (mysqli_num_rows($result) > 0) {
                $zlecenia = array_reverse($zlecenia);

                foreach ($zlecenia as $zlecenie) {
                  if ($zlecenie['validator'] == 1) {
                    ?>
            <div class="uk-card uk-card-secondary flex justify-between mb-4">
              <a class="pointer" href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
                <div class="p-3">
                  <div class="mb-1 text-light-gray">
                    <?= $zlecenie['type']; ?>
                  </div>
                  <h3 class="mb-1 text-base font-bold">
                    <?= $zlecenie['title']; ?>
                  </h3>
                  <?php 
                    if ($zlecenie['salary']) { ?>
                  <h3 class="text-warning"><?= $zlecenie['salary'] . " PLN" ?></h3>
                  <?php
                    }
                    else { ?>
                  <h3 class="text-warning italic">Wynagrodzenie do ustalenia</h3>
                  <?php 
                    } ?>
                </div>
              </a>
              <div class="flex flex-col justify-evenly items-center mr-4">
                <form action="offer-process.php" method="POST">
                  <button class="uk-btn uk-btn-destructive uk-btn-sm w-20" type="submit" name="delete_order"
                    value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                    Usuń
                  </button>
                </form>
              </div>
            </div>
            <?php
                  }
                } 
              } else {
                echo "Brak zleceń do wyświetlenia";
              }
              ?>
          </li>

          <!-- Nieaktywne -->
          <li>
            <?php   
              if (count($zlecenia_niezatwierdzone) > 0) {
                foreach ($zlecenia_niezatwierdzone as $zlecenie) {
                    ?>
            <div class="uk-card uk-card-secondary flex justify-between mb-4">
              <a class="pointer" href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
                <div class="p-3">
                  <div class="mb-1 text-light-gray">
                    <?= $zlecenie['type']; ?>
                  </div>
                  <h3 class="mb-1 text-base font-bold">
                    <?= $zlecenie['title']; ?>
                  </h3>
                  <?php 
                    if ($zlecenie['salary']) { ?>
                  <h3 class="text-warning"><?= $zlecenie['salary'] . " PLN" ?></h3>
                  <?php
                    }
                    else { ?>
                  <h3 class="text-warning italic">Wynagrodzenie do ustalenia</h3>
                  <?php 
                    } ?>
                </div>
              </a>
              <div class="flex flex-col justify-evenly items-center mr-4">
                <form action="offer-process.php" method="POST">
                  <button class="uk-btn uk-btn-primary uk-btn-sm w-full" type="submit" name="approve_order"
                    value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                    Zatwierdź
                  </button>
                </form>
                <form action="offer-process.php" method="POST">
                  <button class="uk-btn uk-btn-destructive uk-btn-sm w-20" type="submit" name="delete_order"
                    value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                    Usuń
                  </button>
                </form>
              </div>
            </div>
            <?php
                  }
                } else {
                echo "Brak zleceń do wyświetlenia";
              }
            ?>
          </li>

          <!-- Konto -->
          <li>
            <form class="pt-1">
              <div class="mb-4">
                <div class="mb-2">Nazwa użytkownika</div>
                <input class="uk-input" value="<?= htmlspecialchars($user["name"]) ?>" disabled />
              </div>

              <div class="mb-4">
                <div class="mb-2">Email</div>
                <input class="uk-input" value="<?= htmlspecialchars($user["email"]) ?>" disabled />
              </div>

              <div class="mb-4">
                <div class="mb-2">Hasło</div>
                <input class="uk-input" type="password" value="asdsadasd" disabled />
              </div>

              <div class="flex justify-center">
                <a href="edit_user.php?id=<?= encryptId($user['id'], $saltKey) ?>" class="uk-btn uk-btn-secondary">
                  Edytuj dane
                </a>
              </div>
            </form>
          </li>
        </ul>

        <!-- Modal delete -->
        <!-- <div data-uk-modal id="delete">
          <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical py-5">
          <h2 class="uk-modal-title mb-2">
            Czy na pewno chcesz usunąć ogłoszenie?
          </h2>

          <div class="flex justify-end my-6">
            <button
              class="uk-modal-close uk-btn uk-btn-default mr-2"
              type="button"
            >
              Anuluj
            </button>
                      
            <form action="offer-process.php" method="POST" class="flex justify-self-end">
              <button
                class="uk-btn uk-btn-destructive"
                type="submit"
                name="delete_order"
                value="<?= encryptId($zlecenie['id'], $saltKey) ?>"
              >
                Usuń ogłoszenie
              </button>
            </form>
          </div>
          </div>-->
      </div>
    </div>
    </div>

    <!-- Modal approve -->
    <!-- <div data-uk-modal id="approve">
        <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical py-5">
          <h2 class="uk-modal-title mb-2">
            Zlecenie zostało dodane do serwisu.
          </h2>

          <div class="flex justify-end my-6">
            <button
              class="uk-modal-close uk-btn uk-btn-default mr-2"
              type="button"
            >
              Wyjdź
            </button>
          </div>
        </div>
      </div> -->

    <!-- Responsive -->
    <div class="block sm:hidden uk-card mx-4 mb-20 sm:pt-2 sm:px-6 sm:pb-6 p-4 rounded-md">

      <ul class="uk-switcher" id="resp-nav">
        <!-- Aktywne -->
        <li>
          <?php
              if (mysqli_num_rows($result) > 0) {
                foreach ($result as $zlecenie) {
                  if ($zlecenie['validator'] == 1) {
                    ?>
          <div class="uk-card uk-card-secondary flex justify-between mb-4">
            <a class="pointer" href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
              <div class="p-3">
                <div class="mb-2 text-light-gray">
                  <?= $zlecenie['type']; ?>
                </div>
                <h3 class="text-base font-bold">
                  <?= $zlecenie['title']; ?>
                </h3>
                <h3 class="text-warning">
                  <?= $zlecenie['salary']; ?>
                </h3>
              </div>
            </a>
            <div class="flex flex-col justify-evenly items-center mr-4">
              <form action="offer-process.php" method="POST">
                <button class="uk-btn uk-btn-destructive uk-btn-sm w-20" type="submit" name="delete_order"
                  value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                  Usuń
                </button>
              </form>
            </div>
          </div>
          <?php
                  }
                } 
              } else {
                echo "Brak zleceń do wyświetlenia";
              }
            ?>
        </li>

        <!-- Nieaktywne -->
        <li>
          <?php   
              if (mysqli_num_rows($result) > 0) {
                foreach ($result as $zlecenie) {
                  if ($zlecenie['validator'] == 0) {
                    ?>
          <div class="uk-card uk-card-secondary flex justify-between mb-4">
            <a class="pointer" href="order.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
              <div class="p-3">
                <div class="mb-2 text-light-gray">
                  <?= $zlecenie['type']; ?>
                </div>
                <h3 class="text-base font-bold">
                  <?= $zlecenie['title']; ?>
                </h3>
                <h3 class="text-warning">
                  <?= $zlecenie['salary']; ?>
                </h3>
              </div>
            </a>
            <div class="flex flex-col justify-evenly items-center mr-4">
              <form action="offer-process.php" method="POST">
                <button class="uk-btn uk-btn-primary uk-btn-sm w-full" type="submit" name="approve_order"
                  value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                  Zatwierdź
                </button>
              </form>
              <form action="offer-process.php" method="POST">
                <button class="uk-btn uk-btn-destructive uk-btn-sm w-20" type="submit" name="delete_order"
                  value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                  Usuń
                </button>
              </form>
            </div>
          </div>
          <?php
                  }
                } 
              } else {
                echo "Brak zleceń do wyświetlenia";
              }
            ?>
        </li>

        <!-- Konto -->
        <li>
          <form>
            <div class="mb-4">
              <div class="mb-2">Nazwa użytkownika</div>
              <input class="uk-input" value="<?= htmlspecialchars($user["name"]) ?>" disabled />
            </div>

            <div class="mb-4">
              <div class="mb-2">Email</div>
              <input class="uk-input" value="<?= htmlspecialchars($user["email"]) ?>" disabled />
            </div>

            <div class="mb-4">
              <div class="mb-2">Hasło</div>
              <input class="uk-input" type="password" value="asdasdadasd" disabled />
            </div>

            <div class="flex justify-center">
              <a href="edit_user.php" class="uk-btn uk-btn-secondary">Edytuj dane</a>
            </div>
          </form>
        </li>
      </ul>
    </div>

  </section>
  <?php 
    } else {
      ?>
  <p class="p-8">Odmowa dostępu.</p>
  <?php
    } ?>
</body>

</html>