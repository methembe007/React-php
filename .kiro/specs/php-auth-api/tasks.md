# Implementation Plan

- [x] 1. Set up database schema and connection


  - Create PostgreSQL users table with proper schema (id, email, password_hash, created_at, updated_at)
  - Add email index for performance optimization
  - Fix database connection configuration in api/config/database.php (correct typos and syntax errors)
  - Test database connection and error handling
  - _Requirements: 4.1, 4.2, 4.3, 4.5_





- [x] 2. Implement core service classes


- [x] 2.1 Create PasswordService for secure password handling

  - Write PasswordService class with hash() method using bcrypt with cost factor 12


  - Implement verify() method for password verification
  - Add needsRehash() method to detect outdated hashes
  - _Requirements: 1.5, 7.1_


- [ ] 2.2 Create JWTService for token operations
  - Implement JWT token generation with HS256 algorithm


  - Write token validation method with expiration checking
  - Create token decoding method to extract payload
  - Implement base64Url encoding/decoding helpers
  - Configure JWT secret and expiry in api/config/jwt.php
  - _Requirements: 2.1, 2.4, 2.5, 3.5, 7.4_


- [ ] 2.3 Create ValidationService for input validation
  - Write email validation using filter_var with FILTER_VALIDATE_EMAIL
  - Implement password complexity validation (min 8 chars, uppercase, lowercase, number, special char)
  - Create input sanitization method to prevent XSS


  - Add validateRegistrationData() and validateLoginData() methods


  - _Requirements: 1.4, 7.2_

- [ ]* 2.4 Write unit tests for service classes
  - Create PHPUnit tests for PasswordService hashing and verification


  - Write tests for JWTService token generation, validation, and expiration

  - Test ValidationService with valid and invalid inputs
  - _Requirements: 6.1, 6.2_


- [ ] 3. Implement data access layer

- [ ] 3.1 Create User model class
  - Write User entity class with properties (id, email, password_hash, created_at, updated_at)
  - Implement toArray() method for full data representation
  - Create toPublicArray() method that excludes password_hash



  - _Requirements: 4.2_



- [ ] 3.2 Create UserRepository for database operations
  - Implement create() method with prepared statements for user insertion
  - Write findByEmail() method to retrieve user by email


  - Create findById() method for user lookup by ID
  - Implement emailExists() method to check for duplicate emails
  - _Requirements: 1.1, 2.1, 4.2, 4.4_






- [ ]* 3.3 Write unit tests for repository layer
  - Test user creation with valid data
  - Test duplicate email detection
  - Test user retrieval methods

  - _Requirements: 4.2, 4.4_

- [ ] 4. Create utility classes




- [ ] 4.1 Implement Response utility for standardized API responses
  - Create Response class with success() method for successful responses
  - Implement error() method for error responses with proper structure

  - Add private send() method to output JSON with appropriate headers
  - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5_

- [ ] 4.2 Create ErrorHandler for centralized error handling
  - Implement handle() method for catching and processing exceptions
  - Write handleValidationErrors() for validation error formatting
  - Add error logging functionality
  - _Requirements: 5.3, 7.5_

- [ ] 5. Implement authentication endpoints


- [x] 5.1 Create registration endpoint (api/auth/register.php)


  - Validate incoming registration data using ValidationService
  - Check for existing email using UserRepository

  - Hash password using PasswordService
  - Create new user in database
  - Generate JWT token for new user
  - Return 201 response with user data and token
  - Handle errors (400 for validation, 409 for duplicate email)


  - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5_

- [ ] 5.2 Create login endpoint (api/auth/login.php)
  - Validate incoming login credentials
  - Retrieve user by email from database
  - Verify password using PasswordService
  - Generate JWT token on successful authentication
  - Return 200 response with user data and token

  - Return 401 for invalid credentials
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_


- [ ]* 5.3 Write integration tests for authentication endpoints
  - Test registration with valid data returns 201
  - Test registration with duplicate email returns 409
  - Test registration with invalid data returns 400
  - Test login with correct credentials returns 200
  - Test login with incorrect credentials returns 401
  - _Requirements: 6.3, 6.4_

- [ ] 6. Implement authentication middleware

- [ ] 6.1 Create auth middleware (api/middleware/auth.php)
  - Extract JWT token from Authorization header
  - Validate token format (Bearer <token>)
  - Decode and validate token using JWTService
  - Check token expiration
  - Make user data available to protected endpoints
  - Return 401 for missing, invalid, or expired tokens
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_



- [x] 6.2 Create protected endpoint example (api/auth/me.php)



  - Use auth middleware to protect endpoint
  - Retrieve current user data from token
  - Return user information in standardized format
  - _Requirements: 3.1, 3.4_



- [ ]* 6.3 Write tests for authentication middleware
  - Test middleware allows access with valid token
  - Test middleware denies access without token (401)
  - Test middleware denies access with invalid token (401)
  - Test middleware denies access with expired token (401)



  - _Requirements: 6.5_



- [ ] 7. Add security and configuration

- [ ] 7.1 Configure CORS headers
  - Create api/config/cors.php with CORS configuration
  - Set Access-Control-Allow-Origin for frontend domain


  - Configure allowed methods (GET, POST, PUT, DELETE, OPTIONS)
  - Set allowed headers (Content-Type, Authorization)
  - Handle OPTIONS preflight requests
  - _Requirements: 7.3_

- [ ] 7.2 Implement security best practices
  - Ensure all database queries use prepared statements
  - Add input sanitization to all user inputs
  - Configure strong JWT secret key
  - Set appropriate error messages that don't expose sensitive info
  - Add Content-Type: application/json headers to all responses
  - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5_

- [ ] 8. Integration and final testing

- [ ] 8.1 Test complete authentication flow
  - Test user registration through API endpoint
  - Test user login with registered credentials
  - Test accessing protected endpoint with token
  - Verify token expiration handling
  - Test error scenarios and edge cases
  - _Requirements: 1.1, 1.2, 2.1, 2.2, 3.1_

- [ ] 8.2 Fix existing code issues
  - Fix typos in api/config/database.php (PDOExcpetion, erroe)
  - Update api/auth/register.php to use new architecture
  - Ensure consistent error handling across all endpoints
  - _Requirements: 4.3, 5.5_

- [ ]* 8.3 Create comprehensive test suite
  - Run all unit tests and verify coverage
  - Run all integration tests
  - Test cross-browser compatibility
  - Document test results
  - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5_
