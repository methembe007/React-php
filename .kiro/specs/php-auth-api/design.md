# Design Document

## Overview

The PHP REST API for authentication provides secure endpoints for user registration, login, and token-based authentication. The system uses PostgreSQL for data persistence, JWT for stateless authentication, and follows REST principles with consistent JSON responses. The architecture emphasizes security through password hashing, prepared statements, and token validation middleware.

## Architecture

### System Architecture

```
┌─────────────────┐
│  Client App     │
│  (React/etc)    │
└────────┬────────┘
         │ HTTP/JSON
         ▼
┌─────────────────────────────────────┐
│         API Layer (PHP)             │
│  ┌──────────────────────────────┐  │
│  │   Routing & Endpoints        │  │
│  │  /api/auth/register          │  │
│  │  /api/auth/login             │  │
│  │  /api/auth/me                │  │
│  └──────────┬───────────────────┘  │
│             │                       │
│  ┌──────────▼───────────────────┐  │
│  │   Middleware Layer           │  │
│  │  - CORS Handler              │  │
│  │  - Auth Middleware           │  │
│  │  - Error Handler             │  │
│  └──────────┬───────────────────┘  │
│             │                       │
│  ┌──────────▼───────────────────┐  │
│  │   Service Layer              │  │
│  │  - JWT Service               │  │
│  │  - Password Service          │  │
│  │  - Validation Service        │  │
│  └──────────┬───────────────────┘  │
│             │                       │
│  ┌──────────▼───────────────────┐  │
│  │   Repository Layer           │  │
│  │  - User Repository           │  │
│  └──────────┬───────────────────┘  │
└─────────────┼───────────────────────┘
              │
              ▼
     ┌────────────────┐
     │   PostgreSQL   │
     │    Database    │
     └────────────────┘
```

### Directory Structure

```
api/
├── auth/
│   ├── register.php          # Registration endpoint
│   ├── login.php             # Login endpoint
│   └── me.php                # Get current user endpoint
├── config/
│   ├── database.php          # Database connection
│   ├── jwt.php               # JWT configuration
│   └── cors.php              # CORS configuration
├── middleware/
│   └── auth.php              # Authentication middleware
├── services/
│   ├── JWTService.php        # JWT token operations
│   ├── PasswordService.php   # Password hashing/verification
│   └── ValidationService.php # Input validation
├── repositories/
│   └── UserRepository.php    # User data access
├── models/
│   └── User.php              # User entity model
├── utils/
│   ├── Response.php          # Standardized API responses
│   └── ErrorHandler.php      # Error handling utilities
└── tests/
    ├── unit/
    │   ├── JWTServiceTest.php
    │   ├── PasswordServiceTest.php
    │   └── ValidationServiceTest.php
    └── integration/
        ├── RegisterTest.php
        ├── LoginTest.php
        └── AuthMiddlewareTest.php
```

## Components and Interfaces

### Database Layer

#### Database Connection (config/database.php)
```php
class Database {
    private static ?PDO $connection = null;
    
    public static function getConnection(): PDO {
        // Returns singleton PDO instance
        // Configuration: host, port, dbname, user, password
        // Error mode: PDO::ERRMODE_EXCEPTION
        // Fetch mode: PDO::FETCH_ASSOC
    }
}
```

#### User Repository (repositories/UserRepository.php)
```php
class UserRepository {
    private PDO $db;
    
    public function create(array $userData): ?User;
    public function findByEmail(string $email): ?User;
    public function findById(int $id): ?User;
    public function emailExists(string $email): bool;
}
```

### Service Layer

#### JWT Service (services/JWTService.php)
```php
class JWTService {
    private string $secret;
    private int $expiry;
    private string $algorithm;
    
    public function generate(array $payload): string;
    public function validate(string $token): ?array;
    public function decode(string $token): ?array;
    private function base64UrlEncode(string $data): string;
    private function base64UrlDecode(string $data): string;
}
```

