# PHP Authentication & Authorization Practice

This project is a hands-on PHP practice project focused on backend development and secure web applications.

The goal is **not** to build a production-ready application or create a polished UI, but to strengthen core PHP concepts by implementing real-world backend features such as:

- Authentication
- Authorization
- Session Management
- Secure File Uploads
- CRUD Operations
- PDO & Prepared Statements
- OWASP Secure Coding Practices

The frontend is intentionally kept simple using Bootstrap so the main focus remains on backend development and security.

# 📁 Project Structure

```text
php-auth-lab/
│
├── admin/
│   ├── dashboard.php
│   ├── roles.php
│   ├── settings.php
│   └── users.php
│
├── assets/
│   ├── css/
│   │   ├── login.css
│   │   ├── signin.css
│   │   └── style.css
│   └── js/
│       └── main.js
│
├── auth/
│   ├── forgot_password.php
│   ├── login.php
│   ├── logout.php
│   ├── register.php
│   └── reset_password.php
│
├── config/
│   ├── config.php
│   └── database.php
│
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   └── navbar.php
│
├── Public/
│   ├── about.php
│   ├── contact.php
│   └── index.php
│
├── user/
│   ├── change_password.php
│   ├── dashboard.php
│   ├── edit_profile.php
│   └── profile.php
│
├── .gitignore
└── README.md
```

---

# 🎯 Planned Features

## 🔐 Authentication
- [ ] User Registration
- [ ] User Login
- [ ] User Logout
- [ ] Remember Me
- [ ] Password Hashing
- [ ] Password Reset
- [ ] Session Management

## 🛡️ Authorization
- [ ] User Role
- [ ] Admin Role
- [ ] Protected Pages
- [ ] Route Permissions

## 👤 User Features
- [ ] User Dashboard
- [ ] Edit Profile
- [ ] Change Password
- [ ] Upload Profile Picture

## 👑 Admin Features
- [ ] Admin Dashboard
- [ ] Manage Users
- [ ] View Statistics
- [ ] Manage Roles

## 🗄️ Database
- [ ] PDO Connection
- [ ] Prepared Statements
- [ ] CRUD Operations

## 🔒 Security
- [ ] Input Validation
- [ ] Output Escaping
- [ ] CSRF Protection
- [ ] XSS Prevention
- [ ] SQL Injection Prevention
- [ ] Secure File Upload
- [ ] Session Timeout

## 📄 Logging
- [ ] Login Logs
- [ ] User Activity Logs

## 🎨 UI
- [ ] Bootstrap 5
- [ ] Responsive Layout
- [ ] Reusable Header & Footer
- [ ] Flash Messages