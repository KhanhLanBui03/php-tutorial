<?php
/**
 * PHP Core for Java Developers: Laravel vs Spring Boot Transition Guide
 * 
 * Running this script prints out a comparison guide to help you transition
 * from Java Spring Boot to PHP Laravel.
 */

declare(strict_types=1);

echo "===============================================================\n";
echo "       LARAVEL FOR SPRING BOOT (JAVA) DEVELOPERS\n";
echo "===============================================================\n\n";

$comparisons = [
    "Core Concept / Framework" => [
        "Spring Boot" => "Spring Framework (Java, Maven/Gradle, Tomcat, MVC, IoC Container)",
        "Laravel" => "Laravel Framework (PHP, Composer, Built-in HTTP Server/FPM, Artisan CLI, Service Container)"
    ],
    "Dependency Injection" => [
        "Spring Boot" => "@Component, @Service, @Autowired annotations. ApplicationContext handles bean wiring.",
        "Laravel" => "Automatic constructor injection in Controllers, or bind in Service Providers. App container handles resolution."
    ],
    "Database ORM" => [
        "Spring Boot" => "Hibernate / Spring Data JPA (Data Mapper Pattern, Entity classes map database tables, repositories handle queries).",
        "Laravel" => "Eloquent ORM (Active Record Pattern. The Model class itself represents the database table row AND contains database queries/methods. Very fluid!)."
    ],
    "Routing & Controllers" => [
        "Spring Boot" => "Annotations: @RestController, @GetMapping(\"/path\"), @PostMapping. Controller actions mapped in code.",
        "Laravel" => "Explicit routes in `routes/web.php` or `routes/api.php` mapping URIs to Controller actions: `Route::get('/products', [ProductController::class, 'index']);`."
    ],
    "Template Engine" => [
        "Spring Boot" => "Thymeleaf (standard HTML with namespaces, e.g., `th:text`) or JSP.",
        "Laravel" => "Blade template engine. Uses curly braces `{{ $variable }}` and directives like `@if`, `@foreach`, `@extends`."
    ],
    "Database Migrations" => [
        "Spring Boot" => "Flyway or Liquibase (SQL scripts or XML versioning database schema).",
        "Laravel" => "Built-in database migrations written in PHP schema builder: `Schema::create('products', function(Blueprint $table)...`."
    ],
    "Request Life-cycle" => [
        "Spring Boot" => "Tomcat server runs a long-lived process. Thread-per-request model. Static states are persistent.",
        "Laravel" => "Request-based: Shared nothing architecture. Each HTTP request spawns a separate PHP process thread (or FPM worker), runs script, returns response, and dies. State doesn't persist in memory between requests."
    ]
];

foreach ($comparisons as $topic => $details) {
    echo "--- [Topic: $topic] ---\n";
    echo "  * Java (Spring Boot): " . $details['Spring Boot'] . "\n";
    echo "  * PHP (Laravel)    : " . $details['Laravel'] . "\n\n";
}

echo "===============================================================\n";
echo "TIP FOR TOMORROW:\n";
echo "1. Run `php artisan serve` to boot up your Laravel dev server (usually at localhost:8000).\n";
echo "2. Check `routes/web.php` to see how endpoints are defined.\n";
echo "3. Eloquent models are located in `app/Models/` (e.g. Product.php in your editor). They do not need explicit setters/getters by default, you access properties dynamically: \$product->name.\n";
echo "===============================================================\n";
