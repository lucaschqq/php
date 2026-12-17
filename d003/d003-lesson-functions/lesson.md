# Functions

The Saturday coding club now meets twice a week: on Saturday and on Wednesday. Each meeting
starts with a warm-up, and then the members practise. The club page shows the length of each
part, and the total length of the meeting, so that members know when it ends.

Each total is a calculation: the warm-up plus the practice. The page does the same calculation
for each meeting. And the club has already changed the rule once: last month, it added 5 minutes
to set up the room before each meeting. Someone had to find every total on the page and change
it.

In this lesson, you write the calculation once, as a **function**, and the page uses it for each
meeting. At the end, the page shows these totals:

| Meeting | Warm-up | Practice | Total |
| --- | ---: | ---: | ---: |
| Saturday | 15 minutes | 45 minutes | 60 minutes |
| Wednesday | 10 minutes | 30 minutes | 40 minutes |
| Open hour | 0 minutes | 50 minutes | 50 minutes |

The open hour has no warm-up. Its row tests the value 0. As before, you predict, then run, then
compare.

## Calculate with PHP

PHP calculates with these **operators**:

| Operator | Meaning | Example | Result |
| --- | --- | --- | ---: |
| `+` | add | `15 + 45` | `60` |
| `-` | subtract | `60 - 45` | `15` |
| `*` | multiply | `6 * 4` | `24` |
| `/` | divide | `7 / 2` | `3.5` |

As in mathematics, `*` and `/` are done before `+` and `-`: `2 + 3 * 4` is `14`. Parentheses
change the order: `(2 + 3) * 4` is `20`.

1. Copy the folder `d003-lesson-functions` to a place outside the lesson folder. This is your
   working folder for the lesson. It has `lesson.md`, this lesson as one Markdown file, and `answers.md`, with the questions that you
   answer at the end of the lesson.
2. Open the folder in VS Code.
3. In the folder, make a file with the name `index.php`.
4. Copy this code into `index.php`, and save it:

   ~~~php
   <?php

   $saturdayWarmup = 15;
   $saturdayPractice = 45;
   $saturdayTotal = $saturdayWarmup + $saturdayPractice;
   ?>
   <!doctype html>
   <html lang="en">
     <head>
       <meta charset="utf-8">
       <title>Meeting times</title>
     </head>
     <body>
       <h1>Meeting times</h1>

       <h2>Saturday</h2>
       <p>Warm-up: <?= $saturdayWarmup ?> minutes</p>
       <p>Practice: <?= $saturdayPractice ?> minutes</p>
       <p>Total: <?= $saturdayTotal ?> minutes</p>
     </body>
   </html>
   ~~~

5. Open the terminal in VS Code with `` Ctrl+` ``, and run `php -S localhost:8000`.
6. Open `http://localhost:8000` in your browser.

The page shows "Total: 60 minutes". PHP calculated `15 + 45` before it sent the page. The page
source shows only `60`.

## The same calculation twice

Now add Wednesday. Copy these lines into the PHP block, below the Saturday lines:

~~~php
$wednesdayWarmup = 10;
$wednesdayPractice = 30;
$wednesdayTotal = $wednesdayWarmup + $wednesdayPractice;
~~~

Then copy these lines into the body, below the Saturday paragraphs, and save:

~~~php
<h2>Wednesday</h2>
<p>Warm-up: <?= $wednesdayWarmup ?> minutes</p>
<p>Practice: <?= $wednesdayPractice ?> minutes</p>
<p>Total: <?= $wednesdayTotal ?> minutes</p>
~~~

The page shows "Total: 40 minutes" for Wednesday. It works, but the rule "warm-up plus practice"
is now written twice. With the setup time, the rule becomes "warm-up plus practice plus 5", and
you must change both lines in the same way. With five meetings, you change five lines, and one
of them is easy to miss.

## Write the calculation once

A **function** gives a calculation a name. Copy this function into the PHP block, right after
the `<?php` line:

~~~php
function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}
~~~

Then replace the two lines that calculate the totals with these two lines, and save:

~~~php
$saturdayTotal = calculate_total_minutes($saturdayWarmup, $saturdayPractice);
$wednesdayTotal = calculate_total_minutes($wednesdayWarmup, $wednesdayPractice);
~~~

The page shows the same totals as before: 60 and 40. The rule is now written once, in the
function.

The function has these parts:

