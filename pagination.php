<?php 

require 'dbcon.php';

$start = 0;
$rows_per_page = 3;

$records = $con->query("SELECT * FROM zlecenia WHERE validator = 1");
$nr_of_rows = $records->num_rows;

$pages = ceil($nr_of_rows / $rows_per_page);

if (isset($_GET['page_nr'])) {
  $page = $_GET['page_nr'] - 1;
  $start = $page * $rows_per_page;
}


$result = $con->query("SELECT * FROM zlecenia WHERE validator = 1 ORDER BY id DESC LIMIT $start, $rows_per_page");

?>
