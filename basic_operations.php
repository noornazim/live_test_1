<?php
// Define constants
define("PI", 3.1416);
define("APP_NAME", "PHP Basic Operations");

// Display the app name
echo "Application: " . APP_NAME . "<br><br>";

// Declare variables
$num1 = 25;
$num2 = 15;

// Perform arithmetic operations
$addition = $num1 + $num2;
$subtraction = $num1 - $num2;
$multiplication = $num1 * $num2;
$division = $num1 / $num2;

// Print results using printf
printf("Addition Result: %d<br>", $addition);
printf("Subtraction Result: %d<br>", $subtraction);
printf("Multiplication Result: %d<br>", $multiplication);
printf("Division Result: %.2f<br><br>", $division);

// Conditional statements to check which number is greater
if ($num1 > $num2) {
    echo "$num1 is greater than $num2.<br>";
} elseif ($num1 < $num2) {
    echo "$num2 is greater than $num1.<br>";
} else {
    echo "Both numbers are equal.<br>";
}

// Ternary operator to check if the sum is even or odd
echo ($addition % 2 == 0) ? "The sum is even.<br>" : "The sum is odd.<br>";
?>
