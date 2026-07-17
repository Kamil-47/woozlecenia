<?php

$con = new mysqli("localhost", "DB_USER", "DB_PASSWORD", "DB_NAME");

if ($con->connect_errno) {
  die('Połączenie nie powiodło się'. $con->connect_error);
}

return $con

?>
