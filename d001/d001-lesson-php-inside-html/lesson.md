# PHP inside HTML

The Saturday coding club is a study club at the college. Every week, it puts its next meeting on
a small web page. The page shows the title of the meeting twice: in the browser tab and in the
heading. Below the heading, it shows the topic and the length of the meeting.

Every Friday, a club member edits the HTML for the next meeting. Last week, they changed the
heading and forgot the tab. The heading said "Friday study plan", and the tab still said
"Saturday coding club".

The problem is that one value, the title, is written in two places. In this lesson, you write
each value once, and PHP puts it into every place on the page that needs it. At the end, your
page shows this:

| Place on the page | What it shows |
| --- | --- |
| Browser tab | Friday study plan |
| Heading | Friday study plan |
| Topic | Topic: PHP inside HTML |
| Length | Length: 60 minutes |

PHP is a programming language that runs on a web server. A web server is a program that sends
pages to the browser. You run one on your own computer in this lesson. As in FEW 1.2, you first
**predict** what the code does, then **run** it, then **compare** the result with your
prediction.

## Install PHP

The club page will be a PHP file. To run a PHP file, your computer needs the PHP program, and
Windows and macOS do not come with it. Install it once, before you write any PHP. Do this part in
class if you can, so that your instructor can help with a problem.

You install PHP with a **package manager**: a program that installs other programs with one
command. Developers install most of their tools this way, for example Git, Node and databases.
Windows comes with the package manager winget. On macOS, you first install the package manager
Homebrew.

Close VS Code before you start, if it is open. VS Code learns where programs are installed only
when it starts, so it cannot find PHP until you open it again.

### Windows: install PHP with winget

1. Press the Windows key, type `PowerShell`, and press Enter.
2. Run this command:

   ~~~text
   winget install PHP.PHP.8.6
   ~~~

3. If winget asks whether you agree to the source agreements, type `Y` and press Enter.
4. If Windows asks whether the app can make changes to your device, click "Yes". winget also
   installs the Microsoft Visual C++ runtime, a set of files that PHP needs on Windows.
5. Wait until winget says that the installation is finished, then close PowerShell.

### macOS: install Homebrew, then PHP

If you already have Homebrew, skip to step 4.

