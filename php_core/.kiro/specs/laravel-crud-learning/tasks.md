# Implementation Plan: Laravel CRUD Learning

## Overview

This implementation plan breaks down the Laravel CRUD application into discrete coding tasks. The application will be built following Laravel's MVC architecture, implementing full CRUD operations for blog posts with validation, pagination, and search functionality. Each task builds incrementally on previous work, ensuring the application remains functional at each checkpoint.

## Tasks

- [ ] 1. Set up Laravel project structure and database foundation
  - [x] 1.1 Create database migration for posts table
    - Create migration file with schema: id, title (varchar 255), content (text), author (varchar 100), timestamps
    - Run migration to create posts table in MySQL
    - _Requirements: 7.2_
  
  - [~] 1.2 Create Post model with Eloquent
    - Create Post model class in app/Models/Post.php
    - Define fillable fields: title, content, author
    - Implement search scope method for case-insensitive title filtering
    - _Requirements: 8.2, 3.1_
  
  - [ ]* 1.3 Create Post factory for testing
    - Create factory in database/factories/PostFactory.php
    - Define fake data generation for title, content, and author fields
    - _Requirements: 8.2_

- [ ] 2. Implement PostController with validation
  - [~] 2.1 Create PostController with index and create methods
    - Generate resource controller using artisan command
    - Implement index() method with pagination (10 posts per page) and search functionality
    - Implement create() method to show creation form
    - _Requirements: 2.1, 2.2, 3.1, 3.2_
  
  - [~] 2.2 Implement store method with validation
    - Add validation rules: title (required, max 255), content (required), author (required, max 100)
    - Handle validation errors with automatic error messages
    - Save new post to database on successful validation
    - Redirect to post list with success message
    - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7_
  
  - [ ]* 2.3 Write property test for title length validation boundary
    - **Property 1: Title Length Validation Boundary**
    - **Validates: Requirements 1.5, 5.5**
    - Generate random strings exceeding 255 characters (100 iterations)
    - Verify validation rejects all submissions with title validation error
  
  - [ ]* 2.4 Write property test for author length validation boundary
    - **Property 2: Author Length Validation Boundary**
    - **Validates: Requirements 1.6, 5.6**
    - Generate random strings exceeding 100 characters (100 iterations)
    - Verify validation rejects all submissions with author validation error

- [ ] 3. Implement show, edit, update, and destroy methods
  - [~] 3.1 Implement show method for post details
    - Use findOrFail() to retrieve post by ID (handles 404 automatically)
    - Pass post data to detail view
    - _Requirements: 4.1, 4.2, 4.3_
  
  - [~] 3.2 Implement edit method to display edit form
    - Use findOrFail() to retrieve post by ID
    - Pass post data to edit form view with pre-filled values
    - _Requirements: 5.1_
  
  - [~] 3.3 Implement update method with validation
    - Add same validation rules as store method
    - Update post record in database on successful validation
    - Verify updated_at timestamp is automatically updated
    - Redirect to post detail page with success message
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8_
  
  - [~] 3.4 Implement destroy method for post deletion
    - Use findOrFail() to retrieve post by ID
    - Delete post from database
    - Redirect to post list with success message
    - _Requirements: 6.2, 6.3, 6.4_
  
  - [ ]* 3.5 Write property test for timestamp update on modification
    - **Property 7: Timestamp Update on Modification**
    - **Validates: Requirements 5.7**
    - Create posts with known timestamps, update them with random data (100 iterations)
    - Verify updated_at is always greater than original value

