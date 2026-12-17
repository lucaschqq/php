# PHP inside HTML: my answers

One to three sentences for each answer is enough.

## 1. What HTML does the browser receive for this file? Write the lines that View Page Source shows for the body.

```php
<?php

$room = 'Studio 2';
$seats = 12;
?>
<body>
  <h1>Room: <?= $room ?></h1>
  <p><?= $seats ?> seats in <?= $room ?></p>
</body>
```


## 2. A classmate's page shows a warning in place of the room. What is wrong? Which line do you change, and how?

```php
<?php

$room = 'Studio 2';
?>
<p>Room: <?= $Room ?></p>
```


## 3. A classmate wrote this file. The page shows `Length: 45 minutes minutes`. Why? Change one line so that the page shows `Length: 45 minutes`, and keep the HTML line as it is.

```php
<?php

$durationMinutes = '45 minutes';
?>
<p>Length: <?= $durationMinutes ?> minutes</p>
```


## 4. A classmate double-clicks `index.php` in the file manager. The browser shows the whole file as plain text, from `<?php` to `</html>`, with no heading. Why? What must they do to see the page?


## 5. This file has a mistake on line 3. Which line does the parse error name? Why does PHP not name line 3?

```php
<?php

$topic = 'Functions'
$durationMinutes = 30;
?>
<p><?= $topic ?></p>
```
