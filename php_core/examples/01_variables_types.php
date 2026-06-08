<?php
/**
 * PHP Core for Java Developers: Variables and Types
 * 
 * IN JAVA: 
 *   int x = 10;
 *   String name = "Java";
 *   // Variables are statically typed and declared with their type.
 * 
 * IN PHP:
 *   $x = 10; 
 *   $name = "PHP";
 *   // Variables start with '$' and are dynamically typed by default.
 */

// 1. Enabling Strict Types (Highly recommended in modern PHP)
// This must be the very first statement in the file. It prevents automatic type coercion.
declare(strict_types=1);

echo "=== 1. PHP Variables & Types (with Strict Types) ===\n";

// Basic Types
$integerVal = 42;          // int
$floatVal = 3.14;          // float (like Java's double/float)
$stringVal = "Hello PHP";  // string
$boolVal = true;           // bool (like Java's boolean)
$nullVal = null;           // null (lowercase recommended, like Java's null)

// Printing types using var_dump() - similar to debugging object contents in Java.
echo "Checking types using var_dump():\n";
var_dump($integerVal);
var_dump($floatVal);
var_dump($stringVal);
var_dump($boolVal);
var_dump($nullVal);

echo "\n=== 2. Type Hinting in Functions (Java-like type safety) ===\n";

/**
 * In modern PHP (7.0+), we can define parameter types and return types.
 * With declare(strict_types=1), passing the wrong type throws a TypeError.
 */
function addNumbers(int $a, int $b): int {
    return $a + $b;
}

echo "Sum of 10 and 15: " . addNumbers(10, 15) . "\n";

try {
    // This will throw a TypeError because strict types is enabled and we pass strings
    echo addNumbers((int)"5", (int)"10"); // Explicit casting is like Java: (int)$var
    
    echo "\nTrying to pass '5' (string) to addNumbers...\n";
    // @ts-ignore
    addNumbers(5, "10"); // This line will fail!
} catch (TypeError $e) {
    echo "Caught expected TypeError: " . $e->getMessage() . "\n";
}

echo "\n=== 3. Union Types (PHP 8.0+) ===\n";
// PHP supports union types, meaning a variable can be one of multiple types.
// This doesn't exist directly in Java (requires Object or polymorphism/generics).
function processInput(int|float $number): float {
    return $number * 1.5;
}

echo "Process 10 (int): " . processInput(10) . "\n";
echo "Process 5.5 (float): " . processInput(5.5) . "\n";

echo "\n=== 4. String Interpolation & Concatenation ===\n";
// Java: "Hello " + name
// PHP Concatenation operator is the dot (.) NOT the plus (+)
$firstName = "John";
$lastName = "Doe";
$fullName = $firstName . " " . $lastName;
echo "Concatenated: " . $fullName . "\n";

// String Interpolation (Double quotes expand variables, single quotes DO NOT)
echo "Interpolated (Double quotes): My name is $firstName $lastName\n";
echo 'Literal (Single quotes): My name is $firstName $lastName' . "\n";
