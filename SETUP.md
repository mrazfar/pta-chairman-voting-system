# PTA Database Setup Instructions

## Quick Start

1. **Extract the ZIP file** to your web server directory (e.g., htdocs for XAMPP)

2. **Update config.php** with your database credentials

3. **Import database.sql** to create tables

4. **Set up Cloudflare Turnstile**:
   - Visit https://dash.cloudflare.com/
   - Add your site and get keys
   - Update config.php with keys

5. **Create admin user** (run SQL in database or use PHP script)

6. **Access**: http://localhost/pta-database/

## Detailed Steps

### Using XAMPP (Local Development)

1. **Start Services**:
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL

2. **Extract Files**:
   - Extract ZIP to `C:\xampp\htdocs\pta-database\`

3. **Create Database**:
   - Open http://localhost/phpmyadmin
   - Create new database: `pta_database`
   - Go to SQL tab
   - Copy-paste contents of `database.sql`
   - Execute

4. **Configure**:
   - Open `config.php`
   - Set DB credentials
   - Add Turnstile keys

5. **Create Admin**:
   - In phpMyAdmin, go to `pta_database` > `teachers` table
   - Insert new record:
     - username: admin
     - password: (use PASSWORD_BCRYPT)
     - role: 0
   
   Or create `setup.php`, run it, then delete

6. **Login**:
   - Go to http://localhost/pta-database/
   - Username: admin
   - Password: (your created password)

### Using Docker

```bash
docker run -d --name pta-mysql -e MYSQL_ROOT_PASSWORD=root mysql:5.7
docker run -d --name pta-php -p 8000:80 -v /path/to/pta-database:/var/www/html php:7.4-apache
```

## File Permissions

Ensure write permissions for:
- `uploads/` directory (for file uploads)
- `includes/` directory

```bash
chmod 755 pta-database/
chmod 777 pta-database/uploads/
```

## Next Steps

1. Add sample teachers
2. Add sample parents
3. Test voting functionality
4. Explore dashboard

For detailed documentation, see **README.md**
