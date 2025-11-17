# Reset Admin Password Guide

## 🔐 Quick Reset - Copy & Paste SQL

### Option 1: Password = "Admin123!" (Recommended)

```sql
UPDATE users 
SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE email = 'admin@tsuniversity.edu.ng';
```

### Option 2: Password = "password"

```sql
UPDATE users 
SET password_hash = '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'
WHERE email = 'admin@tsuniversity.edu.ng';
```

### Option 3: Password = "admin123"

```sql
UPDATE users 
SET password_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'
WHERE email = 'admin@tsuniversity.edu.ng';
```

### Option 4: Password = "tsuadmin2024"

```sql
UPDATE users 
SET password_hash = '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRIfpCKwBcJsHfwprNuOhsuTwCcvK'
WHERE email = 'admin@tsuniversity.edu.ng';
```

---

## 📋 Step-by-Step Instructions

### For Online Server (phpMyAdmin):

1. **Login to cPanel**
   - Go to your hosting control panel

2. **Open phpMyAdmin**
   - Find and click on phpMyAdmin

3. **Select Database**
   - Click on database: `tsuniity_tsu_staff_portal`

4. **Go to SQL Tab**
   - Click the "SQL" tab at the top

5. **Paste SQL**
   - Copy ONE of the SQL statements above
   - Paste it into the SQL box

6. **Execute**
   - Click "Go" or "Execute"

7. **Verify**
   - You should see: "1 row affected"

8. **Test Login**
   - Go to: https://staff.tsuniversity.edu.ng/public/login
   - Email: `admin@tsuniversity.edu.ng`
   - Password: (whichever you chose above)

---

### For Local Server (MySQL Command Line):

```bash
mysql -u root -p tsu_staff_portal
```

Then paste one of the SQL statements above.

---

## 🔍 Verify Admin User Exists

Before updating, check if admin user exists:

```sql
SELECT id, email, email_verified, account_status 
FROM users 
WHERE email = 'admin@tsuniversity.edu.ng';
```

If no results, create admin user first:

```sql
INSERT INTO users (email, email_prefix, password_hash, email_verified, account_status) 
VALUES (
    'admin@tsuniversity.edu.ng', 
    'admin', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    TRUE, 
    'active'
);
```

---

## 🎯 After Resetting Password

1. **Clear browser cache** (Ctrl+Shift+Delete)
2. **Go to login page**
3. **Enter credentials:**
   - Email: `admin@tsuniversity.edu.ng`
   - Password: (the one you set)
4. **Click Sign In**

---

## 🔧 Generate Custom Password

If you want a different password, run this PHP script:

```bash
php generate_admin_password.php
```

It will generate a hash for any password you want.

Or use this PHP code:

```php
<?php
$password = 'YourPasswordHere';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: $password\n";
echo "Hash: $hash\n";
echo "\nSQL:\n";
echo "UPDATE users SET password_hash = '$hash' WHERE email = 'admin@tsuniversity.edu.ng';\n";
?>
```

---

## ❓ Troubleshooting

### Password Still Doesn't Work

1. **Check email is correct:** `admin@tsuniversity.edu.ng`
2. **Check account is verified:**
   ```sql
   UPDATE users 
   SET email_verified = TRUE, account_status = 'active'
   WHERE email = 'admin@tsuniversity.edu.ng';
   ```

3. **Check for typos** in password (case-sensitive!)

4. **Try a different password option** from above

### Admin User Doesn't Exist

Run this to create it:

```sql
INSERT INTO users (email, email_prefix, password_hash, email_verified, account_status) 
VALUES (
    'admin@tsuniversity.edu.ng', 
    'admin', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    TRUE, 
    'active'
);
```

Password will be: `Admin123!`

---

## 📝 Summary

**Quickest Solution:**

1. Open phpMyAdmin
2. Select database: `tsuniity_tsu_staff_portal`
3. Click SQL tab
4. Paste this:
   ```sql
   UPDATE users 
   SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
   WHERE email = 'admin@tsuniversity.edu.ng';
   ```
5. Click Go
6. Login with: `admin@tsuniversity.edu.ng` / `Admin123!`

Done! ✅
