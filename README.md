# PTA Chairman Candidate Database System

A comprehensive PHP/MySQL web application for managing parent candidates for PTA chairman positions with voting, teacher management, and CSV import/export capabilities.

## Features

- **Login System** with Cloudflare Turnstile protection
- **Parent Management** - Add, edit, view, delete parent candidates with:
  - Basic info (name, sex, age, contact)
  - Professional info (job title, industry)
  - Multiple children in school (with names and classes)
  - Multiple volunteer experiences
- **Voting System** - Teachers can vote on candidates 1-10 scale for:
  - Leadership softskills
  - Overall rating
- **Dashboard** - Shows:
  - Total parents in database
  - Scoreboard with top candidates ranked by vote percentage
- **CSV Import/Export** - Import bulk parents or export data for backup
- **Teacher Management** (Admin only):
  - Add/edit/delete teachers
  - Assign roles (Admin or Teacher)
- **User Management**:
  - Change password
  - Session management
- **Light Theme** - White, black, and blue color scheme

## System Requirements

- PHP 7.4+ with PDO MySQL driver
- MySQL 5.7+
- Web server (Apache, Nginx, etc.)

## Installation

### 1. Database Setup

```bash
# Option A: Using phpMyAdmin
1. Create new database: pta_database
2. Go to SQL tab
3. Copy and paste contents of database.sql
4. Click Execute

# Option B: Using MySQL Command Line
mysql -u root -p
CREATE DATABASE pta_database;
USE pta_database;
source database.sql;
```

### 2. Configuration

Edit `config.php` with your settings:

```php
define('DB_HOST', 'localhost');      // Your MySQL host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'pta_database');   // Database name

// Get these from https://dash.cloudflare.com/
define('TURNSTILE_SITE_KEY', 'YOUR_SITE_KEY_HERE');
define('TURNSTILE_SECRET_KEY', 'YOUR_SECRET_KEY_HERE');
```

### 3. Cloudflare Turnstile Setup

1. Go to https://dash.cloudflare.com/
2. Navigate to Turnstile
3. Create a new site:
   - Site name: PTA Database
   - Domain: your-domain.com (or localhost for development)
   - Mode: Managed
4. Copy Site Key and Secret Key into config.php

### 4. Create Admin User

```sql
-- Run this in your database to create initial admin
INSERT INTO teachers (username, password, role) VALUES 
('admin', '$2y$10$...', 0);

-- To hash a password in PHP:
-- echo password_hash('your_password', PASSWORD_BCRYPT);
```

**Alternative: Use PHP Script**

Create a temp file `setup.php`:
```php
<?php
require_once 'includes/db.php';
$password = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $pdo->prepare('INSERT INTO teachers (username, password, role) VALUES (?, ?, 0)');
$stmt->execute(['admin', $password]);
echo 'Admin created with username: admin, password: admin123';
?>
```

Access `http://localhost/pta-database/setup.php` then delete it.

## File Structure

```
pta-database/
├── config.php                 # Configuration file
├── index.php                  # Login page
├── dashboard.php              # Main dashboard
├── add_parent.php             # Add parent form
├── edit_parent.php            # Edit parent form
├── list_parents.php           # List all parents
├── view_parent.php            # View parent details
├── delete_parent.php          # Delete parent handler
├── vote.php                   # Voting system
├── import_export.php          # CSV import/export
├── manage_teachers.php        # Teacher management (admin)
├── change_password.php        # Change password
├── logout.php                 # Logout handler
├── database.sql               # Database schema
├── includes/
│   ├── db.php                # Database connection
│   └── functions.php         # Utility functions
├── css/
│   └── style.css             # Light theme styling
├── js/
│   └── script.js             # Client-side functions
└── uploads/                  # Directory for file uploads

```

## User Roles

### Admin (role = 0)
- View/add/edit/delete parents
- Vote on candidates
- Manage teachers (add/edit/delete)
- Import/export CSV
- Change own password

### Teacher (role = 1)
- View parents
- Vote on candidates
- Import/export CSV
- Change own password

## Usage

### Login
1. Go to `http://localhost/pta-database/`
2. Enter username and password
3. Complete Cloudflare Turnstile verification
4. Click Login

### Adding Parents
1. Dashboard → "Add New Parent" or click "Add Parent" button
2. Fill in basic info (name, sex, age, contact required)
3. Add professional info (optional)
4. Add at least one child (name and class required)
5. Add volunteer experiences (optional)
6. Click "Add Parent"

### Voting
1. Go to "Vote" section
2. Rate each candidate 1-10 for:
   - Leadership Softskills
   - Overall Rating
3. Click "Submit Vote" or "Update Vote" if already voted
4. Can revote anytime

### CSV Import
1. Go to "Import/Export"
2. Click "Select CSV File"
3. Upload CSV in format: Name,Sex,Age,Contact,Job Title,Industry
4. Click "Import CSV"

### Scoreboard
Dashboard shows:
- Total parents count
- Top 10 candidates ranked by percentage
- Percentage calculated as: ((avg softskills + avg overall) / 2) × 10

## Voting Percentage Calculation

Formula:
```
Percentage = ((Average Softskills Vote + Average Overall Vote) / 2) × 10
```

Example:
- Avg Softskills: 8/10
- Avg Overall: 7/10
- Percentage: ((8 + 7) / 2) × 10 = 75%

## Security Features

- **Password Hashing** - Uses bcrypt (PASSWORD_BCRYPT)
- **SQL Injection Prevention** - Prepared statements with PDO
- **Input Sanitization** - htmlspecialchars() and trim()
- **Session Management** - Session timeout configuration
- **Cloudflare Turnstile** - Bot protection on login
- **CSRF Protection** - Can be added with tokens if needed
- **SQL Foreign Keys** - Cascading deletes prevent orphaned records

## CSV Export Format

Exported CSV includes:
```
Name,Sex,Age,Contact,Job Title,Industry,Kids,Volunteer
```

## CSV Import Format

```
Name,Sex,Age,Contact,Job Title,Industry
```

**Requirements:**
- Age: 18-100
- Contact: Valid phone (10-15 digits)

## Troubleshooting

### "Database connection error"
- Check config.php credentials
- Ensure MySQL is running
- Verify database exists

### "Class not found" error
- Ensure database.sql is imported
- Check table creation in phpMyAdmin

### Turnstile not working
- Verify site key and secret in config.php
- Check domain settings in Cloudflare
- Ensure internet connection for Turnstile verification

### Password change fails
- Ensure old password is entered correctly
- New password must be at least 6 characters

## Support & Customization

This system can be customized by:
- Adding more fields to parents table
- Modifying voting scale (1-5, 1-20, etc.)
- Adding more user roles
- Implementing email notifications
- Adding data backup/restore features
- Creating reports and analytics

## License

This project is created for educational purposes.

## Version

v1.0 - Initial Release (2026)
