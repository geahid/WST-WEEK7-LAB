<?php
// TASK 3 - Prove the scope rule

$class = "BSIT 2A";

// BROKEN VERSION: remove the // at the start of the next 5 lines to reproduce the warning
// function showClassBroken()
// {
//     echo "Class: " . $class;
// }
// showClassBroken();

// FIX: pass the value in as a parameter
function showClass(string $class): void
{
    echo "Class: " . htmlspecialchars($class, ENT_QUOTES, "UTF-8");
}

showClass($class);

/*
EXACT WARNING (PHP 8.3), from the broken version above:
    Warning: Undefined variable $class in scope-demo.php on line 9

WHY: a function cannot see variables from outside it. $class exists in the
page scope, but inside the function there is a new, empty scope, so $class
is undefined there. (In PHP 7 the wording is "Notice: Undefined variable: class".)
*/
