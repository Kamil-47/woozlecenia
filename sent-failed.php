<!DOCTYPE html>
<html lang="pl">

<head>
  <?php
    require_once 'head.php'
  ?>
</head>

<body class="text-base">
  <div class="p-8">
    <h1 class="text-2xl mb-2">Nie udało się wysłać wiadomości.</h1>

    <p>Wróć na <a class="uk-link" href="#"
        onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'">stronę</a> i spróbuj
      ponowonie.</p>
  </div>
</body>

</html>