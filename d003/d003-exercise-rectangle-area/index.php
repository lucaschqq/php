<?php
function calculate_rectangle_area ($width, $height)
{
  return $width * $height;
}

function calculate_rectangle_perimeter ($width, $height)
{
  return ($width + $height) * 2;
}

$width = 6;
$height = 4;
$area = calculate_rectangle_area ($width, $height);
$perimeter = calculate_rectangle_perimeter ($width, $height);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rectangle area practice</title>
  </head>
  <body>
    <main>
      <h1>Rectangle area practice</h1>
      <p>Width: <?= $width ?></p>
      <p>Height: <?= $height ?></p>
      <p>Area:<?= $area ?></p>
      <p>Perimeter: <?= $perimeter ?></p>
    </main>
  </body>
</html>
