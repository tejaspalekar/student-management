# 🎓 Student Management System

A complete PHP + MySQL Student Management System with an elegant admin panel.

---

## ✅ Features

- **Admin Login Panel** — Secure authentication with password hashing
- **Dashboard** — Statistics cards, department breakdown, status overview, recent students
- **Student Records** — Add, Edit, Delete students with full profile data
- **Search & Filter** — Search by name/email/ID/department; filter by status or department
- **Pagination** — 10 students per page with navigation
- **View Profile** — Modal popup with full student details
- **Change Password** — Secure admin password management
- **Responsive Design** — Works on mobile and desktop

---

## 🚀 Setup Instructions

### Requirements
- PHP 7.4+ (or PHP 8.x)
- MySQL 5.7+ (or MariaDB)
- Apache / Nginx with mod_rewrite (XAMPP, WAMP, MAMP, Laragon all work)

### Step 1 — Database Setup
1. Open **phpMyAdmin** (or your MySQL client)
2. Import `setup.sql` or run it manually:
   ```
   mysql -u root -p < setup.sql
   ```
   This creates the database, tables, and sample data.

### Step 2 — Configure Database
Edit `db.php` and update:
```php
define('DB_HOST', 'localhost');     // Your MySQL host
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'student_mgmt'); // Keep as-is
```

### Step 3 — Place Files
Copy the entire `student-management/` folder into:
- XAMPP: `C:/xampp/htdocs/student-management/`
- WAMP:  `C:/wamp64/www/student-management/`
- MAMP:  `/Applications/MAMP/htdocs/student-management/`

### Step 4 — Open in Browser
```
http://localhost/student-management/
```

---

## 🔐 Default Login Credentials

| Field    | Value     |
|----------|-----------|
| Username | `admin`   |
| Password | `password` |

> ⚠️ Change the default password after first login via **Change Password** in the sidebar.

---

## 📁 File Structure

```
student-management/
├── index.php           ← Admin login page
├── dashboard.php       ← Statistics dashboard
├── students.php        ← Student list + Add/Edit/Delete/Search
├── change_password.php ← Admin password change
├── logout.php          ← Session logout
├── db.php              ← Database config & connection
├── setup.sql           ← Database schema + sample data
└── includes/
    ├── header.php      ← Shared sidebar + styles
    └── footer.php      ← Shared footer + scripts
```

---

## 🛡️ Security Features
- Passwords hashed with `password_hash()` / `password_verify()`
- All inputs sanitized with `htmlspecialchars()`
- Prepared statements for all DB queries (SQL injection prevention)
- Session-based authentication with redirect guard

---

## 📸 Pages Overview

| Page | Description |
|------|-------------|
| Login | Clean split-panel login with demo credentials hint |
| Dashboard | 4 stat cards + department bar chart + status breakdown + recent students |
| Students | Full table with search, filter, pagination, edit modal, view modal, delete |
| Change Password | Current + new password form with validation |

---

*Built with PHP, MySQL, and vanilla CSS/JS. No external frameworks required.*
