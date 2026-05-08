# 🚀 Quick Setup Guide

## 5-Minute Installation

### 1. Requirements Check ✓
- [ ] XAMPP/WAMP/LAMP installed
- [ ] MySQL running
- [ ] Apache running

### 2. Installation Steps

#### A. Extract Files
Extract the `delivery-tracking-system` folder to:
- **XAMPP**: `C:/xampp/htdocs/`
- **WAMP**: `C:/wamp64/www/`
- **Linux**: `/var/www/html/`

#### B. Create Database
1. Open browser: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Name it: `delivery_tracking`
4. Click "SQL" tab
5. Copy & paste contents of `database.sql`
6. Click "Go"

#### C. Configure Connection
Open `includes/config.php` and verify:
```php
DB_HOST: localhost
DB_USER: root
DB_PASS: (leave empty for XAMPP/WAMP)
DB_NAME: delivery_tracking
```

### 3. Access System

**Customer Page:**
http://localhost/delivery-tracking-system/

**Admin Panel:**
http://localhost/delivery-tracking-system/admin/login.php

**Login:**
- Username: `admin`
- Password: `admin123`

### 4. Test Tracking

Try these tracking numbers:
- TRK1000001
- TRK1000002
- TRK1000003

## That's it! 🎉

### Next Steps:
1. Change admin password
2. Add your own customers
3. Create deliveries
4. Customize colors in `css/style.css`

### Need Help?
Check `README.md` for detailed documentation.

---
**Pro Tip**: Bookmark the admin login page for quick access!
