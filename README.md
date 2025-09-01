# Ministry Workflow System

A modern, comprehensive workflow management system built with Laravel and Tailwind CSS for government and organizational approval processes.

## 📋 Table of Contents

- [Features](#features)
- [Technology Stack](#technology-stack)
- [Installation](#installation)
- [Configuration](#configuration)
- [User Roles & Permissions](#user-roles--permissions)
- [Usage Guide](#usage-guide)
- [API Documentation](#api-documentation)
- [Database Schema](#database-schema)
- [Testing Guide](#testing-guide)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### 🔐 **Authentication & Authorization**
- **Secure Login System**: Modern authentication with role-based access control
- **Multiple User Roles**: System Admin, Department Admin, Approver, and Regular User
- **Session Management**: Secure session handling with automatic logout
- **Guest Protection**: Prevents unauthorized access to protected routes

### 👥 **User Management** (System Admin Only)
- **User CRUD Operations**: Create, view, edit, and manage user accounts
- **Role Assignment**: Assign appropriate roles to users
- **Department Assignment**: Link users to specific departments
- **Bulk Operations**: Efficient user management at scale

### 🏢 **Department Management**
- **Department CRUD**: Create and manage organizational departments
- **Manager Assignment**: Assign department managers
- **User Assignment**: Add/remove users from departments
- **Hierarchy Management**: Maintain organizational structure

### 🔄 **Workflow Management**
- **Dynamic Workflows**: Create approval chains for different request types
- **Multi-step Approvals**: Configure sequential approval processes
- **Department-specific**: Workflows can be department-wide or type-specific
- **Visual Approval Chain**: Clear visualization of approval steps

### 📝 **Request Management**
- **Request Creation**: Submit requests with detailed information
- **Approval Workflow**: Automated routing through approval chains
- **Status Tracking**: Real-time status updates and notifications
- **Request History**: Complete audit trail of all requests

### ✅ **Approval System**
- **Multi-level Approvals**: Support for complex approval hierarchies
- **Approval Dashboard**: Dedicated interface for approvers
- **Decision Tracking**: Record approval/rejection decisions with comments
- **Notification System**: Keep users informed of approval status

### 📊 **Dashboard & Analytics**
- **Role-based Dashboards**: Customized views for each user type
- **Real-time Statistics**: Live metrics and KPIs
- **Activity Monitoring**: Recent system activity and user actions
- **Performance Metrics**: Request processing times and approval rates

### 🎨 **Modern UI/UX**
- **Responsive Design**: Works perfectly on desktop, tablet, and mobile
- **Modern Interface**: Clean, professional design with Tailwind CSS
- **Interactive Elements**: Smooth animations and hover effects
- **Accessibility**: WCAG compliant with proper focus management

## 🛠 Technology Stack

### **Backend**
- **Laravel 12**: PHP framework for robust web applications
- **MySQL 8.0+**: Relational database for data persistence
- **PHP 8.2+**: Server-side scripting language

### **Frontend**
- **Tailwind CSS**: Utility-first CSS framework
- **Alpine.js**: Lightweight JavaScript framework
- **Heroicons**: Beautiful hand-crafted SVG icons
- **Instrument Sans**: Modern typography

### **Security**
- **CSRF Protection**: Cross-site request forgery prevention
- **XSS Prevention**: Cross-site scripting protection
- **SQL Injection Prevention**: Parameterized queries
- **Session Security**: Secure session management

## 🚀 Installation

### **Prerequisites**
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js & npm (for asset compilation)
- Git

### **Step-by-Step Installation**

1. **Clone the Repository**
   ```bash
   git clone https://github.com/your-username/ministry-workflow.git
   cd ministry-workflow
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install Node Dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   ```

   Update the `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ministry
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build Assets**
   ```bash
   npm run build
   # OR for development
   npm run dev
   ```

8. **Start the Application**
   ```bash
   php artisan serve
   ```

   Visit `http://127.0.0.1:8000` in your browser.

## ⚙️ Configuration

### **Database Configuration**
The application uses MySQL as the primary database. Configure your database settings in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ministry
DB_USERNAME=root
DB_PASSWORD=your_password
```

### **Mail Configuration** (Optional)
Configure email settings for notifications:

```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email@domain.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
```

### **Session Configuration**
Session settings are configured in `config/session.php`:

```php
'lifetime' => env('SESSION_LIFETIME', 120), // 2 hours
'secure' => env('SESSION_SECURE_COOKIE', false),
'same_site' => 'lax',
```

## 👥 User Roles & Permissions

### **1. System Administrator (`sys_admin`)**
**Permissions:**
- Full system access
- User management (CRUD operations)
- Department management
- Workflow management
- System-wide analytics
- API access

**Dashboard Features:**
- User statistics and management
- Department overview
- System-wide request metrics
- Recent system activity

### **2. Department Administrator (`dept_admin`)**
**Permissions:**
- Department-specific user management
- Workflow creation for their department
- Request management within department
- Department analytics

**Dashboard Features:**
- Department user statistics
- Department workflow management
- Department request tracking
- Recent department activity

### **3. Approver (`approver`)**
**Permissions:**
- View assigned approval requests
- Approve/reject requests
- View approval history
- Comment on decisions

**Dashboard Features:**
- Pending approvals count
- Recent approval decisions
- Approval statistics
- Approval history

### **4. Regular User (`user`)**
**Permissions:**
- Submit new requests
- View personal request history
- Track request status
- Basic profile management

**Dashboard Features:**
- Personal request statistics
- Recent requests
- Quick action buttons
- Request status overview

## 📖 Usage Guide

### **Getting Started**

1. **Access the Application**
   - Visit `http://127.0.0.1:8000`
   - You'll be redirected to the login page

2. **Default Login Credentials**
   ```
   System Admin:
   Email: admin@ministry.com
   Password: password

   Department Manager:
   Email: it.manager@ministry.com
   Password: password

   Approver:
   Email: hr@ministry.com
   Password: password

   Regular User:
   Email: john@ministry.com
   Password: password
   ```

### **System Admin Workflow**

1. **Login** as System Admin
2. **Manage Users**: Create accounts for all users
3. **Create Departments**: Set up organizational structure
4. **Assign Managers**: Link department admins to departments
5. **Monitor System**: View analytics and system health

### **Department Admin Workflow**

1. **Login** as Department Admin
2. **Create Workflows**: Set up approval processes for request types
3. **Manage Department Users**: Add/remove users from department
4. **Monitor Requests**: Track department request status

### **Approver Workflow**

1. **Login** as Approver
2. **Review Pending Requests**: Check approval queue
3. **Make Decisions**: Approve or reject requests with comments
4. **View History**: Track past approval decisions

### **Regular User Workflow**

1. **Login** as Regular User
2. **Submit Requests**: Create new requests with details
3. **Track Progress**: Monitor request status through workflow
4. **View History**: Check past request outcomes

## 🔗 API Documentation

### **Authentication Endpoints**

#### **Login**
```http
POST /login
Content-Type: application/json

{
  "email": "user@ministry.com",
  "password": "password"
}
```

#### **Logout**
```http
POST /logout
Authorization: Bearer {token}
```

### **User Management Endpoints**

#### **List Users** (System Admin Only)
```http
GET /api/admin/users
Authorization: Bearer {token}
```

#### **Create User** (System Admin Only)
```http
POST /api/admin/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@ministry.com",
  "password": "password",
  "role": "user",
  "department_id": 1
}
```

### **Department Endpoints**

#### **List Departments**
```http
GET /api/departments
Authorization: Bearer {token}
```

#### **Create Department** (System Admin Only)
```http
POST /api/admin/departments
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "IT Department",
  "description": "Information Technology Department",
  "manager_id": 2
}
```

### **Workflow Endpoints**

#### **List Workflows**
```http
GET /api/workflows
Authorization: Bearer {token}
```

#### **Create Workflow**
```http
POST /api/workflows
Authorization: Bearer {token}
Content-Type: application/json

{
  "department_id": 1,
  "type": "leave",
  "approvers": [2, 3, 4]
}
```

### **Request Endpoints**

#### **List Requests**
```http
GET /api/requests
Authorization: Bearer {token}
```

#### **Create Request**
```http
POST /api/requests
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Annual Leave Request",
  "description": "Requesting 5 days annual leave",
  "type": "leave",
  "department_id": 1
}
```

## 🗄️ Database Schema

### **Users Table**
```sql
CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user', 'approver', 'dept_admin', 'sys_admin') DEFAULT 'user',
  department_id BIGINT UNSIGNED NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);
```

### **Departments Table**
```sql
CREATE TABLE departments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  manager_id BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE SET NULL
);
```

### **Workflows Table**
```sql
CREATE TABLE workflows (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  department_id BIGINT UNSIGNED NOT NULL,
  type ENUM('leave', 'mission') NOT NULL,
  steps JSON NOT NULL, -- Array of approver roles or user IDs
  created_by BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);
```

### **Requests Table**
```sql
CREATE TABLE requests (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  type ENUM('leave', 'mission') NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  status ENUM('pending', 'approved', 'rejected', 'in_progress') DEFAULT 'pending',
  workflow_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (workflow_id) REFERENCES workflows(id) ON DELETE CASCADE
);
```

### **Approvals Table**
```sql
CREATE TABLE approvals (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id BIGINT UNSIGNED NOT NULL,
  approver_id BIGINT UNSIGNED NOT NULL,
  step_number INT NOT NULL,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  comments TEXT NULL,
  approved_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
  FOREIGN KEY (approver_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## 🗂️ Entity Relationship Diagram

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        enum role "user|approver|dept_admin|sys_admin"
        bigint department_id FK
        timestamp created_at
        timestamp updated_at
    }

    departments {
        bigint id PK
        varchar name
        text description
        bigint manager_id FK
        timestamp created_at
        timestamp updated_at
    }

    workflows {
        bigint id PK
        bigint department_id FK
        enum type "leave|mission"
        json steps
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
    }

    requests {
        bigint id PK
        bigint user_id FK
        enum type "leave|mission"
        varchar title
        text description
        date start_date
        date end_date
        enum status "pending|approved|rejected|in_progress"
        bigint workflow_id FK
        timestamp created_at
        timestamp updated_at
    }

    approvals {
        bigint id PK
        bigint request_id FK
        bigint approver_id FK
        int step_number
        enum status "pending|approved|rejected"
        text comments
        timestamp approved_at
        timestamp created_at
        timestamp updated_at
    }

    users ||--o{ departments : "belongs_to (manager)"
    users ||--o{ users : "self-reference (manager)"
    departments ||--o{ users : "has_many"
    departments ||--o{ workflows : "has_many"
    workflows ||--o{ users : "belongs_to (creator)"
    workflows ||--o{ requests : "has_many"
    requests ||--o{ users : "belongs_to"
    requests ||--o{ workflows : "belongs_to"
    approvals ||--o{ requests : "belongs_to"
    approvals ||--o{ users : "belongs_to (approver)"
    users ||--o{ approvals : "has_many"
    users ||--o{ requests : "has_many"
    users ||--o{ workflows : "has_many (created)"
```

## 🔗 Model Relationships & Business Logic

### **Core Relationships**

#### **User-Department Relationship**
- **One-to-Many**: A department can have multiple users, but each user belongs to only one department
- **Self-Referencing**: Department manager is also a user (manager_id references users.id)
- **Nullable**: Users can exist without a department assignment

#### **Workflow Management**
- **Department-Scoped**: Workflows belong to specific departments
- **Creator Tracking**: Each workflow tracks who created it
- **Type-Based**: Separate workflows for 'leave' and 'mission' request types
- **JSON Steps**: Flexible approval chain configuration stored as JSON

#### **Request-Approval Flow**
- **Sequential Processing**: Requests follow workflow steps in order
- **Multi-Level Approvals**: Each step requires specific approver action
- **Status Tracking**: Four states - pending, in_progress, approved, rejected
- **Audit Trail**: Complete history of all approval decisions

### **Business Rules**

#### **Role-Based Access Control**
- **System Admin**: Full system access, user/department management
- **Department Admin**: Department-specific workflow and user management
- **Approver**: Can approve/reject assigned requests
- **User**: Can submit requests and view personal history

#### **Workflow Execution**
1. **Request Creation**: User submits request with type and details
2. **Workflow Assignment**: System assigns appropriate workflow based on type and department
3. **Step-by-Step Approval**: Request moves through approval steps sequentially
4. **Decision Points**: Each approver can approve, reject, or add comments
5. **Final Resolution**: Request reaches final approved/rejected status

#### **Data Integrity**
- **Cascade Deletes**: Removing users/workflows automatically cleans up related records
- **Set Null**: Department removal doesn't delete users (orphans them)
- **Foreign Key Constraints**: Maintains referential integrity across all relationships

### **User Roles & Permissions Flow**

```mermaid
flowchart TD
    A[User Login] --> B{Role Check}
    B --> C{System Admin?}
    B --> D{Dept Admin?}
    B --> E{Approver?}
    B --> F{Regular User?}

    C --> G[Full System Access]
    D --> H[Department Management]
    E --> I[Approval Dashboard]
    F --> J[Request Submission]

    G --> K[User CRUD]
    G --> L[Department CRUD]
    G --> M[Workflow CRUD]
    G --> N[System Analytics]

    H --> O[Dept User Mgmt]
    H --> P[Workflow Creation]
    H --> Q[Dept Analytics]

    I --> R[View Pending Approvals]
    I --> S[Approve/Reject]
    I --> T[Approval History]

    J --> U[Create Requests]
    J --> V[Track Status]
    J --> W[View History]

    K --> X[Admin Routes]
    L --> X
    M --> X
    N --> X

    O --> Y[Dept Admin Routes]
    P --> Y
    Q --> Y

    R --> Z[Approver Routes]
    S --> Z
    T --> Z

    U --> AA[User Routes]
    V --> AA
    W --> AA
```

### **Permission Matrix**

| Feature | System Admin | Dept Admin | Approver | User |
|---------|-------------|------------|----------|------|
| View Users | ✅ | ❌ | ❌ | ❌ |
| Manage Users | ✅ | Dept Only | ❌ | ❌ |
| View Departments | ✅ | Own Dept | ❌ | ❌ |
| Manage Departments | ✅ | ❌ | ❌ | ❌ |
| Create Workflows | ✅ | Own Dept | ❌ | ❌ |
| View Workflows | ✅ | Own Dept | ❌ | ❌ |
| Submit Requests | ✅ | ✅ | ✅ | ✅ |
| View All Requests | ✅ | Dept Only | Assigned | Own |
| Approve Requests | ✅ | ✅ | Assigned | ❌ |
| System Analytics | ✅ | Dept Only | Personal | Personal |

## 🤝 Contributing

### **Development Setup**

1. **Fork the Repository**
2. **Create Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```
3. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```
4. **Run Tests**
   ```bash
   php artisan test
   ```
5. **Code Style**
   ```bash
   ./vendor/bin/pint
   ```

### **Commit Guidelines**

- Use clear, descriptive commit messages
- Follow conventional commit format:
  ```
  feat: add new user management feature
  fix: resolve workflow approval bug
  docs: update API documentation
  ```

### **Pull Request Process**

1. **Update Documentation**: Ensure README and code comments are updated
2. **Add Tests**: Include tests for new features
3. **Code Review**: Request review from maintainers
4. **Merge**: Squash and merge approved changes

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

### **Common Issues**

#### **Database Connection Issues**
```bash
# Check database configuration
php artisan config:clear
php artisan cache:clear

# Test database connection
php artisan tinker
DB::connection()->getPdo();
```

#### **Permission Issues**
```bash
# Clear all caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

#### **Asset Compilation Issues**
```bash
# Clear node modules and reinstall
rm -rf node_modules
npm install

# Rebuild assets
npm run build
```

### **Getting Help**

- **Documentation**: Check this README for detailed instructions
- **Issues**: Report bugs on GitHub Issues
- **Discussions**: Use GitHub Discussions for questions
- **Email**: Contact the development team

## 🧪 Testing Guide

### **Test Environment Setup**

#### **Prerequisites**
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js & npm

#### **Install Testing Dependencies**
```bash
composer install
npm install
```

#### **Environment Configuration**
```bash
cp .env.example .env
# Configure test database in .env
DB_CONNECTION=mysql
DB_DATABASE=ministry_test
DB_USERNAME=your_test_user
DB_PASSWORD=your_test_password
```

#### **Database Setup for Testing**
```bash
# Create test database
mysql -u root -p
CREATE DATABASE ministry_test;
exit

# Run migrations for test database
php artisan migrate --env=testing

# Seed test data
php artisan db:seed --env=testing
```

### **Running Tests**

#### **Unit Tests**
```bash
# Run all unit tests
php artisan test --testsuite=Unit

# Run specific unit test
php artisan test tests/Unit/ExampleTest.php
```

#### **Feature Tests**
```bash
# Run all feature tests
php artisan test --testsuite=Feature

# Run specific feature test
php artisan test tests/Feature/AuthTest.php
```

#### **All Tests**
```bash
# Run complete test suite
php artisan test

# Run with coverage report
php artisan test --coverage
```

#### **Parallel Testing**
```bash
# Run tests in parallel for faster execution
php artisan test --parallel
```

### **Test Data Overview**

The system comes with comprehensive test data seeded via `DatabaseSeeder.php`:

#### **Default Test Users**
| Email | Password | Role | Department |
|-------|----------|------|------------|
| admin@ministry.com | password | sys_admin | - |
| it.manager@ministry.com | password | dept_admin | IT Department |
| sales.manager@ministry.com | password | dept_admin | Sales Department |
| hr@ministry.com | password | approver | - |
| cfo@ministry.com | password | approver | - |
| ceo@ministry.com | password | approver | - |
| john@ministry.com | password | user | IT Department |
| jane@ministry.com | password | user | Sales Department |

#### **Sample Workflows**
- **IT Leave**: Team Leader → HR Manager
- **IT Mission**: Team Leader → CEO
- **Sales Leave**: Team Leader → CFO → HR Manager
- **Sales Mission**: Team Leader → CFO → HR Manager → CEO

### **Manual Testing Scenarios**

#### **1. System Admin Testing**
```bash
# Login as system admin
Email: admin@ministry.com
Password: password

# Test scenarios:
✅ Create new departments
✅ Manage users (create, edit, delete)
✅ View system-wide analytics
✅ Create workflows for any department
✅ Access all admin routes
```

#### **2. Department Admin Testing**
```bash
# Login as IT manager
Email: it.manager@ministry.com
Password: password

# Test scenarios:
✅ Create workflows for IT department
✅ View department users
✅ Manage department-specific requests
✅ Access department analytics
❌ Cannot access other departments
```

#### **3. Approver Testing**
```bash
# Login as HR Manager
Email: hr@ministry.com
Password: password

# Test scenarios:
✅ View pending approvals
✅ Approve/reject requests
✅ Add approval comments
✅ View approval history
❌ Cannot create users or departments
```

#### **4. Regular User Testing**
```bash
# Login as regular user
Email: john@ministry.com
Password: password

# Test scenarios:
✅ Create leave/mission requests
✅ View personal request history
✅ Track request status
❌ Cannot approve requests
❌ Cannot access admin features
```

### **End-to-End Workflow Testing**

#### **Complete Request Flow Test**
```bash
# 1. Login as regular user (john@ministry.com)
# 2. Create a new request:
#    - Type: leave
#    - Title: Test Leave Request
#    - Description: Testing the approval workflow
#    - Start Date: 2024-12-15
#    - End Date: 2024-12-16

# 3. Login as IT Team Leader (it.leader@ministry.com)
#    - Navigate to approvals
#    - Approve the request with comment

# 4. Login as HR Manager (hr@ministry.com)
#    - Navigate to approvals
#    - Approve the request with comment

# 5. Login back as john@ministry.com
#    - Verify request status is "approved"
#    - Check approval history
```

#### **Rejection Flow Test**
```bash
# 1. Create request as regular user
# 2. Login as first approver
# 3. Reject the request with reason
# 4. Verify request status changes to "rejected"
# 5. Verify subsequent approvers cannot act on rejected request
```

### **API Testing**

#### **Authentication Testing**
```bash
# Test login endpoint
curl -X POST http://127.0.0.1:8000/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@ministry.com","password":"password"}'

# Test protected routes
curl -X GET http://127.0.0.1:8000/api/admin/users \
  -H "Authorization: Bearer {token}"
```

#### **CRUD Operations Testing**
```bash
# Create department
curl -X POST http://127.0.0.1:8000/api/admin/departments \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Department","description":"Testing"}'

# List users
curl -X GET http://127.0.0.1:8000/api/admin/users \
  -H "Authorization: Bearer {token}"
```

### **Performance Testing**

#### **Load Testing**
```bash
# Install Apache Bench
# Test concurrent users
ab -n 1000 -c 10 http://127.0.0.1:8000/

# Test API endpoints
ab -n 500 -c 5 -T 'application/json' \
  -H 'Authorization: Bearer {token}' \
  http://127.0.0.1:8000/api/requests
```

#### **Database Query Testing**
```bash
# Enable query logging in .env
DB_LOG_QUERIES=true

# Monitor slow queries
php artisan tinker
DB::enableQueryLog();
// Perform operations
dd(DB::getQueryLog());
```

### **Security Testing**

#### **Authentication Testing**
```bash
# Test unauthorized access
curl -X GET http://127.0.0.1:8000/admin/users

# Test role-based access
curl -X GET http://127.0.0.1:8000/admin/users \
  -H "Authorization: Bearer {user_token}"
```

#### **Input Validation Testing**
```bash
# Test SQL injection
curl -X POST http://127.0.0.1:8000/login \
  -d "email=admin@ministry.com' OR '1'='1&password=password"

# Test XSS
curl -X POST http://127.0.0.1:8000/api/requests \
  -H "Authorization: Bearer {token}" \
  -d "title=<script>alert('xss')</script>&description=test"
```

### **Browser Testing**

#### **Cross-Browser Testing**
- ✅ Chrome/Chromium
- ✅ Firefox
- ✅ Safari
- ✅ Edge

#### **Responsive Testing**
```bash
# Test breakpoints:
# - Mobile: 320px - 768px
# - Tablet: 768px - 1024px
# - Desktop: 1024px+
```

### **Continuous Integration**

#### **GitHub Actions Setup**
```yaml
# .github/workflows/test.yml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      - name: Install dependencies
        run: composer install
      - name: Run tests
        run: php artisan test
```

### **Debugging Failed Tests**

#### **Common Issues**
```bash
# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Reset database
php artisan migrate:fresh --seed

# Check logs
tail -f storage/logs/laravel.log
```

#### **Debug Commands**
```bash
# Interactive testing
php artisan tinker

# Check database
php artisan db:monitor

# Performance profiling
php artisan telescope:install
```

### **Test Coverage Goals**
- **Unit Tests**: 80%+ coverage for models and services
- **Feature Tests**: 90%+ coverage for controllers and workflows
- **Integration Tests**: Full workflow coverage
- **API Tests**: All endpoints tested

---

**Ministry Workflow System** - Streamlining organizational approval processes with modern technology.
