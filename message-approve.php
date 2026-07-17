<?php

if (isset($_SESSION['message-approve'])) :

?>

<div class="uk-alert bg-green w-3/5 mx-auto my-5" data-uk-alert>
  <a href class="uk-alert-close" data-uk-close></a>
  <p>
    <?= $_SESSION['message-approve'] ?>
  </p>
</div>

<?php
  unset($_SESSION['message-approve']);
  endif;
?>