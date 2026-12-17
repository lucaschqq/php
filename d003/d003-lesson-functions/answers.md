# Functions: my answers

One to three sentences for each answer is enough.

## 1. What does this page show? Write the values of `$minutes` and `$breaks` during the call, and the line on the page.

```php
<?php

function calculate_break_minutes($minutes, $breaks)
{
    return $minutes * $breaks;
}

$total = calculate_break_minutes(10, 3);
?>
<p>Breaks: <?= $total ?> minutes</p>
```


## 2. A classmate wrote this function. The page shows `Total: 30 minutes` in place of `Total: 60 minutes`. Why? What do you change?

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $warmupMinutes;
}

$saturdayTotal = calculate_total_minutes(15, 45);
?>
<p>Total: <?= $saturdayTotal ?> minutes</p>
```


## 3. A classmate wants to calculate the average length of two sessions. The function returns `67.5` for the sessions 40 and 55. Is that right? What does the function calculate? What do you change?

```php
function calculate_average_minutes($first, $second)
{
    return $first + $second / 2;
}
```


## 4. This page shows a warning in place of the total, but the function calculates the right value. Why? Find two ways to fix it.

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

calculate_total_minutes(15, 45);
?>
<p>Total: <?= $total ?> minutes</p>
```


## 5. The open hour has 0 minutes of warm-up. Why does `calculate_total_minutes(0, 50)` give a total that makes sense, but `calculate_minutes_left(0, 50)` does not? What do the two numbers mean in each call?
