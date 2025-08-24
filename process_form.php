<?php
$first = $_POST['first_name'];
$last = $_POST['last_name'];
$score1 = $_POST['score1'];
$score2 = $_POST['score2'];
$score3 = $_POST['score3'];

$total = $score1 + $score2 + $score3;
$average = $total / 3;
$formattedAverage = number_format($average, 2);

echo "<h1>Assignment 2</h1>";
echo "<p>Student Name: $first $last</p>";
echo "<p>Your scores: $score1, $score2, $score3</p>";
echo "<p>Average: $formattedAverage</p>";
?>
