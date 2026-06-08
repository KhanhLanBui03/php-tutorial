# Design Document

## Overview

This document describes the technical design for a Laravel-based CRUD application for managing blog posts. The application follows Laravel's MVC architecture and best practices, providing a web interface for creating, reading, updating, and deleting blog posts with search and pagination capabilities.

### Key Features
- Full CRUD operations for blog posts
- Form validation with user-friendly error messages
- Paginated post listing (10 posts per page)
- Case-insensitive title search with pagination
- MySQL database storage using Eloquent ORM
- RESTful routing conventions
- Blade templating for views

### Technology Stack
- **Framework**: Laravel (latest stable version)
- **Database**: MySQL
- **ORM**: Eloquent
- **Templating**: Blade
- **Validation**: Laravel's built-in validation system
- **Pagination**: Laravel's built-in pagination system

## Architecture

### MVC Pattern

The application follows Laravel's MVC (Model-View-Controller) architecture:

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │ HTTP Request
       ▼
┌─────────────┐
│   Routes    │ (web.php - RESTful routes)
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ Controller  │ (PostController - handles requests)
└──────┬──────┘
       │
       ├──────► Model (Post - Eloquent ORM)
       │              │
       │              ▼
       │        ┌──────────┐
       │        │  MySQL   │
       │        └──────────┘
       │
       └──────► View (Blade templates)
                     │
                     ▼
              ┌─────────────┐
              │   Browser   │
              └─────────────┘
```

### Directory Structure

```
app/
├── Http/
│   └── Controllers/
│       └── PostController.php
└── Models/
    └── Post.php

database/
└── migrations/
    └── xxxx_xx_xx_create_posts_table.php

resources/
└── views/
    └── posts/
        ├── index.blade.php
        ├── create.blade.php
        ├── show.blade.php
        └── edit.blade.php

routes/
└── web.php
```

## Components and Interfaces

### 1. Post Model (Eloquent)

**File**: `app/Models/Post.php`

**Responsibilities**:
- Represent the blog post entity
- Define database table mapping
- Provide query scopes for search functionality
- Handle timestamps automatically

**Key Methods**:
```php
class Post extends Model
{
    protected $fillable = ['title', 'content', 'author'];
    
