# PHP Authentication REST API

A secure REST API for user authentication built with PHP and PostgreSQL, featuring JWT token-based authentication, password hashing, and comprehensive input validation.

## Features

- ✅ User registration with email and password
- ✅ User login with JWT token generation
- ✅ Protected endpoints with JWT authentication
- ✅ Bcrypt password hashing (cost factor 12)
- ✅ Comprehensive input validation
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS prevention (input sanitization)
- ✅ CORS configuration
- ✅ Standardized JSON responses
- ✅ Error handling and logging

## Requirements

- PHP 8.0 or higher
- PostgreSQL 12 or higher
- PHP Extensions:
  - PDO
  - pdo_pgsql
  - json
  - mbstring

## Installation

### 1. Database Setup

Create the PostgreSQL database and user:

```sql
CREATE DATABASE auth_database;
CREATE USER auth_user WITH PASSWORD 'auth_password';
GRANT ALL PRIVILEGES ON DATABASE auth_database TO auth_user;
```

Run the schema migration:

```bash
psql -U auth_user -d auth_database -f api/config/database.sql
```

### 2. Configuration

Update database credentials in `api/config/database.php`:

```php
$host = 'localhost';
$port = 5432;
$dbname = 'auth_database';
$user = 'auth_user';
$password = 'auth_password';
```

Update JWT secret in `api/config/jwt.php`:

```php
const JWT_SECRET = 'your-secret-key-change-this-in-production-min-32-chars';
```

**Important:** Generate a strong secret for production:
```bash
php -r "echo bin2hex(random_bytes(32));"
```

### 3. Start PHP Server

```bash
cd api
php -S localhost:8000
```

The API will be available at `http://localhost:8000`

## API Endpoints

### Register User

**POST** `/api/auth/register.php`

Request:
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!"
}
```

Success Response (201):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

Error Response (400/409):
```json
{
  "success": false,
  "error": {
    "message": "Email already exists",
    "code": "EMAIL_EXISTS"
  }
}
```

### Login User

**POST** `/api/auth/login.php`

Request:
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!"
}
```

Success Response (200):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

Error Response (401):
```json
{
  "success": false,
  "error": {
    "message": "Invalid credentials",
    "code": "INVALID_CREDENTIALS"
  }
}
```

### Get Current User (Protected)

**GET** `/api/auth/me.php`

Headers:
```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

Success Response (200):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "user@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    }
  }
}
```

Error Response (401):
```json
{
  "success": false,
  "error": {
    "message": "Missing authentication token",
    "code": "UNAUTHORIZED"
  }
}
```

## Password Requirements

- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character

## Testing

### Manual Testing

Run the manual test script:

```bash
php api/tests/manual_test.php
```

This will test:
- User registration
- Duplicate email rejection
- User login
- Invalid credentials rejection
- Protected endpoint access
- Token validation
- Input validation

### Using cURL

Register a user:
```bash
curl -X POST http://localhost:8000/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"TestPass123!"}'
```

Login:
```bash
curl -X POST http://localhost:8000/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"TestPass123!"}'
```

Access protected endpoint:
```bash
curl -X GET http://localhost:8000/api/auth/me.php \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Project Structure

```
api/
├── auth/
│   ├── register.php          # Registration endpoint
│   ├── login.php             # Login endpoint
│   └── me.php                # Get current user (protected)
├── config/
│   ├── database.php          # Database connection
│   ├── database.sql          # Database schema
│   ├── jwt.php               # JWT configuration
│   └── cors.php              # CORS configuration
├── middleware/
│   └── auth.php              # Authentication middleware
├── services/
│   ├── JWTService.php        # JWT operations
│   ├── PasswordService.php   # Password hashing
│   └── ValidationService.php # Input validation
├── repositories/
│   └── UserRepository.php    # User data access
├── models/
│   └── User.php              # User entity
├── utils/
│   ├── Response.php          # API responses
│   └── ErrorHandler.php      # Error handling
├── tests/
│   └── manual_test.php       # Manual test script
├── README.md                 # This file
└── SECURITY.md               # Security documentation
```

## Security

See [SECURITY.md](SECURITY.md) for detailed security information and best practices.

Key security features:
- Bcrypt password hashing with cost factor 12
- JWT token-based authentication
- SQL injection prevention via prepared statements
- XSS prevention via input sanitization
- CORS configuration
- Secure error handling

## Error Codes

| Code | HTTP Status | Description |
|------|-------------|-------------|
| VALIDATION_ERROR | 400 | Invalid input data |
| INVALID_JSON | 400 | Malformed JSON request |
| UNAUTHORIZED | 401 | Missing or invalid token |
| INVALID_CREDENTIALS | 401 | Wrong email/password |
| USER_NOT_FOUND | 404 | User doesn't exist |
| METHOD_NOT_ALLOWED | 405 | Wrong HTTP method |
| EMAIL_EXISTS | 409 | Email already registered |
| SERVER_ERROR | 500 | Internal server error |
| DATABASE_ERROR | 500 | Database operation failed |
| USER_CREATION_FAILED | 500 | Failed to create user |

## Development

### Adding New Endpoints

1. Create endpoint file in appropriate directory
2. Include required services and utilities
3. Implement request validation
4. Use Response utility for consistent responses
5. Wrap in try-catch with ErrorHandler

Example:
```php
<?php
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/ErrorHandler.php';

try {
    // Your endpoint logic here
    Response::success(['message' => 'Success']);
} catch (Throwable $e) {
    ErrorHandler::handle($e);
}
```

### Adding Protected Endpoints

Use AuthMiddleware to protect endpoints:

```php
<?php
require_once __DIR__ . '/../middleware/auth.php';

$authMiddleware = new AuthMiddleware();
$userData = $authMiddleware->handle();

if (!$userData) {
    exit; // Middleware already sent error response
}

// Access user data
$userId = $userData['user_id'];
$email = $userData['email'];
```

## Production Deployment

Before deploying to production:

1. ✅ Change JWT_SECRET to a strong random string
2. ✅ Update database credentials
3. ✅ Configure CORS for your domain
4. ✅ Enable HTTPS
5. ✅ Set proper file permissions
6. ✅ Configure error logging
7. ✅ Implement rate limiting
8. ✅ Set up database backups
9. ✅ Review SECURITY.md checklist

## License

MIT License

## Support

For issues and questions, please refer to the documentation or create an issue in the repository.