- `function` starts the **declaration** of a function.
- `calculate_total_minutes` is its name. The words are joined with `_`, as the functions that
  come with PHP, for example `session_start()` in D005.
- `($warmupMinutes, $practiceMinutes)` are its two **parameters**: names for the values that the
  function gets.
- The **body** is between `{` and `}`. It is the code that runs.
- `return` ends the function, and sends the value after it back.

The declaration alone runs nothing. The body runs when a line **calls** the function:
`calculate_total_minutes($saturdayWarmup, $saturdayPractice)`. The values in the parentheses of
a call are its **arguments**.

The setup time is now a change to one line. You make it in "Predict a changed rule", after you
trace one call.

## Trace one call

Follow the Saturday call, step by step:

~~~php
$saturdayTotal = calculate_total_minutes($saturdayWarmup, $saturdayPractice);
~~~

1. PHP reads the arguments: `$saturdayWarmup` is `15`, and `$saturdayPractice` is `45`.
2. The first argument goes into the first parameter: `$warmupMinutes` is `15`. The second
   argument goes into the second parameter: `$practiceMinutes` is `45`.
3. The body runs: `$warmupMinutes + $practiceMinutes` is `15 + 45`, which is `60`.
4. `return` sends `60` back to the place of the call.
5. `=` gives `60` to `$saturdayTotal`.
6. `<?= $saturdayTotal ?>` writes `60` into the page.

![The call calculate_total_minutes($saturdayWarmup, $saturdayPractice) with the arguments 15 and 45. The arguments go into the parameters $warmupMinutes and $practiceMinutes. The body calculates 15 + 45, which is 60. return sends 60 back to the call, and $saturdayTotal gets 60.](assets/visuals/01-trace-of-a-call.png)

*The arguments go into the parameters in order. `return` sends the result back to the call.*

The parameters get the values of the arguments, not their names. Inside the function, the names
are `$warmupMinutes` and `$practiceMinutes`, for every meeting.

### Predict a call with numbers

An argument can also be a number, without a variable. Copy this line into the body of the page,
below the Wednesday paragraphs, and save:

~~~php
<p>Test: <?= calculate_total_minutes(20, 25) ?></p>
~~~

Before you reload, predict the values of `$warmupMinutes` and `$practiceMinutes` during this
call, and the number on the page.

<details>
<summary>Check your prediction</summary>

`$warmupMinutes` is `20` and `$practiceMinutes` is `25`. The function returns `45`, and the
page shows "Test: 45". A short echo can show the value of a call directly, without a variable.

</details>

Delete the `Test` line, and save.

### Predict a changed rule

The club adds 5 minutes to set up the room before each meeting. Change the line in the body of
the function to this line, and save:

~~~php
return $warmupMinutes + $practiceMinutes + 5;
~~~

Before you reload, predict both totals on the page.

<details>
<summary>Check your prediction</summary>

Saturday shows 65 minutes, and Wednesday shows 45 minutes. You changed one line, and both
totals changed, because both calls run the same body.

</details>

The club wants the page without the setup time, as in the table at the start of the lesson.
Change the line back to `return $warmupMinutes + $practiceMinutes;`, and save.

## The order of the arguments

For a total, the order of the two arguments does not change the result: `15 + 45` and `45 + 15`
are both 60. For most calculations, it does.

The club also wants to show how much of the meeting is left after the warm-up. Copy this
function into the PHP block, below the first function:

~~~php
function calculate_minutes_left($totalMinutes, $usedMinutes)
{
    return $totalMinutes - $usedMinutes;
}
~~~

Then copy this line into the body of the page, below the Saturday `Total` paragraph, and save:

~~~php
<p>After the warm-up: <?= calculate_minutes_left($saturdayTotal, $saturdayWarmup) ?> minutes</p>
~~~

The page shows "After the warm-up: 45 minutes". That is `60 - 15`.

### Predict swapped arguments

Swap the two arguments: `calculate_minutes_left($saturdayWarmup, $saturdayTotal)`. Save, and
predict the line before you reload.

<details>
<summary>Check your prediction</summary>

The page shows "After the warm-up: -45 minutes". PHP puts the first argument into the first
parameter, whatever its name is. Now `$totalMinutes` is `15` and `$usedMinutes` is `60`, and
`15 - 60` is `-45`. PHP gives no warning, because the code is valid. Only the result is wrong.

</details>

Swap the arguments back, and save.

## A returned value is not on the page

