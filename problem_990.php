/*
There exists a staircase with N steps, and you can climb up either 1 or 2 steps at a time. Given N, write a function that returns the number 
of unique ways you can climb the staircase. The order of the steps matters.

For example, if N is 4, then there are 5 unique ways:

1, 1, 1, 1
2, 1, 1
1, 2, 1
1, 1, 2
2, 2
What if, instead of being able to climb 1 or 2 steps at a time, you could climb any number from a set of positive integers X? For example, 
if X = {1, 3, 5}, you could climb 1, 3, or 5 steps at a time.
*/


<?php
function steps($remainingSteps, $positiveInts) {
    if ($remainingSteps == 0) {
        return 1;
    }
    if ($remainingSteps < 0) {
        return 0;
    }
    $tempSteps = 0;
    foreach ($positiveInts as $int) {
        $tempSteps += steps($remainingSteps-$int, $positiveInts);
    }
    return $tempSteps;
}

echo "Enter steps: ";
$steps = trim(fgets(STDIN));
echo "Enter positive integers separated by spaces:\n";
$line = trim(fgets(STDIN));
$inputArray = explode(' ', $line);

$positiveInts = [];

foreach ($inputArray as $item) {
    if (ctype_digit($item) && (int)$item > 0) {
        $positiveInts[] = (int)$item;
    }
}

echo "Combinations of ";
foreach ($positiveInts as $int) {
    echo $int." ";
}    
echo "increments on ".$steps."steps: " . steps($steps, $positiveInts);