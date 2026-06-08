<?php
/**
 * PHP Core for Java Developers: Interfaces, Abstract Classes, and Traits
 * 
 * IN JAVA:
 *   - Interfaces (can have default methods since Java 8).
 *   - Abstract classes.
 *   - Single inheritance.
 * 
 * IN PHP:
 *   - Interfaces (declare methods, no implementation).
 *   - Abstract classes (can have implementation, properties).
 *   - Traits: A powerful mechanism for code reuse. A Trait is like a partial class
 *     that can be "used" in multiple classes to share methods and properties.
 *     It is similar to Java 8+ interface default methods, but traits can also maintain state (properties).
 */

declare(strict_types=1);

echo "=== 1. Interfaces & Abstract Classes ===\n";

interface Logger {
    public function log(string $message): void;
}

abstract class DatabaseService {
    // Abstract classes can have constructors, properties, and concrete methods
    public function __construct(protected string $dbName) {}

    abstract public function connect(): bool;
    
    public function getDbName(): string {
        return $this->dbName;
    }
}

echo "=== 2. Traits (Horizontal Code Reuse) ===\n";

// A Trait is defined using the 'trait' keyword.
trait AuditTrail {
    // Traits can have properties
    private array $history = [];

    // Traits can have concrete methods
    public function logAction(string $action): void {
        $timestamp = date('Y-m-d H:i:s');
        $this->history[] = "[$timestamp] $action";
        echo "Audit: $action\n";
    }

    public function getHistory(): array {
        return $this->history;
    }
}

// 3. Combining them in a Class
class PostgresService extends DatabaseService implements Logger {
    // We import/use the Trait here. This copies the trait's properties and methods into this class.
    use AuditTrail;

    public function connect(): bool {
        $this->logAction("Connecting to database: {$this->dbName}");
        return true;
    }

    public function log(string $message): void {
        echo "[LOG] $message\n";
    }
}

// Instantiate and test
$service = new PostgresService("production_db");
$service->connect();
$service->log("User logged in successfully.");

// Call method provided by the AuditTrail Trait
$service->logAction("Updated product table.");
echo "History:\n";
print_r($service->getHistory());
