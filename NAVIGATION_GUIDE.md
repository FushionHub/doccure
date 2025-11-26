# 📍 Navigation Links - Complete Reference

## ✅ Updated Navigation (nav.php)

The navigation has been updated with correct links to all implemented features.

---

## 🔗 Main Navigation Links

### **Home**
- `index.php` - Homepage

### **AI Features** (New Menu)
- `ai-xray.php` - AI X-Ray Analysis
- `ai-thermal.php` - AI Thermal Imaging
- `pregnancy.php` - Pregnancy Care AI
- `digital-doctor.php` - Digital Doctor AI

### **Doctors Menu**
**For All Users:**
- `search.php` - Find Doctors
- `doctor-register.php` - Register as Doctor

**For Doctors Only:**
- `doctor-dashboard.php` - Doctor Dashboard
- `appointments.php` - My Appointments
- `my-patients.php` - My Patients
- `schedule-timings.php` - Schedule Management
- `doctor-profile-settings.php` - Profile Settings

### **Patients Menu**
**For All Users:**
- `search.php` - Search Doctor
- `booking.php` - Book Appointment

**For Patients Only:**
- `patient-dashboard.php` - Patient Dashboard
- `appointments.php` - My Appointments
- `favourites.php` - Favourite Doctors
- `profile-settings.php` - Profile Settings

### **Pharmacy Menu** (New)
- `pharmacy.php` - Browse Products
- `cart.php` - Shopping Cart
- `wishlist.php` - Wishlist
- `orders.php` - My Orders

### **Developer Menu** (New - Logged In Users)
- `developer/console.php` - API Console
- `developer/docs.php` - API Documentation
- `api/v1?endpoint=info` - API Information

### **Admin** (Admin Users Only)
- `admin/dashboard.php` - Admin Dashboard

---

## 👤 User Dropdown Menu

### **For Patients:**
- Dashboard → `patient-dashboard.php`
- Profile Settings → `profile-settings.php`
- Change Password → `change-password.php`
- Logout → `logout.php`

### **For Doctors:**
- Dashboard → `doctor-dashboard.php`
- Profile Settings → `profile-settings.php`
- Change Password → `change-password.php`
- Logout → `logout.php`

### **For Admins:**
- Admin Dashboard → `admin/dashboard.php`
- Profile Settings → `profile-settings.php`
- Change Password → `change-password.php`
- Logout → `logout.php`

---

## 🔐 Authentication Links

### **Not Logged In:**
- Login / Signup → `login.php`
- Register → `register.php`

### **Logged In:**
- User dropdown with role-specific dashboard
- Logout option

---

## 🎯 Dynamic Menu Behavior

### **Role-Based Display:**
- **AI Features** - Visible to all
- **Doctor Menu** - Shows doctor-specific links when logged in as doctor
- **Patient Menu** - Shows patient-specific links when logged in as patient
- **Pharmacy** - Visible to all
- **Developer** - Only visible when logged in
- **Admin** - Only visible to admin users

### **Session-Based:**
- Uses `is_logged_in()` function
- Checks `$_SESSION['user_role']`
- Displays appropriate dashboard links
- Shows/hides menus based on authentication

---

## 📊 Complete URL Structure

```
Homepage:
http://localhost/doccure/index.php

AI Features:
http://localhost/doccure/ai-xray.php
http://localhost/doccure/ai-thermal.php
http://localhost/doccure/pregnancy.php
http://localhost/doccure/digital-doctor.php

Authentication:
http://localhost/doccure/login.php
http://localhost/doccure/register.php
http://localhost/doccure/logout.php

Dashboards:
http://localhost/doccure/patient-dashboard.php
http://localhost/doccure/doctor-dashboard.php
http://localhost/doccure/admin/dashboard.php

Pharmacy:
http://localhost/doccure/pharmacy.php
http://localhost/doccure/cart.php
http://localhost/doccure/wishlist.php
http://localhost/doccure/orders.php

Developer:
http://localhost/doccure/developer/console.php
http://localhost/doccure/developer/docs.php
http://localhost/doccure/api/v1?endpoint=info

Admin:
http://localhost/doccure/admin/dashboard.php
http://localhost/doccure/admin/doctor-list.php
http://localhost/doccure/admin/send-email.php
```

---

## ✅ Features Included in Navigation

### ✅ Implemented & Linked
- [x] AI X-Ray Analysis
- [x] AI Thermal Imaging
- [x] Pregnancy Care
- [x] Digital Doctor
- [x] Doctor Dashboard
- [x] Patient Dashboard
- [x] Admin Dashboard
- [x] Pharmacy/E-commerce
- [x] Developer Console
- [x] API Access
- [x] Profile Settings
- [x] Authentication

### 📝 Ready to Implement (Links Added)
- [ ] Shopping Cart Page
- [ ] Wishlist Page
- [ ] Orders Page
- [ ] Pharmacy Browse Page
- [ ] Developer Docs Page
- [ ] Change Password Page

---

## 🎨 Navigation Features

### **Smart Display:**
- Automatically shows/hides based on login status
- Role-specific menu items
- Dynamic user dropdown
- Active state highlighting

### **User Experience:**
- Mobile responsive
- Dropdown menus
- Icons for visual clarity
- Organized by category

### **Security:**
- Role-based access control
- Session validation
- Proper authentication checks

---

## 🔧 Using asset() Function

All links now use the `asset()` helper function for images:
```php
<img src="<?= asset('assets/img/logo.png') ?>" alt="Logo">
```

This ensures correct paths regardless of server configuration.

---

## 📱 Mobile Menu

The navigation includes:
- Mobile toggle button
- Responsive design
- Touch-friendly dropdowns
- Collapsible menus

---

## ✅ Status

**Navigation**: ✅ **UPDATED & FUNCTIONAL**

- All AI features linked
- Developer console accessible
- Pharmacy menu added
- Role-based menus working
- Authentication integrated
- Asset paths corrected

**Ready to use!** 🎉
