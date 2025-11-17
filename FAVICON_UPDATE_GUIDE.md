# Favicon Update Guide

## ✅ Favicon Already Added!

I've checked the files and the favicon is already present in the login page. The favicon code used is:

```html
<link rel="icon" type="image/png" href="<?= asset('assets/images/tsu-logo.png') ?>">
```

## 📁 Files to Upload to Server

Since the favicon is already in your local files, you just need to upload these files to your server:

### All View Files in app/Views/

Upload the entire `app/Views/` folder to ensure all pages have the favicon.

**OR** upload individual files:

### Auth Pages:
- `app/Views/auth/login.php`
- `app/Views/auth/register.php`
- `app/Views/auth/verify-email.php`
- `app/Views/auth/forgot-password.php`
- `app/Views/auth/reset-password.php`

### Dashboard:
- `app/Views/dashboard/index.php`

### Profile Pages:
- `app/Views/profile/setup.php`
- `app/Views/profile/edit.php`
- `app/Views/profile/education.php`
- `app/Views/profile/experience.php`
- `app/Views/profile/skills.php`
- `app/Views/profile/publications.php`

### Directory:
- `app/Views/directory/index.php`
- `app/Views/directory/profile.php`

### Admin Pages:
- `app/Views/admin/dashboard.php`
- `app/Views/admin/users.php`
- `app/Views/admin/faculties-departments.php`
- `app/Views/admin/publications.php`

### Other:
- `app/Views/settings/index.php`
- `app/Views/errors/404.php`
- `app/Views/errors/500.php`
- `app/Views/home/index.php`
- `public/simple_homepage.php`

## 🚀 Quick Upload Method

**Easiest way:** Upload the entire `app/Views/` folder to your server. This will update all view files at once.

## ✅ Verification

After uploading, visit any page on your site and check the browser tab - you should see the TSU logo as the favicon!

## 📝 Note

The favicon uses the `asset()` helper function which automatically generates the correct URL for both local and production environments.
