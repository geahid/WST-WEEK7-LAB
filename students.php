<?php
$pdo = new PDO("mysql:host=localhost;dbname=wst_demo", "root", "");

// INSERT a student
$sql = "INSERT INTO students (name, email) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(["Geahid", "geahid@gmail.com"]);

// SELECT all students
$stmt = $pdo->query("SELECT * FROM students");

// Display student names
while ($row = $stmt->fetch()) {
    echo $row["name"] . "<br>";
}
?>