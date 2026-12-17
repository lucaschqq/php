# Conditions and loops

In D001, you built the event page of the Saturday coding club. Each value was in a variable, and
PHP wrote it into the page. The page always had the same parts.

Now the club wants two more things on the page:

- **How many places are left.** The room has a few seats, and members want to know if they can
  still come. When no place is left, the page must say that the meeting is full.
- **The programme of the day:** the list of sessions, for example a warm-up quiz, a talk and pair
  programming. The list is different each week. Before the club plans it, the page must say that
  the programme is not ready yet.

So the page must change its HTML, not only its values. At the end of this lesson, it gives these
results:

| Places left | Sessions | What the page shows |
| --- | --- | --- |
| 5 | 3 sessions | "5 places left." and a list of 3 sessions |
| 2 | 3 sessions | "Only a few places left." and a list of 3 sessions |
| 0 | 3 sessions | "This meeting is full." and a list of 3 sessions |
| 5 | no sessions | "5 places left." and "The programme is not ready yet.", with no list |

To get there, you need two new ideas: a **condition**, which chooses one block of HTML, and a
**loop**, which repeats one block of HTML for each value in a list. As before, you predict, then
run, then compare.

## Run the page

1. Copy the folder `d002-lesson-conditions-and-loops` to a place outside the lesson folder. This is your
   working folder for the lesson. It has `lesson.md`, this lesson as one Markdown file, and `answers.md`, with the questions that you
   answer at the end of the lesson.
2. Open the folder in VS Code.
3. In the folder, make a file with the name `index.php`.
4. Copy this code into `index.php`, and save it:

   ~~~php
   <?php

   $isFull = false;
   ?>
   <!doctype html>
   <html lang="en">
     <head>
       <meta charset="utf-8">
       <title>Saturday coding club</title>
     </head>
     <body>
       <h1>Saturday coding club</h1>

       <?php if ($isFull): ?>
         <p>This meeting is full.</p>
       <?php else: ?>
         <p>Places are available.</p>
       <?php endif; ?>
     </body>
   </html>
   ~~~

5. Open the terminal in VS Code with `` Ctrl+` ``, and run `php -S localhost:8000`.
6. Open `http://localhost:8000` in your browser.

The page shows the heading and "Places are available."

## Choose one of two blocks

The page has two paragraphs in the code, but the browser shows only one. The part around them
chooses.

`false` is a **boolean** value. A boolean has only two values: `true` and `false`. It answers a
yes-or-no question, here "Is the meeting full?"

The choice has four lines of PHP, each one in its own `<?php ... ?>` tags:

- `<?php if ($isFull): ?>` starts the choice. If `$isFull` is `true`, PHP sends the HTML below
  this line.
- `<?php else: ?>` starts the other block. PHP sends it when `$isFull` is `false`.
- `<?php endif; ?>` ends the choice. The HTML after it is sent in both cases.

The colon `:` after `if (...)` and after `else` starts a block, and `endif;` ends it. This form
keeps the HTML blocks as plain HTML between the PHP lines. You can also write `if` with braces
`{ }`, as in JavaScript. You see that form in D003 and D004, in PHP code with no HTML in it.

### Predict a full meeting

Change `$isFull` to `true`, and save. Before you reload, predict: which paragraph does the page
show? Is the other paragraph in the page source?

<details>
<summary>Check your prediction</summary>

The page shows "This meeting is full." The page source has only this paragraph:

```html
<p>This meeting is full.</p>
```

The `else` block is not in the page source at all. PHP did not send it. The browser cannot show
or hide it, because the browser never got it.

</details>

Change `$isFull` back to `false`, and save.

## Ask a question with a comparison

Who sets `$isFull`? Today, a club member must remember to change it from `false` to `true`
when the last place is taken. If they forget, the page says that places are available, and
members come to a full room.

The page can work it out. Keep the number of places left in a variable, and ask a question about
it. Replace the PHP block at the top of `index.php` with this block, and save:

~~~php
<?php

$placesLeft = 5;
$isFull = $placesLeft === 0;
?>
~~~

`===` compares two values. `$placesLeft === 0` asks "Is `$placesLeft` exactly 0?" The answer is
a boolean: `false` here, because `$placesLeft` is 5. Then `=` gives that answer to `$isFull`.

These two signs look alike and do different jobs:

- `=` gives a value to a variable: `$placesLeft = 5;`
- `===` asks if two values are the same, and gives `true` or `false`: `$placesLeft === 0`

### Predict the last place

Change `$placesLeft` to `0`, and save. Before you reload, predict the value of `$isFull`, and the
paragraph on the page.

<details>
<summary>Check your prediction</summary>

