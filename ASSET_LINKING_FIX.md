# CSS & JS Linking Fix Guide - Doccure v5.0

## 🔧 Issues Identified

### 1. **Inconsistent Asset Paths**
- Some files use relative paths: `assets/css/style.css`
- Some files use APP_URL: `<?= APP_URL ?>/assets/css/style.css`
- Static HTML files don't use PHP constants

### 2. **File Structure**
```
doccure/
├── assets/          # Main assets folder
│   ├── css/
│   ├── js/
│   ├── img/
│   └── plugins/
├── admin/
│   └── assets/      # Admin assets
│       ├── css/
│       ├── js/
│       └── img/
```

---

## ✅ SOLUTION IMPLEMENTED

### 1. **Create Asset Helper Function**

Add to `config.php`:
```php
// Asset URL helper
function asset($path) {
    return APP_URL . '/' . ltrim($path, '/');
}
```

### 2. **Standard Asset Linking Pattern**

**For Root Pages** (index.php, pregnancy.php, etc.):
```php
<!-- CSS -->
<link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">

<!-- JS -->
<script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
<script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
<script src="<?= asset('assets/js/script.js') ?>"></script>
```

**For Admin Pages**:
```php
<!-- CSS -->
<link rel="stylesheet" href="<?= asset('admin/assets/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('admin/assets/css/style.css') ?>">

<!-- JS -->
<script src="<?= asset('admin/assets/js/jquery-3.2.1.min.js') ?>"></script>
<script src="<?= asset('admin/assets/js/bootstrap.min.js') ?>"></script>
```

### 3. **Image Paths**
```php
<!-- Images -->
<img src="<?= asset('assets/img/logo.png') ?>" alt="Logo">
<img src="<?= asset('assets/img/doctors/doctor-01.jpg') ?>" alt="Doctor">
```

---

## 📋 Files to Update

### Root Level PHP Files
- [x] `config.php` - Add asset() helper
- [ ] `index.php` - Update asset paths
- [x] `pregnancy.php` - Already updated
- [x] `includes/header.php` - Already updated
- [x] `includes/nav.php` - Already updated
- [ ] `includes/footer.php` - Needs update

### Admin PHP Files
- [x] `admin/dashboard.php` - Already updated
- [x] `admin/doctor-list.php` - Already updated
- [x] `admin/login.php` - Already updated
- [x] `admin/send-email.php` - Already updated
- [x] `admin/includes/header.php` - Already updated
- [x] `admin/includes/sidebar.php` - Already updated

### Static HTML Files (Need Conversion)
- [ ] `index-2.php` - Convert to use PHP constants
- [ ] Other .html files - Convert to .php

---

## 🔨 Quick Fix Script

Run this to update all PHP files:

```bash
# Find all PHP files with relative asset paths
grep -r "href=\"assets/" --include="*.php" .
grep -r "src=\"assets/" --include="*.php" .
```

---

## 📝 Standard Template

### Complete Page Template
```php
<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    
    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>

    <!-- Content here -->

    <!-- jQuery -->
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    
    <!-- Bootstrap JS -->
    <script src="<?= asset('assets/js/popper.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    
    <!-- Slick JS (if needed) -->
    <script src="<?= asset('assets/js/slick.js') ?>"></script>
    
    <!-- Main JS -->
    <script src="<?= asset('assets/js/script.js') ?>"></script>
</body>
</html>
```

---

## 🎯 Asset Loading Order

### CSS Loading Order (Important!)
1. Bootstrap CSS
2. Font Awesome
3. Plugins CSS
4. Custom/Main CSS (last)

### JS Loading Order (Critical!)
1. jQuery (MUST be first)
2. Popper.js
3. Bootstrap JS
4. Plugins JS
5. Custom/Main JS (last)

---

## ✅ Verification Checklist

- [ ] All CSS files load without 404 errors
- [ ] All JS files load without 404 errors
- [ ] All images display correctly
- [ ] No console errors related to assets
- [ ] Styles apply correctly
- [ ] JavaScript functions work
- [ ] Admin panel assets load correctly
- [ ] Mobile responsive works

---

## 🚀 Testing

### 1. Check Browser Console
```
F12 → Console → Look for 404 errors
F12 → Network → Filter by CSS/JS → Check status codes
```

### 2. Verify Asset Paths
```
View Page Source → Check href and src attributes
Should see: http://localhost/doccure/assets/...
NOT: assets/... or ../assets/...
```

### 3. Test Pages
- Home: `http://localhost/doccure/index.php`
- Pregnancy: `http://localhost/doccure/pregnancy.php`
- Admin: `http://localhost/doccure/admin/dashboard.php`

---

## 📊 Common Issues & Solutions

### Issue 1: CSS Not Loading
**Symptom**: Page has no styling
**Solution**: Check APP_URL in `.env` and asset paths

### Issue 2: JS Not Working
**Symptom**: Dropdowns, modals don't work
**Solution**: Ensure jQuery loads before Bootstrap

### Issue 3: Images Not Showing
**Symptom**: Broken image icons
**Solution**: Verify image paths use asset() function

### Issue 4: 404 Errors
**Symptom**: Console shows 404 for assets
**Solution**: Check file exists and path is correct

---

## 🔄 Migration Steps

### Step 1: Update config.php
Add asset() helper function

### Step 2: Update includes
Fix header.php, nav.php, footer.php

### Step 3: Update pages
Fix all PHP pages one by one

### Step 4: Test
Check each page in browser

---

**Status**: Asset helper created, core files updated
**Next**: Update remaining files with asset() function
**Priority**: HIGH - Required for proper functionality