- [~] 4. Checkpoint - Ensure controller and model work correctly
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 5. Create Blade views for post listing and search
  - [~] 5.1 Create index.blade.php for post list
    - Create layout with search form (GET method to preserve search term in URL)
    - Display posts in table or card format showing title, author, creation date
    - Add pagination links using Laravel's pagination component
    - Show empty state message when no posts exist
    - Add link to create new post
    - _Requirements: 2.1, 2.4, 2.5, 3.1, 3.4, 3.5_
  
  - [ ]* 5.2 Write property test for reverse chronological ordering
    - **Property 3: Reverse Chronological Ordering**
    - **Validates: Requirements 2.1**
    - Generate random sets of posts with different timestamps (100 iterations)
    - Verify posts are always ordered newest first in the response
  
  - [ ]* 5.3 Write property test for list view field completeness
    - **Property 4: List View Field Completeness**
    - **Validates: Requirements 2.4**
    - Generate random posts (100 iterations)
    - Verify rendered HTML contains title, author, and creation date for each post
  
  - [ ]* 5.4 Write property test for case-insensitive search filtering
    - **Property 5: Case-Insensitive Search Filtering**
    - **Validates: Requirements 3.1**
    - Generate random posts with and without search terms in various cases (100 iterations)
    - Verify all matching posts appear, no non-matching posts appear, case-insensitive

- [ ] 6. Create Blade views for post creation, detail, and editing
  - [~] 6.1 Create create.blade.php for new post form
    - Create form with fields: title (text input), content (textarea), author (text input)
    - Display validation errors using @error directive
    - Preserve old input values using old() helper on validation failure
    - Add submit and cancel buttons
    - _Requirements: 1.1, 1.2, 1.3, 1.4_
  
  - [~] 6.2 Create show.blade.php for post detail view
    - Display all post fields: title, content, author, created_at, updated_at
    - Add edit and delete buttons
    - Add back to list link
    - _Requirements: 4.2, 4.4_
  
  - [ ]* 6.3 Write property test for detail view field completeness
    - **Property 6: Detail View Field Completeness**
    - **Validates: Requirements 4.2**
    - Generate random posts (100 iterations)
    - Verify rendered HTML contains title, content, author, created_at, and updated_at
  
  - [~] 6.4 Create edit.blade.php for post edit form
    - Create form with pre-filled fields using post data
    - Display validation errors using @error directive
    - Preserve old input values using old() helper on validation failure
    - Add update and cancel buttons
    - Use PUT method with @method directive
    - _Requirements: 5.1, 5.2, 5.3, 5.4_

- [ ] 7. Configure routes and finalize application
  - [~] 7.1 Add RESTful resource routes in web.php
    - Add Route::resource('posts', PostController::class) to generate all RESTful routes
    - Verify all routes are correctly mapped to controller methods
    - _Requirements: 8.5_
  
  - [~] 7.2 Add delete confirmation functionality
    - Implement delete confirmation using form with DELETE method
    - Add JavaScript confirmation dialog or create confirmation page
    - _Requirements: 6.1_
  
  - [ ]* 7.3 Write integration tests for complete CRUD workflows
    - Test creating a post with valid data and verifying database persistence
    - Test updating a post and verifying changes are saved
    - Test deleting a post and verifying removal from database
    - Test pagination behavior with more than 10 posts
    - Test search functionality with pagination preservation

- [~] 8. Final checkpoint - Ensure all tests pass and application is complete
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Property tests validate universal correctness properties from the design document
- Integration tests validate complete workflows and Laravel framework integration
- The application follows Laravel's MVC architecture and RESTful conventions
- All validation is handled by Laravel's built-in validation system
- Pagination is set to 10 posts per page throughout the application
- Search functionality is case-insensitive and preserves pagination

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1"] },
    { "id": 1, "tasks": ["1.2", "1.3"] },
    { "id": 2, "tasks": ["2.1"] },
    { "id": 3, "tasks": ["2.2", "2.3", "2.4"] },
    { "id": 4, "tasks": ["3.1", "3.2"] },
    { "id": 5, "tasks": ["3.3", "3.4", "3.5"] },
    { "id": 6, "tasks": ["5.1", "6.1", "6.2", "6.4"] },
    { "id": 7, "tasks": ["5.2", "5.3", "5.4", "6.3"] },
    { "id": 8, "tasks": ["7.1"] },
    { "id": 9, "tasks": ["7.2", "7.3"] }
  ]
}
```
