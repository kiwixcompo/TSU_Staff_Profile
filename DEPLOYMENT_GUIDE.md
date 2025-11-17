# Deployment Guide for staff.tsuniversity.edu.ng

## Overview
This guide covers deploying the TSU Staff Portal to your online server at `staff.tsuniversity.edu.ng`.

---

## 1. File Changes Required

### A. UrlHelper.php - Update Base URL
**File:** `app/Helpers/UrlHelper.php`

**Change the `getBaseUrl()` function:**

```php
function getBaseUrl(): string
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    
    // For production (online server)
    if ($host === 'staff.tsuniversity.edu.ng') {
        return 'https://staff.tsuniversity.edu.ng';
    }
    
    // For local development
    return $protocol . '://' . $host . '/tsu_spp/public';
}
```

---

### B. .htaccess Files

#### Root .htaccess (if domain points to root folder)
**File:** `.htaccess` (in project root)

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

#### Public .htaccess
**File:** `public/.htaccess`

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
    
    # Redirect Trailing Slashes If Not A Folder
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]
    
    # Send Requests To Front Controller
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Disable directory browsing
Options -Indexes

# Prevent access to sensitive files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

### C. Environment Configuration
**File:** `config/app.php`

Update the environment detection:

```php
return [
    'name' => 'TSU Staff Portal',
    'env' => $_SERVER['HTTP_HOST'] === 'staff.tsuniversity.edu.ng' ? 'production' : 'local',
    'debug' => $_SERVER['HTTP_HOST'] !== 'staff.tsuniversity.edu.ng',
    'url' => $_SERVER['HTTP_HOST'] === 'staff.tsuniversity.edu.ng' 
        ? 'https://staff.tsuniversity.edu.ng' 
        : 'http://localhost/tsu_spp/public',
    'timezone' => 'Africa/Lagos',
];
```

---

### D. Database Configuration (Already Correct)
Your database config looks good! Just ensure these environment variables are set on the server:
- `DB_HOST`: localhost (or your DB host)
- `DB_DATABASE`: tsuniity_tsu_staff_portal
- `DB_USERNAME`: tsuniity
- `DB_PASSWORD`: ?8I;#ETBGvrU

---

## 2. Server Setup Checklist

### A. File Upload
Upload all files to your server, ensuring:
- ✅ Document root points to the `public` folder
- ✅ OR place project in root and use root .htaccess to redirect to public
- ✅ All files maintain their directory structure

### B. File Permissions
Set correct permissions:
```bash
# Make storage directories writable
chmod -R 755 storage/
chmod -R 755 public/uploads/

# If you have logs directory
chmod -R 755 logs/
```

### C. Apache Modules
Ensure these Apache modules are enabled:
- ✅ mod_rewrite (for URL rewriting)
- ✅ mod_headers (for security headers)

### D. PHP Configuration
Minimum requirements:
- PHP 7.4 or higher
- Extensions: PDO, pdo_mysql, mbstring, json, openssl

---

## 3. Domain Configuration

### Option A: Document Root Points to Public Folder (RECOMMENDED)
Set your domain's document root to: `/path/to/project/public`

**No additional .htaccess needed in root**

### Option B: Document Root Points to Project Root
Keep document root at project root and use the root .htaccess file mentioned above.

---

## 4. Database Setup

Run these SQL files on your online database:

1. **Create tables:**
   ```bash
   mysql -u tsuniity -p tsuniity_tsu_staff_portal < database/migrations/001_create_tables.sql
   ```

2. **Seed faculties/departments:**
   ```bash
   mysql -u tsuniity -p tsuniity_tsu_staff_portal < database/seeds/faculties_departments.sql
   ```

3. **Create admin user:**
   ```sql
   INSERT INTO users (email, email_prefix, password_hash, email_verified, account_status) 
   VALUES ('admin@tsuniversity.edu.ng', 'admin', 
           '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
           TRUE, 'active');
   ```

---

## 5. Debugging Blank Page

If you see a blank page, check:

