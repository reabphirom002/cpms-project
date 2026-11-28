<div align="center">

# 🛕 Cambodian Pagoda Management System (CPMS)

**A Bilingual (Khmer/English) Web Application for Managing & Showcasing Pagodas Across Cambodia**

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-AJAX%20%2F%20ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/)
[![Architecture](https://img.shields.io/badge/Architecture-Custom_MVC-10B981?style=for-the-badge)](#)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](#license)

</div>

---

## 📖 Overview

**Cambodian Pagoda Management System (CPMS)** is a full-featured web application built from scratch using a **custom PHP MVC (Model-View-Controller) framework**. It is designed to preserve, manage, and showcase historical and cultural information about pagodas across all 25 provinces and capital of Cambodia, featuring a secure admin dashboard and seamless bilingual support (**Khmer & English**).

![Homepage Screenshot](https://i.imgur.com/L8q3xRk.png)

---

## ✨ Key Features

- **🏗️ Custom MVC Architecture:** Built from the ground up with clean separation of concerns (Models, Views, Controllers, and Core Routing).
- **🇰🇭/🇬🇧 Full Bilingual Support (Khmer & English):** Dynamic localization system translating both UI strings (`language_strings`) and pagoda records.
- **⚡ AJAX Language Switching:** Seamless language toggling without full page reloads using the modern Fetch API.
- **🔐 Secure Admin Panel:**
    - **Authentication & Role Management:** Login and registration system with BCrypt password hashing (`password_hash`) and role-based permissions (`admin`, `editor`).
    - **Complete CRUD Operations:** Create, Read, Update, and Delete pagoda records with province relations and geographic coordinates.
    - **Instant Search:** Filter and search pagodas in real time by Khmer or English names.
- **📱 Responsive & Modern UI:** Clean layout optimized for desktop, tablet, and mobile devices.
- **🔗 SEO-Friendly Routing:** Clean URLs powered by Apache `.htaccess` (e.g., `/pagoda/detail/1`).

---

## 🛠️ Technology Stack

| Layer              | Technology                                                            |
| :----------------- | :-------------------------------------------------------------------- |
| **Backend**        | PHP 8+ (Object-Oriented, Custom MVC Framework)                        |
| **Database**       | MySQL / MariaDB (`utf8mb4_unicode_ci` for full Khmer Unicode support) |
| **Frontend**       | HTML5, CSS3 (Custom Variables), Vanilla JavaScript (ES6+, Fetch API)  |
| **Server / Tools** | Apache Web Server (XAMPP), Composer                                   |

---

## 📁 Project Structure

```text
cpms_project/
├── config/                 # Application and database configuration
├── public/                 # Web server document root (assets, index.php, .htaccess)
├── src/                    # Core application source code
│   ├── core/               # Core framework classes (App, Controller, Database)
│   ├── controllers/        # Request handling and business logic
│   ├── helpers/            # Global utilities (SessionHelper, etc.)
│   ├── models/             # Database queries and data models
│   └── views/              # UI templates (Public & Admin views)
├── .env.example            # Sample environment configuration template
├── .gitignore              # Git ignored files & directories
├── composer.json           # Composer autoloader configuration
├── cpms_mvc_db.sql         # Full database schema & seed data (25 provinces & pagodas)
└── README.md               # Project documentation
```

---

## 🚀 Getting Started

Follow these steps to set up the project locally on your machine.

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (PHP >= 7.4 / 8.0+ & MySQL/MariaDB)
- [Composer](https://getcomposer.org/)
- Git

### Installation Steps

1. **Clone the Repository**
   Place the project inside your Apache `htdocs` directory:

    ```bash
    git clone https://github.com/reabphirom002/cpms-project.git cpms_project
    cd cpms_project
    ```

2. **Install Dependencies**
   Generate the autoloader via Composer:

    ```bash
    composer install
    ```

3. **Database Setup**
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Create a new database named **`cpms_mvc_db`** with collation `utf8mb4_unicode_ci`.
    - Import the **`cpms_mvc_db.sql`** file located in the root directory of this repository.

4. **Environment Configuration**
    - Copy `.env.example` to create your local `.env` file:
        ```bash
        cp .env.example .env
        ```
    - Verify your database credentials inside `.env`:
        ```env
        DB_HOST=localhost
        DB_NAME=cpms_mvc_db
        DB_USER=root
        DB_PASS=
        ```
    - Open `config/app.php` and verify the `URLROOT` matches your local setup:
        ```php
        define('URLROOT', 'http://localhost/ResearchProject/cpms_project/public');
        ```

5. **Launch the Application**
    - **Public Website:** `http://localhost/ResearchProject/cpms_project/public`
    - **Admin Login:** `http://localhost/ResearchProject/cpms_project/public/auth/login`

### 🔑 Demo Accounts

| Role       | Username     | Password        |
| :--------- | :----------- | :-------------- |
| **Admin**  | `Admin PRMG` | `adminprmg2050` |
| **Editor** | `User PRMG`  | `userprmg2050`  |

---

## 🌟 Future Roadmap

- [ ] Pagination for public listings and admin data tables
- [ ] Direct image upload system with automated resizing
- [ ] Interactive Google Maps / Leaflet integration for coordinates
- [ ] RESTful API endpoints for mobile client consumption

---

## 📄 License

This project is licensed under the **MIT License** - feel free to use and adapt it for learning and personal projects.

---

## 👨‍💻 Author

- **Name:** Reab Phirom
- **GitHub:** [@reabphirom002](https://github.com/reabphirom002)
