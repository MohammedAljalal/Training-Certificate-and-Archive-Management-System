# CertiArchive — Production & Local Deployment Guide

**Course:** CIT1303 — Advanced Web Technology  
**Project:** Training Certificate Management and Archive System  
**Institution:** University of Tabuk  

---

## 1. Server & System Requirements

- **Operating System:** Linux (Ubuntu 20.04/22.04 LTS, Debian, CentOS, AlmaLinux) or Windows (XAMPP / WampServer)
- **Web Server:** Apache 2.4+ (with `mod_rewrite` enabled) or Nginx 1.18+
- **PHP Version:** PHP 8.1, 8.2, or 8.3
  - Required PHP Extensions: `pdo_mysql`, `mbstring`, `gd`, `xml`, `ctype`, `curl`, `json`
- **Database Server:** MySQL 5.7+ / 8.0+ or MariaDB 10.4+
- **Dependency Manager:** Composer 2.0+

---

## 2. Railway Cloud Deployment (Recommended & Zero-Config)

CertiArchive is pre-configured for automated, zero-configuration deployment on [Railway.app](https://railway.app):

### Step 1: Push Project to GitHub
Push this repository to your GitHub account:
```bash
git remote add origin https://github.com/MohammedAljalal/Training-Certificate-and-Archive-Management-System.git
git branch -M main
git push -u origin main
```

### Step 2: Deploy on Railway
1. Go to [railway.app](https://railway.app) and sign in with GitHub.
2. Click **New Project** &rarr; **Deploy from GitHub repo**.
3. Select `MohammedAljalal/Training-Certificate-and-Archive-Management-System`.
4. Once created, click **+ New** &rarr; **Database** &rarr; **Add MySQL**.
5. Railway will automatically link the MySQL service and inject `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`, and `MYSQL_URL`.

### Step 3: Zero-Config Startup
- Railway automatically detects `nixpacks.toml` and installs PHP 8.2 + Composer dependencies.
- The `Procfile` starts the web server on the assigned dynamic port (`$PORT`) using `public/index.php`.
- The database connection (`config/database.php`) automatically binds to Railway's MySQL variables.
- On first boot, `app/Models/Database.php` auto-runs schema creation and seeds default administrator (`admin@certiarchive.test` / `Admin@2026`) and sample courses.

### Step 4: Generate Domain
- In your Railway project, click on your PHP web service.
- Go to **Settings** &rarr; **Networking** &rarr; **Generate Domain**.
- Open your generated URL (e.g. `https://your-app.up.railway.app`)!

---

## 3. Traditional Directory Structure & Document Root Configuration

### Security Architecture
For optimal security, **only the `public/` folder must be exposed to the web**. All application logic (`app/`), configuration (`config/`), database migrations (`database/`), and storage files (`storage/`) must remain one level above the public web root.

### Apache VirtualHost Configuration (Recommended)
```apache
<VirtualHost *:80>
    ServerName certiarchive.local
    DocumentRoot "/path/to/CertiArchive/public"

    <Directory "/path/to/CertiArchive/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/certiarchive_error.log
    CustomLog ${APACHE_LOG_DIR}/certiarchive_access.log combined
</VirtualHost>
```

### Shared Hosting Setup (cPanel / Hostinger / InfinityFree)
If deploying to a traditional shared host with `public_html/`:
1. Upload all project contents to a directory above `public_html` (e.g., `/home/username/certiarchive/`).
2. Move the contents of `public/` directly into `/home/username/public_html/`.
3. In `public_html/index.php`, update the root definition:
   ```php
   define('ROOT', dirname(__DIR__) . '/certiarchive');
   ```
4. Verify `.htaccess` has `RewriteEngine On`.

---

## 3. Step-by-Step Installation

### Step 1: Clone or Extract the Project
Extract the project archive into your server's web directory:
```bash
cd /var/www/
git clone <repository_url> CertiArchive
cd CertiArchive
```

### Step 2: Install Composer Dependencies
```bash
composer install --no-dev --optimize-autoloader
```

### Step 3: Configure Environment Variables
Copy `.env.example` to `.env`:
```bash
cp .env.example .env
```
Edit `.env` with your actual production credentials:
```ini
APP_NAME="CertiArchive"
APP_ENV=production
APP_URL=https://your-domain.com
APP_DEBUG=false

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=certiarchive_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password
```

### Step 4: Import Database Schema & Seed Data
Create the MySQL database:
```sql
CREATE DATABASE IF NOT EXISTS certiarchive_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Import schema and seed data:
```bash
mysql -u your_db_user -p certiarchive_db < database/schema.sql
mysql -u your_db_user -p certiarchive_db < database/seed.sql
```
Or execute the automated setup script:
```bash
php scripts/seed_demo.php
```

### Step 5: Configure Storage Permissions
Ensure the web server process (`www-data` or `apache`) has write permissions to the storage directories:
```bash
chmod -R 775 storage/
chmod -R 775 storage/certificates/
chmod -R 775 storage/logs/
chmod -R 775 storage/cache/
chown -R www-data:www-data storage/
```

### Step 6: Create or Reset Administrator Account
Run the interactive CLI tool:
```bash
php scripts/create_admin.php "System Administrator" "admin@certiarchive.test" "YourSecureAdminPassword"
```

---

## 4. Production Security Hardening

1. **Disable Debug Mode:** Ensure `APP_DEBUG=false` in `.env`.
2. **Enforce HTTPS:** Set up SSL/TLS via Let's Encrypt (`certbot --apache` or `certbot --nginx`).
3. **Session Cookie Security:** When running over HTTPS, update cookie parameters in `public/index.php`:
   ```php
   'secure' => true,
   'httponly' => true,
   'samesite' => 'Lax'
   ```
4. **Deny Direct Access to Dotfiles:** Handled automatically by Apache `.htaccess`:
   ```apache
   RewriteRule ^\.env$ - [F,L]
   RewriteRule ^composer\.(json|lock)$ - [F,L]
   ```

---

## 5. Post-Deployment Verification Checklist

- [ ] Homepage loads cleanly without PHP warnings at `https://your-domain.com/`.
- [ ] Admin login functions with admin credentials.
- [ ] Create a test training course and test participant.
- [ ] Enroll participant and transition status to `completed`.
- [ ] Generate a PDF certificate and verify downloading works properly.
- [ ] Test public verification page at `/verify` using the certificate number.
- [ ] Verify test participant can log in and view their personal certificate.
