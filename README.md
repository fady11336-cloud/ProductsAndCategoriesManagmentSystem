# Products & Categories Management System

A RESTful API built with **Laravel 13** for managing products and categories, with JWT authentication and role-based access control.

## Features

### Authentication
- User Registration & Login using JWT Authentication.
- JWT Token Refresh & Logout.
- Get Authenticated User Profile.
- Email Verification.
- Resend Email Verification.
- Forgot Password & Reset Password.

### Authorization
- Role-Based Access Control (RBAC).
- Admin and User roles.
- Custom Admin Middleware.
- Policy-based authorization for changing user roles.

### Products
- Create, Read, Update, and Delete Products (Admin only).
- View all products.
- View a single product.
- Associate products with categories.

### Categories
- Create, Read, Update, and Delete Categories (Admin only).
- View all categories.
- View a single category.

### Security
- Request Validation.
- Password Hashing.
- API Rate Limiting.
- Protected Routes using JWT.
- Signed Email Verification URLs.

## Tech Stack

- PHP
- Laravel 13
- SQLite
- JWT Authentication
- RESTful API
- Postman

## Installation

1. Clone the repository:

```bash
git clone https://github.com/fady11336-cloud/ProductsAndCategoriesManagmentSystem.git
```

2. Navigate to the project directory:

```bash
cd ProductsAndCategoriesManagmentSystem
```

3. Install dependencies:

```bash
composer install
```

4. Create your environment file:

```bash
cp .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Configure your database and mail settings in the `.env` file.

7. Run database migrations and seed the database:

```bash
php artisan migrate --seed
```

8. Generate the JWT secret:

```bash
php artisan jwt:secret
```

9. Start the development server:

```bash
php artisan serve
```

## API Authentication

Most API endpoints require a JWT access token.

Add the following header to protected requests:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
```

## User Roles

| Role | Permissions |
|---|---|
| Admin | Full CRUD access to products and categories, and user role management |
| User | View products and categories |

## Environment Configuration

Make sure to configure the following environment variables:

- Database connection settings.
- Mail server credentials.
- JWT configuration.

**Note:** Never commit your `.env` file or expose your credentials in the repository.

## Author

**Fady Osama Halim**

GitHub: [fady11336-cloud](https://github.com/fady11336-cloud)