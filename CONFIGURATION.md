# SafePath - Configuration Guide 🚨

## Application Overview

SafePath is a comprehensive crime reporting system built with Laravel, featuring:

-   **User Authentication** with role-based access (User, Officer, Admin)
-   **Crime Report Management** with CRUD operations
-   **Admin Dashboard** for officers and administrators
-   **Real-time Status Tracking** of crime reports
-   **Anonymous Reporting** option for user privacy
-   **Professional Police Theme** with red/blue color scheme

---

## 🎯 Quick Start

### 1. Environment Setup

Copy the environment file and configure it:

```bash
cp .env.example .env
```

Update your `.env` file with these key configurations:

```env
# Application
APP_NAME=SafePath
APP_ENV=local
APP_KEY=base64:your-app-key-here
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://127.0.0.1:8000

# Database
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=safepath
# DB_USERNAME=root
# DB_PASSWORD=

# Mail (Optional - for notifications)
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@safepath.local"
MAIL_FROM_NAME="SafePath Crime Reporting"
```

### 2. Installation Commands

```bash
# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Seed dummy data (optional)
php artisan db:seed

# Install frontend dependencies
npm install

# Build frontend assets
npm run build

# Start development server
php artisan serve
```

---

## 👥 User Management

### Default Users Created by Seeder

-   **Admin User:**

    -   Email: `admin@safepath.com`
    -   Password: `password`
    -   Role: `admin`

-   **Officer User:**

    -   Email: `officer@safepath.com`
    -   Password: `password`
    -   Role: `officer`

-   **Regular User:**
    -   Email: `user@safepath.com`
    -   Password: `password`
    -   Role: `user`

### User Roles & Permissions

-   **Admin**: Full access to all reports, user management, system settings
-   **Officer**: Can view and manage all crime reports, update report status
-   **User**: Can create, view, edit, and delete their own crime reports

---

## 🎨 Frontend Theme

### Color Scheme

The application uses a professional police/law enforcement color scheme:

-   **Primary Blue**: `#1e3a8a` (Police authority)
-   **Primary Red**: `#dc2626` (Emergency/alerts)
-   **Accent Colors**: Blue variants for navigation, red for urgent actions
-   **Status Colors**: Green (resolved), Yellow (pending), Blue (investigating)

### Custom CSS Classes

```css
/* Action Buttons */
.btn-primary     /* Blue buttons for standard actions */
/* Blue buttons for standard actions */
.btn-danger      /* Red buttons for urgent/important actions */
.btn-secondary   /* Gray buttons for secondary actions */

/* Status Badges */
.status-badge-pending        /* Yellow for pending reports */
.status-badge-investigating  /* Blue for under investigation */
.status-badge-resolved      /* Green for resolved reports */
.status-badge-closed        /* Gray for closed reports */

/* Layout Components */
.card            /* White cards with shadows */
.card-header     /* Blue gradient headers */
.police-gradient; /* Blue to red gradient */
```

---

## 📊 Database Schema

### Crime Reports Table

```sql
- id (Primary Key)
- title (string) - Report title
- description (text) - Detailed description
- category (enum) - theft, assault, vandalism, fraud, drug_related, other
- location (string) - Address or location description
- latitude (decimal, nullable) - GPS coordinates
- longitude (decimal, nullable) - GPS coordinates
- status (enum) - pending, under_investigation, resolved, closed
- is_anonymous (boolean) - Whether report is anonymous
- user_id (Foreign Key) - References users table
- created_at, updated_at (timestamps)
```

### Users Table (Enhanced)

```sql
- id (Primary Key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- role (enum) - user, officer, admin (added for SafePath)
- remember_token (string, nullable)
- created_at, updated_at (timestamps)
```

---

## 🚀 Deployment Guide

### Production Setup

1. **Environment Configuration**

    ```env
    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://your-domain.com
    ```

2. **Database Setup**
    - Configure MySQL/PostgreSQL instead of SQLite
    - Update DB\_\* variables in .env