**Token Structure:**
```json
{
  "header": {
    "alg": "HS256",
    "typ": "JWT"
  },
  "payload": {
    "user_id": 123,
    "email": "user@example.com",
    "iat": 1234567890,
    "exp": 1234571490
  },
  "signature": "..."
}
```

#### Password Service (services/PasswordService.php)
```php
class PasswordService {
    private const COST = 12;
    
    public function hash(string $password): string;
    public function verify(string $password, string $hash): bool;
    public function needsRehash(string $hash): bool;
}
```

#### Validation Service (services/ValidationService.php)
```php
class ValidationService {
    public function validateEmail(string $email): bool;
    public function validatePassword(string $password): array;
    public function sanitizeInput(string $input): string;
    public function validateRegistrationData(array $data): array;
    public function validateLoginData(array $data): array;
}
```

**Password Requirements:**
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one special character

### Middleware Layer

#### Auth Middleware (middleware/auth.php)
```php
class AuthMiddleware {
    private JWTService $jwtService;
    
    public function handle(): ?array;
    private function extractToken(): ?string;
    private function sendUnauthorized(string $message): void;
}
```

**Token Extraction:**
- Reads from `Authorization: Bearer <token>` header
- Validates token format
- Decodes and validates token
- Returns user data or null

### API Endpoints

#### POST /api/auth/register
**Request:**
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!"
}
```

**Success Response (201):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 123,
      "email": "user@example.com",
      "created_at": "2026-01-25T10:30:00Z"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

**Error Response (400/409):**
```json
{
  "success": false,
  "error": {
    "message": "Email already exists",
    "code": "EMAIL_EXISTS"
  }
}
```

#### POST /api/auth/login
**Request:**
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 123,
      "email": "user@example.com"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

**Error Response (401):**
```json
{
  "success": false,
  "error": {
    "message": "Invalid credentials",
    "code": "INVALID_CREDENTIALS"
  }
}
```

#### GET /api/auth/me
**Headers:**
```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

**Success Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 123,
      "email": "user@example.com",
      "created_at": "2026-01-25T10:30:00Z"
    }
  }
}
```

### Utility Components

#### Response Utility (utils/Response.php)
```php
class Response {
    public static function success(mixed $data, int $statusCode = 200): void;
    public static function error(string $message, string $code, int $statusCode = 400): void;
    private static function send(array $data, int $statusCode): void;
}
```

#### Error Handler (utils/ErrorHandler.php)
```php
class ErrorHandler {
    public static function handle(Throwable $e): void;
    public static function handleValidationErrors(array $errors): void;
    private static function logError(Throwable $e): void;
}
```

## Data Models

### User Entity (models/User.php)
```php
class User {
    public int $id;
    public string $email;
    public string $password_hash;
    public string $created_at;
    public ?string $updated_at;
    
