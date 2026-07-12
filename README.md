# Ecommerce API

A RESTful E-Commerce API built with **Laravel 12** following REST principles.

This project provides a complete backend solution for an e-commerce application including authentication, product management, shopping cart, checkout, and order management.

---

# Tech Stack

- Laravel 12
- PHP 8.2
- PostgreSQL
- Docker (PostgreSQL)
- JWT Authentication
- REST API
- Postman
- Git & GitHub

---

# Features

- JWT Authentication
- User Registration & Login
- User Profile
- Profile Update
- Role-Based Authorization (Admin/User)
- Category CRUD
- Product CRUD
- Product Search
- Product Filtering
- Product Pagination
- Shopping Cart Management
- Checkout System
- Order History
- Form Request Validation
- API Resources
- Service Layer Architecture
- PostgreSQL Database
- Dockerized PostgreSQL

---

# Installation

## 1. Clone Repository

```bash
git clone https://github.com/karadumanyusuf/ecommerce-api.git
```

```bash
cd ecommerce-api
```

---

## 2. Install Dependencies

```bash
composer install
```

---

## 3. Copy Environment File

```bash
cp .env.example .env
```

---

## 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 5. Generate JWT Secret

```bash
php artisan jwt:secret
```

---

## 6. Run PostgreSQL with Docker

```bash
docker run --name ecommerce-postgres ^
-p 5432:5432 ^
-e POSTGRES_DB=ecommerce_api ^
-e POSTGRES_USER=postgres ^
-e POSTGRES_PASSWORD=postgres123 ^
-d postgres:17
```

Verify the container:

```bash
docker ps
```

---

## 7. Configure Database

Update your `.env` file.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ecommerce_api
DB_USERNAME=postgres
DB_PASSWORD=postgres123
```

---

## 8. Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

---

## 9. Start Laravel

```bash
php artisan serve
```

Application URL

```
http://127.0.0.1:8000
```

---

# Authentication

The API uses **JWT Authentication**.

## Register

```
POST /api/register
```

## Login

```
POST /api/login
```

Use the returned token for protected routes.

Example:

```
Authorization: Bearer YOUR_TOKEN
```

---

# Sample Users

## Admin

```
Email: admin@test.com
Password: 12345678
```

---

## User

```
Email: user@test.com
Password: 12345678
```

---

# API Endpoints

## Authentication

| Method | Endpoint      |
| ------ | ------------- |
| POST   | /api/register |
| POST   | /api/login    |
| GET    | /api/profile  |
| PUT    | /api/profile  |
| POST   | /api/logout   |

---

## Categories

| Method | Endpoint             |
| ------ | -------------------- |
| GET    | /api/categories      |
| GET    | /api/categories/{id} |
| POST   | /api/categories      |
| PUT    | /api/categories/{id} |
| DELETE | /api/categories/{id} |

---

## Products

| Method | Endpoint           |
| ------ | ------------------ |
| GET    | /api/products      |
| GET    | /api/products/{id} |
| POST   | /api/products      |
| PUT    | /api/products/{id} |
| DELETE | /api/products/{id} |

### Search

```
GET /api/products?search=iphone
```

### Filter by Category

```
GET /api/products?category_id=1
```

### Filter by Price

```
GET /api/products?min_price=1000&max_price=5000
```

### Pagination

```
GET /api/products?limit=10&page=2
```

---

## Shopping Cart

| Method | Endpoint             |
| ------ | -------------------- |
| GET    | /api/cart            |
| POST   | /api/cart/items      |
| PUT    | /api/cart/items/{id} |
| DELETE | /api/cart/items/{id} |
| DELETE | /api/cart            |

---

## Orders

| Method | Endpoint             |
| ------ | -------------------- |
| POST   | /api/orders/checkout |
| GET    | /api/orders          |
| GET    | /api/orders/{id}     |

---

# Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Services/
└── Traits/

database/
├── migrations/
├── seeders/
└── factories/

routes/
└── api.php
```

---

# Database

The project uses **PostgreSQL**.

A SQL dump is included for quick database restoration.

```
ecommerce_api.sql
```

---

# Postman Collection

The complete API collection is included.

```
Ecommerce_API.postman_collection.json
```

It contains requests for:

- Authentication
- Categories
- Products
- Shopping Cart
- Checkout
- Orders

---

# Security

- JWT Authentication
- Role-Based Authorization
- Laravel Form Request Validation
- SQL Injection Protection (Eloquent ORM & Query Builder)
- Password Hashing
- Route Middleware
- Database Transactions during Checkout

---

# Testing

The API was tested using **Postman**.

Test coverage includes:

- Authentication
- Categories
- Products
- Cart
- Checkout
- Orders

---

# Future Improvements

- Product Image Upload
- Refresh Token Support
- Email Verification
- Password Reset
- API Rate Limiting
- Swagger / OpenAPI Documentation

---

# Author

**Yusuf Karaduman**

GitHub

https://github.com/karadumanyusuf

Repository

https://github.com/karadumanyusuf/ecommerce-api