### A. Enable Error Display (Temporarily)
Add to `public/index.php` at the very top:
```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### B. Check Error Logs
Look in:
- Server error logs (usually `/var/log/apache2/error.log` or similar)
- PHP error logs
- Application logs in `storage/logs/`

### C. Common Issues:
1. **Wrong document root** - Should point to `public` folder
2. **Missing .htaccess** - Ensure it's uploaded (hidden file!)
3. **PHP version** - Must be 7.4+
4. **File permissions** - Check storage folders are writable
5. **Database connection** - Verify credentials work

### D. Test Database Connection
Create `test_db_online.php` in public folder:
```php
<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=tsuniity_tsu_staff_portal',
        'tsuniity',
        '?8I;#ETBGvrU'
    );
    echo "✅ Database connection successful!";
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
```

Visit: `https://staff.tsuniversity.edu.ng/test_db_online.php`

---

## 6. Email Configuration

For production emails, update `app/Helpers/EmailHelper.php`:

```php
private function getMailer(): PHPMailer
{
    $mail = new PHPMailer(true);
    
    // Use SMTP for production
    if ($_SERVER['HTTP_HOST'] === 'staff.tsuniversity.edu.ng') {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // or your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@tsuniversity.edu.ng';
        $mail->Password = 'your-app-password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
    } else {
        // Local development - use mail()
        $mail->isMail();
    }
    
    $mail->setFrom('noreply@tsuniversity.edu.ng', 'TSU Staff Portal');
    return $mail;
}
```

---

## 7. Security Checklist

- ✅ Disable debug mode in production
- ✅ Remove test files (test_*.php, debug*.php, etc.)
- ✅ Set secure session settings
- ✅ Use HTTPS (SSL certificate)
- ✅ Set proper file permissions
- ✅ Keep database credentials secure
- ✅ Regular backups

---

## 8. Post-Deployment Testing

1. ✅ Visit homepage: `https://staff.tsuniversity.edu.ng`
2. ✅ Test registration
3. ✅ Test login
4. ✅ Test email verification
5. ✅ Test admin login: admin@tsuniversity.edu.ng / Admin123!
6. ✅ Test profile setup
7. ✅ Test directory search

---

## 9. Quick Deployment Script

Create this file locally, then upload and run on server:

**File:** `deploy_setup.php`

```php
<?php
echo "<h1>TSU Staff Portal - Deployment Check</h1>";

// Check PHP version
echo "<h2>PHP Version</h2>";
echo "Current: " . PHP_VERSION . "<br>";
echo (version_compare(PHP_VERSION, '7.4.0') >= 0) ? "✅ OK" : "❌ Need 7.4+";

// Check required extensions
echo "<h2>PHP Extensions</h2>";
$required = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'openssl'];
foreach ($required as $ext) {
    echo "$ext: " . (extension_loaded($ext) ? "✅" : "❌") . "<br>";
}

// Check file permissions
echo "<h2>File Permissions</h2>";
$dirs = ['../storage', '../public/uploads'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "$dir: " . (is_writable($dir) ? "✅ Writable" : "❌ Not writable") . "<br>";
    } else {
        echo "$dir: ❌ Does not exist<br>";
    }
}

// Check .htaccess
echo "<h2>.htaccess Files</h2>";
echo ".htaccess: " . (file_exists('.htaccess') ? "✅ Exists" : "❌ Missing") . "<br>";

// Test database
echo "<h2>Database Connection</h2>";
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=tsuniity_tsu_staff_portal',
        'tsuniity',
        '?8I;#ETBGvrU'
    );
    echo "✅ Database connection successful!<br>";
    
    // Check if tables exist
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . count($tables) . "<br>";
    
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p>If all checks pass, delete this file for security.</p>";
```

---

## Summary of Files to Modify for Production

1. **app/Helpers/UrlHelper.php** - Update getBaseUrl()
2. **config/app.php** - Update environment detection
3. **public/.htaccess** - Ensure proper rewrite rules
4. **.htaccess** (root) - If document root is not public folder
5. **app/Helpers/EmailHelper.php** - Configure SMTP for production

Keep your local files unchanged - use version control (Git) or maintain separate production files.
