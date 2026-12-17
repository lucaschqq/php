<?php

$pageTitle = 'Saturday coding club';
$durationMinutes = 60;
$topic = 'PHP inside HTML';
$contactEmail = 'club@example.com'
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
  </head>
  <body>
    <h1><?= $pageTitle ?></h1>
   <p>Topic : <?= $topic ?></p>
    <p>Length: <?= $durationMinutes ?> minutes</p>
    <p>Contact: <a href="mailto:club@example.com">club@example.com</a></p>
  </body>
</html>