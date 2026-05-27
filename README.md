# books

This project was developed as part of a Backend Developer assignment using CodeIgniter 4, MySQL and JWT authentication.

The API provides user authentication and a complete Books CRUD module with search, pagination and soft delete functionality.

---

## Tech Stack

- PHP 8.2+
- CodeIgniter 4
- MySQL / MariaDB
- JWT Authentication (`firebase/php-jwt`)

---

## Project Structure

```bash
app/
 ├── Controllers/
 ├── Filters/
 ├── Libraries/
 ├── Models/
 └── Database/

database/
postman/
```

Main modules used in the project:

- `Auth` controller for user registration and login
- `Books` controller for CRUD operations
- `JwtAuth` filter for route protection
- `JwtService` for token generation and validation
- Models for database operations

---

# Installation

## Requirements

- PHP 8.2+
- Composer
- MySQL / MariaDB
- XAMPP / Apache (optional)

---

## 1. Clone or Download the Project

Place the project inside your XAMPP `htdocs` folder or any PHP server directory.

---

## 2. Install Dependencies

Run the following command:

```bash
composer install
```

---

## 3. Configure Environment File

Copy the environment file:

```bash
cp env .env
```

Update database configuration inside `.env` if needed.

Example:

```env
database.default.hostname = localhost
database.default.database = books_api_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

---

## 4. Run the Project

You can run the project using Apache/XAMPP.

Base URL:

```bash
http://localhost/books_assessment_project
```

---

# Database Setup

There are two ways to setup the database.

## Option 1 — Import SQL Dump

Run:

```bash
mysql -u root < database/books_api_dump.sql
```

This will:
- create the database
- create required tables
- insert sample books data

No demo user is added by default. You can register using the API.

---

## Option 2 — Run Migration and Seeder

Create database manually:

```sql
CREATE DATABASE books_api_db;
```

Then run:

```bash
php spark migrate
php spark db:seed BooksSeeder
```

---

# JWT Configuration

JWT settings are available inside `.env`:

```env
jwt.secret = "your-secret-key"
jwt.algo   = "HS256"
jwt.ttl    = 86400
jwt.issuer = "ci4-books"
```

Protected APIs require:

```bash
Authorization: Bearer <token>
```

---

# API Endpoints

## Authentication APIs

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/auth/register` | Register new user |
| POST | `/auth/login` | Login user |
| GET | `/auth/profile` | Get logged-in user profile |

---

## Books APIs

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/books` | Get books list |
| GET | `/books/{id}` | Get single book |
| POST | `/books` | Create new book |
| PUT | `/books/{id}` | Update existing book |
| DELETE | `/books/{id}` | Soft delete book |

---

# Features

- JWT Authentication
- User Registration & Login
- Protected APIs
- Books CRUD Operations
- Search Functionality
- Pagination
- Soft Delete
- Request Validation
- Consistent JSON Responses

---

# Sample Requests

## Register User

```http
POST /auth/register
```

Request Body:

```json
{
  "name": "Rakesh Kumar",
  "email": "rakesh@gmail.com",
  "password": "Rakesh@123"
}
```

---

## Login User

```http
POST /auth/login
```

Request Body:

```json
{
  "email": "rakesh@gmail.com",
  "password": "Rakesh@123"
}
```

---

## Create Book

```http
POST /books
```

Request Body:

```json
{
  "title": "Test Book",
  "author": "Rakesh Kumar",
  "price": 499
}
```

---

# Response Format

## Success Response

```json
{
  "status": true,
  "message": "Success message",
  "data": {}
}
```

## Error Response

```json
{
  "status": false,
  "message": "Validation failed",
  "errors": {}
}
```

---

# Security

- JWT authentication used for protected routes
- Passwords stored using bcrypt hashing
- Request validation implemented on all APIs
- Query Builder used to prevent SQL injection
- Soft delete implemented for books

---

# Postman Collection

Import the collection from:

```bash
postman/ci4-books.postman_collection.json
```

The collection contains:
- Register API
- Login API
- Profile API
- Books CRUD APIs

Set the collection variable:

```bash
base_url = http://localhost/books_assessment_project
```

---

# Sample Data

- Sample books are already seeded
- Users need to register manually using the register API

---

# Deliverables

- Complete CodeIgniter 4 source code
- SQL dump file
- README documentation
- Postman collection

---

# Note

This project was created for assessment purposes with focus on clean code structure, authentication handling and proper MVC implementation in CodeIgniter 4.

---

# License

MIT