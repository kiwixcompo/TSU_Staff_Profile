# Quick Start: Deploy to staff.tsuniversity.edu.ng

## 🚀 Fast Track Deployment (5 Steps)

### 1. Upload Files
Upload entire project to your server maintaining directory structure.

### 2. Replace These 3 Files
Copy from `PRODUCTION_FILES/` folder to your server:

```
PRODUCTION_FILES/UrlHelper.php          → app/Helpers/UrlHelper.php
PRODUCTION_FILES/app_config.php         → config/app.php  
PRODUCTION_FILES/.htaccess_public       → public/.htaccess
```

### 3. Set Document Root
Point your domain to the `public` folder:
```
Domain: staff.tsuniversity.edu.ng
Document Root: /path/to/project/public
```

### 4. Import Database
Run these SQL files in order:
```sql
1. database/migrations/001_create_tables.sql
2. database/seeds/faculties_departments.sql
```

### 5. Test It
Upload `PRODUCTION_FILES/test_deployment.php` to public folder and visit:
```
https://staff.tsuniversity.edu.ng/test_deployment.php
```

---

## 🔧 If You See a Blank Page

### Quick Fix:
1. Upload `PRODUCTION_FILES/debug_blank_page.php` to public folder
2. Visit: `https://staff.tsuniversity.edu.ng/debug_blank_page.php`
3. Follow the diagnostic results

### Most Common Issues:
- ✅ Missing `.htaccess` file (hidden file - make sure it uploaded!)
- ✅ Document root not pointing to `public` folder
- ✅ PHP version too old (need 7.4+)
- ✅ Database credentials wrong

---

## 📁 Files You Need to Change

Only these files need modification for production:

| File | What to Change |
|------|----------------|
| `app/Helpers/UrlHelper.php` | Update `getBaseUrl()` to return production URL |
| `config/app.php` | Set environment to 'production' |
| `public/.htaccess` | Ensure proper rewrite rules |

**Important:** Don't modify your local files! Keep separate production versions.

---

## ✅ Post-Deployment Checklist

After deployment, verify:
- [ ] Homepage loads: `https://staff.tsuniversity.edu.ng`
- [ ] Can register new account
- [ ] Can login
- [ ] Email verification works
- [ ] Admin login works: `admin@tsuniversity.edu.ng` / `Admin123!`
- [ ] Delete all test files (`test_*.php`, `debug_*.php`)

---

## 🆘 Need Help?

1. **Check error logs** - Ask your hosting provider where they are
2. **Run test_deployment.php** - Shows all configuration issues
3. **Check PHP version** - Must be 7.4 or higher
4. **Verify database** - Credentials must match config/database.php

---

## 📞 Database Info (Already Configured)

Your database config is already correct:
```
Host: localhost
Database: tsuniity_tsu_staff_portal
Username: tsuniity
Password: ?8I;#ETBGvrU
```

Just make sure the database exists and tables are imported!

---

## 🔐 Default Admin Login

After deployment, login with:
```
Email: admin@tsuniversity.edu.ng
Password: Admin123!
```

---

## 📚 Full Documentation

For detailed information, see:
- `DEPLOYMENT_GUIDE.md` - Complete deployment guide
- `DEPLOYMENT_CHECKLIST.txt` - Step-by-step checklist
- `PRODUCTION_FILES/` - All files you need to replace

---

**Remember:** Keep your local files unchanged. Only modify files on the production server!
