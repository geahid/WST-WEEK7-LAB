<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1 - Server-side model</title>
</head>
<body>
    <h1>Hello from the server</h1>

    <p>Today is
    <?php
    echo date("l, j F Y");
    ?>
    </p>
</body>
</html>
<?php
/*
VIEW SOURCE OBSERVATION (Ctrl+U on http://localhost/.../index.php):
View Source shows the plain HTML with the generated date already filled in,
for example <p>Today is Sunday, 29 November 2026</p>. There is NO PHP in it:
no <?php tag, no echo, no date() call. The server runs the PHP first and sends
the browser only the output. The browser never sees the PHP code.
*/
?>
