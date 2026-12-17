<?php

function celsius_to_fahrenheit($celsius)
{
    return ($celsius * 9 / 5) + 32 ;
}

function fahrenheit_to_celsius ($fahrenheit)
{
  return ($fahrenheit - 32) * 5 / 9;
}

$celsius = 40;
$fahrenheit = celsius_to_fahrenheit($celsius);

$fahrenheitInput = 212;
$celsiusResult = fahrenheit_to_celsius ($fahrenheitInput);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Temperature conversion</title>
  </head>
  <body>
    <main>
      <h1>Temperature conversion</h1>
      <p><?= $celsius ?> C equals <?= $fahrenheit ?> F.</p>
      <p><?= $fahrenheit ?> F equals <?= $celsius ?> C.</p>
    </main>
  </body>
</html>
