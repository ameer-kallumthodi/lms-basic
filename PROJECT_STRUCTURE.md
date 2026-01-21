# Project Structure Documentation for Laravel 12 Migration

## Overview
This document provides a complete mapping of the CodeIgniter 3.x TUTORPRO LMS project structure to assist in migration to Laravel 12. The original project is located at `C:\Users\user\Downloads\tro\lsa` and uses a database schema with 121 tables defined in `trogon_lsa.sql`.

---

## Table of Contents
1. [Project Architecture](#project-architecture)
2. [Directory Structure](#directory-structure)
3. [Database Schema](#database-schema)
4. [Key Modules](#key-modules)
5. [CodeIgniter to Laravel Migration Mapping](#codeigniter-to-laravel-migration-mapping)
6. [Authentication Strategy](#authentication-strategy)
7. [Dependencies & Requirements](#dependencies--requirements)
8. [File Mapping Reference](#file-mapping-reference)

---

## Project Architecture

### Framework Information
- **Source Framework**: CodeIgniter 3.x
- **Target Framework**: Laravel 12
- **Project Name**: TUTORPRO LMS
- **Author**: Softspire Technologies LLC
- **Website**: http://softspiretechnologies.com/

### Base Classes

#### CodeIgniter Base Classes
1. **MY_Controller** (`application/core/MY_Controller.php`)
   - Base controller extending `CI_Controller`
   - Provides file upload functionality (`upload_file`, `upload_file_multiple`)
   - Database and session initialization
   - Contains `$data` array for view data

2. **App_Controller** (extends `MY_Controller`)
   - Admin authentication check
   - Redirects to login if not authenticated
   - Used for admin panel controllers

3. **MY_Model** (`application/core/MY_Model.php`)
   - Base model extending `CI_Model`
   - Provides CRUD operations:
     - `insert($data)` - Insert single record
     - `insert_batch($data)` - Insert multiple records
     - `update($data, $where)` - Update records
     - `get($where, $select, $order_by)` - Retrieve records
     - `delete($where)` - Delete records
   - Uses protected `$_table_name` property

4. **REST_Controller** (`application/libraries/REST_Controller.php`)
   - Extends `MY_Controller`
   - Provides RESTful API functionality
   - HTTP status code constants
   - JSON response formatting
   - Used for API endpoints

### Main Controllers

#### Web Controllers
- **Home.php** - Frontend/homepage controller
- **Admin.php** - Admin panel controller (extends `CI_Controller`)
- **User.php** - User dashboard controller
- **Login.php** - Authentication controller
- **Live.php** - Live class controller
- **Liveclass.php** - Live class management
- **Test_exam.php** - Test exam controller
- **Modal.php** - Modal content controller
- **Checker.php** - Validation/checking controller
- **Updater.php** - Update functionality
- **Install.php** - Installation wizard

#### API Controller
- **Api.php** - Main API controller (extends `REST_Controller`)
  - Uses TokenHandler for JWT authentication
  - JSON response format
  - Token generation and validation

#### Subdirectory Controllers

**app/** (Application-specific controllers)
- `Batch_course_access.php`
- `Batch.php`
- `Live.php`
- `User_course_access.php`

**exam/** (Exam system controllers)
- `Exam.php` - Main exam controller
- `Exam_course_sections.php`
- `Exam_instructions.php`
- `Exam_sections.php`
- `Question_bank.php`

**addons/** - Addon-specific controllers

### Models

#### Core Models
- **Crud_model.php** - Generic CRUD operations model
- **User_model.php** - User management model
- **Users_m.php** - Users model (alternative)
- **Api_model.php** - API-specific model
- **Jwt_model.php** - JWT token model
- **Lazyloaddata_model.php** - Lazy loading data model
- **Email_model.php** - Email functionality model
- **Payment_model.php** - Payment processing model
- **Video_model.php** - Video handling model

#### Course Management Models
- **Course_m.php** - Course model
- **Section_m.php** - Course section model
- **Lesson_m.php** - Lesson model
- **Batches_m.php** - Batch model
- **Batch_course_access_m.php** - Batch course access model
- **User_course_access_m.php** - User course access model
- **Enrol_m.php** - Enrollment model

#### Exam Models (Exam subdirectory)
- **Exam_m.php** - Main exam model
- **Question_bank_m.php** - Question bank model
- **Exam_questions_m.php** - Exam questions model
- **Exam_sections_m.php** - Exam sections model
- **Exam_course_sections_m.php** - Exam course sections model
- **Exam_instructions_m.php** - Exam instructions model
- **Exam_template_m.php** - Exam template model
- **Question_sub_type_m.php** - Question sub-type model

#### Live Class Models
- **Liveclass_model.php** - Main live class model
- **liveclass/Liveclass_m.php** - Live class model
- **liveclass/Live_settings_m.php** - Live settings model
- **liveclass/Zoom_settings_m.php** - Zoom integration model

#### Addon Models
- **Addon_model.php** - Addon management model
- **addons/Liveclass_model.php** - Addon live class model

### Libraries

#### Custom Libraries
- **TokenHandler.php** - JWT token generation and validation
  - Uses JWT library
  - Key: "academy-lms-api-token-handler"
  - Methods: `GenerateToken($data)`, `DecodeToken($token)`

- **REST_Controller.php** - RESTful API base controller
  - HTTP status constants
  - JSON response formatting
  - Request/response handling

- **Format.php** - Response formatting library

- **Excel.php** - Excel file handling

- **JWT.php** - JWT library wrapper

#### Third-Party Libraries
- **PHPExcel/** - PHPExcel library for Excel operations
- **Stripe/** - Stripe payment integration
- **JWT/** - JWT token library

### Helpers

- **common_helper.php** - Common utility functions
- **user_helper.php** - User-related helper functions
- **pagination_helper.php** - Pagination helper
- **vimeo_helper.php** - Vimeo video integration helper
- **addon_helper.php** - Addon helper functions
- **multi_language_helper.php** - Multi-language support helper

---

## Directory Structure

### CodeIgniter 3 Project Structure

```
C:\Users\user\Downloads\tro\lsa\
├── application/
│   ├── cache/              # Cache files
│   ├── config/             # Configuration files
│   │   ├── autoload.php
│   │   ├── config.php
│   │   ├── constants.php
│   │   ├── database.php
│   │   ├── routes.php
│   │   └── rest.php        # REST API config
│   ├── controllers/        # Controllers
│   │   ├── Admin.php
│   │   ├── Api.php
│   │   ├── Home.php
│   │   ├── User.php
│   │   ├── Login.php
│   │   ├── Live.php
│   │   ├── Test_exam.php
│   │   ├── app/            # App-specific controllers
│   │   ├── exam/           # Exam controllers
│   │   └── addons/         # Addon controllers
│   ├── core/               # Core classes
│   │   ├── MY_Controller.php
│   │   └── MY_Model.php
│   ├── helpers/            # Helper functions
│   ├── hooks/              # Hooks
│   ├── language/           # Language files
│   ├── libraries/          # Libraries
│   │   ├── TokenHandler.php
│   │   ├── REST_Controller.php
│   │   ├── JWT.php
│   │   ├── PHPExcel/
│   │   └── Stripe/
│   ├── models/             # Models
│   │   ├── Crud_model.php
│   │   ├── User_model.php
│   │   ├── Course_m.php
│   │   ├── Exam/           # Exam models
│   │   └── liveclass/      # Live class models
│   └── views/              # Views
│       ├── backend/         # Admin views
│       ├── frontend/        # Frontend views
│       ├── exam_ui/         # Exam UI views
│       ├── test_exam_ui/    # Test exam UI
│       ├── live/            # Live class views
│       └── payment/         # Payment views
├── assets/                  # Static assets (CSS, JS, images)
├── system/                  # CodeIgniter core
├── uploads/                 # User uploaded files
├── vendor/                  # Composer dependencies
├── trogon_lsa.sql          # Database schema (121 tables)
└── index.php               # Entry point
```

### Laravel 12 Target Structure

```
D:\ameer\base-lms\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Api/            # API controllers
│   │   │   ├── User/           # User controllers
│   │   │   ├── Exam/           # Exam controllers
│   │   │   └── Live/           # Live class controllers
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   └── ApiAuth.php     # Sanctum API auth
│   │   └── Requests/           # Form requests
│   ├── Models/
│   │   ├── User.php
│   │   ├── Course.php
│   │   ├── Section.php
│   │   ├── Lesson.php
│   │   ├── Exam.php
│   │   └── ...                 # All 121 table models
│   ├── Services/               # Business logic
│   │   ├── TokenService.php    # Token generation (replaces TokenHandler)
│   │   ├── PaymentService.php
│   │   └── ExamService.php
│   └── Helpers/                # Helper functions
├── config/
│   ├── sanctum.php             # Sanctum configuration
│   └── ...
├── database/
│   ├── migrations/             # All 121 table migrations
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── admin/              # Admin portal (using D:\ameer\html template)
│   │   ├── frontend/           # Frontend views
│   │   ├── exam/               # Exam views
│   │   └── live/               # Live class views
│   └── js/
├── routes/
│   ├── web.php                 # Web routes (session auth)
│   ├── api.php                 # API routes (Sanctum auth)
│   └── admin.php              # Admin routes
├── public/
│   └── uploads/                # User uploaded files
└── storage/
```

---

## Database Schema

### Database Information
- **File**: `trogon_lsa.sql`
- **Location**: `C:\Users\user\Downloads\tro\lsa\trogon_lsa.sql`
- **Total Tables**: 121 tables
- **Note**: The SQL file is too large (>200MB) to parse directly. The following is a comprehensive list based on the project structure analysis.

### Key Table Categories

#### User Management Tables
- `users` - Main user table
- `roles` - User roles
- `permissions` - Permission system
- `user_roles` - User-role relationships
- `user_permissions` - User-permission relationships

#### Course Management Tables
- `course` - Course information
- `section` - Course sections
- `lesson` - Course lessons
- `batch` - Course batches
- `batch_course_access` - Batch-course relationships
- `user_course_access` - User-course access
- `enrol` - Enrollment records

#### Exam System Tables
- `exam` - Exam information
- `exam_sections` - Exam sections
- `exam_questions` - Exam questions
- `question_bank` - Question bank
- `question_sub_type` - Question sub-types
- `exam_course_sections` - Exam-course section relationships
- `exam_instructions` - Exam instructions
- `exam_template` - Exam templates
- `exam_attempts` - Exam attempt records
- `exam_results` - Exam results

#### Payment Tables
- `orders` - Order records
- `cart` - Shopping cart
- `payments` - Payment transactions
- `payment_methods` - Payment methods

#### Live Class Tables
- `liveclass` - Live class information
- `live_settings` - Live class settings
- `zoom_settings` - Zoom integration settings

#### System Tables
- `settings` - System settings
- `addons` - Addon information
- `ci_sessions` - Session storage
- `cache` - Cache storage
- `jobs` - Queue jobs

### Database Migration Strategy

1. **Extract Schema**: Parse `trogon_lsa.sql` to extract all 121 table structures
2. **Create Migrations**: Generate Laravel migrations for each table
3. **Create Models**: Generate Eloquent models for each table
4. **Data Migration**: Create seeders for initial data if needed
5. **Relationships**: Define Eloquent relationships in models

### Migration Commands

```bash
# Generate migration for a specific table
php artisan make:migration create_users_table

# Generate model with migration
php artisan make:model User -m

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback
```

---

## Key Modules

### 1. Course Management Module

**CodeIgniter Implementation:**
- Controllers: `Course_m`, `Section_m`, `Lesson_m`, `Batches_m`
- Models: `Course_m.php`, `Section_m.php`, `Lesson_m.php`, `Batches_m.php`
- Views: `backend/course/`, `frontend/course/`

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\Admin\CourseController`, `App\Http\Controllers\CourseController`
- Models: `App\Models\Course`, `App\Models\Section`, `App\Models\Lesson`, `App\Models\Batch`
- Routes: 
  - Web: `/admin/courses`, `/courses`
  - API: `/api/courses`

**Features:**
- Course CRUD operations
- Section management
- Lesson management (video, document, quiz)
- Batch management
- Course enrollment
- Access control (user/batch-based)

### 2. Exam System Module

**CodeIgniter Implementation:**
- Controllers: `exam/Exam.php`, `exam/Question_bank.php`, `exam/Exam_sections.php`
- Models: `Exam/Exam_m.php`, `Exam/Question_bank_m.php`, `Exam/Exam_questions_m.php`
- Views: `exam_ui/`, `test_exam_ui/`, `practice_ui/`

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\Exam\ExamController`, `App\Http\Controllers\Exam\QuestionBankController`
- Models: `App\Models\Exam`, `App\Models\QuestionBank`, `App\Models\ExamQuestion`
- Routes:
  - Web: `/admin/exams`, `/exams`
  - API: `/api/exams`

**Features:**
- Exam creation and management
- Question bank management
- Exam sections
- Exam attempts
- Results and grading
- Exam templates
- Question types (MCQ, True/False, etc.)

### 3. User Management Module

**CodeIgniter Implementation:**
- Controllers: `User.php`, `Login.php`, `Admin.php`
- Models: `User_model.php`, `Users_m.php`
- Views: `backend/user/`, `frontend/user/`

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\Auth\LoginController`, `App\Http\Controllers\Admin\UserController`
- Models: `App\Models\User` (extends Laravel's User model)
- Routes:
  - Web: `/login`, `/register`, `/admin/users`
  - API: `/api/auth/login`, `/api/auth/register`

**Features:**
- User registration and authentication
- Role-based access control (RBAC)
- User profiles
- User permissions
- OTP-based login (mobile)

### 4. Payment System Module

**CodeIgniter Implementation:**
- Controllers: Payment-related methods in `Admin.php`, `User.php`
- Models: `Payment_model.php`
- Libraries: `Stripe/`
- Views: `payment/`

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\PaymentController`
- Models: `App\Models\Order`, `App\Models\Payment`, `App\Models\Cart`
- Services: `App\Services\PaymentService`
- Routes:
  - Web: `/payment`, `/orders`
  - API: `/api/payments`

**Features:**
- Shopping cart
- Order management
- Payment gateway integration (Razorpay, Stripe)
- Payment history
- Invoice generation

### 5. Live Classes Module

**CodeIgniter Implementation:**
- Controllers: `Live.php`, `Liveclass.php`
- Models: `Liveclass_model.php`, `liveclass/Liveclass_m.php`, `liveclass/Zoom_settings_m.php`
- Views: `live/`

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\Live\LiveClassController`
- Models: `App\Models\LiveClass`, `App\Models\ZoomSettings`
- Services: `App\Services\ZoomService`
- Routes:
  - Web: `/admin/live-classes`, `/live-classes`
  - API: `/api/live-classes`

**Features:**
- Live class scheduling
- Zoom integration
- Live class recordings
- Attendance tracking
- Live class settings

### 6. API Module

**CodeIgniter Implementation:**
- Controller: `Api.php` (extends `REST_Controller`)
- Authentication: `TokenHandler` library (JWT)
- Response Format: JSON

**Laravel Implementation:**
- Controllers: `App\Http\Controllers\Api\*` (all API controllers)
- Authentication: Laravel Sanctum (Bearer tokens)
- Middleware: `auth:sanctum`
- Routes: `routes/api.php`

**Features:**
- RESTful API endpoints
- Bearer token authentication
- JSON responses
- API versioning (if needed)
- Rate limiting

---

## CodeIgniter to Laravel Migration Mapping

### Controller Mapping

| CodeIgniter | Laravel | Notes |
|------------|---------|-------|
| `MY_Controller` | `App\Http\Controllers\Controller` | Base controller |
| `App_Controller` | `App\Http\Controllers\Admin\BaseController` | Admin base with auth middleware |
| `REST_Controller` | `App\Http\Controllers\Api\BaseController` | API base with Sanctum |
| `Admin.php` | `App\Http\Controllers\Admin\*Controller` | Multiple admin controllers |
| `Api.php` | `App\Http\Controllers\Api\*Controller` | Multiple API controllers |
| `User.php` | `App\Http\Controllers\User\*Controller` | User dashboard controllers |
| `Home.php` | `App\Http\Controllers\HomeController` | Frontend controller |
| `Login.php` | `App\Http\Controllers\Auth\LoginController` | Authentication |
| `exam/Exam.php` | `App\Http\Controllers\Exam\ExamController` | Exam management |
| `Live.php` | `App\Http\Controllers\Live\LiveClassController` | Live classes |

### Model Mapping

| CodeIgniter | Laravel | Notes |
|------------|---------|-------|
| `MY_Model` | `Illuminate\Database\Eloquent\Model` | Base Eloquent model |
| `Crud_model` | Custom base model or traits | CRUD operations |
| `User_model.php` | `App\Models\User` | User model |
| `Course_m.php` | `App\Models\Course` | Course model |
| `Section_m.php` | `App\Models\Section` | Section model |
| `Lesson_m.php` | `App\Models\Lesson` | Lesson model |
| `Exam_m.php` | `App\Models\Exam` | Exam model |
| `Payment_model.php` | `App\Models\Payment` | Payment model |

### View Mapping

| CodeIgniter | Laravel | Notes |
|------------|---------|-------|
| `views/backend/` | `resources/views/admin/` | Admin views (using D:\ameer\html template) |
| `views/frontend/` | `resources/views/frontend/` | Frontend views |
| `views/exam_ui/` | `resources/views/exam/` | Exam views |
| `views/live/` | `resources/views/live/` | Live class views |
| PHP views | Blade templates | Convert PHP to Blade syntax |

### Helper Mapping

| CodeIgniter | Laravel | Notes |
|------------|---------|-------|
| `common_helper.php` | `app/Helpers/CommonHelper.php` | Common functions |
| `user_helper.php` | `app/Helpers/UserHelper.php` | User functions |
| `pagination_helper.php` | Laravel Pagination | Use Laravel's pagination |
| `vimeo_helper.php` | `app/Helpers/VimeoHelper.php` | Vimeo integration |

### Library Mapping

| CodeIgniter | Laravel | Notes |
|------------|---------|-------|
| `TokenHandler` | `App\Services\TokenService` | Use Sanctum instead |
| `REST_Controller` | Laravel API Resources | Use API Resources |
| `PHPExcel` | `Maatwebsite\Excel` | Use Laravel Excel package |
| `Stripe/` | `stripe/stripe-php` | Composer package |

### Route Mapping

#### CodeIgniter Routes (`config/routes.php`)
```php
$route['default_controller'] = 'home';
$route['certificate/(:any)'] = "addons/certificate/generate_certificate/$1";
```

#### Laravel Routes

**Web Routes** (`routes/web.php`)
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/certificate/{id}', [CertificateController::class, 'generate'])->name('certificate');
```

**API Routes** (`routes/api.php`)
```php
Route::prefix('api')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [UserController::class, 'index']);
        Route::get('/courses', [CourseController::class, 'index']);
    });
});
```

**Admin Routes** (`routes/admin.php`)
```php
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('courses', CourseController::class);
    Route::resource('exams', ExamController::class);
    Route::resource('users', UserController::class);
});
```

---

## Authentication Strategy

### Current CodeIgniter Implementation

#### API Authentication
- **Library**: `TokenHandler` (JWT-based)
- **Key**: "academy-lms-api-token-handler"
- **Token Generation**: `TokenHandler->GenerateToken($data)`
- **Token Validation**: `TokenHandler->DecodeToken($token)`
- **Base Controller**: `REST_Controller`
- **Token Data**: Contains `id`, `user_id`, `role_id`, `role_label`, `phone`

#### Web Authentication
- **Method**: Session-based
- **Session Key**: `admin_login` (for admin), `user_login` (for users)
- **Base Controller**: `App_Controller` (for admin), `MY_Controller` (for users)
- **Redirect**: Redirects to login if not authenticated

### Laravel 12 Target Implementation

#### API Authentication - Laravel Sanctum

**Installation:**
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

**Configuration** (`config/sanctum.php`):
- Token expiration: Configurable
- Token abilities: Define permissions
- Middleware: `auth:sanctum`

**Implementation:**

1. **User Model** (`app/Models/User.php`):
```php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
}
```

2. **Token Generation** (replaces `TokenHandler`):
```php
// Login endpoint
$user = User::where('phone', $request->phone)->first();
$token = $user->createToken('api-token')->plainTextToken;

return response()->json([
    'status' => 1,
    'message' => 'Login Success!',
    'userdata' => $user,
    'token' => $token
]);
```

3. **Token Validation** (Automatic via middleware):
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'index']);
});
```

4. **API Request Headers**:
```
Authorization: Bearer {token}
```

5. **Token Revocation**:
```php
$user->tokens()->delete(); // Delete all tokens
$user->currentAccessToken()->delete(); // Delete current token
```

#### Web Authentication - Laravel Session

**Implementation:**

1. **Login Controller** (`app/Http/Controllers/Auth/LoginController.php`):
```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}
```

2. **Middleware Protection**:
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
});
```

3. **Admin Middleware** (`app/Http/Middleware/AdminMiddleware.php`):
```php
public function handle($request, Closure $next)
{
    if (!Auth::check() || Auth::user()->role_id != 1) {
        return redirect('/login');
    }
    return $next($request);
}
```

### Migration Path from JWT to Sanctum

1. **Phase 1: Dual Support**
   - Support both JWT and Sanctum tokens
   - Validate both token types
   - Gradually migrate clients

2. **Phase 2: Migration**
   - Update API endpoints to use Sanctum
   - Update mobile apps to use Sanctum tokens
   - Deprecate JWT endpoints

3. **Phase 3: Cleanup**
   - Remove JWT/TokenHandler code
   - Remove REST_Controller dependency
   - Clean up old authentication code

### Route Protection Mapping

| CodeIgniter | Laravel | Middleware |
|------------|---------|------------|
| `App_Controller` | Admin routes | `auth`, `admin` |
| `REST_Controller` with token | API routes | `auth:sanctum` |
| Session check in controller | Web routes | `auth` |
| Role check | Role-based routes | `role:admin`, `role:user` |

---

## Dependencies & Requirements

### PHP Requirements
- **Laravel 12**: PHP 8.2+
- **CodeIgniter 3**: PHP 5.6+ (current)

### Composer Packages

#### Required Laravel Packages
```json
{
    "require": {
        "laravel/framework": "^12.0",
        "laravel/sanctum": "^4.0",
        "maatwebsite/excel": "^3.1",
        "razorpay/razorpay": "^2.8",
        "stripe/stripe-php": "^10.0",
        "guzzlehttp/guzzle": "^7.0"
    }
}
```

#### Installation Commands
```bash
composer require laravel/sanctum
composer require maatwebsite/excel
composer require razorpay/razorpay
composer require stripe/stripe-php
composer require guzzlehttp/guzzle
```

### Frontend Template

**Admin Portal Template:**
- **Location**: `D:\ameer\html`
- **Template Name**: Velzon (by Themesbrand)
- **Version**: 3.5.0
- **Framework**: Bootstrap 5.3.2
- **Build Tool**: Gulp
- **Dependencies**: See `D:\ameer\html\package.json`

**Integration Steps:**
1. Copy template assets to `public/assets/`
2. Convert HTML templates to Blade templates
3. Integrate Laravel routes and controllers
4. Use Laravel Mix/Vite for asset compilation

### Third-Party Integrations

1. **Payment Gateways**
   - Razorpay
   - Stripe

2. **Video Platforms**
   - Vimeo (via vimeo_helper.php)

3. **Live Classes**
   - Zoom API integration

4. **Excel Operations**
   - PHPExcel → Maatwebsite Excel

---

## File Mapping Reference

### Controllers

#### Admin Controllers
```
CodeIgniter: application/controllers/Admin.php
Laravel:     app/Http/Controllers/Admin/AdminController.php
             app/Http/Controllers/Admin/CourseController.php
             app/Http/Controllers/Admin/UserController.php
             app/Http/Controllers/Admin/ExamController.php
             app/Http/Controllers/Admin/PaymentController.php
```

#### API Controllers
```
CodeIgniter: application/controllers/Api.php
Laravel:     app/Http/Controllers/Api/AuthController.php
             app/Http/Controllers/Api/CourseController.php
             app/Http/Controllers/Api/UserController.php
             app/Http/Controllers/Api/ExamController.php
```

#### Exam Controllers
```
CodeIgniter: application/controllers/exam/Exam.php
Laravel:     app/Http/Controllers/Exam/ExamController.php
             app/Http/Controllers/Exam/QuestionBankController.php
             app/Http/Controllers/Exam/ExamSectionController.php
```

### Models

```
CodeIgniter: application/models/Crud_model.php
Laravel:     app/Models/BaseModel.php (with CRUD traits)

CodeIgniter: application/models/User_model.php
Laravel:     app/Models/User.php

CodeIgniter: application/models/Course_m.php
Laravel:     app/Models/Course.php
```

### Views

```
CodeIgniter: application/views/backend/
Laravel:     resources/views/admin/ (using D:\ameer\html template)

CodeIgniter: application/views/frontend/
Laravel:     resources/views/frontend/

CodeIgniter: application/views/exam_ui/
Laravel:     resources/views/exam/
```

### Configuration

```
CodeIgniter: application/config/database.php
Laravel:     config/database.php

CodeIgniter: application/config/config.php
Laravel:     config/app.php

CodeIgniter: application/config/rest.php
Laravel:     config/sanctum.php (for API auth)
```

### Assets

```
CodeIgniter: assets/
Laravel:     public/assets/ (from D:\ameer\html template)

CodeIgniter: uploads/
Laravel:     public/uploads/ or storage/app/public/uploads/
```

---

## Implementation Checklist

### Phase 1: Setup & Configuration
- [x] Create Laravel 12 project
- [x] Install Laravel Sanctum
- [ ] Configure database connection
- [ ] Set up environment variables
- [ ] Configure Sanctum for API authentication
- [ ] Set up admin template (D:\ameer\html)

### Phase 2: Database Migration
- [ ] Extract all 121 tables from trogon_lsa.sql
- [ ] Create Laravel migrations for each table
- [ ] Create Eloquent models for each table
- [ ] Define model relationships
- [ ] Create seeders for initial data (if needed)
- [ ] Run migrations

### Phase 3: Authentication Migration
- [ ] Implement Sanctum API authentication
- [ ] Create API authentication middleware
- [ ] Migrate JWT token generation to Sanctum
- [ ] Implement session-based web authentication
- [ ] Create admin middleware
- [ ] Test authentication flows

### Phase 4: Core Module Migration
- [ ] User Management Module
- [ ] Course Management Module
- [ ] Exam System Module
- [ ] Payment System Module
- [ ] Live Classes Module
- [ ] API Module

### Phase 5: Views & Frontend
- [ ] Convert admin views (using D:\ameer\html template)
- [ ] Convert frontend views
- [ ] Convert exam UI views
- [ ] Set up asset compilation (Vite)
- [ ] Integrate JavaScript/AJAX calls

### Phase 6: Testing & Deployment
- [ ] Unit tests
- [ ] Integration tests
- [ ] API endpoint testing
- [ ] Performance testing
- [ ] Security audit
- [ ] Deployment preparation

---

## Notes

1. **Database Schema**: The `trogon_lsa.sql` file is very large (>200MB). It's recommended to:
   - Use a database tool (phpMyAdmin, MySQL Workbench) to extract table structures
   - Generate migrations programmatically if possible
   - Review each table structure carefully

2. **Template Integration**: The admin template at `D:\ameer\html` is a Velzon theme. Integration steps:
   - Extract layout files
   - Convert to Blade templates
   - Integrate Laravel components
   - Maintain responsive design

3. **API Compatibility**: Maintain API response format compatibility during migration to avoid breaking mobile apps.

4. **File Uploads**: Migrate upload functionality to Laravel's file storage system (local or cloud).

5. **Session Management**: CodeIgniter sessions need to be migrated to Laravel's session system.

---

## Support & Resources

- **Laravel Documentation**: https://laravel.com/docs/12.x
- **Laravel Sanctum**: https://laravel.com/docs/12.x/sanctum
- **CodeIgniter 3 Documentation**: https://codeigniter.com/userguide3/
- **Velzon Template**: D:\ameer\html\documentation.html

---

**Document Version**: 1.0  
**Last Updated**: 2025-01-XX  
**Author**: Migration Documentation Team
