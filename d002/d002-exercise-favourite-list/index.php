<?php

$favourites = [
    'Accessible HTML',
    'Responsive CSS',
    'Small JavaScript interactions',
];

$isPublic = true ;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Favourite web topics</title>
  </head>
  <body>
    <main>
      <h1>Favourite web topics</h1>


<?php if ($isPublic === false) : ?>
  <p>This list is private.</p>
      <?php elseif ($favourites === []) : ?>
      <p>No favourites yet.</p>
      <?php else : ?>
      <ul>
        <? foreach ($favourites as $favourites) : ?>
        <li><?= ($favourites) ?></li>
        <?php endforeach ; ?>
      </ul>
      <?php endif ; ?>
    </main>
  </body>
</html>
