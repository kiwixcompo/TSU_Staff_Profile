# Fix Email Verification & Favicon Issues

## Issue 1: Email Verification Not Working

### Problem
Verification emails are not being sent on the production server because SMTP is not configured.

### Solution Options

#### Option A: Configure SMTP (Recommended)

Update your `.env` file on the server with real SMTP settings:

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@tsuniversity.edu.ng
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

**For Gmail:**
1. Go to Google Account → Security
2. Enable 2-Step Verification
3. Generate App Password
4. Use that password in MAIL_PASSWORD

#### Option B: Use cPanel Email

```env
MAIL_HOST=mail.tsuniversity.edu.ng
MAIL_PORT=587
MAIL_USERNAME=noreply@tsuniversity.edu.ng
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
```

#### Option C: Temporary Workaround (For Testing)

Create a page to view verification codes:

**File:** `public/view_codes.php`

```php
<?php
require_once __DIR__ . '/../app/Core/Database.php';
$db = App\Core\Database::getInstance();

$users = $db->fetchAll(
    "SELECT email, verification_code, verification_expires 
     FROM users 
     WHERE email_verified = 0 
     ORDER BY created_at DESC"
);

echo "<h1>Verification Codes (Development Only)</h1>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Email</th><th>Code</th><th>Expires</th></tr>";
foreach ($users as $user) {
    echo "<tr>";
    echo "<td>{$user['email']}</td>";
    echo "<td><strong>{$user['verification_code']}</strong></td>";
    echo "<td>{$user['verification_expires']}</td>";
    echo "</tr>";
}
echo "</table>";
?>
```

Visit: `https://staff.tsuniversity.edu.ng/public/view_codes.php`

**⚠️ DELETE this file after testing!**

---

## Issue 2: Favicon Not Showing

### Problem
The favicon path is correct, but it's not displaying on the production server.

### Root Cause
The `asset()` function generates: `https://staff.tsuniversity.edu.ng/public/assets/images/tsu-logo.png`

But the file might be at a different location or the browser is caching the old path.

### Solutions

#### Solution 1: Check File Exists

Verify the logo file exists at:
```
public/assets/images/tsu-logo.png
```

Visit directly:
```
https://staff.tsuniversity.edu.ng/public/assets/images/tsu-logo.png
```

If it doesn't load, the file is missing or in wrong location.

#### Solution 2: Use Absolute Path

Update favicon links to use absolute path:

**Find this in all view files:**
```html
<link rel="icon" type="image/png" href="<?= asset('assets/images/tsu-logo.png') ?>">
```

**Replace with:**
```html
<link rel="icon" type="image/png" href="/public/assets/images/tsu-logo.png">
```

#### Solution 3: Add .ico Format

Convert `tsu-logo.png` to `favicon.ico` and use:

```html
<link rel="icon" type="image/x-icon" href="/public/favicon.ico">
<link rel="icon" type="image/png" href="/public/assets/images/tsu-logo.png">
```

#### Solution 4: Clear Browser Cache

The favicon might be cached. Try:
1. Hard refresh (Ctrl+Shift+R)
2. Clear browser cache
3. Try incognito mode
4. Try different browser

---

## Quick Fixes to Apply

### 1. Email Verification

**Upload updated `.env` file with SMTP settings**

Location: Project root (same level as `app` folder)

```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@tsuniversity.edu.ng
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### 2. Favicon

**Option A: Check if file exists**
```
Visit: https://staff.tsuniversity.edu.ng/public/assets/images/tsu-logo.png
```

If 404, upload the file to: `public/assets/images/tsu-logo.png`

**Option B: Use direct path**

Create this file: `app/Views/partials/favicon_fixed.php`

```php
<!-- Favicon with absolute path -->
<link rel="icon" type="image/png" sizes="32x32" href="/public/assets/images/tsu-logo.png">
<link rel="icon" type="image/png" sizes="16x16" href="/public/assets/images/tsu-logo.png">
<link rel="shortcut icon" href="/public/assets/images/tsu-logo.png">
```

Then in each view file, replace:
```php
<link rel="icon" type="image/png" href="<?= asset('assets/images/tsu-logo.png') ?>">
```

With:
```php
<?php include __DIR__ . '/../partials/favicon_fixed.php'; ?>
```

---

## Testing

### Test Email:
1. Register new account
2. Check if email arrives
3. If not, check server error logs
4. Or use view_codes.php to see code

### Test Favicon:
1. Visit any page
2. Check browser tab for icon
3. If not showing:
   - Check browser console for 404 errors
   - Visit logo URL directly
   - Clear cache and retry

---

## Summary

**Email Issue:**
- Configure SMTP in `.env` file
- Or use temporary view_codes.php to see codes

**Favicon Issue:**
- Verify file exists at correct path
- Clear browser cache
- Use absolute path if needed

Both issues are configuration-related, not code issues!