    public function toArray(): array;
    public function toPublicArray(): array; // Excludes password_hash
}
```

### Database Schema

#### Users Table
```sql
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_users_email ON users(email);
```

## Error Handling

### Error Types and HTTP Status Codes

| Error Type | HTTP Status | Error Code | Description |
|------------|-------------|------------|-------------|
| Validation Error | 400 | VALIDATION_ERROR | Invalid input data |
| Unauthorized | 401 | UNAUTHORIZED | Missing or invalid token |
| Invalid Credentials | 401 | INVALID_CREDENTIALS | Wrong email/password |
| Email Exists | 409 | EMAIL_EXISTS | Duplicate email registration |
| Server Error | 500 | SERVER_ERROR | Internal server error |
| Database Error | 500 | DATABASE_ERROR | Database operation failed |

### Error Response Format
```json
{
  "success": false,
  "error": {
    "message": "Human-readable error message",
    "code": "ERROR_CODE",
    "details": {} // Optional validation details
  }
}
```

### Exception Handling Strategy
1. **Validation Errors**: Caught at service layer, return 400 with details
2. **Database Errors**: Caught at repository layer, logged and return 500
3. **Authentication Errors**: Return 401 with generic message
4. **Unexpected Errors**: Caught by global handler, logged, return 500

## Security Considerations

### Password Security
- **Hashing Algorithm**: bcrypt with cost factor 12
- **Salt**: Automatically generated by bcrypt
- **Storage**: Only hashed passwords stored in database
- **Verification**: Constant-time comparison via password_verify()

### JWT Security
- **Secret Key**: Strong random string (minimum 32 characters)
- **Algorithm**: HMAC SHA-256 (HS256)
- **Expiration**: 24 hours (86400 seconds)
- **Storage**: Client-side (localStorage/sessionStorage)
- **Transmission**: HTTPS only in production

### SQL Injection Prevention
- **Prepared Statements**: All queries use PDO prepared statements
- **Parameter Binding**: All user inputs bound as parameters
- **Input Sanitization**: Additional sanitization via ValidationService

### CORS Configuration
```php
// config/cors.php
header('Access-Control-Allow-Origin: http://localhost:3000');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Credentials: true');
```

### Input Validation
- **Email**: RFC 5322 compliant validation
- **Password**: Complexity requirements enforced
- **Sanitization**: HTML entities encoded, SQL injection prevented
- **Type Checking**: Strict type validation for all inputs

## Testing Strategy

### Unit Tests

#### JWT Service Tests
- Token generation with valid payload
- Token validation with valid/invalid/expired tokens
- Token decoding and payload extraction
- Signature verification

#### Password Service Tests
- Password hashing produces different hashes for same input
- Password verification with correct/incorrect passwords
- Rehash detection for outdated algorithms

#### Validation Service Tests
- Email validation with valid/invalid formats
- Password complexity validation
- Input sanitization removes dangerous characters

### Integration Tests

#### Registration Endpoint Tests
- Successful registration with valid data
- Duplicate email rejection (409)
- Invalid email format rejection (400)
- Weak password rejection (400)
- Missing fields rejection (400)

#### Login Endpoint Tests
- Successful login with correct credentials
- Failed login with incorrect password (401)
- Failed login with non-existent email (401)
- Missing credentials rejection (400)

#### Auth Middleware Tests
- Valid token allows access
- Invalid token denies access (401)
- Expired token denies access (401)
- Missing token denies access (401)

### Test Database
- Separate test database: `auth_database_test`
- Reset database before each test
- Use transactions for test isolation
- Seed test data as needed

### Testing Tools
- **PHPUnit**: Primary testing framework
- **Database Fixtures**: Test data setup
- **HTTP Mocking**: For endpoint testing
- **Coverage**: Aim for >80% code coverage

## Performance Considerations

### Database Optimization
- **Indexes**: Email column indexed for fast lookups
- **Connection Pooling**: Reuse database connections
- **Prepared Statements**: Cached query plans

### Caching Strategy
- **JWT Validation**: Cache decoded tokens (short TTL)
- **User Lookups**: Consider caching user data
- **Database Connections**: Singleton pattern for connection reuse

### Response Time Targets
- Registration: < 500ms
- Login: < 300ms
- Token Validation: < 50ms

## Deployment Considerations

### Environment Configuration
```php
// .env or environment variables
DB_HOST=localhost
DB_PORT=5432
DB_NAME=auth_database
DB_USER=auth_user
DB_PASSWORD=secure_password
JWT_SECRET=your-secret-key-here
JWT_EXPIRY=86400
CORS_ORIGIN=https://yourdomain.com
```

### Production Requirements
- HTTPS enforced for all endpoints
- Strong JWT secret (32+ random characters)
- Database credentials secured
- Error logging configured
- CORS restricted to specific origins
- Rate limiting implemented
- Input size limits enforced

### Database Migration
```sql
-- Initial migration
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_users_email ON users(email);
```
