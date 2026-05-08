# 📦 Delivery Tracking System

A complete, modern web-based delivery tracking system built with PHP, MySQL, Bootstrap, and JavaScript. Features a bold, industrial-tech aesthetic design with real-time package tracking, admin dashboard, and customer management.

## ✨ Features

### Customer Features
- **Real-time Package Tracking**: Track packages using unique tracking numbers
- **Detailed Delivery Timeline**: View complete delivery journey with status updates
- **Package Information**: View sender, recipient, and package details
- **Modern UI**: Bold, responsive design with smooth animations

### Admin Features
- **Dashboard Overview**: Statistics and recent deliveries at a glance
- **Delivery Management**: Create, read, update, and delete deliveries
- **Customer Management**: Manage customer information
- **Status Updates**: Update delivery status with automatic history tracking
- **Search & Filter**: Quick search and filtering capabilities
- **Responsive Design**: Works seamlessly on desktop and mobile devices

## 🛠 Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3
- **Fonts**: Google Fonts (Rajdhani, Space Mono)

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser (Chrome, Firefox, Safari, Edge)

## 🚀 Installation

### Step 1: Clone or Download

Download the project files to your web server's document root:
```bash
# For XAMPP
C:/xampp/htdocs/delivery-tracking-system/

# For WAMP
C:/wamp64/www/delivery-tracking-system/

# For LAMP/Linux
/var/www/html/delivery-tracking-system/
```

### Step 2: Create Database

1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Create a new database named `delivery_tracking`
3. Import the SQL file:
   - Click on the `delivery_tracking` database
   - Go to the "Import" tab
   - Choose the `database.sql` file
   - Click "Go" to execute

Alternatively, you can run the SQL commands directly in phpMyAdmin's SQL tab.

### Step 3: Configure Database Connection

1. Open `includes/config.php`
2. Update the database credentials if needed:

```php
define('DB_HOST', 'localhost');     // Usually 'localhost'
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'delivery_tracking');
```

### Step 4: Set Permissions (Linux/Mac only)

```bash
chmod -R 755 delivery-tracking-system/
chmod -R 777 delivery-tracking-system/uploads/ # if you add file upload feature
```

### Step 5: Access the System

Open your web browser and navigate to:

**Customer Tracking Page:**
```
http://localhost/delivery-tracking-system/
```

**Admin Login:**
```
http://localhost/delivery-tracking-system/admin/login.php
```

**Default Admin Credentials:**
- Username: `admin`
- Password: `admin123`

## 📁 Project Structure

```
delivery-tracking-system/
├── admin/                      # Admin panel files
│   ├── login.php              # Admin login page
│   ├── dashboard.php          # Admin dashboard
│   ├── deliveries.php         # Manage deliveries
│   ├── add_delivery.php       # Add new delivery
│   ├── edit_delivery.php      # Edit delivery
│   ├── view_delivery.php      # View delivery details
│   ├── customers.php          # Manage customers
│   ├── add_customer.php       # Add new customer
│   ├── edit_customer.php      # Edit customer
│   ├── auth_check.php         # Authentication check
│   └── logout.php             # Logout functionality
├── api/                       # API endpoints
│   ├── track.php             # Track package API
│   └── delete_delivery.php   # Delete delivery API
├── css/                       # Stylesheets
│   └── style.css             # Main stylesheet
├── js/                        # JavaScript files
│   └── script.js             # Main JavaScript
├── includes/                  # Configuration files
│   └── config.php            # Database configuration
├── index.php                  # Customer tracking page
└── database.sql              # Database schema and sample data
```

## 📊 Database Schema

### Tables

1. **users** - Admin user accounts
2. **customers** - Customer information
3. **deliveries** - Delivery packages and details
4. **tracking_history** - Delivery status history

## 🎨 Design Features

- **Bold Typography**: Rajdhani & Space Mono fonts
- **Industrial Color Palette**: Orange (#FF6B35), Navy (#004E89), Dark (#1A1A2E)
- **Smooth Animations**: CSS3 animations and transitions
- **Responsive Layout**: Mobile-first design approach
- **Modern UI Elements**: Custom badges, cards, and timeline

## 💡 Usage Guide

### For Customers

1. Visit the homepage
2. Enter your tracking number in the search box
3. Click "Track Package" to view delivery details
4. View timeline, status, and delivery information

**Sample Tracking Numbers:**
- TRK1000001
- TRK1000002
- TRK1000003
- TRK1000004

### For Administrators

#### Login
1. Navigate to `/admin/login.php`
2. Enter credentials (default: admin/admin123)
3. Access the admin dashboard

#### Manage Deliveries
1. Click "Deliveries" in the navigation
2. Use search/filter to find specific deliveries
3. Click "Add New Delivery" to create a delivery
4. Click "Edit" to update delivery status and details
5. Click "View" to see full delivery information

#### Manage Customers
1. Click "Customers" in the navigation
2. View all registered customers
3. Add new customers or edit existing ones

#### Update Delivery Status
1. Edit a delivery
2. Change the status (Pending → In Transit → Out for Delivery → Delivered)
3. Add a status description when changing status
4. System automatically adds entry to tracking history

## 🔒 Security Features

- Session-based authentication
- Password hashing (bcrypt)
- SQL injection prevention (mysqli_real_escape_string)
- XSS protection (htmlspecialchars)
- Admin-only access controls

## 🎯 Status Types

1. **Pending** - Package received, awaiting pickup
2. **In Transit** - Package is being transported
3. **Out for Delivery** - Package is out for final delivery
4. **Delivered** - Package has been delivered
5. **Failed** - Delivery attempt failed

## 🔧 Customization

### Change Colors
Edit `css/style.css` and modify the CSS variables:
```css
:root {
    --primary: #FF6B35;        /* Primary color */
    --secondary: #004E89;      /* Secondary color */
    --dark: #1A1A2E;          /* Dark color */
    /* ... other variables */
}
```

### Add New Admin User
1. Go to phpMyAdmin
2. Open the `users` table
3. Insert a new record with hashed password:
```sql
INSERT INTO users (username, password, email, full_name, role) 
VALUES ('newadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
        'admin@example.com', 'Admin Name', 'admin');
```
(Password is 'admin123' - change it after first login)

### Change Company Name
Edit the navbar brand in all files:
```html
<a class="navbar-brand" href="#">Your Company Name</a>
```

## 🐛 Troubleshooting

### Database Connection Error
- Check `includes/config.php` credentials
- Ensure MySQL service is running
- Verify database exists

### Blank Page After Login
- Check PHP error logs
- Verify session support is enabled
- Check file permissions

### CSS/JS Not Loading
- Check file paths are correct
- Clear browser cache
- Verify files exist in css/ and js/ folders

## 📱 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## 🚀 Future Enhancements

- [ ] Email notifications for status updates
- [ ] SMS notifications
- [ ] QR code generation for tracking
- [ ] Mobile app (React Native)
- [ ] Barcode scanning
- [ ] Route optimization
- [ ] Multi-language support
- [ ] Payment integration
- [ ] Advanced reporting and analytics
- [ ] API for third-party integrations

## 📄 License

This project is open source and available for educational and commercial use.

## 👨‍💻 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code documentation
3. Check PHP error logs

## 🎓 Learning Resources

This project demonstrates:
- PHP CRUD operations
- MySQL database design
- RESTful API design
- Session management
- Responsive web design
- JavaScript DOM manipulation
- Bootstrap framework usage

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Developed with**: ❤️ and lots of ☕
