# .env File Configuration Guide

## 📁 Files Created

I've created two .env files for you:

1. **PRODUCTION_FILES/.env.production** - For online server (staff.tsuniversity.edu.ng)
2. **PRODUCTION_FILES/.env.local** - For local development (localhost)

---

## 🚀 For Production Server (staff.tsuniversity.edu.ng)

### Step 1: Upload the Production .env File

1. Rename `PRODUCTION_FILES/.env.production` to `.env`
2. Upload it to your server's **root directory** (same level as `app`, `config`, `public` folders)
3. Set file permissions to `644`

### Step 2: Update Email Settings (Important!)

The .env file has placeholder email settings. You need to configure real SMTP:

#### Option A: Using Gmail SMTP
```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@tsuniversity.edu.ng
MAIL_PASSWORD=your-gmail-app-password
MAIL_ENCRYPTION=tls
```

**To get Gmail App Password:**
1. Go to Google Account settings
2. Security → 2-Step Verification
3. App passwords → Generate new password
4. Use that password in MAIL_PASSWORD

#### Option B: Using cPanel Email
```env
MAIL_HOST=mail.tsuniversity.edu.ng
MAIL_PORT=587
MAIL_USERNAME=noreply@tsuniversity.edu.ng
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
```

#### Option C: Using SendGrid (Recommended for Production)
```env
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
```

---

## 💻 For Local Development (localhost)

### Keep Your Local .env

1. Rename `PRODUCTION_FILES/.env.local` to `.env`
2. Place it in your local project root
3. This keeps your local database settings (root with no password)

---

## 🔐 Security Notes

### ⚠️ IMPORTANT:
- **Never commit .env to Git!** (Already in .gitignore)
- Keep production .env file secure
- Use strong passwords
- Enable 2FA on email accounts

### File Permissions:
```bash
chmod 644 .env
```

---

## 📋 Production .env File Content

Here's what to upload to your server (rename to `.env`):

```env
# Application
APP_NAME="TSU Staff Portal"
APP_ENV=production
APP_URL=https://staff.tsuniversity.edu.ng
APP_DEBUG=false

# Database
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=tsuniity_tsu_staff_portal
DB_USERNAME=tsuniity
DB_PASSWORD=?8I;#ETBGvrU

# Mail (UPDATE THESE!)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@tsuniversity.edu.ng
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@tsuniversity.edu.ng
MAIL_FROM_NAME="TSU Staff Portal"

# Session
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true

# Upload
UPLOAD_MAX_SIZE=2097152
ALLOWED_EXTENSIONS=jpg,jpeg,png,pdf,doc,docx
```

---

## ✅ Verification

After uploading the .env file:

1. **Test database connection:**
   - Visit your site
   - Try to register/login
   - Check if it connects to database

2. **Test email sending:**
   - Register a new account
   - Check if verification email is sent
   - If not, check SMTP settings

3. **Check error logs:**
   - Look for any .env related errors
   - Verify all settings are correct

---

## 🔧 Troubleshooting

### Database Connection Failed
- Check DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- Verify database exists
- Check user has permissions

### Emails Not Sending
- Verify SMTP credentials
- Check MAIL_HOST and MAIL_PORT
- Test with a simple SMTP tester
- Check server firewall allows outbound SMTP

### Session Issues
- Ensure SESSION_SECURE_COOKIE=true for HTTPS
- Check session directory is writable

---

## 📝 Quick Checklist

For Production Server:
- [ ] Upload .env file to root directory
- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Update database credentials
- [ ] Configure SMTP email settings
- [ ] Set SESSION_SECURE_COOKIE=true
- [ ] Set file permissions to 644
- [ ] Test database connection
- [ ] Test email sending

For Local Development:
- [ ] Keep .env in local project root
- [ ] Set APP_ENV=development
- [ ] Set APP_DEBUG=true
- [ ] Use local database settings
- [ ] Use Mailhog or similar for emails

---

## 🎯 Summary

**Production (.env on server):**
- APP_ENV=production
- APP_DEBUG=false
- Database: tsuniity_tsu_staff_portal
- SMTP: Real email server
- HTTPS: SESSION_SECURE_COOKIE=true

**Local (.env on your computer):**
- APP_ENV=development
- APP_DEBUG=true
- Database: tsu_staff_portal
- SMTP: Mailhog/localhost
- HTTP: SESSION_SECURE_COOKIE=false

This way you can work locally and deploy to production without changing files!
