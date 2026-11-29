<?php
$pageTitle = "Class List";
$class = "BSIT 2A";   // change to your real class/section

// Turns a score into a remark. Both the parameter and the return value are typed.
function transmute(int $score): string
{
    if ($score >= 90) {
        return "Excellent";
    } elseif ($score >= 85) {
        return "Very Good";
    } elseif ($score >= 80) {
        return "Good";
    } elseif ($score >= 75) {
        return "Passed";
    }
    return "Failed";
}

// Returns how many records scored 75 or higher.
function countPassing(array $rows): int
{
    $count = 0;
    foreach ($rows as $row) {
        if ($row["score"] >= 75) {
            $count++;
        }
    }
    return $count;
}

$students = [
    ["name" => "Juan Dela Cruz", "score" => 92],
    ["name" => "Maria Santos",   "score" => 81],
    ["name" => "Carlo Mendoza",  "score" => 75],
    ["name" => "Ana Garcia",     "score" => 68],
    ["name" => "Pedro O'Neil",   "score" => 0],   // legitimate zero
];

$passing = countPassing($students);
$average = array_sum(array_column($students, "score")) / count($students);

require __DIR__ . '/header.php';
?>
<h1>Class List</h1>
<h2>Class: <?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?></h2>

<table>
    <tr>
        <th>Name</th>
        <th>Score</th>
        <th>Remarks</th>
    </tr>
    <?php foreach ($students as $student): ?>
        <tr class="<?= $student["score"] < 75 ? "failing" : "" ?>">
            <td><?= htmlspecialchars($student["name"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= $student["score"] ?></td>
            <td><?= transmute($student["score"]) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p>Passing (75 and above): <?= $passing ?> of <?= count($students) ?></p>
<p>Class average: <?= number_format($average, 2) ?></p>
<?php require __DIR__ . '/footer.php'; ?>
<?php
/*
ZERO ROW: Pedro's 0 prints as "0" because the score is echoed directly.
The falsy trap would be writing <?= $student["score"] ?: "N/A" ?> or
if (!$score) ... because 0 is falsy in PHP and would be treated as "no score".
Comparing with < 75 and echoing the value directly avoids that.
*/
