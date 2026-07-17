<?php

if (isset($_SESSION['message'])) :

?>

<div class="uk-alert bg-secondary w-3/5 mx-auto my-5" data-uk-alert>
  <a href class="uk-alert-close" data-uk-close></a>
  <p>
    <?= $_SESSION['message'] ?>
  </p>
</div>

<?php
  unset($_SESSION['message']);
  endif;
?>
