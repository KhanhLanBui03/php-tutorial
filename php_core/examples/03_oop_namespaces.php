<?php
/**
 * PHP Core for Java Developers: OOP and Namespaces
 * 
 * IN JAVA:
 *   package com.example.company;
 *   public class Employee {
 *       private String name;
 *       public Employee(String name) { this.name = name; }
 *   }
 * 
 * IN PHP:
 *   namespace App\Models; // Like package
 *   class Employee {
 *       // PHP 8+ Constructor Property Promotion:
 *       public function __construct(private string $name) {}
 *   }
 */

// Declaring strict types
declare(strict_types=1);

// Declaring a namespace (must be the first line/statement, or right under declare)
namespace LearnPhp\Core;

echo "=== 1. Defining a Class & Constructor Property Promotion (PHP 8+) ===\n";

class Manager {
    // Static property (Shared across instances, like Java's static fields)
    public static string $companyName = "TechCorp";

    /**
     * In PHP 8+, declaring visibility (public/private/protected) in the constructor arguments
     * automatically defines them as properties and assigns the values.
     * This avoids writing:
     *   private string $name;
     *   public function __construct($name) { $this->name = $name; }
     */
    public function __construct(
        private string $name,
        protected float $salary,
        public string $department = "General" // Default argument value
    ) {}

    // Getter (analogous to Java getters)
    public function getName(): string {
        // NOTE: In PHP, you MUST use '$this->' to access member variables!
        // Also note that properties do NOT have the '$' when accessed via '$this->' (e.g. $this->name, not $this->$name)
        return $this->name;
    }

    public function getSalary(): float {
        return $this->salary;
    }

    public function getDetails(): string {
        return "Manager: {$this->name} | Dept: {$this->department} | Company: " . self::$companyName;
    }

    // Static method (like public static methods in Java)
    public static function changeCompany(string $newName): void {
        // In static methods, we use 'self::' instead of '$this->'
        self::$companyName = $newName;
    }
}

// 2. Instantiating and using classes
$mgr = new Manager("Bruce Wayne", 150000.0, "R&D");

echo "Name: " . $mgr->getName() . "\n";
echo "Salary: $" . $mgr->getSalary() . "\n";
echo "Details: " . $mgr->getDetails() . "\n";

echo "\n=== 2. Static Members ===\n";
echo "Original Company: " . Manager::$companyName . "\n";
Manager::changeCompany("Wayne Enterprises");
echo "Updated Details: " . $mgr->getDetails() . "\n";

echo "\n=== 3. Namespaces & Import (use keyword) ===\n";
/**
 * In Java, you import classes: import com.example.MyClass;
 * In PHP, you use namespaces and import them with the 'use' keyword:
 * 
 *   use LearnPhp\Core\Manager;
 * 
 * Let's demonstrate importing a class from a different namespace below:
 */

namespace LearnPhp\App;

// Importing the Manager class from the LearnPhp\Core namespace
use LearnPhp\Core\Manager;

$anotherManager = new Manager("Clark Kent", 80000.0, "Editorial");
echo "Name of another manager: " . $anotherManager->getName() . "\n";
echo "Department: " . $anotherManager->department . "\n";
