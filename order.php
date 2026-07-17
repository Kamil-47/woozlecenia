<?php

ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL);


session_start();
require 'dbcon.php';
include 'user-set.php';
include 'crypting_id.php';
include 'time-map.php';

$url_id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($url_id) {
  $url_id = decryptId($url_id, $saltKey);

  $zlecenie_id = mysqli_real_escape_string($con, $url_id);
  $query = "SELECT * FROM zlecenia WHERE id='$zlecenie_id'";
  $query_run = mysqli_query($con, $query);

  // Pobranie tytułu i opisu
  $stmt = $con->prepare("SELECT title, job_description FROM zlecenia WHERE id = ?");
  $stmt->bind_param("i", $url_id);
  $stmt->execute();
  $stmt->bind_result($tytul_zlecenia, $opis_zlecenia);
  $stmt->fetch();
  $stmt->close(); 
  $con->close();

  $meta_desc = mb_substr(strip_tags($opis_zlecenia), 0, 160);
}



?>

<!DOCTYPE html>
<html lang="pl">

<head>
  <title><?php echo htmlspecialchars($tytul_zlecenia); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars(  $meta_desc .= " - WooZlecenia.pl"); ?>">
  <?php
    require_once 'head.php'
  ?>
  <script src="js/tinymce/tinymce.min.js" referrerpolicy="origin"></script>
  <script>
  tinymce.init({
    selector: '#mytextarea'
  });
  </script>
</head>

<body class="bg-background text-foreground text-base">
  <?php 
    require_once 'menu.php'
  ?>

  <main>
    <section>
      <div class="uk-container m-auto p-6">
        <a href="#" onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'"
          class="flex items-center w-min uk-btn uk-btn-text p-2">
          <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
          <p class="w-max">Wróć do przeglądania</p>
        </a>
      </div>
    </section>

    <section>
      <div class="uk-container m-auto pb-10 px-6 mb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 w-full md:gap-6">
          <main class="col-span-2">
            <?php
              if (mysqli_num_rows($query_run) > 0) 
              {
                $zlecenie = mysqli_fetch_array($query_run);
            ?>
            <div class="uk-card bg-secondary mb-6 p-6">
              <div class="mb-4 text-light-gray">
                <?= $zlecenie['type']; ?>
              </div>

              <h1 class="text-3xl font-bold mb-4">
                <?= $zlecenie['title']; ?>
              </h1>

              <div class="flex justify-between items-center mb-2">
                <?php 
                  if ($zlecenie['salary']) { ?>
                <p class="text-warning"><?= $zlecenie['salary'] . " PLN" ?></p>
                <?php
                  }
                  else { ?>
                <p class="text-warning italic">Wynagrodzenie do ustalenia</p>
                <?php 
                  } ?>
                <div class="uk-card uk-card-secondary py-1 px-2 text-sm">
                  <?= formatPolskaData($zlecenie['date']) ?>
                </div>
              </div>

              <?php 
                if (isset($user) && $zlecenie['user_id'] == $user['id'])
                  {
              ?>
              <div>
                <p class="text-blue font-semibold">Liczba wiadomości na to zlecenie:
                  <?= $zlecenie['messages_received'] ?></p>
              </div>
              <?php } ?>
            </div>

            <div class="uk-card bg-secondary p-6 md:mb-0 mb-4">
              <h3 class="text-lg font-bold mb-4">Opis zlecenia</h3>
              <p>
                <?= $zlecenie['job_description']; ?>
              </p>
            </div>
          </main>

          <aside class="mb-6">
            <div class="uk-card bg-secondary p-6 mb-6">
              <h3 class="text-xl font-bold mb-6">
                Informacje o zleceniodawcy
              </h3>
              <h2 class="text-2xl"><?= $zlecenie['name']; ?></h2>
              <p class="mt-2 mb-4">
                <?= $zlecenie['company_description']; ?>
              </p>
              <hr class="uk-hr mb-4" />

              <h3 class="text-xl">Email:</h3>
              <div class="my-2 py-2 font-bold">
                <a href="mailto:<?= $zlecenie['email']; ?>">
                  <?= $zlecenie['email']; ?>
                </a>
              </div>
              <?php
                if ($zlecenie['phone']) { ?>
              <h3 class="text-xl">Telefon:</h3>
              <div class="mt-2 pt-2 font-bold">
                <a href="tel:<?= $zlecenie['phone']; ?>">
                  <?= $zlecenie['phone']; ?>
                </a>
              </div>
              <?php
                } else { echo ''; } ?>
            </div>

            <?php
                  if (isset($user) && $zlecenie['user_id'] == $user['id'])
                  {
              ?>
            <div class="uk-card bg-secondary p-6">
              <h3 class="text-xl font-bold mb-6">Zarządzaj ogłoszeniem</h3>
              <a class="uk-btn uk-btn-primary w-full mb-6 py-2 px-4 font-bold"
                href="editOrder.php?id=<?= encryptId($zlecenie['id'], $saltKey) ?>">
                Edytuj ogłoszenie
              </a>
              <button class="uk-btn uk-btn-destructive w-full py-2 px-4 font-bold" type="button"
                data-uk-toggle="target: #confirm">
                Usuń ogłoszenie
              </button>

              <!-- Modal -->
              <div data-uk-modal id="confirm">
                <div class="uk-modal-dialog uk-modal-body uk-margin-auto-vertical py-5">
                  <h2 class="uk-modal-title mb-2">
                    Czy na pewno chcesz usunąć ogłoszenie?
                  </h2>

                  <div class="flex justify-end my-6">
                    <button class="uk-modal-close uk-btn uk-btn-default mr-2" type="button">
                      Anuluj
                    </button>

                    <form action="offer-process.php" method="POST" class="flex justify-self-end">
                      <button class="uk-btn uk-btn-destructive" type="submit" name="delete_order"
                        value="<?= encryptId($zlecenie['id'], $saltKey) ?>">
                        Usuń ogłoszenie
                      </button>
                    </form>
                  </div>
                </div>
              </div>
              <?php
              } else {
              ?>
              <div class="uk-card bg-secondary p-6">
                <button class="uk-btn uk-btn-primary w-full py-2 px-4 font-bold" type="button"
                  data-uk-toggle="target: #send-message">
                  Wyślij wiadomość
                </button>
              </div>
              <?php
              }
              ?>
            </div>
          </aside>

          <section id="send-message" data-uk-modal>
            <div class="uk-modal-dialog uk-modal-body w-max p-2 md:p-4">
              <div class="uk-card md:mx-auto rounded-md md:p-6 p-2">
                <h2 class="text-2xl mb-2">Wiadomość</h2>
                <p class="mb-6">
                  Możesz wysłać wiadomość zleceniodawcy na skrzynkę mailową. <br> W portalu, zostanie on poinformowany o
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
                    <textarea id="mytextarea" name="message"></textarea>
                  </div>

                  <!-- Hidden -->
                  <div class="hidden">
                    <input type="text" name="user_id" value=<?= encryptId($zlecenie['user_id'], $saltKey)  ?>>
                  </div>

                  <div class="hidden">
                    <input type="text" name="zlecenie_id" value=<?= encryptId($zlecenie['id'], $saltKey)  ?>>
                  </div>

                  <div class="flex justify-center mt-4">
                    <button class="uk-btn uk-btn-secondary" type="submit" name="update_user">
                      Wyślij
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </section>
          <?php
            } 
              else
              {
                echo "<h4>Nie znaleziono zlecenia</h4>";
              }
            ?>
        </div>
      </div>
    </section>
  </main>
</body>

</html>