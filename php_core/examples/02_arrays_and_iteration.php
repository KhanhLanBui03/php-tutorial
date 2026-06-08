<?php
/**
 * PHP Core for Java Developers: Arrays & Iteration
 * 
 * IN JAVA:
 *   List<String> list = new ArrayList<>(); // Indexed
 *   Map<String, Integer> map = new HashMap<>(); // Key-Value pair
 * 
 * IN PHP:
 *   Arrays are used for BOTH lists and maps! 
 *   An array in PHP is actually an ordered map.
 */

declare(strict_types=1);

echo "=== 1. Indexed Arrays (Like Java ArrayList) ===\n";
// Short array syntax [] is preferred over array()
$fruits = ["Apple", "Banana", "Cherry"];

// Accessing elements
echo "First fruit: " . $fruits[0] . "\n";

// Adding elements
$fruits[] = "Orange"; // Appends to the end
array_push($fruits, "Grape"); // Alternative way

echo "Fruits list count: " . count($fruits) . " elements.\n";
print_r($fruits); // Clean print of arrays (similar to Arrays.toString())

echo "\n=== 2. Associative Arrays (Like Java HashMap) ===\n";
$user = [
    "id" => 101,
    "name" => "Alice",
    "email" => "alice@example.com",
    "isActive" => true
];

echo "User Name: " . $user["name"] . "\n";
echo "User Email: " . $user["email"] . "\n";

// Checking if a key exists
if (array_key_exists("email", $user)) {
    echo "Email key exists!\n";
}
// Alternative check using isset() (returns false if value is null)
if (isset($user["isActive"])) {
    echo "isActive is set and not null.\n";
}

echo "\n=== 3. Iteration (Foreach) ===\n";

echo "Iterating Indexed Array:\n";
foreach ($fruits as $fruit) {
    echo "- Fruit: $fruit\n";
}

echo "\nIterating Associative Array (Keys and Values):\n";
foreach ($user as $key => $value) {
    // Handling boolean printing cleanly
    $displayValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;
    echo "- $key: $displayValue\n";
}

echo "\n=== 4. Array Operations & Functional Programming (Like Java Streams) ===\n";

$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

// array_filter (similar to Java stream().filter())
$evenNumbers = array_filter($numbers, function(int $num): bool {
    return $num % 2 === 0;
});
echo "Even numbers: " . implode(", ", $evenNumbers) . "\n";

// array_map (similar to Java stream().map())
// PHP 7.4+ supports arrow functions: fn(parameter) => expression
$squaredNumbers = array_map(fn(int $num): int => $num * $num, $numbers);
echo "Squared numbers: " . implode(", ", $squaredNumbers) . "\n";

// array_reduce (similar to Java stream().reduce())
$sum = array_reduce($numbers, fn(int $carry, int $num): int => $carry + $num, 0);
echo "Sum of numbers: $sum\n";
