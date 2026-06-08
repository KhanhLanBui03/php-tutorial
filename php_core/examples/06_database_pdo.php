<?php
/**
 * PHP Core for Java Developers: Database Operations with PDO (PHP Data Objects)
 * 
 * IN JAVA:
 *   - JDBC (Java Database Connectivity).
 *   - DriverManager.getConnection(url, user, pass).
 *   - PreparedStatement to prevent SQL Injection.
 *   - ResultSet for reading data.
 * 
 * IN PHP:
 *   - PDO is the database abstraction layer (works with MySQL, PostgreSQL, SQLite, etc.).
 *   - $pdo = new PDO($dsn, $username, $password, $options).
 *   - Prepared Statements are fully supported and recommended.
 *   - Results can be fetched as associative arrays, objects, etc.
 */

declare(strict_types=1);

echo "=== 1. Connecting to Database via PDO (Using SQLite In-Memory) ===\n";

try {
    // We use SQLite in-memory database (:memory:) so this script runs without needing a database server setup!
    $dsn = "sqlite::memory:";
    
    // Configuration options (recommended)
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on SQL errors (like JDBC)
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch results as associative arrays
        PDO::ATTR_EMULATE_PREPARES => false, // Use actual prepared statements
    ];

    $pdo = new PDO($dsn, null, null, $options);
    echo "Connected successfully to SQLite in-memory database!\n";

    // 2. Creating a table
    $createTableSql = "
        CREATE TABLE products (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            price REAL NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($createTableSql);
    echo "Table 'products' created.\n";

    // 3. Inserting Data using Prepared Statements (Safe from SQL Injection)
    echo "\n=== 2. Inserting Data (Prepared Statements) ===\n";
    
    // Named parameters (:name, :price) are supported in PHP (unlike JDBC's '?')
    $insertSql = "INSERT INTO products (name, price) VALUES (:name, :price)";
    $stmt = $pdo->prepare($insertSql);

    $products = [
        ["name" => "Wireless Mouse", "price" => 25.99],
        ["name" => "Mechanical Keyboard", "price" => 89.99],
        ["name" => "UltraWide Monitor", "price" => 349.50]
    ];

    foreach ($products as $prod) {
        $stmt->execute([
            ':name' => $prod['name'],
            ':price' => $prod['price']
        ]);
        echo "Inserted: {$prod['name']} (ID: " . $pdo->lastInsertId() . ")\n";
    }

    // 4. Querying Data using Prepared Statements
    echo "\n=== 3. Querying Data (Select with parameters) ===\n";
    
    $querySql = "SELECT * FROM products WHERE price > :min_price";
    $stmt = $pdo->prepare($querySql);
    $stmt->execute([':min_price' => 50.00]);

    // Fetching all results as an array of associative arrays
    $expensiveProducts = $stmt->fetchAll();

    echo "Products more expensive than $50.00:\n";
    foreach ($expensiveProducts as $row) {
        echo "- ID: {$row['id']} | Name: {$row['name']} | Price: \${$row['price']} | Date: {$row['created_at']}\n";
    }

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