`return` and a short echo do different jobs. Delete the line
`<p>Total: <?= $saturdayTotal ?> minutes</p>` of Saturday, and save.

### Predict the missing total

Is the total still calculated? Is it still on the page?

<details>
<summary>Check your prediction</summary>

The total is still calculated: the call still runs, and `$saturdayTotal` is still `60`. The
"After the warm-up" line proves it, because it uses `$saturdayTotal` and still shows 45. But no
line writes the total into the page any more, so the page does not show it.

`return` sends a value back to the call. Only a short echo writes a value into the page.

</details>

Copy the line `<p>Total: <?= $saturdayTotal ?> minutes</p>` back to its place, above the "After
the warm-up" line, and save.

## Test the value 0

The open hour has no warm-up: its warm-up is 0 minutes. Copy these lines into the PHP block,
below the Wednesday lines:

~~~php
$openWarmup = 0;
$openPractice = 50;
$openTotal = calculate_total_minutes($openWarmup, $openPractice);
~~~

Then copy these lines into the body, below the Wednesday paragraphs:

~~~php
<h2>Open hour</h2>
<p>Warm-up: <?= $openWarmup ?> minutes</p>
<p>Practice: <?= $openPractice ?> minutes</p>
<p>Total: <?= $openTotal ?> minutes</p>
~~~

### Predict the open hour

Before you save and reload, predict the total of the open hour. Does the function need a
separate check for 0?

<details>
<summary>Check your prediction</summary>

The total is 50 minutes. `0 + 50` is `50`, so the same body works, with no separate check. For
other calculations, 0 matters more: a multiplication with 0 gives 0. You meet this in E04.

</details>

## What a function can see

The setup time of 5 minutes could be a variable, so that the page can show it too. A first try
puts the variable outside the function. Replace the PHP block at the top of `index.php` with this
block, and save:

~~~php
<?php

$setupMinutes = 5;

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $setupMinutes + $warmupMinutes + $practiceMinutes;
}

function calculate_minutes_left($totalMinutes, $usedMinutes)
{
    return $totalMinutes - $usedMinutes;
}

$saturdayWarmup = 15;
$saturdayPractice = 45;
$saturdayTotal = calculate_total_minutes($saturdayWarmup, $saturdayPractice);

$wednesdayWarmup = 10;
$wednesdayPractice = 30;
$wednesdayTotal = calculate_total_minutes($wednesdayWarmup, $wednesdayPractice);

$openWarmup = 0;
$openPractice = 50;
$openTotal = calculate_total_minutes($openWarmup, $openPractice);
?>
~~~

### Predict the setup time

Before you reload, predict the Saturday total. In JavaScript, a function can read the variables
around it. Is it the same in PHP?

<details>
<summary>Check your prediction</summary>

No. The page shows a warning above the heading, once for each call:

~~~text
Warning: Undefined variable $setupMinutes in /.../d003-lesson-functions/index.php on line 7
~~~

The totals are still 60, 40 and 50, without the 5. Inside a function, PHP sees only the
parameters and the variables that the body makes itself. `$setupMinutes` outside the function is
a different variable. For the body, `$setupMinutes` has no value, so PHP shows a warning and
calculates with nothing in its place.

</details>

A function gets the values that it needs as arguments. If the setup time must be a variable, it
is a third parameter, and each call passes it. For this page, the setup time is not needed:
replace the PHP block again, with the version in the next section.

## Put the page together

This is the whole page. It shows the three totals of the table at the start of the lesson, and
the time after the warm-up on Saturday. If your file is different, copy this code into
`index.php`, and save.

~~~php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

function calculate_minutes_left($totalMinutes, $usedMinutes)
{
    return $totalMinutes - $usedMinutes;
}

$saturdayWarmup = 15;
$saturdayPractice = 45;
$saturdayTotal = calculate_total_minutes($saturdayWarmup, $saturdayPractice);

$wednesdayWarmup = 10;
$wednesdayPractice = 30;
$wednesdayTotal = calculate_total_minutes($wednesdayWarmup, $wednesdayPractice);

