<?php

session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php'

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
    require_once 'menu.php';
  
    if (isset($user)) {
  ?>
  <section>

    <?php 
      include('message-approve.php'); 
      include('message.php'); 
    ?>

    <div class="flex flex-row justify-between uk-container-sm m-auto p-6">
      <div>
        <h2 class="text-3xl mb-2">Cześć <?= htmlspecialchars($user["name"]) ?>!</h2>
        <p class="mb-3">
          W panelu użytkownika możesz zarządzać swoim kontem i ogłoszeniami.
        </p>
        <div class="flex items-center mb-2">
          <div>
            Liczba nowych wiadomości: <?php echo $user['message_counter']  ?>
          </div>
          <form action="reset-messages.php" method="POST">
            <button class="uk-btn uk-btn-sm ml-4 px-4 bg-secondary" name="reset"
              data-uk-tooltip="Zresetuj liczbę wiadomości">
              Resetuj
            </button>
          </form>
        </div>

        <!-- Resp WYLOGUJ -->
        <div class="flex sm:hidden">
          <button class="uk-btn uk-btn-secondary uk-btn-sm p-3">
            <a href="logout.php">Wyloguj</a>
          </button>
        </div>
      </div>
      <div class="hidden sm:flex items-center">
        <button class="uk-btn uk-btn-default uk-btn-md p-3">
          <a href="logout.php">Wyloguj</a>
        </button>
      </div>
    </div>
  </section>

  <section>
    <!-- Main -->
    <div class="hidden sm:flex uk-card max-w-3xl md:mx-auto mx-4 mb-20 p-6 rounded-md min-h-80">
      <div>
        <ul class="uk-nav uk-nav-default mr-16 text-base mb-8"
          data-uk-switcher="connect: #component-nav; animation: uk-anmt-fade">
          <li class="mb-1"><a href="#">Konto</a></li>
          <li><a href="#">Twoje zlecenia</a></li>
        </ul>
      </div>

      <div class="flex-1">
        <ul id="component-nav" class="uk-switcher pr-2">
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

          <!-- Zlecenia -->
          <li>
            <?php   
              $sql = "SELECT * FROM zlecenia WHERE user_id = ? ORDER BY id DESC";

              $stmt = $mysqli->stmt_init();

              if (!$stmt->prepare($sql)) {
                die("SQL error: " . $mysqli->error);
              }

              $id = $_SESSION["user_id"];
              $stmt->bind_param("i", $id);

              $stmt->execute();
              $result = $stmt->get_result();

              if (mysqli_num_rows($result) > 0) 
              {
              foreach($result as $zlecenie) 
                {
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
              <div class="flex items-center mr-4">
                <a class="uk-btn uk-btn-primary uk-btn-sm"
                  href="editOrder.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
                  Edytuj
                </a>
              </div>
            </div>
            <?php
            }
          } 

          else
          { 
          ?>
            <div class="flex flex-col items-center h-28">
              <p class="mb-4">
                Nie masz jeszcze żadnych ogłoszeń.
              </p>
              <div>
                <a class="uk-btn uk-btn-secondary" href="addOrder.php">
                  Dodaj pierwsze ogłoszenie!
                </a>
              </div>
            </div>
            <?php
          }
          ?>
          </li>
        </ul>
      </div>
    </div>

    <!-- Responsive -->
    <div class="sm:hidden uk-card mx-4 mb-20 pt-2 px-6 pb-6 rounded-md">
      <ul data-uk-tab class="mb-6">
        <li class="w-1/2">
          <a href="#">Konto</a>
        </li>
        <li class="w-1/2">
          <a href="#">Zlecenia</a>
        </li>
      </ul>

      <ul class="uk-switcher">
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
              <input class="uk-input" type="password" value="asdsadasd" disabled />
            </div>

            <div class="flex justify-center">
              <a href="edit_user.php" class="uk-btn uk-btn-secondary">Edytuj dane</a>
            </div>
          </form>
        </li>

        <!-- Zlecenia -->
        <li>
          <?php
              if (mysqli_num_rows($result) > 0) 
              {
              foreach($result as $zlecenie) 
                {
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
            <div class="flex items-center mr-4">
              <a class="uk-btn uk-btn-primary uk-btn-sm"
                href="editOrder.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
                Edytuj
              </a>
            </div>
          </div>
          <?php
          }
        } 
        else
          { 
          ?>
          <div class="flex flex-col items-center">
            <p class="mb-4">
              Nie masz jeszcze żadnych ogłoszeń.
            </p>
            <div>
              <a class="uk-btn uk-btn-secondary" href="addOrder.php">
                Dodaj pierwsze ogłoszenie!
              </a>
            </div>
          </div>
          <?php
          }
        ?>
        </li>
      </ul>
    </div>
  </section>
  <?php 
    } else {
      ?>
  <div class="p-8">
    <p class="mb-2">Odmowa dostępu.</p>
    <p><a href="login.php" class="uk-link">Zaloguj się</a>, aby uzyskać dostęp do tej strony.</p>
  </div>
  <?php
    } ?>

  <?php 
    include_once 'footer.php'
  ?>
</body>

</html>