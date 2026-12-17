# Favourite List: my answers

## 1. Before the extra rules: which lines does the page source show between `<h1>` and `</main>` for the three favourites? Which lines for `$favourites = [];`?


## 2. After the extra rules: which lines does the page source show between `<h1>` and `</main>` for `$isPublic = false;` and the three favourites?


## 3. A classmate checks for an empty list like this. What does the page show for `$favourites = [];`? Why? What do you change?

```php
<?php if ($favourites === ''): ?>
  <p>No favourites yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($favourites as $favourite): ?>
      <li><?= $favourite ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
```


## 4. The array has four favourites. How many times does your loop run? How many times does your `if ($favourites === [])` check run? Why are the two numbers different?