`$placesLeft === 0` is now `true`, so `$isFull` is `true`, and the page shows "This meeting is
full." Nobody had to change `$isFull` by hand.

</details>

Change `$placesLeft` back to `5`, and save.

`===` also checks the kind of value. `0 === '0'` is `false`, because `0` is a number and `'0'` is
a string. This matters in D004, where a form sends every value as a string.

The variable `$isFull` is not needed any more: the condition can ask the question itself. Replace
the PHP block with this block:

~~~php
<?php

$placesLeft = 5;
?>
~~~

Then replace the line `<?php if ($isFull): ?>` with this line, and save:

~~~php
<?php if ($placesLeft === 0): ?>
~~~

The page works as before. The condition of an `if` can be any expression that gives `true` or
`false`.

## More than two choices

The club wants a third message. When only 1, 2 or 3 places are left, the page must say "Only a
few places left.", so that members sign up quickly. Two blocks are not enough.

`elseif` adds another condition, and `<=` asks "is it less than or equal to?" Replace the whole
choice, from `<?php if` to `<?php endif; ?>`, with this code:

~~~php
<?php if ($placesLeft === 0): ?>
  <p>This meeting is full.</p>
<?php elseif ($placesLeft <= 3): ?>
  <p>Only a few places left.</p>
<?php else: ?>
  <p><?= $placesLeft ?> places left.</p>
<?php endif; ?>
~~~

PHP checks the conditions from the top. It sends the block of the **first** condition that is
`true`, and skips the rest. If no condition is `true`, it sends the `else` block.

The comparisons for numbers are:

| Code | Question | Example that gives `true` |
| --- | --- | --- |
| `$a < $b` | Is `$a` less than `$b`? | `2 < 3` |
| `$a <= $b` | Is `$a` less than or equal to `$b`? | `3 <= 3` |
| `$a > $b` | Is `$a` greater than `$b`? | `4 > 3` |
| `$a >= $b` | Is `$a` greater than or equal to `$b`? | `3 >= 3` |

![Three traces of the choice for placesLeft 5, 3 and 0. For 5, placesLeft === 0 is false, placesLeft <= 3 is false, and the else block shows 5 places left. For 3, the first check is false and the second is true: Only a few places left. For 0, the first check is true, and the second check is not checked: This meeting is full.](assets/visuals/01-first-true-condition.png)

*PHP sends the block of the first true condition. The checks below it do not run.*

### Predict the boundary values

Before you test, predict the message for each value of `$placesLeft`: `4`, `3`, `1` and `0`. Then
test each value: change it, save, and reload.

<details>
<summary>Check your prediction</summary>

| `$placesLeft` | Message |
| --- | --- |
| 4 | 4 places left. |
| 3 | Only a few places left. |
| 1 | Only a few places left. |
| 0 | This meeting is full. |

3 is the boundary: `3 <= 3` is `true`. With `<` in place of `<=`, 3 would show "3 places left."

For 0, both `0 === 0` and `0 <= 3` are `true`. The page shows "This meeting is full.", because
that check comes first. If the two checks swapped places, 0 would show "Only a few places
left.", and the full message would never show.

</details>

Change `$placesLeft` back to `5`, and save.

## A list of sessions

Now the programme. This week, the club has three sessions: a warm-up quiz, arrays and loops, and
pair programming. With what you know, you need one variable for each session:

~~~php
$firstSession = 'Warm-up quiz';
$secondSession = 'Arrays and loops';
$thirdSession = 'Pair programming';
~~~

Next week, the club has four sessions, and you need a fourth variable and a fourth line of HTML.
The week after, it has two.

An **array** keeps a list of values in one variable. Replace the PHP block at the top of
`index.php` with this block:

~~~php
<?php

$placesLeft = 5;
$sessions = [
    'Warm-up quiz',
    'Arrays and loops',
    'Pair programming',
];
?>
~~~

The values go between `[` and `]`, with a comma after each one. The comma after the last value
is allowed, and it makes it easy to add a value on a new line.

PHP gives each value a number, its **key**. The first key is `0`, not `1`:

| Key | Value |
| ---: | --- |
| `0` | `'Warm-up quiz'` |
| `1` | `'Arrays and loops'` |
| `2` | `'Pair programming'` |

`$sessions[1]` reads the value with the key `1`. Copy these lines into the body, below the choice,
and save:

~~~php
<h2>Programme</h2>
<p>First: <?= $sessions[0] ?></p>
<p>Next: <?= $sessions[1] ?></p>
~~~

The page shows "First: Warm-up quiz" and "Next: Arrays and loops".

### Predict a key past the end

Change `$sessions[1]` to `$sessions[3]`, and save. Before you reload, predict what the `Next`
line shows.

