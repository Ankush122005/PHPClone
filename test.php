<?php
// Basic PHP example: greeting, server info, and simple operations

// Greeting
echo "<h1>Hello, World!</h1>";

// PHP version and current date/time
echo "<p>PHP version: " . phpversion() . "</p>";
echo "<p>Current server time: " . date('Y-m-d H:i:s') . "</p>";

// Simple GET parameter handling (use ?name=YourName)
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Guest';
echo "<p>Hello, " . $name . "!</p>";

// Small utility function
function add($a, $b) {
	return $a + $b;
}
echo "<p>2 + 3 = " . add(2, 3) . "</p>";

?>