3. **Security**

    ```bash
    # Optimize for production
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache

    # Generate fresh application key
    php artisan key:generate --force
    ```

4. **Web Server Configuration**
    - Point document root to `/public` directory
    - Configure URL rewriting for Laravel
    - Set proper file permissions (755 for directories, 644 for files)
    - Make `storage/` and `bootstrap/cache/` writable

### Email Notifications (Optional)

Configure SMTP for email notifications:

```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

---

## 🔧 Customization

### Adding New Crime Categories

1. Update the enum in the migration:

    ```php
    $table->enum('category', ['theft', 'assault', 'vandalism', 'fraud', 'drug_related', 'other', 'your_new_category']);
    ```

2. Update the `getCategoryLabel()` method in `CrimeReport` model

3. Update form options in `create.blade.php` and `edit.blade.php`

### Customizing User Roles

1. Modify the `role` enum in users migration
2. Update the `canManageReports()` method in `User` model
3. Adjust middleware and authorization logic

### Theme Customization

Edit `resources/css/app.css` to modify:

-   Color variables in `:root`
-   Custom component classes
-   Status badge colors
-   Button styles

---

## 📱 Features Overview

### For Regular Users

-   ✅ Register and login with secure authentication
-   ✅ Create detailed crime reports with categories
-   ✅ Add precise location with optional GPS coordinates
-   ✅ Submit anonymous reports for privacy
-   ✅ View and track status of their reports
-   ✅ Edit and delete their own reports
-   ✅ Dashboard with personal statistics

### For Officers/Admins

-   ✅ Access to all crime reports in the system
-   ✅ Update report status (pending → investigating → resolved)
-   ✅ Admin dashboard with system statistics
-   ✅ Comprehensive reporting and filtering
-   ✅ User management capabilities (admin only)

### System Features

-   ✅ Responsive design for mobile and desktop
-   ✅ Real-time status updates
-   ✅ Professional law enforcement theme
-   ✅ Secure role-based access control
-   ✅ SQLite database for easy deployment
-   ✅ Laravel Breeze authentication
-   ✅ Tailwind CSS styling

---

## 🔍 API Endpoints

### Web Routes

```
GET  /                          # Welcome page
GET  /dashboard                 # User dashboard
GET  /crime-reports             # List user's reports
GET  /crime-reports/create      # Create report form
POST /crime-reports             # Store new report
GET  /crime-reports/{id}        # View report details
GET  /crime-reports/{id}/edit   # Edit report form
PUT  /crime-reports/{id}        # Update report
DELETE /crime-reports/{id}      # Delete report

# Admin Routes (protected by middleware)
GET  /admin/dashboard           # Admin dashboard
GET  /admin/reports             # All reports management
POST /admin/reports/{id}/status # Update report status
```

### Authentication Routes (Laravel Breeze)

```
GET  /login                     # Login form
POST /login                     # Process login
GET  /register                  # Registration form
POST /register                  # Process registration
POST /logout                    # Logout user
GET  /profile                   # Profile management
```

---

## 🛠️ Troubleshooting

### Common Issues

1. **"Class not found" errors**

    ```bash
    composer dump-autoload
    ```

2. **Permission errors**

    ```bash
    chmod -R 755 storage/ bootstrap/cache/
    ```

3. **CSS not updating**

    ```bash
    npm run build
    php artisan view:clear
    ```

4. **Database issues**

    ```bash
    php artisan migrate:fresh --seed
    ```

5. **Cache issues**
    ```bash
    php artisan cache:clear
    php artisan config:clear
    php artisan view:clear
    ```

---

## 📞 Support

For technical support or feature requests:

-   Check Laravel documentation: https://laravel.com/docs
-   Review Tailwind CSS docs: https://tailwindcss.com/docs
-   Consult Laravel Breeze guide: https://laravel.com/docs/starter-kits#laravel-breeze

---

**SafePath Crime Reporting System v1.0**  
_Making communities safer through technology_ 🚔✨