<details>
<summary>Check your prediction</summary>

The array has the keys 0, 1 and 2. Key 3 does not exist, so PHP shows a warning in the line:

~~~text
Warning: Undefined array key 3 in /.../d002-lesson-conditions-and-loops/index.php on line 29
~~~

The line number is the line of the `Next` paragraph in your file. The terminal shows the same
warning. The last session has the key 2, not 3, because the keys start at 0.

</details>

Delete the two lines `<p>First: ...</p>` and `<p>Next: ...</p>`, and save. Keep the `<h2>`.

## Do the same HTML for each session

Each session needs the same HTML, an `<li>`, with a different value. A **loop** writes this HTML
once in the code, and PHP repeats it for each value of the array. Copy this code below the `<h2>`,
and save:

~~~php
<ul>
  <?php foreach ($sessions as $session): ?>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
~~~

`foreach ($sessions as $session):` means "for each value in `$sessions`, call the value
`$session`, and send the HTML below". `endforeach;` ends the block that repeats.

PHP runs the block once for each value. Each run is called an **iteration**:

- In the first iteration, `$session` is `'Warm-up quiz'`. PHP sends `<li>Warm-up quiz</li>`.
- In the second iteration, `$session` is `'Arrays and loops'`. PHP sends
  `<li>Arrays and loops</li>`.
- In the third iteration, `$session` is `'Pair programming'`. PHP sends
  `<li>Pair programming</li>`.

Then the array has no more values, and PHP goes on after `endforeach;`. The page source has three
`<li>` lines, from one line of code.

![The array sessions with three values. An arrow goes from each value into the loop variable session, one iteration at a time. The loop block <li><?= $session ?></li> sends three list items: Warm-up quiz, Arrays and loops, Pair programming. An arrow goes from the end of the block back to its start.](assets/visuals/02-one-li-for-each-value.png)

*One `<li>` in the code becomes one `<li>` for each value of the array.*

The names are your choice. A plural for the array and the singular for one value, `$sessions` and
`$session`, make the code easy to read.

### Predict an added session

Add the value `'Show and tell'` at the end of the array, on a new line, and save. Before you
reload, predict: which key does the new value get? How many `<li>` does the page source have?
Did you change the loop?

<details>
<summary>Check your prediction</summary>

The new value gets the key `3`. The loop runs four times, and the page source has four `<li>`.
The last one is:

```html
<li>Show and tell</li>
```

You did not change the loop. It repeats once for each value, however many values the array has.

</details>

Delete `'Show and tell'` from the array, and save.

## An empty programme

Before the club plans the sessions, the array has no values. `[]` is an **empty array**.

### Predict the empty programme

Change the array to `$sessions = [];`, and save. Before you reload, predict: how many times does
the loop run? What does the page show below "Programme"? What does the page source show there?

<details>
<summary>Check your prediction</summary>

The loop runs zero times, so it sends no `<li>`. The page shows nothing below "Programme". But the
page source still has the list, with nothing in it:

```html
<ul>
</ul>
```

The `<ul>` lines are outside the loop, so PHP sends them in every case. A member sees an empty
space and does not know why.

</details>

The page needs a message for this case, and no empty list. That is a choice between two blocks:
the message, or the whole list. You can ask if the array is empty with `$sessions === []`.

Replace the `<ul>` and everything in it with this code, and save:

~~~php
<?php if ($sessions === []): ?>
  <p>The programme is not ready yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($sessions as $session): ?>
      <li><?= $session ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
~~~

The whole list, from `<ul>` to `</ul>`, is inside the `else` block. The loop is inside the list.
Each part is inside the part around it, as HTML elements are inside each other.

![Two cases side by side. With three sessions, sessions === [] is false: the else block sends the ul with three li. With an empty array, sessions === [] is true: the page shows The programme is not ready yet, and the else block with the ul and the loop is not sent.](assets/visuals/03-message-or-list.png)

*The condition chooses the message or the whole list. With an empty array, no `<ul>` is sent.*

### Predict both cases

Predict the page and the page source for `$sessions = [];`. Then put the three sessions back into
the array, and predict again. Check both.

<details>
<summary>Check your prediction</summary>

With `[]`, the page shows "The programme is not ready yet.", and the page source has no `<ul>`.

With the three sessions, `$sessions === []` is `false`. The page shows the list of three sessions,
and no message.

</details>

## Put the page together

This is the whole page. It gives the four results in the table at the start of the lesson. If
your file is different, copy this code into `index.php`, and save.

~~~php
<?php

