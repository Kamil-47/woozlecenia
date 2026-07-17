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

  <section>
    <div class="uk-container m-auto p-6">
      <a href="#" onclick="window.history.length > 1 ? window.history.back() : window.location.href = '/'"
        class="flex items-center w-min uk-btn uk-btn-text p-2">
        <uk-icon class="mr-2" icon="arrow-left"></uk-icon>
        <p class="w-max">Wróć</p>
      </a>
    </div>

    <section>
      <div class="uk-container-sm m-auto pb-10 px-6 mb-80">
        <h1 class="md:text-5xl text-4xl font-extrabold mb-4">
          Informacje o stronie
        </h1>

        <div class="uk-btn uk-btn-secondary mb-6">
          <uk-icon class="mr-2" icon="calendar"></uk-icon>
          Data dodania: 01-05-2025
        </div>

        <div class="mb-6">
          <p class="mb-2">
            <a class="uk-link" href="#">WooZlecenia</a> to strona stworzona dla osób, które mogą uzyskać odpłatną pomoc
            techniczną – nie tylko przy WooCommerce i WordPressie, ale również przy innych wtyczkach, integracjach czy
            ogólnie pojętych problemach ze stronami internetowymi.
          </p>
          <p>
            Zgłoszenia mogą dotyczyć konfiguracji, błędów, optymalizacji, migracji, a także mniej oczywistych spraw,
            które trudno rozwiązać samodzielnie.
          </p>
        </div>

        <div class="mb-2">
          <h2 class="sm:text-2xl text-xl font-semibold mb-2">
            O twórcy i powstaniu projektu
          </h2>

          <p>
            Jestem młodym programistą, zajmującym się zarówno front-endem jak i back-endem. Nie poszedłem na studia i
            uczę się na własną rękę pod nadzorem mentora. <br>
            Projekt ten, jest pierwszym komercyjnym projektem symulującym realną pracę z klientem; do tego pierwszym
            wykorzystującym zewnętrzną bazę danych oraz napisanym w PHP.
          </p>
        </div>
      </div>

    </section>
  </section>

  <?php 
    include_once 'footer.php'
  ?>
</body>

</html>