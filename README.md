# 🎓 Shikho - Online Learning Platform

> A modern, interactive online course learning and marketplace platform built with PHP and SQLite

[![PHP Version](https://img.shields.io/badge/PHP-7.4+-blue.svg)](https://www.php.net/)
[![Database](https://img.shields.io/badge/Database-SQLite-green.svg)](https://www.sqlite.org/)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

## 📖 About Shikho

Shikho is a comprehensive e-learning platform that enables instructors to create and sell courses while allowing students to discover, purchase, and learn from quality educational content. The platform provides an intuitive user interface, secure authentication, and a seamless learning experience.

---

## ✨ Core Features

- **🔐 User Authentication** - Secure user registration and login system with session management
- **📚 Course Marketplace** - Browse and discover courses with detailed descriptions and previews
- **🛒 Shopping Cart & Checkout** - Secure course purchasing with checkout functionality
- **🎥 Interactive Lessons** - Access lesson content and track your learning progress
- **👤 User Profile Management** - Manage personal information and view learning history
- **📊 My Learning Dashboard** - Track enrolled courses and learning progress
- **💬 Help & Support** - Comprehensive help section for user assistance
- **🎨 Responsive Design** - Beautiful, mobile-friendly interface
- **🌍 Multi-language Support** - Internationalization ready (i18n enabled)

---

## 🚀 Getting Started

### Prerequisites

Before you begin, ensure you have the following installed on your system:

- **PHP 7.4 or higher** - [Download PHP](https://www.php.net/downloads)
- **SQLite3** - Usually comes with PHP by default
- **Composer** (optional) - For dependency management
- **Git** (optional) - For version control
- **A modern web browser** - Chrome, Firefox, Safari, or Edge

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone <repository-url>
   # or download the ZIP file and extract it
   cd shikho
   ```

2. **Install PHP Extensions (if needed)**
   ```bash
   # On Ubuntu/Debian
   sudo apt-get install php php-sqlite3

   # On macOS with Homebrew
   brew install php sqlite
   ```

3. **Initialize the Database**
   
   The project uses SQLite for data storage. Initialize the database by running:
   ```bash
   php setup_database.php
   ```
   
   This will create the `shikho.db` file and populate all necessary tables with initial data.

4. **Start the Built-in PHP Server**
   ```bash
   php -S localhost:8000
   ```
   
   Alternatively, you can use:
   ```bash
   php -S 127.0.0.1:8000
   ```

5. **Access the Application**
   
   Open your web browser and navigate to:
   ```
   http://localhost:8000
   ```

---

## 📁 Project Structure

```
shikho/
├── index.php                    # Home page
├── login.php                    # User login
├── logout.php                   # User logout
├── register.php                 # User registration
├── course_details.php           # Course information page
├── buy_courses.php              # Course marketplace
├── checkout.php                 # Purchase checkout
├── lesson.php                   # Lesson content viewer
├── my_learning.php              # User's enrolled courses
├── profile.php                  # User profile management
├── help.php                     # Help & support page
├── setup_database.php           # Database initialization (run once)
├── shikho.db                    # SQLite database (auto-generated)
├── includes/
│   ├── db_connect.php          # Database connection configuration
│   ├── header.php              # Page header template
│   ├── footer.php              # Page footer template
│   ├── navbar.php              # Navigation bar component
│   └── lang.php                # Language/internationalization setup
├── css/
│   └── style.css               # Main stylesheet
└── images/
    ├── logos/                  # Brand logos
    └── thumbnails/             # Course thumbnails
```

---

## 🎯 Usage

### For Students

1. **Create an Account** - Register with your email and password
2. **Browse Courses** - Explore available courses on the marketplace
3. **Purchase Courses** - Add courses to cart and proceed to checkout
4. **Access Lessons** - Start learning through interactive lesson content
5. **Track Progress** - Monitor your learning journey in the dashboard

### For Administrators

1. **Run Setup** - Execute `php setup_database.php` to initialize database
2. **Manage Database** - Directly manage SQLite database as needed
3. **Monitor Platform** - Check logs and user activity

---

## 🛠️ Technical Stack

| Component | Technology |
|-----------|-----------|
| **Backend** | PHP 7.4+ |
| **Database** | SQLite 3 |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Server** | PHP Built-in Server / Apache / Nginx |
| **ORM/Database Access** | PDO (PHP Data Objects) |

---

## 📝 Configuration

### Database Configuration

The database connection is configured in [includes/db_connect.php](includes/db_connect.php). By default:
- **Database File**: `shikho.db` (SQLite file-based database)
- **Location**: Project root directory
- **Error Mode**: PDO Exception Mode
- **Foreign Keys**: Enabled for referential integrity

### Language Configuration

Language settings can be modified in [includes/lang.php](includes/lang.php) for multi-language support.

---

## 🔒 Security Features

- ✅ Prepared statements to prevent SQL injection
- ✅ Session-based authentication
- ✅ Password hashing (recommended to implement if not already)
- ✅ CSRF protection (recommended to implement)
- ✅ Input validation and sanitization

---

## 📧 Support & Contact

For issues, feature requests, or support, please reach out through:
- **Help Page**: Visit `/help.php` in the application
- **Issues**: Create an issue on GitHub
- **Email**: Contact the development team

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📚 Additional Resources

- [PHP Official Documentation](https://www.php.net/docs.php)
- [SQLite Documentation](https://www.sqlite.org/docs.html)
- [PDO Tutorial](https://www.php.net/manual/en/book.pdo.php)

---

## ⚡ Quick Start Command Summary

```bash
# 1. Navigate to project
cd shikho

# 2. Initialize database
php setup_database.php

# 3. Start the server
php -S localhost:8000

# 4. Open in browser
# Visit: http://localhost:8000
```

---

<div align="center">

**Made with ❤️ by the Shikho Team**

*Happy Learning! 🚀*

</div>
