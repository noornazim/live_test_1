<?php
// Function to add two numbers
function addNumbers($a, $b) {
    // Check if both inputs are numeric
    if (!is_numeric($a) || !is_numeric($b)) {
        return "Error: Both inputs must be numbers.";
    }

    // Return the sum
    return $a + $b;
}

// Function to check even or odd
function checkEven($num) {
    // Check if the input is numeric
    if (!is_numeric($num)) {
        return "Error: Input must be a number.";
    }

    // Return "Even" if divisible by 2, otherwise "Odd"
    return ($num % 2 == 0) ? "Even" : "Odd";
}

// Call functions and display results
$sum = addNumbers(10, 5);

// Display outputs
echo "Sum: $sum<br>";
echo "Sum is: " . checkEven($sum) . "<br>";
?>