    // Query scope for title search
    public function scopeSearch($query, $term)
    {
        return $query->where('title', 'LIKE', "%{$term}%");
    }
}
```

**Attributes**:
- `id`: Primary key (auto-increment)
- `title`: String (max 255 characters)
- `content`: Text
- `author`: String (max 100 characters)
- `created_at`: Timestamp (auto-managed)
- `updated_at`: Timestamp (auto-managed)

### 2. PostController

**File**: `app/Http/Controllers/PostController.php`

**Responsibilities**:
- Handle HTTP requests for post operations
- Validate user input
- Coordinate between Model and View
- Manage redirects and flash messages

**Methods**:

| Method | Route | Purpose |
|--------|-------|---------|
| `index()` | GET /posts | Display paginated list of posts with optional search |
| `create()` | GET /posts/create | Show form to create new post |
| `store()` | POST /posts | Validate and save new post |
| `show($id)` | GET /posts/{id} | Display single post details |
| `edit($id)` | GET /posts/{id}/edit | Show form to edit existing post |
| `update($id)` | PUT/PATCH /posts/{id} | Validate and update existing post |
| `destroy($id)` | DELETE /posts/{id} | Delete post |

**Validation Rules**:
```php
[
    'title' => 'required|string|max:255',
    'content' => 'required|string',
    'author' => 'required|string|max:100'
]
```

### 3. Routes

**File**: `routes/web.php`

**RESTful Resource Routes**:
```php
Route::resource('posts', PostController::class);
```

This generates:
- GET `/posts` → index
- GET `/posts/create` → create
- POST `/posts` → store
- GET `/posts/{id}` → show
- GET `/posts/{id}/edit` → edit
- PUT/PATCH `/posts/{id}` → update
- DELETE `/posts/{id}` → destroy

### 4. Views (Blade Templates)

#### index.blade.php
**Purpose**: Display paginated list of posts with search functionality

**Features**:
- Search form (GET request to preserve search term in URL)
- Post list table/cards showing title, author, creation date
- Pagination links
- Link to create new post
- Empty state message when no posts exist

#### create.blade.php
**Purpose**: Form to create new post

**Features**:
- Form fields: title, content, author
- Validation error display
- Submit and cancel buttons

#### show.blade.php
**Purpose**: Display full post details

**Features**:
- Display all post fields including timestamps
- Edit and delete buttons
- Back to list link

#### edit.blade.php
**Purpose**: Form to edit existing post

**Features**:
- Pre-filled form fields
- Validation error display
- Update and cancel buttons

### 5. Database Migration

**File**: `database/migrations/xxxx_xx_xx_create_posts_table.php`

**Schema**:
```php
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title', 255);
    $table->text('content');
    $table->string('author', 100);
    $table->timestamps();
});
```

## Data Models

### Post Entity

```
Post
├── id: unsigned big integer (PK, auto-increment)
├── title: varchar(255) NOT NULL
├── content: text NOT NULL
├── author: varchar(100) NOT NULL
├── created_at: timestamp NULL
└── updated_at: timestamp NULL
```

**Constraints**:
- `id`: Primary key, auto-incrementing
- `title`: Required, maximum 255 characters
- `content`: Required, no length limit
- `author`: Required, maximum 100 characters
- `created_at`: Automatically set on creation
- `updated_at`: Automatically updated on modification

**Indexes**:
- Primary key on `id`
- Optional: Index on `title` for search performance (can be added later if needed)

## Error Handling

### Validation Errors

**Approach**: Use Laravel's built-in validation with automatic error handling

**Implementation**:
```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'content' => 'required|string',
    'author' => 'required|string|max:100'
]);
```

**Error Display**:
- Validation errors automatically flash to session
- Display in Blade templates using `@error` directive
- Show field-specific errors next to form inputs
- Preserve old input values using `old()` helper

**Error Messages**:
- "The title field is required."
- "The title may not be greater than 255 characters."
- "The content field is required."
- "The author field is required."
- "The author may not be greater than 100 characters."

### HTTP Errors

**404 Not Found**:
- **Trigger**: Accessing non-existent post ID
- **Implementation**: Use `Post::findOrFail($id)` which throws `ModelNotFoundException`
- **Response**: Laravel's default 404 page or custom 404 view

**500 Server Error**:
- **Trigger**: Database connection failure, unexpected exceptions
- **Implementation**: Laravel's exception handler
- **Response**: Error page in production, detailed error in development

### Database Errors

**Connection Failure**:
- **Detection**: Laravel will throw exception on database operation
- **Handling**: Display user-friendly error message
- **Logging**: Log to Laravel's log file

**Query Errors**:
- **Detection**: Eloquent will throw exceptions for invalid queries
- **Handling**: Catch and display appropriate error message
- **Logging**: Log full error details for debugging

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Title Length Validation Boundary

*For any* string exceeding 255 characters, when submitted as a post title in either create or update operations, the validation SHALL reject the submission and return a validation error.

**Validates: Requirements 1.5, 5.5**

### Property 2: Author Length Validation Boundary

*For any* string exceeding 100 characters, when submitted as a post author in either create or update operations, the validation SHALL reject the submission and return a validation error.

**Validates: Requirements 1.6, 5.6**

### Property 3: Reverse Chronological Ordering

*For any* set of posts with different creation timestamps, when displayed on the post list page, the posts SHALL be ordered with the newest post first (descending by created_at timestamp).

**Validates: Requirements 2.1**

### Property 4: List View Field Completeness

*For any* post displayed in the list view, the rendered HTML SHALL contain the post's title, author, and creation date.

**Validates: Requirements 2.4**

### Property 5: Case-Insensitive Search Filtering

*For any* search term and any set of posts, when a search is performed:
- All returned posts SHALL have titles containing the search term (case-insensitive)
- All posts with titles containing the search term SHALL be included in the results
- No posts without the search term in their title SHALL be included in the results

**Validates: Requirements 3.1**

### Property 6: Detail View Field Completeness

*For any* post displayed in the detail view, the rendered HTML SHALL contain the post's title, content, author, creation date (created_at), and last update date (updated_at).

**Validates: Requirements 4.2**

### Property 7: Timestamp Update on Modification

*For any* post that is successfully updated, the updated_at timestamp SHALL be modified to a value greater than the original updated_at timestamp, reflecting the time of the update operation.

**Validates: Requirements 5.7**

## Testing Strategy

### Overview

This Laravel CRUD application requires a **dual testing approach**:

1. **Property-Based Tests**: For validation logic, search functionality, and ordering where universal properties can be verified
2. **Feature/Integration Tests**: For CRUD operations, UI rendering, database interactions, and Laravel framework integration

### Property-Based Testing

Property-based testing is **partially applicable** to this application. While much of the functionality involves database operations and UI rendering (which are better suited for example-based tests), the validation logic, search functionality, ordering, and view rendering have universal properties that benefit from property-based testing.

**PBT Library**: Use [Pest PHP with Faker](https://pestphp.com/) or [PHPUnit with Faker](https://github.com/FakerPHP/Faker) for property-based style testing in PHP.

**Configuration**:
- Minimum 100 iterations per property test
- Each property test must reference its design document property using comments
- Tag format: `// Feature: laravel-crud-learning, Property {number}: {property_text}`

**Property Test Implementation**:

Each correctness property listed above should be implemented as a property-based test:

```php
// Feature: laravel-crud-learning, Property 1: Title Length Validation Boundary
test('title validation rejects any string exceeding 255 characters', function () {
    for ($i = 0; $i < 100; $i++) {
        $length = fake()->numberBetween(256, 1000);
        $longTitle = fake()->text($length);
        
        $data = [
            'title' => $longTitle,
            'content' => fake()->paragraph(),
            'author' => fake()->name()
        ];
        
        $response = $this->post('/posts', $data);
        $response->assertSessionHasErrors('title');
    }
});

// Feature: laravel-crud-learning, Property 5: Case-Insensitive Search Filtering
test('search returns all and only posts containing search term case-insensitive', function () {
    for ($i = 0; $i < 100; $i++) {
        // Generate random posts
        $searchTerm = fake()->word();
        $matchingPosts = Post::factory()->count(3)->create([
            'title' => fake()->sentence() . ' ' . $searchTerm . ' ' . fake()->sentence()
        ]);
        $nonMatchingPosts = Post::factory()->count(3)->create();
        
        // Test with various case combinations
        $searchVariant = fake()->randomElement([
            strtolower($searchTerm),
            strtoupper($searchTerm),
            ucfirst($searchTerm)
        ]);
        
        $response = $this->get('/posts?search=' . $searchVariant);
        
        // All matching posts should appear
        foreach ($matchingPosts as $post) {
            $response->assertSee($post->title);
        }
        
        // No non-matching posts should appear
        foreach ($nonMatchingPosts as $post) {
            $response->assertDontSee($post->title);
        }
        
        // Clean up for next iteration
        Post::truncate();
    }
});
```

### Unit Tests (Validation Logic)

**Focus Areas**:
- Post model validation rules
- Search query scope functionality
- Input sanitization

**Example Tests**:
```php
// Test that validation rejects empty titles
test('post validation rejects empty title', function () {
    $data = ['title' => '', 'content' => 'Content', 'author' => 'Author'];
    $this->post('/posts', $data)->assertSessionHasErrors('title');
});

// Test that validation rejects titles over 255 characters
test('post validation rejects title exceeding 255 characters', function () {
    $data = ['title' => str_repeat('a', 256), 'content' => 'Content', 'author' => 'Author'];
    $this->post('/posts', $data)->assertSessionHasErrors('title');
});
```

### Feature/Integration Tests

**Focus Areas**:
- Complete CRUD workflows
- Pagination behavior
- Search functionality with pagination
- Database persistence
- Redirect behavior
- Flash messages
- 404 error handling

**Example Tests**:
```php
// Test creating a post
test('user can create a new post', function () {
    $data = [
        'title' => 'Test Post',
        'content' => 'Test Content',
        'author' => 'Test Author'
    ];
    
    $response = $this->post('/posts', $data);
    
    $response->assertRedirect('/posts');
    $this->assertDatabaseHas('posts', $data);
});

// Test pagination
test('post list paginates at 10 posts per page', function () {
    Post::factory()->count(15)->create();
    
    $response = $this->get('/posts');
    
    $response->assertViewHas('posts', function ($posts) {
        return $posts->count() === 10;
    });
});

// Test search functionality
test('search filters posts by title', function () {
    Post::factory()->create(['title' => 'Laravel Tutorial']);
    Post::factory()->create(['title' => 'PHP Basics']);
    
    $response = $this->get('/posts?search=Laravel');
    
    $response->assertSee('Laravel Tutorial');
    $response->assertDontSee('PHP Basics');
});
```

### Database Tests

**Approach**: Use Laravel's database testing features with transactions

**Setup**:
- Use `RefreshDatabase` trait to reset database between tests
- Create factories for Post model
- Use in-memory SQLite for faster test execution (optional)

**Example**:
```php
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('post is stored in database', function () {
    $post = Post::factory()->create();
    $this->assertDatabaseHas('posts', ['id' => $post->id]);
});
```

### Test Coverage Goals

- **Controller Methods**: 100% coverage of all PostController methods
- **Model Scopes**: 100% coverage of search scope
- **Validation Rules**: All validation rules tested with valid and invalid inputs
- **Routes**: All RESTful routes tested
- **Edge Cases**: Empty states, non-existent records, boundary values

### Manual Testing Checklist

- [ ] Create post with valid data
- [ ] Create post with invalid data (missing fields, exceeding length)
- [ ] View post list with < 10 posts
- [ ] View post list with > 10 posts (verify pagination)
- [ ] Navigate between pagination pages
- [ ] Search for existing post
- [ ] Search for non-existent post
- [ ] View post details
- [ ] Edit post with valid data
- [ ] Edit post with invalid data
- [ ] Delete post with confirmation
- [ ] Access non-existent post (verify 404)
- [ ] Verify timestamps update correctly

