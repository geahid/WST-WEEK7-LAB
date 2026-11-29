<?php
$name = "Geahid";
$course = "BSIT";
echo "Hello, $name from $course";

/*
TASK 3a - Missing semicolon

HOW TO REPRODUCE: delete the ; at the end of line 2 ($name = "Geahid"),
then reload the page.

EXACT MESSAGE (PHP 8.3):
    Parse error: syntax error, unexpected variable "$course" in task3_semicolon.php on line 3

NOTE: PHP blames line 3, but the mistake is on line 2. PHP only notices the
problem when it reads the next token ($course) and finds it where it expected
a ; so the error is reported where PHP got confused, not where the
semicolon is missing.

FIX: put the semicolon back (as it is above).
*/
