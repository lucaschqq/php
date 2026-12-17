# Weather Report: my answers

## 1. Before the extra rule: which word does the page show for 32, 30, 24, 20, 19 and 12? Which lines of your code decide the word for 30?


## 2. After the extra rule: which word does the page show for 5, 0, -1 and -12? Where in the chain did you put the check for "Freezing", and why there?


## 3. A classmate wrote the checks in this order. Which temperatures get the wrong word? What do you change?

```php
<?php if ($temperature >= 20): ?>
  <p>Warm</p>
<?php elseif ($temperature >= 30): ?>
  <p>Hot</p>
<?php else: ?>
  <p>Cool</p>
<?php endif; ?>
```


## 4. The club changes the rule: "Hot" is now 35 degrees or more. Which line do you change? Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?


## 5. The temperature can be a number with a decimal, for example `29.5`. Which word does your page show for `29.5`? Is it right?
