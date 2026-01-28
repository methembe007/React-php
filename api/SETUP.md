# Setup and Testing Guide

## Quick Start

### 1. Install Dependencies

```bash
cd api
composer install
```

### 2. Setup Database

Create PostgreSQL database:

```bash
# Connect to PostgreSQL
psql -U postgres

# Create database and user
CREATE DATABASE auth_database;
CREATE USER auth_user WITH PASSWORD 'auth_password';
GRANT ALL PRIVILEGES ON DATABASE auth_database TO auth_user;
\q

# Run schema migration
psql -U auth_user -d auth_database -f config/database.sql
```

### 3. Configure Application

Update `config/database.php` with your database credentials:

```php
$host = 'localhost';
$port = 5432;
$dbname = 'auth_database';
$user = 'auth_user';
$password = 'auth_password';
```

Generate and set a strong JWT secret in `config/jwt.php`:

```bash
# Generate secret
php -r "echo bin2hex(random_bytes(32));"

# Update config/jwt.php with the generated secret
```

### 4. Start Server

```bash
php -S localhost:8000
```

The API will be available at `http://localhost:8000`

## Running Tests

### Unit Tests

Run all unit tests:

```bash
composer test:unit
```

Or run specific test files:

```bash
vendor/bin/phpunit tests/unit/PasswordServiceTest.php
vendor/bin/phpunit tests/unit/JWTServiceTest.php
vendor/bin/phpunit tests/unit/ValidationServiceTest.php
```

### Manual Integration Tests

Run the manual test script:

```bash
php tests/manual_test.php
```

This will test:
- ✅ User registration
- ✅ Duplicate email rejection
- ✅ User login
- ✅ Invalid credentials rejection
- ✅ Protected endpoint access with valid token
- ✅ Protected endpoint rejection without token
- ✅ Protected endpoint rejection with invalid token
- ✅ Email validation
- ✅ Password validation

### Test Coverage

Generate code coverage report:

```bash
composer test:coverage
```

View the report at `coverage/index.html`

## Manual API Testing

### Using cURL

#### Register a new user

```bash
curl -X POST http://localhost:8000/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "TestPass123!"
  }'
```

Expected response (201):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "test@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

#### Login

```bash
curl -X POST http://localhost:8000/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "TestPass123!"
  }'
```

Expected response (200):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "test@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

#### Access protected endpoint

```bash
# Replace YOUR_TOKEN with the token from login response
curl -X GET http://localhost:8000/api/auth/me.php \
  -H "Authorization: Bearer YOUR_TOKEN"
```

Expected response (200):
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "email": "test@example.com",
      "created_at": "2026-01-28T10:30:00Z",
      "updated_at": null
    }
  }
}
```

### Using Postman

1. Import the API endpoints:
   - POST `http://localhost:8000/api/auth/register.php`
   - POST `http://localhost:8000/api/auth/login.php`
   - GET `http://localhost:8000/api/auth/me.php`

2. Set headers:
   - `Content-Type: application/json`
   - `Authorization: Bearer <token>` (for protected endpoints)

3. Test the flow:
   - Register → Login → Access protected endpoint

## Troubleshooting

### Database Connection Issues

**Error:** "Database connection failed"

**Solutions:**
1. Verify PostgreSQL is running:
   ```bash
   sudo systemctl status postgresql
   ```

2. Check database credentials in `config/database.php`

3. Verify database exists:
   ```bash
   psql -U postgres -l
   ```

4. Check PostgreSQL logs:
   ```bash
   sudo tail -f /var/log/postgresql/postgresql-*.log
   ```

### JWT Token Issues

**Error:** "Invalid or expired token"

**Solutions:**
1. Verify JWT_SECRET is set in `config/jwt.php`
2. Check token expiration (default 24 hours)
3. Ensure token is sent in correct format: `Bearer <token>`

### Permission Issues

**Error:** "Permission denied"

**Solutions:**
1. Check file permissions:
   ```bash
   chmod -R 755 api/
   ```

2. Ensure PHP has write access to log directory

### Port Already in Use

**Error:** "Address already in use"

**Solutions:**
1. Use a different port:
   ```bash
   php -S localhost:8001
   ```

2. Kill process using port 8000:
   ```bash
   # Find process
   lsof -i :8000
   
   # Kill process
   kill -9 <PID>
   ```

## Development Workflow

### 1. Make Changes

Edit files in the appropriate directories:
- `services/` - Business logic
- `repositories/` - Database operations
- `models/` - Data models
- `auth/` - API endpoints
- `middleware/` - Request middleware

### 2. Run Tests

```bash
composer test:unit
```

### 3. Test Manually

```bash
php tests/manual_test.php
```

### 4. Check Code

Ensure:
- All database queries use prepared statements
- All inputs are validated and sanitized
- Errors are handled properly
- Responses use Response utility

### 5. Update Documentation

Update README.md if adding new endpoints or features

## Database Management

### View Users

```bash
psql -U auth_user -d auth_database -c "SELECT id, email, created_at FROM users;"
```

### Reset Database

```bash
psql -U auth_user -d auth_database -c "TRUNCATE users RESTART IDENTITY CASCADE;"
```

### Backup Database

```bash
pg_dump -U auth_user auth_database > backup.sql
```

### Restore Database

```bash
psql -U auth_user -d auth_database < backup.sql
```

## Performance Testing

### Using Apache Bench

Test registration endpoint:

```bash
ab -n 100 -c 10 -p register.json -T application/json \
  http://localhost:8000/api/auth/register.php
```

Where `register.json` contains:
```json
{"email":"test@example.com","password":"TestPass123!"}
```

### Using wrk

```bash
wrk -t4 -c100 -d30s --latency http://localhost:8000/api/auth/login.php
```

## Security Testing

### Test SQL Injection

Try injecting SQL in email field:
```bash
curl -X POST http://localhost:8000/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com OR 1=1--","password":"test"}'
```

Should return validation error, not SQL error.

### Test XSS

Try injecting script in email:
```bash
curl -X POST http://localhost:8000/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{"email":"<script>alert(1)</script>@example.com","password":"TestPass123!"}'
```

Should sanitize input and return validation error.

### Test Token Tampering

1. Get a valid token
2. Modify the payload
3. Try to access protected endpoint

Should return "Invalid or expired token" error.

## Next Steps

1. ✅ API is working
2. ⚠️ Add rate limiting
3. ⚠️ Add email verification
4. ⚠️ Add password reset
5. ⚠️ Add refresh tokens
6. ⚠️ Add user profile endpoints
7. ⚠️ Deploy to production

## Support

For issues:
1. Check logs in PHP error log
2. Review SECURITY.md for security best practices
3. Check README.md for API documentation
4. Review code in relevant service/repository files
