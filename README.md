# Laptop Rental Management System

## Project Overview

The Laptop Rental Management System is a Laravel-based web application designed to manage laptop inventory and rental reservations.

The project includes user authentication, laptop inventory management, laptop search functionality, and rental reservation management.

## Technologies Used

- PHP and Laravel
- SQLite for local development and automated testing
- Blade templates
- Pest / PHPUnit for automated testing
- Git and GitHub for version control

## Features

### User Authentication

- User registration and login
- Authentication-protected application routes
- User account management

### Laptop Inventory

- Laptop records containing brand, model, serial number, daily rental rate, and availability
- Laptop inventory pages
- Search by brand, model, or serial number

### Rental Management

- Create rental reservations
- View personal reservations
- Update existing reservations
- Delete reservations
- Prevent reservations for unavailable laptops
- Reject overlapping rental dates
- Validate reservation dates
- Restrict modification of reservations to their owners

## Installation and Setup

1. Clone the GitHub repository.
2. Install PHP dependencies:

    `composer install`

3. Install JavaScript dependencies:

    `npm install`

4. Copy the environment file:

    `cp .env.example .env`

5. Generate the Laravel application key:

    `php artisan key:generate`

6. Configure the database in `.env`. For local development, SQLite can be used.
7. Run database migrations:

    `php artisan migrate`

8. Start the development environment using the project's configured development scripts.

## Automated Testing

The project uses Pest and PHPUnit to validate application behavior.

Run the complete test suite:

`php artisan test`

Run rental-service unit tests:

`php artisan test tests/Unit/RentalServiceTest.php`

Run rental-management feature tests:

`php artisan test tests/Feature/RentalManagementTest.php`

Run laptop-search feature tests:

`php artisan test tests/Feature/LaptopSearchTest.php`

### Rental-Service Unit Testing

Tests verify laptop availability, overlapping rental dates, non-overlapping dates, and mocked model behavior.

### Rental-Management Feature Testing

Tests cover:

- Successful rental creation
- Rejection of unavailable laptops
- Rejection of overlapping reservations
- Reservations with cancelled status not blocking new requests
- Successful reservation updates
- Rejection of conflicting updates
- Invalid date validation
- Unauthorized editing, updating, and deletion
- Mocked service responses for successful and unsuccessful bookings

### Search Feature Testing

Tests cover:

- Brand searches
- Model searches
- Serial-number searches
- Searches with no matches
- Empty searches
- Partial brand matches
- Lowercase searches
- Multiple matching results

### Mocking and Stubbing

Mockery is used to simulate service behavior and verify dependency interactions.

The rental-management tests include mocked `RentalService` responses for both conflicting and non-conflicting reservations, allowing controller behavior to be tested independently of the actual conflict-checking query.

## Improvements Based on Instructor Feedback

The testing work was expanded to include:

1. Additional search scenarios with positive and negative assertions.
2. Dedicated unit tests for rental-service behavior.
3. Dependency mocking using Mockery.
4. Successful and unsuccessful reservation workflows.
5. Date validation and authorization scenarios.
6. Centralized rental conflict-checking logic within `RentalService`.
7. Updated testing documentation and execution instructions.

## Testing Results

The final integration branch was tested on December 12, 2026.

- 72 automated tests passed.
- Zero test failures.
- Rental-management, inventory, authentication, and search tests were executed together.
- Rental date assertions were updated for compatibility with the integrated database configuration.

Run the complete suite with:

`php artisan test`

These results were verified locally on
`feature/final-integration`.

Production deployment and final main-branch verification
remain outstanding.

## Collaboration and Integration

The project includes contributions to laptop inventory, search functionality, rental management, automated testing, and deployment configuration.

The final integrated application must be verified after development branches are merged. Deployment configuration and production functionality should be tested separately from local development.

## Repository

https://github.com/anahyap/laptop-rental-system
