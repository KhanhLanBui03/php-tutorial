<?php
/**
 * PHP Core for Java Developers: Exception Handling & Modern Control Flow
 * 
 * IN JAVA:
 *   - Checked vs Unchecked exceptions.
 *   - try-catch-finally.
 *   - Switch expressions (since Java 12).
 *   - Optional<T> for null safety.
 * 
 * IN PHP:
 *   - All exceptions are UNCHECKED (you don't have to declare throws in method signatures!).
 *   - try-catch-finally is supported.
 *   - 'match' expression (PHP 8.0+) is a cleaner, strict, value-returning alternative to switch.
 *   - Nullsafe operator '?->' (PHP 8.0+) and Null Coalescing '??' (PHP 7.0+) provide robust null safety.
 */

declare(strict_types=1);

echo "=== 1. Exception Handling ===\n";

// Custom Exception class (Extends built-in Exception class, similar to Java)
class InvalidAgeException extends Exception {
    public function __construct(string $message = "", int $code = 0, Throwable $previous = null) {
        parent::__construct("InvalidAgeException: " . $message, $code, $previous);
    }
}

function verifyAge(int $age): void {
    if ($age < 0 || $age > 150) {
        throw new InvalidAgeException("Age must be between 0 and 150.");
    }
    echo "Age $age verified.\n";
}

try {
    verifyAge(200);
} catch (InvalidAgeException $e) {
    echo "Caught custom exception: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Caught general exception: " . $e->getMessage() . "\n";
} finally {
    echo "Finally block always runs!\n";
}

echo "\n=== 2. Match Expression (PHP 8.0+) ===\n";
// The match expression is strictly evaluated (===) and returns a value.
// It throws an UnhandledMatchError if no arm matches and default is missing.
$statusCode = 404;

$statusMessage = match ($statusCode) {
    200, 201 => "Success",
    400 => "Bad Request",
    404 => "Not Found",
    500 => "Internal Server Error",
    default => "Unknown Status Code",
};

echo "HTTP 404 maps to: $statusMessage\n";

echo "\n=== 3. Null Coalescing (??) & Nullsafe (?->) Operators ===\n";

// 3.1 Null Coalescing (??)
// Returns the left-hand operand if it exists and is not null; otherwise returns the right-hand.
// Java equivalent: String name = inputName != null ? inputName : "Default";
$userInput = null;
$username = $userInput ?? "Guest User";
echo "Username: $username\n";

// 3.2 Nullsafe Operator (?->)
// If the object is null, the chain returns null immediately instead of throwing an error.
// Java equivalent: Optional.ofNullable(user).map(User::getAddress).map(Address::getCity)...
class Address {
    public function getCity(): string {
        return "Gotham";
    }
}

class UserProfile {
    public function getAddress(): ?Address { // ?Address means it can return Address or null
        return null; // Let's return null to test the nullsafe operator
    }
}

$userProfile = new UserProfile();
// In PHP 7, this would throw "Error: Call to a member function getCity() on null"
// In PHP 8+, ?-> prevents that and simply returns null
$city = $userProfile->getAddress()?->getCity() ?? "City not specified";

echo "City: $city\n";
