# Rectangle Area: my answers

## 1. Before the extra rule: for the call with width 6 and height 4, write the value of each parameter during the call, the value that the function returns, and the variable that keeps it.


## 2. After the extra rule: which perimeter does the page show for 6 by 4, 5 by 3 and 0 by 4? Write the line after `return` in your perimeter function.


## 3. A classmate wrote the perimeter function like this. For 6 by 4, it returns `16`, not `20`. Why? What do you change?

```php
function calculate_rectangle_perimeter($width, $height)
{
    return 2 * $width + $height;
}
```


## 4. The area of 0 by 4 is 0, but the perimeter is not 0. Why does the 0 change one result to 0 and not the other?


## 5. A classmate wrote the area line in the page as `<p>Area: <?= calculate_rectangle_area(6, 4) ?></p>`. The page shows the right area. What goes wrong if someone changes `$width` to `5`?
