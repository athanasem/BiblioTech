<div align="center">

# 📚 BiblioTech

### Modern Library Management System

*A full-featured web application for managing libraries with elegance and efficiency*

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

[![Status](https://img.shields.io/badge/Status-Active-success.svg?style=flat-square)](https://github.com/athanasem/BiblioTech)
[![Portfolio](https://img.shields.io/badge/Portfolio-Freelancer-29B2FE.svg?style=flat-square)](https://www.freelancer.com/u/athanasem)

</div>

---

## 🌟 Overview

**BiblioTech** is a modern, elegant, and fully-functional library management system designed to streamline the daily operations of any library. Built with **PHP** and **MySQL**, it offers a beautiful dark-themed interface with real-time statistics, comprehensive member management, and intuitive loan tracking.

This project demonstrates full-stack web development skills, from database design to responsive user interfaces, making it an ideal portfolio piece and a production-ready solution.

---

## ✨ Key Features

### 📊 Interactive Dashboard
- Real-time statistics (books, members, active loans, overdue items)
- Modern dark-themed UI with smooth animations
- Quick access to all management modules

### 👥 Member Management
- Add, edit, and delete members
- Automatic matriculation number assignment
- Active/Inactive status tracking
- Email validation and unique constraints

### 📚 Book Catalog
- Complete book inventory management
- Author and category associations
- Real-time availability tracking
- Advanced search and filtering

### ✍️ Author Management
- Comprehensive author directory
- Full CRUD operations
- Book-author relationship management

### 📂 Category System
- Organize books by categories
- Fiction, Philosophy, History, African Literature, and more
- Easy category management

### 📤 Loan Management
- Register new loans with date tracking
- **Smart filtering**: All / In Progress / Overdue
- Automatic overdue detection with visual alerts
- Return date reminders

### 📥 Return Processing
- Complete return history
- Timestamp tracking for all returns
- Automatic status updates

### 📈 Reports & Statistics
- Generate on-demand library reports
- Archive historical data
- Data-driven insights

### 🔐 Secure Authentication
- Session-based login system
- Password hashing with PHP native functions
- Protected routes with middleware

---

## 📸 Screenshots

### 🔐 Login Page
Clean and modern authentication interface

![Login Page](screenshots/01-login.png)

### 📊 Dashboard
Real-time statistics with elegant dark theme

![Dashboard](screenshots/02-dashboard.png)

### 📚 Books Management
Complete catalog with author, category, and status tracking

![Books Management](screenshots/03-books.png)

### 👥 Members Management
Comprehensive member directory with active/inactive status

![Members Management](screenshots/04-members.png)

### 📤 Loans Management
Smart loan tracking with filtering system

![Loans Management](screenshots/05-loans.png)

### ⚠️ Overdue Loans
Automatic overdue detection with visual red alerts

![Overdue Loans](screenshots/06-overdue.png)

---

## 🛠️ Tech Stack

### Backend
- **PHP 7.4+** - Server-side logic
- **MySQL / MariaDB** - Relational database
- **PDO** - Secure database interactions

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom modern styling (dark theme)
- **JavaScript (Vanilla)** - Interactive features
- **Google Fonts (Inter)** - Typography

### Development Tools
- **XAMPP / WAMP** - Local development environment
- **phpMyAdmin** - Database management
- **Git & GitHub** - Version control

---

## 🗄️ Database Architecture

The project uses a **normalized relational database** with 8 tables and proper foreign key relationships:

| Table | Description |
|-------|-------------|
| utilisateurs | System users (admin) |
| auteurs | Book authors |
| categories | Book categories |
| membres | Library members |
| livres | Book catalog |
| emprunts | Loans tracking |
| retours | Returns history |
| rapports | Generated reports |

### Key Relationships
- Books ↔ Authors (Many-to-One)
- Books ↔ Categories (Many-to-One)
- Loans ↔ Books ↔ Members (Many-to-Many via loans)
- Returns ↔ Loans (One-to-One)

---

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP, WAMP, or MAMP)
- Web browser (Chrome, Firefox, Edge)

### Step-by-step Installation

**Step 1: Clone the repository**

Use the command: git clone https://github.com/athanasem/BiblioTech.git

**Step 2: Move the project to your web server directory**
- For XAMPP: C:/xampp/htdocs/
- For WAMP: C:/wamp64/www/

**Step 3: Start Apache and MySQL**

Launch XAMPP/WAMP and start both services.

**Step 4: Import the database**
- Open phpMyAdmin at http://localhost/phpmyadmin
- Create a new database or import database.sql directly
- The database will be created with sample data

**Step 5: Configure database connection**

Edit includes/config.php if needed to match your database credentials.

**Step 6: Access the application**

Open your browser and navigate to: http://localhost/BiblioTech/login.php

### 🔑 Demo Credentials

- **Username:** admin
- **Password:** admin123

---

## 📁 Project Structure

The project follows a clean and modular architecture:

- **assets/** - Contains CSS styles and JavaScript files
- **includes/** - Contains reusable PHP components (header, footer, auth, config, functions)
- **Pages/** - Contains all management pages (auteurs, categories, emprunts, livres, membres, rapports, retours)
- **screenshots/** - Contains project screenshots
- **database.sql** - Database schema and seed data
- **index.php** - Main dashboard
- **login.php** - Authentication page
- **logout.php** - Logout handler
- **README.md** - This documentation

---

## 🎨 Design Highlights

- 🌙 **Dark Mode** - Easy on the eyes for long working sessions
- 💜 **Purple Accents** - Modern and professional color scheme
- ✨ **Smooth Animations** - CSS transitions and scroll animations
- 📱 **Responsive Design** - Works on desktop, tablet, and mobile
- 🎯 **Intuitive Navigation** - Clear icons and logical structure
- 🏷️ **Status Badges** - Color-coded for quick recognition

---

## 🔒 Security Features

- ✅ **SQL Injection Prevention** - PDO prepared statements
- ✅ **XSS Protection** - Input sanitization and output escaping
- ✅ **Password Hashing** - PHP password_hash() with bcrypt
- ✅ **Session Management** - Secure session handling
- ✅ **Foreign Key Constraints** - Database integrity
- ✅ **Input Validation** - Server-side validation for all forms

---

## 🚀 Future Enhancements

- [ ] Book reservation system
- [ ] Email notifications for overdue books
- [ ] Member registration portal (public)
- [ ] Fine calculation for late returns
- [ ] Advanced analytics with charts (Chart.js)
- [ ] Export reports to PDF/Excel
- [ ] Multi-language support (EN/FR)
- [ ] Book cover images upload

---

## 👨‍💻 About the Developer

Hi! I'm **Souro Boris Athanase MILLOGO**, a passionate Data Analyst & Full Stack Developer from Burkina Faso 🇧🇫

Currently pursuing a Bachelor's degree in **Statistics and Computer Science** at Université Privée Baba Coulibaly (UPBC), I combine statistical expertise with modern web development skills to build efficient, data-driven solutions.

### 🛠️ My Skills
- **Data Analysis:** SPSS, R, Python (pandas, numpy), Power BI
- **Statistics:** Hypothesis testing, regression, descriptive & inferential analysis
- **Web Development:** PHP, HTML/CSS, JavaScript, MySQL, PostgreSQL
- **Tools:** Git, GitHub, XAMPP, VS Code

### 📫 Get in Touch
- 💼 **Freelancer Profile:** [https://www.freelancer.com/u/athanasem](https://www.freelancer.com/u/athanasem)
- 🐙 **GitHub:** [@athanasem](https://github.com/athanasem)
- 🌍 **Location:** Burkina Faso

---

## 💼 Hire Me

I'm available for freelance projects! Whether you need:
- 📊 **Statistical analysis** for research or business
- 💻 **Custom web applications** (like BiblioTech)
- 🗄️ **Database design** and management
- 📈 **Data visualization** dashboards

Feel free to reach out via my [Freelancer profile](https://www.freelancer.com/u/athanasem)!

---

<div align="center">

**⭐ If you found this project useful, please consider giving it a star!**

Made with ❤️ by [Athanase MILLOGO](https://github.com/athanasem) | 2026

</div>
