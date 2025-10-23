# MaBote.ph Admin Panels

This repository contains the admin panels for the MaBote.ph smart recycling system.

## 📁 Contents

- **`mabote_admin/`** - Regular Admin Panel
- **`lgu_admin/`** - LGU (Local Government Unit) Admin Panel

## 🚀 Setup Instructions

### Prerequisites
- XAMPP (Apache + MySQL + PHP)
- Web browser

### Installation

1. **Clone this repository:**
   ```bash
   git clone https://github.com/YOUR_USERNAME/mabote-admin-panels.git
   ```

2. **Copy files to XAMPP:**
   ```bash
   # Copy mabote_admin folder to C:\xampp\htdocs\mabote_admin
   # Copy lgu_admin folder to C:\xampp\htdocs\lgu_admin
   ```

3. **Setup Database:**
   - Start XAMPP
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create database: `mabote_db`
   - Import the database schema (see Database Setup section)

4. **Configure Database Connection:**
   - Edit `mabote_admin/config.php` and `lgu_admin/config.php`
   - Update database credentials if needed:
     ```php
     $host = 'localhost';
     $port = 3306;  // XAMPP MySQL port
     $username = 'root';
     $password = '';  // Empty password for XAMPP default
     $database = 'mabote_db';
     ```

5. **Access Admin Panels:**
   - **Regular Admin**: http://localhost/mabote_admin/
     - Username: `admin`
     - Password: `admin123`
   - **LGU Admin**: http://localhost/lgu_admin/
     - Username: `lgu`
     - Password: `lgu123`

## 🗄️ Database Setup

The admin panels require the following tables:
- `users` - User accounts
- `wallet` - User wallet balances
- `transactions` - Bottle deposit transactions
- `redemption` - Reward redemptions
- `machines` - Smart bin machines
- `notifications` - System notifications
- And more...

**Database Schema:** Use the `SIMPLE_18_TABLES.sql` file from the main MaBote.ph project.

## 🔧 Features

### Regular Admin Panel (`mabote_admin/`)
- User management
- Transaction monitoring
- Machine status
- System reports
- Notification management

### LGU Admin Panel (`lgu_admin/`)
- Environmental impact reports
- User activity analytics
- Bin management
- Reward management
- Community statistics

## 📱 Mobile App Integration

These admin panels work with the MaBote.ph Flutter mobile app. The app connects to the API endpoints in the `mabote_api/` folder.

**API Base URL:** `http://YOUR_IP_ADDRESS/mabote_api/`

## 🔒 Security Notes

- Change default admin passwords in production
- Use HTTPS in production
- Implement proper user authentication
- Regular security updates

## 📞 Support

For issues or questions, please contact the development team.

## 📄 License

This project is part of the MaBote.ph Capstone 2 project.

---

**MaBote.ph** - Smart Recycling System for Environmental Sustainability
