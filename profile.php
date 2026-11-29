<?php
// ---------- Task 2: variables, quotes, arrays ----------
$name   = "Geahid";
$course = "BSIT";
$score  = 92;

// Double quotes: variables are interpolated (replaced) inside the string
$greetingDouble = "Hello, $name! You are taking $course and your score is $score.";

// Single quotes: no interpolation, so we join the pieces with the . operator
$greetingSingle = 'Hello, ' . $name . '! You are taking ' . $course . ' and your score is ' . $score . '.';

// Associative array: the same three fields plus "section"
$student = [
    "name"    => $name,
    "course"  => $course,
    "score"   => $score,
    "section" => "2A",   // change to your real section
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2 - Profile</title>
</head>
<body>
    <h1>Student Profile</h1>

    <p><?php echo $greetingDouble; ?></p>
    <p><?php echo $greetingSingle; ?></p>

    <p>Identical? <?php echo ($greetingDouble === $greetingSingle) ? "Yes" : "No"; ?></p>

    <p>Name: <?php echo $student["name"]; ?></p>
    <p>Section: <?php echo $student["section"]; ?></p>
</body>
</html>
<?php
/*
OBSERVATION: Both greeting lines print exactly the same text. The double-quoted
string interpolates the variables, the single-quoted string does not, so the
variables are joined with the . operator instead. The === check prints "Yes".
*/
?>
