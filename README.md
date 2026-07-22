# Laravel + MongoDB E-Commerce API

A production-grade REST API for an online retailer built with Laravel 11/12, MySQL, MongoDB, and Redis.

## Architecture

This project implements a clean architecture pattern to handle high-volume product catalogs alongside ACID-compliant transactional data.

* **MySQL**: Stores relational, transactional data (`users`, `orders`, `categories`).
* **MongoDB**: Stores high-volume, unstructured product catalogs (`products`).
* **Redis**: Used for caching (tag-based caching for products), queuing (background jobs), and rate limiting.
* **Service/Repository Pattern**: Business logic is decoupled from controllers and database logic is encapsulated in repositories.

## Requirements

* Docker and Docker Compose

## Quick Start (Docker)

1. Clone the repository.
2. Copy the environment file: `cp .env.example .env`
3. Bring up the Docker containers: `docker compose up -d`
4. Install dependencies: `docker compose exec app composer install`
5. Generate application key: `docker compose exec app php artisan key:generate`
6. Run MySQL and MongoDB migrations: `docker compose exec app php artisan migrate`
7. Seed the database (creates an Admin, 10 Categories, and 50,000 Products): `docker compose exec app php artisan db:seed`
8. Create MongoDB Indexes: `docker compose exec app php artisan db:mongo-indexes`

The API will be available at `http://localhost:8000`.

## API Endpoints

### Authentication
* `POST /api/register` - Register a new user
* `POST /api/login` - Login and receive a Sanctum token
* `POST /api/logout` - Logout (requires token)
* `GET /api/me` - Get current user profile (requires token)

### Products (MongoDB)
* `GET /api/products` - List products (cursor pagination, caching, rate limited)
  * Supports `?category_id=X`, `?min_price=X`, `?max_price=X`, `?search=query`
* `GET /api/products/{id}` - Get a single product
* `POST /api/products` - Create a product (Admin only, invalidates cache)
* `PUT /api/products/{id}` - Update a product (Admin only, invalidates cache)
* `DELETE /api/products/{id}` - Delete a product (Admin only, invalidates cache)

### Categories (MySQL)
* `GET /api/categories` - List categories
* `POST /api/categories` - Create a category (Admin only)
* `PUT /api/categories/{id}` - Update a category (Admin only)
* `DELETE /api/categories/{id}` - Delete a category (Admin only)

### Orders (MySQL + MongoDB)
* `GET /api/orders` - List current user's orders
* `POST /api/orders` - Create a new order (ACID compliant transaction across MySQL and MongoDB)
* `GET /api/orders/{id}` - Get order details

## Testing & Quality

* **PHPUnit**: Feature and unit tests run against an in-memory SQLite database and test MongoDB instance.
  * Run tests: `docker compose exec app php artisan test`
* **Larastan/PHPStan**: Static analysis configured for Level 5.
  * Run static analysis: `docker compose exec app ./vendor/bin/phpstan analyse`
* **Laravel Pint**: Code style fixer.
  * Run code style check: `docker compose exec app ./vendor/bin/pint --test`

## CI/CD
A GitHub Actions workflow is included (`.github/workflows/ci.yml`) to automatically run static analysis, code styling checks, and the PHPUnit test suite on push to `main`.

This is new feature on branch-2