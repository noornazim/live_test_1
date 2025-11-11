<?php
// Create array of fruits
$fruits = ["Apple", "Banana", "Orange"];

// Loop through and display fruits
echo "<h3>List of Fruits:</h3>";
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}

// Write fruits to a file
$file = "fruits.txt"; // File name
$handle = fopen($file, "w"); // Open file for writing

if ($handle) {
    foreach ($fruits as $fruit) {
        fwrite($handle, $fruit . PHP_EOL); // Write each fruit on a new line
    }
    fclose($handle);
    echo "<br>Fruits have been saved to <strong>$file</strong>.<br><br>";
} else {
    echo "Error: Unable to open file for writing.<br>";
}

// Read file content and display
if (file_exists($file)) {
    echo "<h3>Contents of fruits.txt:</h3>";
    $content = file_get_contents($file);
    echo nl2br($content); // Display with line breaks
} else {
    echo "Error: File not found.<br>";
}
?>
