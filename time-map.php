<?php 

function formatPolskaData($data) {
  $miesiace = [
      1 => 'stycznia',
      2 => 'lutego',
      3 => 'marca',
      4 => 'kwietnia',
      5 => 'maja',
      6 => 'czerwca',
      7 => 'lipca',
      8 => 'sierpnia',
      9 => 'września',
      10 => 'października',
      11 => 'listopada',
      12 => 'grudnia'
  ];

  $timestamp = strtotime($data);
  if (!$timestamp) return ''; // jeśli niepoprawna data

  $dzien = date('j', $timestamp);
  $miesiac = $miesiace[(int)date('n', $timestamp)];
  $rok = date('Y', $timestamp);

  return "$dzien $miesiac $rok";
}


?>