$openWarmup = 0;
$openPractice = 50;
$openTotal = calculate_total_minutes($openWarmup, $openPractice);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Meeting times</title>
  </head>
  <body>
    <h1>Meeting times</h1>

    <h2>Saturday</h2>
    <p>Warm-up: <?= $saturdayWarmup ?> minutes</p>
    <p>Practice: <?= $saturdayPractice ?> minutes</p>
    <p>Total: <?= $saturdayTotal ?> minutes</p>
    <p>After the warm-up: <?= calculate_minutes_left($saturdayTotal, $saturdayWarmup) ?> minutes</p>

    <h2>Wednesday</h2>
    <p>Warm-up: <?= $wednesdayWarmup ?> minutes</p>
    <p>Practice: <?= $wednesdayPractice ?> minutes</p>
    <p>Total: <?= $wednesdayTotal ?> minutes</p>

    <h2>Open hour</h2>
    <p>Warm-up: <?= $openWarmup ?> minutes</p>
    <p>Practice: <?= $openPractice ?> minutes</p>
    <p>Total: <?= $openTotal ?> minutes</p>
  </body>
</html>
~~~

## Challenge: places left

In D002, the page showed the number of places left. A club member typed that number by hand. Now
a function calculates it from the size of the room and the number of members who signed up.

Rules:

- Write the function `calculate_places_left($capacity, $signedUp)`.
- It returns the number of free places: the capacity minus the members who signed up.
- The number of free places is never below 0. If more members signed up than the room holds, the
  function returns `0`.
- The function writes nothing into the page. The page shows the result of each call.

Copy these lines into the body of your page, and check the results:

~~~php
<p><?= calculate_places_left(12, 7) ?></p>
<p><?= calculate_places_left(12, 12) ?></p>
<p><?= calculate_places_left(12, 15) ?></p>
~~~

| Call | Result |
| --- | ---: |
| `calculate_places_left(12, 7)` | `5` |
| `calculate_places_left(12, 12)` | `0` |
| `calculate_places_left(12, 15)` | `0` |

<details>
<summary>Hint 1</summary>

The first two rows need only a subtraction. The last row needs a choice. Which condition is
`true` only when more members signed up than the room holds?

</details>

<details>
<summary>Hint 2</summary>

A function body can hold an `if` with braces, as JavaScript does:

~~~php
if ($a > $b) {
    // the code for this case
}
~~~

A `return` inside the `if` ends the function right there. The lines below it do not run.

</details>

## Use what you learned in the exercises

Do the two exercises of this lesson. The list of the exercises, and what you submit, are in
the exercises.

## When something goes wrong

### `Fatal error: Uncaught Error: Call to undefined function ...()`

The name in the call is not the name in the declaration. Compare them letter by letter, for
example `calculate_totl_minutes` and `calculate_total_minutes`. A fatal error stops the page:
PHP runs nothing after it.

### `Fatal error: Uncaught ArgumentCountError: Too few arguments to function ...(), 1 passed ... and exactly 2 expected`

The call passes fewer arguments than the function has parameters. Each parameter needs an
argument. Check the commas in the call.

### `Fatal error: Cannot redeclare function ...()`

The file declares the same function twice, often because the function was copied in a second
time. Delete one of the two declarations.

### The page shows `Total:  minutes`, with no number

The function returns nothing: the body calculates the value, but has no `return` in front of
it. A function without `return` gives no value, and the short echo writes nothing. Write
`return` in front of the calculation.

### `Warning: Undefined variable $...` inside a function

The body reads a variable from outside the function. A function sees only its parameters and the
variables that it makes itself. Pass the value as an argument. See "What a function can see".

### The result is wrong, but PHP shows no message

Check the order of the arguments in the call against the order of the parameters in the
declaration. See "Predict swapped arguments". Then check the calculation after `return`: `*`
and `/` are done before `+` and `-`.

## Explain what you learned

Each question uses code that is not in the lesson. Work out the answer first, then check it in
your working folder with the server.

Your working folder already has `answers.md`, with these questions. Write your answers in
the file:

````markdown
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
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What comes next

Next, do the two exercises (see the exercises).

So far, all the values were written in the PHP file. In D004, a value comes from the member: they
choose a workshop in a form, and PHP reads their choice from the **request**.

## References

The lesson gives you everything that you need for the exercises. To learn more about PHP, spend
some of your own time on this free video series:

- [PHP For Beginners](https://laracasts.com/series/php-for-beginners-2023-edition): a free video
  series by Jeffrey Way on Laracasts. It starts from your first PHP file and goes far beyond this
  module.

Use the PHP manual as your reference:

- [The PHP manual](https://www.php.net/manual/en/): the documentation of PHP. Its section on
  functions explains parameters, arguments and `return`, and the section on variable scope
  explains what a function can see.