1. Press `Cmd+Space`, type `Terminal`, and press Enter.
2. Install Homebrew. Copy this command from [the Homebrew website](https://brew.sh), and run it:

   ~~~text
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   ~~~

   It asks for the password of your Mac. The terminal shows nothing while you type it: type it,
   and press Enter. When it asks you to press RETURN, press Enter. The installation can take
   several minutes.
3. At the end, the output has a part "Next steps" with commands that add Homebrew to your
   terminal. Copy each command, and run it. On most Macs, they look like this:

   ~~~text
   echo >> /Users/sam/.zprofile
   echo 'eval "$(/opt/homebrew/bin/brew shellenv zsh)"' >> /Users/sam/.zprofile
   eval "$(/opt/homebrew/bin/brew shellenv zsh)"
   ~~~

   Copy them from your own terminal, not from this page: they hold your user name.
4. Install PHP. Run this command:

   ~~~text
   brew install php
   ~~~

5. When it finishes, close the terminal.

### Check the version

1. Open VS Code.
2. Open the terminal in VS Code with `` Ctrl+` ``.
3. Run this command:

   ~~~text
   php --version
   ~~~

   The first line of the output starts with `PHP 8.6`, for example:

   ~~~text
   PHP 8.6.0 (cli) (built: Nov 17 2026 14:21:54) (NTS)
   ~~~

   The text after `PHP 8.6.0` is different on Windows.

If a command gives an error, or the version is not 8.6, read the problems in
the section "When something goes wrong".

## Run your first PHP page

A PHP file can hold plain HTML. Start with the club page as it is today, with no PHP in it.

1. Copy the folder `d001-lesson-php-inside-html` to a place outside the lesson folder. This is your
   working folder for the lesson. It has `lesson.md`, this lesson as one Markdown file, and `answers.md`, with the questions that you
   answer at the end of the lesson.
2. Open the folder in VS Code.
3. In the folder, make a file with the name `index.php`.
4. Copy this code into `index.php`, and save it:

   ~~~php
   <!doctype html>
   <html lang="en">
     <head>
       <meta charset="utf-8">
       <title>Saturday coding club</title>
     </head>
     <body>
       <h1>Saturday coding club</h1>
       <p>Topic: PHP inside HTML</p>
       <p>Length: 45 minutes</p>
     </body>
   </html>
   ~~~

5. Open the terminal in VS Code with `` Ctrl+` ``.
6. Start the web server. Run this command:

   ~~~text
   php -S localhost:8000
   ~~~

   ~~~text
   [Sat Dec 12 16:20:05 2026] PHP 8.6.0 Development Server (http://localhost:8000) started
   ~~~

7. Open `http://localhost:8000` in your browser.

The browser shows the club page. Look at the terminal again. It now has a few new lines, and one
of them looks like this:

~~~text
[Sat Dec 12 16:20:09 2026] [::1]:51860 [200]: GET /
~~~

This line is the browser's **request**: the browser asked the server for the page `/`, and the
server answered with the code `200`, which means "OK". For `/`, the server sends `index.php`.
The date, the time and the number after `[::1]:` are different on your computer.

You may also see `[200]: GET /favicon.ico`. The browser asks every website for a small icon for
the tab. Your folder has no icon file, so the server sends `index.php` again in its place, and
the browser does not use it. You can ignore this line.

Keep the server running for the whole lesson. It stops when you press `Ctrl+C` in the terminal,
or when you close the terminal.

## Keep a value in one place

The title "Saturday coding club" is written twice in `index.php`. To change it, you must find
and change both copies.

PHP can keep the title in one place. Delete everything in `index.php`, and copy this code into
it:

~~~php
<?php

$pageTitle = 'Saturday coding club';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
  </head>
  <body>
    <h1><?= $pageTitle ?></h1>
    <p>Topic: PHP inside HTML</p>
    <p>Length: 45 minutes</p>
  </body>
</html>
~~~

### Predict the page

The title is no longer written in the `<title>` and the `<h1>`. What do the browser tab and the
heading show now? Write down your prediction. Then save the file, and reload the page in the
browser.

<details>
<summary>Check your prediction</summary>

The page looks exactly as before: "Saturday coding club" in the tab and in the heading. The text
now comes from one place, the line `$pageTitle = 'Saturday coding club';`.

</details>

The page looks the same, but the code is different. The next two sections explain the new parts.

## Read the PHP block

The new code starts with a PHP block:

~~~php
<?php

$pageTitle = 'Saturday coding club';
?>
~~~

- `<?php` starts PHP code. `?>` ends it. Everything outside these two tags is plain HTML, and
  the server sends it as it is.
- `$pageTitle` is a **variable**: a name for a value. In PHP, every variable name starts with
  `$`.
- `=` gives the variable a value. After this line runs, `$pageTitle` holds the text
  `'Saturday coding club'`. This is called **assignment**, as in JavaScript.
- Text in quotes, like `'Saturday coding club'`, is a **string**. The quotes are not part of the
  text. They show where the text starts and ends.
- `;` ends the statement, as in JavaScript. In PHP, the `;` is required: PHP does not add a
  missing `;` for you, as JavaScript does.

![The assignment $pageTitle = 'Saturday coding club'; split into its parts: the variable name $pageTitle, the = sign, the string value 'Saturday coding club', and the semicolon that ends the statement.](assets/visuals/01-parts-of-an-assignment.png)

*The variable name on the left gets the value on the right.*

A number has no quotes. Copy this line into the PHP block, below the `$pageTitle` line, and save:

~~~php
$durationMinutes = 45;
~~~

`45` is a number, and `'45'` would be a string. On this page, both look the same, because the
page shows them as text. In D003, the difference matters, because you calculate with numbers.

Variable names are case-sensitive: `$pageTitle` and `$pagetitle` are two different names. You
see what happens when you mix them up in the section "Mistakes that PHP reports".

## Write a value into the HTML

Two lines of the HTML read the variable:

~~~php
<title><?= $pageTitle ?></title>
<h1><?= $pageTitle ?></h1>
~~~

`<?= $pageTitle ?>` is a **short echo**. It writes the value of `$pageTitle` into the page, at
the exact place where the short echo is. It does the same as `<?php echo $pageTitle; ?>`, a
longer form that you see in older code. This course uses the short echo. A short echo needs no
`;`, because `?>` also ends the statement.

The text around a short echo stays plain HTML. Replace the `Length` line with this line, and
save:

~~~php
<p>Length: <?= $durationMinutes ?> minutes</p>
~~~

"Length: " and " minutes" are plain HTML. Only the number comes from PHP.

### Predict a longer meeting

Change `$durationMinutes` from `45` to `60`, and save. Before you reload, write down the whole
`Length` line that the page will show.

<details>
<summary>Check your prediction</summary>

The page shows `Length: 60 minutes`. PHP writes `60` between "Length: " and " minutes". The words
around it do not change.

</details>

Keep `60`. The page in the table at the start of the lesson has a length of 60 minutes.

## One value in two places

This is the reason for the variable. The tab and the heading both read `$pageTitle`, so one
change reaches both places.

![The variable $pageTitle holds 'Friday study plan'. Two arrows go from it to the browser tab and to the h1 heading, and both show Friday study plan.](assets/visuals/02-one-value-two-places.png)

*Both short echoes read the same variable, so both places show its value.*

Now add the topic to the PHP block. Copy this line into the PHP block, below the
`$durationMinutes` line:

~~~php
$topic = 'PHP inside HTML';
~~~

Then replace the `Topic` line of the HTML with this line, and save:

~~~php
<p>Topic: <?= $topic ?></p>
~~~

### Predict a new title

Change the value of `$pageTitle` to `'Friday study plan'`, and save. Before you reload, predict
what each place shows:

| Place on the page | Before | Your prediction |
| --- | --- | --- |
| Browser tab | Saturday coding club | |
| Heading | Saturday coding club | |
| Topic | Topic: PHP inside HTML | |

<details>
<summary>Check your prediction</summary>

The tab and the heading both show "Friday study plan", because both read `$pageTitle`. The topic
still shows "Topic: PHP inside HTML", because it reads a different variable, `$topic`.

</details>

Your page now matches the table at the start of the lesson. This is the whole file:

~~~php
<?php

$pageTitle = 'Friday study plan';
$durationMinutes = 60;
$topic = 'PHP inside HTML';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
  </head>
  <body>
    <h1><?= $pageTitle ?></h1>
    <p>Topic: <?= $topic ?></p>
    <p>Length: <?= $durationMinutes ?> minutes</p>
  </body>
</html>
~~~

If your file is different, copy this code into `index.php`, and save.

## What the browser receives

Where does PHP run: in the browser, or in the server? You can find out from what the browser
receives.

### Predict the page source

In the browser, right-click the page and select **View Page Source**. (In Safari, turn on
**Show features for web developers** in **Settings**, **Advanced** first. Then right-click and
select **Show Page Source**.)

Before you look, predict: does the source show `<?= $pageTitle ?>`, or the text
"Friday study plan", or both?

<details>
<summary>Check your prediction</summary>

The source shows only the text:

```html
<title>Friday study plan</title>
```

and

```html
<h1>Friday study plan</h1>
```

It has no `<?php`, no `$pageTitle` and no `<?=`. The browser never sees the PHP code.

</details>

Here is what happens when you reload the page:

1. The browser sends a request for `/` to the server at `localhost:8000`.
2. The server runs `index.php`. Each short echo writes the current value of its variable into the
   HTML.
3. The server sends the finished HTML back to the browser. This is the **response**.
4. The browser shows the HTML. It does not know that PHP made it.

![The browser sends the request GET / to the server. The server runs index.php, which turns <h1><?= $pageTitle ?></h1> into <h1>Friday study plan</h1>. The server sends this HTML back to the browser, and the browser shows the heading Friday study plan.](assets/visuals/03-request-and-response.png)

*PHP runs on the server, before the browser gets the page. The browser gets only HTML.*

This is why you must open the page through the server, at `http://localhost:8000`. If you
double-click `index.php` in your file manager, the browser opens the file without a server.
Nothing runs the PHP, so the browser shows the PHP code as text, or downloads the file.

Each reload is a new request, and the server runs `index.php` again from the first line. That is
why a saved change shows after a reload: the server reads the file again each time.

## Mistakes that PHP reports

When PHP finds a mistake, it writes a message into the page and into the terminal. Each message
names the file and the line.

### Predict a misspelled name

Change the heading line to this line, with a small `t` in `$pagetitle`, and save:

~~~php
<h1><?= $pagetitle ?></h1>
~~~

Predict: what does the heading show after the reload? Does the tab change?

<details>
<summary>Check your prediction</summary>

The heading shows a warning in place of the title:

~~~text
Warning: Undefined variable $pagetitle in /.../d001-lesson-php-inside-html/index.php on line 14
~~~

The terminal shows the same warning, with `PHP` in front of it. The part `/.../` is the path to
your working folder, and it is different on your computer. The tab still shows "Friday study
plan", because the `<title>` line still reads `$pageTitle` with a capital `T`.

`$pagetitle` is a different name, and no line gives it a value. "Undefined" means that the
variable has no value. PHP shows a warning and goes on with the rest of the page.

</details>

Change `$pagetitle` back to `$pageTitle`, and save.

### Predict a missing semicolon

Delete the `;` at the end of the line `$pageTitle = 'Friday study plan';`, and save. Before you
reload, predict: does the page still show the parts without a mistake?

<details>
<summary>Check your prediction</summary>

No. The whole page is gone, and the browser shows only this message:

~~~text
Parse error: syntax error, unexpected variable "$durationMinutes" in /.../d001-lesson-php-inside-html/index.php on line 4
~~~

A **parse error** means that PHP cannot read the file, so it runs nothing. A warning is
different: PHP runs the rest of the page.

The message names line 4, not line 3, where the `;` is missing. Without the `;`, PHP thinks
that the statement goes on to the next line. It reads `$durationMinutes` on line 4, and a
variable cannot come right after `'Friday study plan'`. So when a parse error names a line,
look at that line and at the line above it.

</details>

Put the `;` back, and save. Reload, and check that the page works again.

## Challenge: the contact link

The club wants a contact link at the bottom of the page. The email address must be written once,
in a variable, and appear in two places.

Rules:

- Add the variable `$contactEmail` with the value `'club@example.com'`.
- Add a paragraph with a link below the `Length` paragraph. The link text is the email address.
  A click on the link opens an email to that address.
- The email address is written only once in `index.php`.

When you are done, the page source shows exactly this line (with the spaces in front of it that
your file has):

```html
<p>Contact: <a href="mailto:club@example.com">club@example.com</a></p>
```

Then change the value of `$contactEmail` to `'saturday@example.com'`. The link text and the
address of the link must both change.

<details>
<summary>Hint 1</summary>

A link that opens an email has an `href` that starts with `mailto:`, for example
`<a href="mailto:sam@example.com">`. You know this from FEW 1.1.

</details>

<details>
<summary>Hint 2</summary>

A short echo works anywhere in the HTML, also inside the quotes of an attribute. The `mailto:`
part stays plain HTML, as "Length: " does in the `Length` line.

</details>

## Use what you learned in the exercises

Do the exercise of this lesson. The exercise, and what you submit, are in
the exercises.

## When something goes wrong

### The browser shows the PHP code, or downloads the file

You opened `index.php` as a file, without the server. The address bar starts with `file://`.
Start the server in your working folder with `php -S localhost:8000`, and open
`http://localhost:8000`.

### `php: command not found`, or `'php' is not recognized`

The terminal cannot find PHP. Close VS Code completely, open it again, and run `php --version` in
a new terminal. VS Code learns where programs are only when it starts. If it still fails on
Windows, restart the computer, because winget adds PHP for programs that start after it. If it
still fails, ask your instructor. Do not install PHP a second way, for example from php.net,
because with two PHP programs on one computer, the next problem is harder to find.

### `command not found: brew`

The terminal cannot find Homebrew, because the commands under "Next steps" at the end of the
Homebrew installation did not run. On a Mac with an Apple chip (M1 or newer), run these two
commands, then open a new terminal:

~~~text
echo 'eval "$(/opt/homebrew/bin/brew shellenv zsh)"' >> ~/.zprofile
eval "$(/opt/homebrew/bin/brew shellenv zsh)"
~~~

### `php --version` shows a version older than 8.6

On macOS, an older PHP from Homebrew runs. Run `brew upgrade php`, and run `php --version` again.
On Windows, another PHP was already installed, and its folder comes first. Ask your instructor:
the fix depends on how that PHP was installed. The code of this module also runs on PHP 8.5.

### `Failed to listen on localhost:8000 (reason: Address already in use)`

A server already runs on port 8000, often in another terminal. Stop it with `Ctrl+C` in that
terminal. Or start this server on another port, for example `php -S localhost:8001`, and open
`http://localhost:8001`.

### `This site can't be reached`, or `localhost refused to connect`

The server does not run. You pressed `Ctrl+C`, or you closed the terminal. Start it again with
`php -S localhost:8000`.

### The page does not change after you save

Check that you saved the file: VS Code shows a dot on the tab of a file that is not saved. Then
check that the server runs in the right folder. The terminal shows the folder in its prompt, and
the server serves only the folder where you started it. Stop it with `Ctrl+C`, open the terminal
in your working folder, and start it again.

### `Warning: Undefined variable $...`

The short echo reads a name that has no value. Compare the name in the short echo with the name
in the PHP block, letter by letter: capital letters count. See "Predict a misspelled name".

### `Parse error: syntax error, unexpected ...`

PHP cannot read the file. Look at the line in the message and at the line above it. A missing
`;`, a missing quote, or a `<?=` without its `?>` causes this error. See "Predict a missing
semicolon".

### `Parse error: syntax error, unexpected identifier "s"` in a string

The text has an apostrophe, for example `'Sam's coding club'`. The apostrophe ends the string
after `Sam`, and PHP cannot read the rest. Write the string with double quotes:
`"Sam's coding club"`.

## Explain what you learned

Each question uses code that is not in the lesson. Work out the answer first, then check it in
your working folder with the server.

Your working folder already has `answers.md`, with these questions. Write your answers in
the file:

````markdown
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
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question.
3. Save the file.

## What comes next

Next, do the exercise (see the exercises).

This page always has the same parts. Only the values change. In D002, PHP chooses which HTML to
send: one message when the meeting has free places, and a different one when it is full. It
also repeats one line of HTML for each session in the programme of the day.

## References

The lesson gives you everything that you need for the exercise. To learn more about PHP, spend
some of your own time on this free video series:

- [PHP For Beginners](https://laracasts.com/series/php-for-beginners-2023-edition): a free video
  series by Jeffrey Way on Laracasts. It starts from your first PHP file and goes far beyond this
  module.

Use the PHP manual as your reference:

- [The PHP manual](https://www.php.net/manual/en/): the documentation of PHP. When you want to
  know exactly what a tag, an operator or a built-in function does, look it up here.
