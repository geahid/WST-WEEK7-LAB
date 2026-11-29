<?php
ini_set('display_errors', '1');   // change to '0' to test the OFF case
error_reporting(E_ALL);

echo "Value: " . $missing;        // BROKEN: $missing was never set (line 5)

$missing = "now it exists";       // FIX: set the variable BEFORE echoing it
echo "<br>Fixed: " . $missing;

/*
TASK 3b - Echo a variable that was never set

display_errors OFF:
    The page shows only "Value: " (nothing after it). No message appears in
    the browser; the warning goes only to the PHP error log.
display_errors ON:
    Warning: Undefined variable $missing in task3_undefined.php on line 5

DIFFERENCE: the bug is the same in both cases. With display_errors off it is
hidden, so the page looks fine but silently prints nothing. With it on, PHP
shows the warning. Use ON while developing, OFF on a live site.
*/
