# Conditions and loops: my answers

One to three sentences for each answer is enough.

## 1. What does this code show for `$placesLeft = 3`? What does it show for `$placesLeft = 0`? Is that right? What do you change?

```php
<?php if ($placesLeft <= 3): ?>
  <p>Only a few places left.</p>
<?php elseif ($placesLeft === 0): ?>
  <p>This meeting is full.</p>
<?php else: ?>
  <p><?= $placesLeft ?> places left.</p>
<?php endif; ?>
```


## 2. The club changes the rule: "a few places" is now 1 to 5 places, not 1 to 3. Which line of the lesson's page do you change, and how? Which values of `$placesLeft` now show a different message?


## 3. A classmate put the heading inside the loop. Which lines does the page source show between `<ul>` and `</ul>`? Where must the heading go?

```php
<?php
$sessions = ['Quiz', 'Talk', 'Pair programming'];
?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <h2>Programme</h2>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```


## 4. A classmate's page shows "The programme is not ready yet." and an empty list for `$sessions = [];`. What is wrong? What do you change?

```php
<?php if ($sessions === []): ?>
  <p>The programme is not ready yet.</p>
<?php endif; ?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```


## 5. Why does `$sessions === []` give `false` for `$sessions = ['Quiz'];`, but `$placesLeft === 0` gives `true` for `$placesLeft = 0`? What does each comparison check?
