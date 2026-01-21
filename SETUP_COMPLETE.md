# Laravel 12 Project Setup - Complete Structure

## ✅ Completed Setup

### 1. Project Structure Created
- ✅ Laravel 12 project initialized
- ✅ Laravel Sanctum installed and configured
- ✅ Directory structure matching CodeIgniter 3 project

### 2. Controllers Created
- ✅ `App\Http\Controllers\Admin\BaseController` - Base admin controller with file upload methods
- ✅ `App\Http\Controllers\Admin\AdminController` - Main admin controller (equivalent to Admin.php)
- ✅ `App\Http\Controllers\Api\BaseController` - Base API controller
- ✅ `App\Http\Controllers\Api\AuthController` - API authentication controller
- ✅ `App\Http\Controllers\HomeController` - Frontend/home controller
- ✅ `App\Http\Controllers\Auth\LoginController` - Authentication controller
- ✅ `App\Http\Controllers\User\UserController` - User dashboard controller

### 3. Middleware Created
- ✅ `App\Http\Middleware\AdminMiddleware` - Admin authentication middleware
- ✅ Registered in `bootstrap/app.php`

### 4. Views Structure Created
- ✅ `resources/views/layouts/admin.blade.php` - Main admin layout
- ✅ `resources/views/layouts/partials/` - Layout partials:
  - `title-meta.blade.php`
  - `head-css.blade.php`
  - `footer.blade.php`
  - `vendor-scripts.blade.php`
  - `sidebar.blade.php`
  - `topbar.blade.php`
  - `topbar-content.blade.php`
- ✅ `resources/views/admin/dashboard.blade.php` - Admin dashboard
- ✅ View directories created:
  - `admin/`
  - `frontend/`
  - `exam/`
  - `live/`
  - `payment/`
  - `auth/`
  - `layouts/`

### 5. Routes Configured
- ✅ `routes/web.php` - Web routes with admin routes
- ✅ `routes/api.php` - API routes with Sanctum protection
- ✅ Admin routes prefixed with `/admin` and protected with `auth` and `admin` middleware

### 6. Template Integration
- ✅ Velzon admin template structure integrated
- ✅ Blade layouts created based on template partials
- ✅ Template assets directory created at `public/assets/`

## 📋 Next Steps

### 1. Copy Template Assets
```bash
# Copy assets from D:\ameer\html\dist\default\assets to D:\ameer\base-lms\public\assets
# Or use symbolic link if on same drive
```

### 2. Create Models
Create Eloquent models matching CI3 models:
- `app/Models/User.php` (already exists, extend it)
- `app/Models/Course.php`
- `app/Models/Section.php`
- `app/Models/Lesson.php`
- `app/Models/Batch.php`
- `app/Models/Exam.php`
- `app/Models/QuestionBank.php`
- `app/Models/Payment.php`
- `app/Models/LiveClass.php`
- And all other models from CI3 project

### 3. Create Database Migrations
Extract schema from `C:\Users\user\Downloads\tro\lsa\trogon_lsa.sql` and create migrations:
```bash
php artisan make:migration create_courses_table
php artisan make:migration create_sections_table
# ... etc for all 121 tables
```

### 4. Create Helper Functions
Create helper files matching CI3 helpers:
- `app/Helpers/CommonHelper.php`
- `app/Helpers/UserHelper.php`
- `app/Helpers/VimeoHelper.php`
- `app/Helpers/PaginationHelper.php`
- `app/Helpers/AddonHelper.php`

Register in `composer.json`:
```json
"autoload": {
    "files": [
        "app/Helpers/CommonHelper.php",
        "app/Helpers/UserHelper.php"
    ]
}
```

### 5. Create Services
- `app/Services/TokenService.php` - Replace TokenHandler (use Sanctum)
- `app/Services/PaymentService.php` - Payment processing
- `app/Services/ExamService.php` - Exam logic
- `app/Services/ZoomService.php` - Zoom integration

### 6. Create Additional Controllers
Based on CI3 structure:
- `App\Http\Controllers\Admin\CourseController`
- `App\Http\Controllers\Admin\ExamController`
- `App\Http\Controllers\Admin\UserController`
- `App\Http\Controllers\Admin\PaymentController`
- `App\Http\Controllers\Exam\ExamController`
- `App\Http\Controllers\Live\LiveClassController`
- `App\Http\Controllers\Api\CourseController`
- `App\Http\Controllers\Api\ExamController`
- etc.

### 7. Create Views
Convert CI3 views to Blade:
- Admin views: `resources/views/admin/`
- Frontend views: `resources/views/frontend/`
- Exam views: `resources/views/exam/`
- Live class views: `resources/views/live/`
- Payment views: `resources/views/payment/`

### 8. Configure Environment
Update `.env`:
```env
APP_NAME="TUTORPRO LMS"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 9. Run Migrations
```bash
php artisan migrate
php artisan migrate --path=database/migrations/sanctum
```

### 10. Create Storage Link
```bash
php artisan storage:link
```

## 📁 Project Structure

```
D:\ameer\base-lms\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── BaseController.php
│   │   │   │   └── AdminController.php
│   │   │   ├── Api/
│   │   │   │   ├── BaseController.php
│   │   │   │   └── AuthController.php
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── User/
│   │   │   │   └── UserController.php
│   │   │   └── HomeController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/ (to be created)
├── resources/
│   └── views/
│       ├── admin/
│       │   └── dashboard.blade.php
│       ├── frontend/
│       ├── exam/
│       ├── live/
│       ├── payment/
│       ├── auth/
│       └── layouts/
│           ├── admin.blade.php
│           └── partials/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
│   └── assets/ (copy from D:\ameer\html\dist\default\assets)
└── database/
    └── migrations/ (to be created)
```

## 🔐 Authentication

### Web Authentication (Session-based)
- Login: `/login`
- Logout: `/logout`
- Admin routes protected with `auth` and `admin` middleware

### API Authentication (Sanctum Bearer Token)
- Login: `POST /api/login`
- Register: `POST /api/register`
- Protected routes use `auth:sanctum` middleware
- Token in header: `Authorization: Bearer {token}`

## 🎨 Admin Template

The admin portal uses the Velzon template from `D:\ameer\html`.

**To complete template integration:**
1. Copy `D:\ameer\html\dist\default\assets` to `D:\ameer\base-lms\public\assets`
2. Update asset paths in views if needed
3. Customize sidebar menu in `resources/views/layouts/partials/sidebar.blade.php`
4. Customize topbar in `resources/views/layouts/partials/topbar-content.blade.php`

## 📝 Notes

- The project structure matches the CodeIgniter 3 project at `C:\Users\user\Downloads\tro\lsa`
- All controllers follow Laravel conventions
- Views use Blade templating engine
- API uses Laravel Sanctum instead of JWT/TokenHandler
- File upload methods are available in `BaseController`
- Admin middleware checks for `role_id == 1`

## 🚀 Quick Start

1. Copy template assets to `public/assets/`
2. Configure `.env` file
3. Run migrations: `php artisan migrate`
4. Create storage link: `php artisan storage:link`
5. Start server: `php artisan serve`
6. Visit: `http://localhost:8000/admin/dashboard`

---

**Created by**: Softspire Technologies LLC  
**Website**: http://softspiretechnologies.com/  
**Date**: 2025-01-21
