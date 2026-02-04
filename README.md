# SwiftDesk - Laravel Assignment Project

A modern Laravel application with beautiful UI design, featuring authentication pages and an integrated calendar system.

![Laravel](https://img.shields.io/badge/Laravel-9.x-red)
![PHP](https://img.shields.io/badge/PHP-8.2-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)
![License](https://img.shields.io/badge/License-MIT-green)

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Screenshots](#screenshots)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [Project Structure](#project-structure)
- [Assignment Tasks](#assignment-tasks)
- [Python Automation](#python-automation)
- [Available Routes](#available-routes)
- [Technologies Used](#technologies-used)
- [License](#license)

---

## 🎯 Overview

This Laravel project was created as part of a technical assignment with three main tasks:

1. **Setup Laravel locally** with database integration and modern login page
2. **Create Python Selenium automation** for login form testing
3. **Integrate HTML calendar template** at `/html-page` route

The project features a completely redesigned modern UI with split-screen layouts, gradient designs, and professional SaaS aesthetics.

---

## ✨ Features

### 🔐 Authentication System
- **Modern Login Page** - Split-screen design with purple gradient
- **Signup Page** - Beautiful registration form with green gradient
- **Password Visibility Toggle** - Show/hide password functionality
- **Form Validation** - Client-side validation with helpful error messages
- **Google OAuth Integration** - Social login support
- **Demo Mode** - Works without backend authentication for demonstration

### 📅 Calendar System
- **Interactive Calendar** - Full FullCalendar integration
- **Event Management** - Add, view, and manage events
- **Color-Coded Events** - Business, Personal, Family, Holiday categories
- **Quick Stats Dashboard** - Total events, monthly events, upcoming events
- **Responsive Design** - Works on all devices
- **Modern UI** - Gradient header with professional styling

### 🎨 Design Features
- **Split-Screen Layouts** - Form on left, illustration on right
- **Gradient Backgrounds** - Modern purple and green gradients
- **Inter Font** - Professional typography
- **Smooth Animations** - Hover effects and transitions
- **Mobile Responsive** - Adapts to all screen sizes
- **Custom Illustrations** - AI-generated illustrations for each page

---

## 📸 Screenshots

### Login Page
Modern split-screen login with purple gradient and security illustration.

### Signup Page
Beautiful registration form with green gradient and welcome illustration.

### Calendar Page
Interactive calendar with event management and quick stats.

---

## 🔧 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** >= 8.1
- **Composer** >= 2.0
- **MySQL** >= 8.0 (via XAMPP or standalone)
- **Node.js** >= 16.x (optional, for asset compilation)
- **Python** >= 3.8 (for Selenium automation)

---

## 📦 Installation

### 1. Clone or Extract the Project

```bash
# If you have the zip file
# Extract to: c:\abhijeet\myproject\laravel_templete\main-laravel\main-laravel
```

### 2. Install Composer Dependencies

```bash
cd c:\abhijeet\myproject\laravel_templete\main-laravel\main-laravel
composer install
```

### 3. Configure Environment

The `.env` file is already configured. Key settings:

```env
APP_NAME=SwiftDesk
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myad
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

---

## 🗄️ Database Setup

### 1. Start MySQL Server

- Open **XAMPP Control Panel**
- Click **Start** next to MySQL
- Wait for green background (running status)

### 2. Create Database

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS myad"
```

### 3. Import Database

```bash
# The database file is located at: db/db.sql
mysql -u root myad < db\db.sql
```

### 4. Verify Import

```bash
mysql -u root -e "USE myad; SHOW TABLES;"
```

You should see 11 tables:
- hrm_attendances
- hrm_break_hours
- hrm_departments
- hrm_designations
- hrm_holidays
- hrm_leave_types
- hrm_leaves
- hrm_used_leaves
- hrm_working_hours
- hrm_working_sessions
- users

---

## 🚀 Running the Application

### 1. Start Laravel Development Server

```bash
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

### 2. Access the Application

Open your browser and navigate to:

- **Login Page:** http://127.0.0.1:8000
- **Signup Page:** http://127.0.0.1:8000/signup
- **Calendar Page:** http://127.0.0.1:8000/html-page

---

## 📁 Project Structure

```
main-laravel/
├── app/
│   ├── Http/Controllers/
│   │   └── Caller/
│   │       └── LoginController.php
│   ├── helpers.php              # Custom helper functions
│   └── helpers2.php             # Additional helpers
├── database/
│   └── db/
│       └── db.sql               # Database dump
├── public/
│   ├── assets/                  # Calendar template assets
│   │   ├── css/
│   │   ├── js/
│   │   ├── fonts/
│   │   └── vendor/
│   └── images/
│       ├── login-illustration.png
│       └── signup-illustration.png
├── resources/
│   └── views/
│       ├── caller/
│       │   └── auth/
│       │       ├── login.blade.php    # Modern login page
│       │       └── signup.blade.php   # Modern signup page
│       └── calendar.blade.php         # Calendar page
├── routes/
│   └── web.php                  # Application routes
├── .env                         # Environment configuration
├── composer.json                # PHP dependencies
└── README.md                    # This file
```

---

## 📝 Assignment Tasks

### ✅ Task 1: Setup Laravel Project Locally

**Objective:** Take the Laravel project live on localhost with database integration.

**Completed:**
- ✓ Extracted project files
- ✓ Installed Composer dependencies
- ✓ Fixed missing helper files
- ✓ Started MySQL server
- ✓ Created and imported database
- ✓ Started Laravel server
- ✓ Redesigned login page with modern UI
- ✓ Captured screenshot

**URL:** http://127.0.0.1:8000

---

### ✅ Task 2: Create Python Selenium Script

**Objective:** Automate login form filling with random values.

**Script Location:** `c:\abhijeet\myproject\laravel_templete\login_automation.py`

**How to Run:**

```bash
# Install Selenium
pip install selenium

# Run the script
cd c:\abhijeet\myproject\laravel_templete
python login_automation.py
```

**What it does:**
1. Opens Chrome browser
2. Navigates to http://127.0.0.1:8000
3. Fills email field with random value (user_XXXXX@example.com)
4. Fills password field with random value (pass_XXXXX)
5. Waits 3 seconds
6. Closes browser

---

### ✅ Task 3: Integrate HTML Calendar Template

**Objective:** Add calendar template at `/html-page` route.

**Completed:**
- ✓ Extracted HTML template
- ✓ Located app-calendar.html
- ✓ Redesigned with modern UI
- ✓ Created `/html-page` route
- ✓ Copied all assets to public/assets/
- ✓ Integrated FullCalendar library

**URL:** http://127.0.0.1:8000/html-page

**Features:**
- Interactive calendar with month/week/day views
- Add/edit/delete events
- Color-coded event categories
- Quick stats dashboard
- Responsive design

---

## 🤖 Python Automation

### Script: `login_automation.py`

```python
from selenium import webdriver
from selenium.webdriver.common.by import By
import time
import random

# Generate random credentials
random_id = random.randint(10000, 99999)
email = f"user_{random_id}@example.com"
password = f"pass_{random_id}"

# Setup Chrome driver
driver = webdriver.Chrome()

try:
    # Open login page
    driver.get("http://127.0.0.1:8000")
    time.sleep(2)
    
    # Fill email
    email_field = driver.find_element(By.ID, "email")
    email_field.send_keys(email)
    
    # Fill password
    password_field = driver.find_element(By.ID, "password")
    password_field.send_keys(password)
    
    # Wait to show filled form
    time.sleep(3)
    
    print(f"✓ Filled email: {email}")
    print(f"✓ Filled password: {password}")
    
finally:
    driver.quit()
```

---

## 🛣️ Available Routes

| Method | URI | Description |
|--------|-----|-------------|
| GET | `/` | Login page (modern design) |
| POST | `/login` | Login form submission |
| GET | `/signup` | Signup page (modern design) |
| POST | `/signup` | Signup form submission |
| GET | `/html-page` | Calendar page |
| GET | `/login/google/start` | Google OAuth login |
| ANY | `/login/google/callback` | Google OAuth callback |
| ANY | `/logout` | Logout user |

---

## 🛠️ Technologies Used

### Backend
- **Laravel 9.x** - PHP Framework
- **PHP 8.2** - Server-side language
- **MySQL 8.0** - Database
- **Composer** - Dependency management

### Frontend
- **HTML5** - Markup
- **CSS3** - Styling with gradients and animations
- **JavaScript** - Interactivity
- **FullCalendar** - Calendar library
- **Inter Font** - Typography

### Automation
- **Python 3.x** - Scripting language
- **Selenium** - Browser automation
- **ChromeDriver** - Chrome automation

### Tools
- **XAMPP** - MySQL server
- **Git** - Version control
- **VS Code** - Code editor

---

## 🎨 Design Highlights

### Color Palette

**Login Page (Purple Theme):**
- Primary: `#6366f1` (Indigo)
- Secondary: `#8b5cf6` (Purple)
- Gradient: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`

**Signup Page (Green Theme):**
- Primary: `#10b981` (Emerald)
- Secondary: `#14b8a6` (Teal)
- Gradient: `linear-gradient(135deg, #10b981 0%, #14b8a6 100%)`

**Calendar Page (Purple Theme):**
- Primary: `#6366f1` (Indigo)
- Secondary: `#8b5cf6` (Purple)
- Gradient: `linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)`

### Typography
- **Font Family:** Inter (Google Fonts)
- **Weights:** 300, 400, 500, 600, 700

---

## 🌟 Bonus Features

Beyond the assignment requirements:

1. **Modern UI Redesign**
   - Split-screen layouts
   - Gradient backgrounds
   - Custom illustrations
   - Smooth animations

2. **Signup Page**
   - Complete registration flow
   - Password confirmation
   - Terms acceptance
   - Form validation

3. **Enhanced Calendar**
   - Quick stats dashboard
   - Event categories
   - Color coding
   - Modern design

4. **User Experience**
   - Password visibility toggle
   - Responsive design
   - Loading states
   - Error handling

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Developer

Created as part of a technical assignment demonstrating:
- Laravel development skills
- Modern UI/UX design
- Database management
- Python automation
- Full-stack development

---

## 🆘 Troubleshooting

### MySQL Connection Error
```bash
# Make sure MySQL is running in XAMPP
# Check XAMPP Control Panel - MySQL should have green background
```

### Composer Dependencies Error
```bash
composer install --ignore-platform-reqs
```

### Port Already in Use
```bash
# Use a different port
php artisan serve --port=8001
```

### Python Selenium Error
```bash
# Install ChromeDriver
# Download from: https://chromedriver.chromium.org/
# Add to system PATH
```

---

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the installation steps
3. Verify all prerequisites are installed
4. Check MySQL server is running

---

## 🎯 Quick Start Summary

```bash
# 1. Start MySQL (XAMPP)
# 2. Import database
mysql -u root myad < db\db.sql

# 3. Install dependencies
composer install

# 4. Start server
php artisan serve

# 5. Open browser
# http://127.0.0.1:8000
```

---

**Made with ❤️ using Laravel**
