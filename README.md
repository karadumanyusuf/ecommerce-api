# Ecommerce API

A RESTful E-Commerce API built with **Laravel 12** following REST principles.  
The project includes JWT Authentication, Role-Based Authorization, Product & Category Management, Shopping Cart, Checkout, and Order Management.

---

# Technologies

- Laravel 12
- PHP 8.2
- PostgreSQL
- Docker
- JWT Authentication
- REST API
- Postman
- Git & GitHub

---

# Features

- JWT Authentication
- User Registration & Login
- User Profile
- Update Profile
- Role-Based Authorization (Admin/User)
- Category CRUD
- Product CRUD
- Product Search
- Product Filtering
- Product Pagination
- Shopping Cart
- Checkout
- Order History
- Form Request Validation
- API Resources
- Service Layer Architecture
- PostgreSQL Database
- Docker Support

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

## 6. Start PostgreSQL (Docker)

```bash
docker compose up -d
```

If your Docker version uses the old syntax:

```bash
docker-compose up -d
```

Verify that the container is running:

```bash
docker ps
```

---

## 7. Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

---

## 8. Start Laravel

```bash
php artisan serve
```

Laravel will run at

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

After logging in, use the returned token for protected routes.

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

### Search Example

```
GET /api/products?search=iphone
```

### Category Filter

```
GET /api/products?category_id=1
```

### Price Filter

```
GET /api/products?min_price=1000&max_price=5000
```

### Pagination

```
GET /api/products?limit=10&page=2
```

---

## Cart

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
 │   ├── Requests/
 │   └── Resources/
 ├── Models/
 ├── Services/
 └── Traits/

database/
 ├── migrations/
 └── seeders/

routes/
 └── api.php
```

---

# Security

- JWT Authentication
- Role-Based Authorization
- Laravel Form Request Validation
- SQL Injection Protection (Eloquent ORM)
- Password Hashing
- Route Middleware
- Database Transactions during Checkout

---

# Testing

The project was tested using **Postman**.

Included:

- Authentication
- Categories
- Products
- Cart
- Checkout
- Orders

---

# Author

**Yusuf Karaduman**

GitHub:

https://github.com/karadumanyusuf