$placesLeft = 5;
$sessions = [
    'Warm-up quiz',
    'Arrays and loops',
    'Pair programming',
];
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Saturday coding club</title>
  </head>
  <body>
    <h1>Saturday coding club</h1>

    <?php if ($placesLeft === 0): ?>
      <p>This meeting is full.</p>
    <?php elseif ($placesLeft <= 3): ?>
      <p>Only a few places left.</p>
    <?php else: ?>
      <p><?= $placesLeft ?> places left.</p>
    <?php endif; ?>

    <h2>Programme</h2>
    <?php if ($sessions === []): ?>
      <p>The programme is not ready yet.</p>
    <?php else: ?>
      <ul>
        <?php foreach ($sessions as $session): ?>
          <li><?= $session ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </body>
</html>
~~~

### Predict and check

Test the four rows of the table at the start of the lesson: change `$placesLeft` and
`$sessions`, save, and reload for each row. Predict each page first.

When you are done, set `$placesLeft` back to `5` and the three sessions back into the array.

## Challenge: mark the lunch break

The club adds a lunch break to the programme. It is in the array, as a session:

~~~php
$sessions = [
    'Warm-up quiz',
    'Arrays and loops',
    'Lunch break',
    'Pair programming',
];
~~~

The break is not a lesson, so the page must show it in italics, with `<em>`. The other sessions
stay as they are.

Rules:

- The array is exactly the array above. Do not add a second array.
- The list has one `<li>` for each value, in the same order.
- The `<li>` of `'Lunch break'` has the text in an `<em>`. The other `<li>` have no `<em>`.
- If the club removes the break from the array, no `<li>` has an `<em>`, and you change nothing
  else.

When you are done, the page source of the list shows these four items (with the spaces in front
of them and the empty lines that your file has):

```html
<li>Warm-up quiz</li>
<li>Arrays and loops</li>
<li><em>Lunch break</em></li>
<li>Pair programming</li>
```

<details>
<summary>Hint 1</summary>

Each iteration must make a choice: an `<li>` with `<em>`, or an `<li>` without. Which question
about `$session` gives `true` only for the break?

</details>

<details>
<summary>Hint 2</summary>

A choice can be inside a loop, as the loop is inside a choice in "An empty programme". Each
iteration then runs the choice again, with its own value of `$session`.

</details>

## Use what you learned in the exercises

Do the two exercises of this lesson. The list of the exercises, and what you submit, are in
the exercises.

## When something goes wrong

### `Parse error: syntax error, unexpected end of file`

A block has no end. Each `<?php if (...): ?>` needs its `<?php endif; ?>`, and each
`<?php foreach (...): ?>` needs its `<?php endforeach; ?>`. PHP reads to the end of the file and
finds no end, so the message names the last line of the file. Count the starts and the ends.

### The wrong message shows, or always the same message

Check each condition with a value from the table: which one is `true` first? If the full message
never shows, check the order: the check for 0 must come before `<= 3`. Also check that the
condition uses `===`, not `=`. `if ($placesLeft = 0)` gives `$placesLeft` the value 0, and the
page shows "0 places left." for every value.

### `Warning: Undefined array key 3`

The code reads a key that the array does not have. The keys start at 0, so an array with three
values has the keys 0, 1 and 2. See "Predict a key past the end".

### `Warning: Array to string conversion`, and each `<li>` shows `Array`

The short echo in the loop reads the array, `$sessions`, in place of the value of one iteration,
`$session`. Check the `s`.

### An empty list in the page source

The `<ul>` is outside the `else` block, so PHP sends it also when the array is empty. Move the
whole list, from `<ul>` to `</ul>`, into the `else` block. See "An empty programme".

### The page shows nothing at all, or only part of it

Look at the terminal. A parse error stops the whole page, and the message names the line. Also
check that the server runs in your working folder.

## Explain what you learned

Each question uses code that is not in the lesson. Work out the answer first, then check it in
your working folder with the server.

Your working folder already has `answers.md`, with these questions. Write your answers in
the file:

````markdown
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
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What comes next

Next, do the two exercises (see the exercises).

In D003, the club page calculates: the total length of the programme, from the length of each
session. You write the calculation once, as a **function**, and use it many times.

## References

The lesson gives you everything that you need for the exercises. To learn more about PHP, spend
some of your own time on this free video series:

- [PHP For Beginners](https://laracasts.com/series/php-for-beginners-2023-edition): a free video
  series by Jeffrey Way on Laracasts. It starts from your first PHP file and goes far beyond this
  module.

Use the PHP manual as your reference:

- [The PHP manual](https://www.php.net/manual/en/): the documentation of PHP. When you want to
  know exactly what a control structure such as `if` or `foreach`, or an operator such as `===`,
  does, look it up here.
