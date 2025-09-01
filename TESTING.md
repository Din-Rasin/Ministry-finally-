# Testing Guide - Ministry Workflow System

## 📋 Table of Contents

- [Quick Start](#quick-start)
- [Test Environment Setup](#test-environment-setup)
- [Running Tests](#running-tests)
- [Test Categories](#test-categories)
- [Manual Testing](#manual-testing)
- [API Testing](#api-testing)
- [Performance Testing](#performance-testing)
- [Security Testing](#security-testing)
- [Continuous Integration](#continuous-integration)
- [Debugging Tests](#debugging-tests)
- [Test Data Reference](#test-data-reference)

## 🚀 Quick Start

```bash
# 1. Setup test environment
cp .env.example .env
composer install
npm install

# 2. Configure test database
# Edit .env file:
DB_CONNECTION=mysql
DB_DATABASE=ministry_test
DB_USERNAME=your_username
DB_PASSWORD=your_password

# 3. Create and setup test database
mysql -u root -p -e "CREATE DATABASE ministry_test;"
php artisan migrate --env=testing
php artisan db:seed --env=testing

# 4. Run tests
php artisan test
```

## 🛠️ Test Environment Setup

### **Prerequisites**
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & npm

### **Environment Configuration**

Create a `.env.testing` file for test-specific configuration:

```env
APP_NAME="Ministry Workflow System (Testing)"
APP_ENV=testing
APP_KEY=base64:your_app_key_here
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ministry_test
DB_USERNAME=your_test_user
DB_PASSWORD=your_test_password

CACHE_DRIVER=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync

LOG_CHANNEL=single
LOG_LEVEL=debug
```

### **Database Setup**

```bash
# Create test database
mysql -u root -p
CREATE DATABASE ministry_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON ministry_test.* TO 'test_user'@'localhost' IDENTIFIED BY 'test_password';
FLUSH PRIVILEGES;
exit

# Run migrations and seeders
php artisan migrate --env=testing
php artisan db:seed --env=testing
```

## 🧪 Running Tests

### **Basic Test Commands**

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run specific test file
php artisan test tests/Feature/AuthTest.php
php artisan test tests/Unit/UserTest.php

# Run with coverage
php artisan test --coverage
php artisan test --coverage-html=reports/coverage

# Run tests in parallel
php artisan test --parallel

# Run tests with verbose output
php artisan test -v

# Run tests and stop on first failure
php artisan test --stop-on-failure
```

### **Test Filters**

```bash
# Run tests matching pattern
php artisan test --filter=AuthTest

# Run tests with specific group
php artisan test --group=models
php artisan test --group=integration

# Exclude tests
php artisan test --exclude-group=slow
```

## 📂 Test Categories

### **Unit Tests** (`tests/Unit/`)

Unit tests focus on testing individual components in isolation:

```php
<?php
// tests/Unit/Models/UserTest.php

use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    public function test_user_has_correct_attributes()
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'user'
        ]);

        $this->assertEquals('John Doe', $user->name);
        $this->assertEquals('user', $user->role);
    }

    public function test_user_can_have_department()
    {
        $user = User::factory()->create();
        $department = Department::factory()->create();

        $user->department()->associate($department);
        $user->save();

        $this->assertEquals($department->id, $user->department_id);
    }
}
```

### **Feature Tests** (`tests/Feature/`)

Feature tests test complete user workflows:

```php
<?php
// tests/Feature/AuthTest.php

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $response = $this->post('/login', [
            'email' => 'invalid@example.com',
            'password' => 'wrongpassword'
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors();
    }
}
```

### **Browser Tests** (`tests/Browser/`)

```php
<?php
// tests/Browser/CreateRequestTest.php

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use App\Models\User;

class CreateRequestTest extends DuskTestCase
{
    public function test_user_can_create_request()
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/requests/create')
                    ->type('title', 'Test Request')
                    ->type('description', 'Test description')
                    ->press('Submit')
                    ->assertPathIs('/requests')
                    ->assertSee('Request created successfully');
        });
    }
}
```

## 🖥️ Manual Testing

### **User Role Testing Matrix**

| Test Scenario | System Admin | Dept Admin | Approver | User | Expected Result |
|---------------|-------------|------------|----------|------|-----------------|
| Login | ✅ | ✅ | ✅ | ✅ | Successful login |
| View Dashboard | ✅ | ✅ | ✅ | ✅ | Role-specific dashboard |
| Create User | ✅ | ❌ | ❌ | ❌ | User created |
| Create Department | ✅ | ❌ | ❌ | ❌ | Department created |
| Create Workflow | ✅ | Own Dept | ❌ | ❌ | Workflow created |
| Submit Request | ✅ | ✅ | ✅ | ✅ | Request created |
| Approve Request | ✅ | ✅ | Assigned | ❌ | Request approved |
| View All Users | ✅ | ❌ | ❌ | ❌ | User list displayed |
| View Dept Users | ✅ | Own Dept | ❌ | ❌ | Department users shown |

### **Workflow Testing Scenarios**

#### **Complete Approval Flow**
1. **Setup**: Login as regular user
2. **Action**: Create a leave request
3. **Verify**: Request appears in user's request list
4. **Switch**: Login as first approver
5. **Action**: Approve request with comment
6. **Verify**: Request status changes to approved
7. **Switch**: Login back as user
8. **Verify**: User sees updated status and approval history

#### **Rejection Flow**
1. **Setup**: Create request as user
2. **Action**: First approver rejects with reason
3. **Verify**: Request status changes to rejected
4. **Verify**: Subsequent approvers cannot act on request
5. **Verify**: User receives rejection notification

#### **Multi-Step Approval**
1. **Setup**: Create workflow with 3+ steps
2. **Action**: Submit request through workflow
3. **Verify**: Request moves through each step sequentially
4. **Verify**: Only current step approver can act
5. **Verify**: Previous steps remain approved

## 🔌 API Testing

### **Authentication Testing**

```bash
# Test login
curl -X POST http://127.0.0.1:8000/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@ministry.com","password":"password"}'

# Extract token from response
TOKEN=$(curl -s -X POST http://127.0.0.1:8000/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@ministry.com","password":"password"}' | jq -r '.token')
```

### **Protected Route Testing**

```bash
# Test authenticated request
curl -X GET http://127.0.0.1:8000/api/admin/users \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# Test unauthorized access
curl -X GET http://127.0.0.1:8000/api/admin/users \
  -H "Accept: application/json"
# Should return 401 Unauthorized
```

### **CRUD Operations Testing**

```bash
# Create department
curl -X POST http://127.0.0.1:8000/api/admin/departments \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Test Department","description":"API Testing"}'

# List departments
curl -X GET http://127.0.0.1:8000/api/departments \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"

# Update department
curl -X PUT http://127.0.0.1:8000/api/admin/departments/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Updated Department","description":"Updated description"}'

# Delete department
curl -X DELETE http://127.0.0.1:8000/api/admin/departments/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json"
```

### **Workflow API Testing**

```bash
# Create workflow
curl -X POST http://127.0.0.1:8000/api/workflows \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "department_id": 1,
    "type": "leave",
    "steps": [2, 3, 4]
  }'

# Create request
curl -X POST http://127.0.0.1:8000/api/requests \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "API Test Request",
    "description": "Testing API request creation",
    "type": "leave",
    "start_date": "2024-12-15",
    "end_date": "2024-12-16"
  }'

# Approve request
curl -X POST http://127.0.0.1:8000/api/approvals/1/approve \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"comments":"Approved via API"}'
```

## ⚡ Performance Testing

### **Load Testing with Apache Bench**

```bash
# Install Apache Bench
sudo apt-get install apache2-utils  # Ubuntu/Debian
# OR
brew install apachebench  # macOS

# Basic load test
ab -n 1000 -c 10 http://127.0.0.1:8000/

# API endpoint load test
ab -n 500 -c 5 -T 'application/json' \
  -H 'Authorization: Bearer your_token_here' \
  -H 'Content-Type: application/json' \
  http://127.0.0.1:8000/api/requests

# Authentication endpoint test
ab -n 200 -c 5 -T 'application/json' \
  -H 'Content-Type: application/json' \
  -p login_data.json \
  http://127.0.0.1:8000/login
```

### **Database Query Performance**

```bash
# Enable query logging
# In .env.testing
DB_LOG_QUERIES=true

# Monitor queries in tinker
php artisan tinker --env=testing
```

```php
DB::enableQueryLog();

// Perform operations
$user = User::with('department')->find(1);
$requests = Request::with(['user', 'approvals'])->get();

// Check query log
dd(DB::getQueryLog());
```

### **Memory Usage Testing**

```php
// Test memory usage for large datasets
php artisan tinker --env=testing
```

```php
// Create test data
$users = User::factory()->count(1000)->create();

// Test memory usage
$startMemory = memory_get_usage();
$users = User::with('department')->get();
$endMemory = memory_get_usage();

echo "Memory used: " . (($endMemory - $startMemory) / 1024 / 1024) . " MB\n";
```

## 🔒 Security Testing

### **Authentication Security**

```bash
# Test brute force protection
for i in {1..10}; do
  curl -X POST http://127.0.0.1:8000/login \
    -H "Content-Type: application/json" \
    -d '{"email":"admin@ministry.com","password":"wrongpassword"}'
done

# Test session fixation
curl -X GET http://127.0.0.1:8000/login
# Extract session cookie and try to reuse

# Test concurrent sessions
# Login from multiple browsers/tabs
```

### **Authorization Testing**

```bash
# Test role escalation attempts
curl -X GET http://127.0.0.1:8000/admin/users \
  -H "Authorization: Bearer user_token"

# Test department isolation
curl -X GET http://127.0.0.1:8000/departments/2/users \
  -H "Authorization: Bearer dept_admin_token_for_dept_1"

# Test approval permissions
curl -X POST http://127.0.0.1:8000/api/approvals/1/approve \
  -H "Authorization: Bearer unauthorized_user_token"
```

### **Input Validation Testing**

```bash
# Test SQL injection
curl -X POST http://127.0.0.1:8000/login \
  -d "email=admin@ministry.com' OR '1'='1&password=password"

# Test XSS
curl -X POST http://127.0.0.1:8000/api/requests \
  -H "Authorization: Bearer $TOKEN" \
  -d "title=<script>alert('xss')</script>&description=test"

# Test command injection
curl -X POST http://127.0.0.1:8000/api/departments \
  -H "Authorization: Bearer $TOKEN" \
  -d "name=Test; rm -rf /tmp/*&description=test"

# Test buffer overflow
curl -X POST http://127.0.0.1:8000/api/requests \
  -H "Authorization: Bearer $TOKEN" \
  -d "title=$(python -c "print('A'*10000)")&description=test"
```

### **File Upload Testing**

```bash
# Test file upload vulnerabilities
curl -X POST http://127.0.0.1:8000/api/upload \
  -H "Authorization: Bearer $TOKEN" \
  -F "file=@malicious.php" \
  -F "type=document"

# Test large file upload
dd if=/dev/zero of=large_file.dat bs=1M count=100
curl -X POST http://127.0.0.1:8000/api/upload \
  -H "Authorization: Bearer $TOKEN" \
  -F "file=@large_file.dat"
```

## 🔄 Continuous Integration

### **GitHub Actions Configuration**

```yaml
# .github/workflows/test.yml
name: Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main, develop ]

jobs:
  test:
    runs-on: ubuntu-latest
    strategy:
      matrix:
        php: [8.1, 8.2]
        laravel: [10.*, 11.*]

    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: password
          MYSQL_DATABASE: ministry_test
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3

    steps:
      - name: Checkout code
        uses: actions/checkout@v3

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: ${{ matrix.php }}
          extensions: pdo, pdo_mysql
          coverage: xdebug

      - name: Install dependencies
        run: composer install --no-progress --prefer-dist --optimize-autoloader

      - name: Copy environment file
        run: cp .env.ci .env

      - name: Generate application key
        run: php artisan key:generate

      - name: Run migrations
        run: php artisan migrate --force

      - name: Run seeders
        run: php artisan db:seed --force

      - name: Run tests
        run: php artisan test --coverage --min=80

      - name: Upload coverage to Codecov
        uses: codecov/codecov-action@v3
        with:
          file: ./coverage.xml
```

### **Local CI Simulation**

```bash
# Run tests with CI-like conditions
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force
php artisan test --coverage
```

## 🐛 Debugging Tests

### **Common Test Failures**

#### **Database Connection Issues**
```bash
# Check database connection
php artisan tinker --env=testing
DB::connection()->getPdo();

# Reset test database
php artisan migrate:fresh --env=testing
php artisan db:seed --env=testing
```

#### **Cache Issues**
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

#### **Permission Issues**
```bash
# Check file permissions
ls -la storage/
ls -la bootstrap/cache/

# Fix permissions
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### **Debug Commands**

```bash
# Interactive debugging
php artisan tinker --env=testing

# Check environment
php artisan env

# List routes
php artisan route:list

# Check migrations status
php artisan migrate:status --env=testing

# Monitor queries
php artisan telescope:install
php artisan telescope:publish
```

### **Logging Test Output**

```php
// In test file
use Illuminate\Support\Facades\Log;

public function test_example()
{
    Log::info('Starting test execution');

    // Test code here

    Log::info('Test completed');
}
```

```bash
# Monitor logs during test execution
tail -f storage/logs/laravel.log
```

## 📊 Test Data Reference

### **Default Test Users**

| ID | Email | Password | Role | Department |
|----|-------|----------|------|------------|
| 1 | admin@ministry.com | password | sys_admin | NULL |
| 2 | it.manager@ministry.com | password | dept_admin | IT Department (1) |
| 3 | sales.manager@ministry.com | password | dept_admin | Sales Department (2) |
| 4 | hr@ministry.com | password | approver | NULL |
| 5 | cfo@ministry.com | password | approver | NULL |
| 6 | ceo@ministry.com | password | approver | NULL |
| 7 | john@ministry.com | password | user | IT Department (1) |
| 8 | jane@ministry.com | password | user | Sales Department (2) |

### **Default Departments**

| ID | Name | Description | Manager ID |
|----|------|-------------|------------|
| 1 | IT Department | Information Technology Department | 2 |
| 2 | Sales Department | Sales and Marketing Department | 3 |

### **Default Workflows**

| ID | Department | Type | Steps | Creator |
|----|------------|------|-------|---------|
| 1 | IT (1) | leave | [7, 4] | 2 |
| 2 | IT (1) | mission | [7, 6] | 2 |
| 3 | Sales (2) | leave | [8, 5, 4] | 3 |
| 4 | Sales (2) | mission | [8, 5, 4, 6] | 3 |

### **Sample Requests**

| ID | User | Type | Title | Status | Workflow |
|----|------|------|-------|--------|----------|
| 1 | IT Team Leader (7) | leave | Annual Leave Request | pending | 1 |
| 2 | Sales Team Leader (8) | mission | Business Trip to Singapore | pending | 4 |
| 3 | Jane (8) | leave | Personal Leave Request | pending | 3 |

### **Sample Approvals**

| ID | Request | Approver | Status | Step |
|----|---------|----------|--------|------|
| 1 | 1 | IT Team Leader (7) | approved | 1 |
| 2 | 2 | Sales Team Leader (8) | approved | 1 |
| 3 | 3 | Sales Team Leader (8) | approved | 1 |
| 4 | 3 | CFO (5) | approved | 2 |

## 📈 Test Coverage Goals

### **Coverage Targets**
- **Unit Tests**: 80%+ coverage for models and services
- **Feature Tests**: 90%+ coverage for controllers and workflows
- **Integration Tests**: Full workflow coverage
- **API Tests**: All endpoints tested
- **Security Tests**: All attack vectors covered

### **Coverage Report Generation**

```bash
# Generate HTML coverage report
php artisan test --coverage-html=reports/coverage

# Generate Clover XML for CI
php artisan test --coverage-clover=reports/clover.xml

# Check coverage percentage
php artisan test --coverage --min=80
```

### **Coverage Configuration**

```xml
<!-- phpunit.xml -->
<coverage>
    <include>
        <directory suffix=".php">./app</directory>
    </include>
    <exclude>
        <directory>./app/Console</directory>
        <file>./app/Http/Kernel.php</file>
    </exclude>
    <report>
        <html outputDirectory="reports/coverage"/>
        <clover outputFile="reports/clover.xml"/>
        <text outputFile="reports/coverage.txt"/>
    </report>
</coverage>
```

---

**Happy Testing!** 🧪