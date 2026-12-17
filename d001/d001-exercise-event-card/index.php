<?php

$eventTitle = 'Community code hour';
$topic = 'Building pages with PHP';
$durationMinutes = '30';
$room = 'Lab 3';
$breakMinutes = '10';

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $eventTitle ?></title>
  </head>
  <body>
    <main>
      <article>
        <h1><?= $eventTitle ?> in <?= $room ?></h1>
        <p> Topic : <?= $topic ?></p>
        <p> Room : <?= $room ?></p>
        <p>Length : <?= $durationMinutes ?> minutes,with a <?=$breakMinutes ?> minute break</p>
      </article>
    </main>
  </body>
</html>
