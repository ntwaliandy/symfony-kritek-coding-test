# 🧾 Invoice Management System

A professional **Symfony 5.4.x** application for comprehensive invoice management with dynamic invoice line handling, built with modern PHP 8.x practices and clean architecture.

[![PHP Version](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![Symfony Version](https://img.shields.io/badge/Symfony-5.4.x-green.svg)](https://symfony.com)
[![Doctrine ORM](https://img.shields.io/badge/Doctrine-ORM-3.5+-orange.svg)](https://www.doctrine-project.org/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3+-purple.svg)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

## 📋 Table of Contents

- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Database Setup](#-database-setup)
- [Usage](#-usage)
- [API Endpoints](#-api-endpoints)
- [Code Quality](#-code-quality)
- [Project Structure](#-project-structure)
- [Contributing](#-contributing)
- [License](#-license)

## ✨ Features

### Core Functionality
- **📄 Invoice Management**: Create, view, and manage invoices with unique invoice numbers
- **📝 Dynamic Invoice Lines**: Add/remove invoice lines dynamically with real-time calculations
- **👤 Customer Management**: Associate invoices with customer IDs
- **💰 Financial Calculations**: Automatic VAT and total calculations
- **📊 Invoice Summary**: Comprehensive invoice details with line-by-line breakdown

### Technical Features
- **🔒 Data Validation**: Comprehensive form validation with Symfony Validator
- **🎨 Modern UI**: Responsive Bootstrap 5.3 interface with professional styling
- **⚡ Performance**: Optimized database queries with Doctrine ORM
- **🛡️ Security**: CSRF protection and input sanitization
- **📱 Responsive Design**: Mobile-friendly interface

### Development Features
- **🧪 Code Quality**: PSR-12 coding standards compliance
- **🔍 Static Analysis**: PHPStan integration for code quality assurance
- **📝 Documentation**: Comprehensive inline documentation
- **🔄 Database Migrations**: Version-controlled database schema changes

## 🛠️ Technology Stack

| Component | Version | Purpose |
|-----------|---------|---------|
| **PHP** | 8.2+ | Backend runtime environment |
| **Symfony** | 5.4.x | Full-stack web framework |
| **Doctrine ORM** | 3.5+ | Object-relational mapping |
| **Twig** | 3.x | Template engine |
| **Bootstrap** | 5.3+ | Frontend CSS framework |
| **SQLite** | 3.x | Development database |
| **Composer** | 2.x | Dependency management |

## 📋 Requirements

### System Requirements
- **PHP**: 8.0 or higher
- **Composer**: 2.0 or higher
- **Web Server**: Apache/Nginx (or PHP built-in server for development)
- **Database**: SQLite (development) / MySQL/PostgreSQL (production)

### PHP Extensions
- `ext-ctype`
- `ext-iconv`
- `ext-json`
- `ext-mbstring`
- `ext-xml`

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/ntwaliandy/symfony-kritek-coding-test.git
cd symfony-kritek-coding-test
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.local.example .env.local

# Configure database URL (SQLite for development)
echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/app.db"' > .env.local
```

### 4. Database Setup
```bash
# Create database
php bin/console doctrine:database:create

# Run migrations
php bin/console doctrine:migrations:migrate

# Load fixtures (optional)
php bin/console doctrine:fixtures:load
```

### 5. Start Development Server
```bash
# Using Symfony CLI
symfony server:start

# Or using PHP built-in server
php -S localhost:8000 -t public
```

## 🗄️ Database Setup

### Schema Overview

#### Invoice Entity
| Field | Type | Description | Constraints |
|-------|------|-------------|-------------|
| `id` | `integer` | Auto-increment primary key | Primary Key |
| `invoice_date` | `date` | Date of invoice creation | Required |
| `invoice_number` | `integer` | Unique invoice identifier | Required, Positive |
| `customer_id` | `integer` | Associated customer ID | Required, Positive |

#### InvoiceLine Entity
| Field | Type | Description | Constraints |
|-------|------|-------------|-------------|
| `id` | `integer` | Auto-increment primary key | Primary Key |
| `invoice_id` | `integer` | Foreign key to Invoice | Required |
| `description` | `text` | Line item description | Required, Not Blank |
| `quantity` | `integer` | Quantity of items | Required, Positive |
| `amount` | `decimal(12,2)` | Unit price | Required, Positive |
| `vat_amount` | `decimal(12,2)` | VAT amount | Required, >= 0 |
| `total_with_vat` | `decimal(12,2)` | Total including VAT | Required, >= 0 |

### Database Commands
```bash
# View current schema
php bin/console doctrine:schema:validate

# Update schema
php bin/console doctrine:schema:update --force

# Generate SQL dump
php bin/console doctrine:schema:create --dump-sql > sql/schema.sql

# Reset database
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:schema:update --force
```

## 📖 Usage

### Web Interface

1. **View Invoices**: Navigate to `/` to see all invoices
2. **Create Invoice**: Click "Create New Invoice" or visit `/invoice/new`
3. **Add Invoice Lines**: Use the "Add Invoice Line" button to add line items
4. **Remove Lines**: Click the "Remove" button next to any invoice line
5. **Submit**: Fill in all required fields and click "Create Invoice"

### Form Fields

#### Invoice Details
- **Invoice Date**: Select the invoice date
- **Invoice Number**: Enter a unique invoice number
- **Customer ID**: Enter the customer identifier

#### Invoice Lines
- **Description**: Detailed description of the item/service
- **Quantity**: Number of units
- **Amount**: Unit price (decimal with 2 places)
- **VAT Amount**: Value-added tax amount
- **Total with VAT**: Calculated total including VAT

### Dynamic Features
- **Real-time Addition**: Add unlimited invoice lines
- **Instant Removal**: Remove invoice lines before submission
- **Form Validation**: Real-time validation feedback
- **Responsive Design**: Works on desktop and mobile

## 🔌 API Endpoints

| Method | Endpoint | Description | Response |
|--------|----------|-------------|----------|
| `GET` | `/` | List all invoices | HTML page |
| `GET` | `/invoice/new` | Show invoice creation form | HTML form |
| `POST` | `/invoice/new` | Create new invoice | Redirect/HTML |
| `GET` | `/invoice/{id}` | View specific invoice | HTML page |

## 🎯 Code Quality

### Coding Standards
This project follows **PSR-12** coding standards and includes:

```bash
# Check coding standards
./vendor/bin/phpcs --standard=PSR12 src/

# Auto-fix coding standards
./vendor/bin/phpcbf --standard=PSR12 src/
```

### Static Analysis
PHPStan integration for code quality assurance:

```bash
# Run static analysis
./vendor/bin/phpstan analyse src --level=6

# Configuration: phpstan.neon
```

### Quality Metrics
- ✅ **PSR-12 Compliance**: 100% compliant
- ✅ **PHPStan Level 6**: No errors
- ✅ **PHP 8.2+ Compatibility**: Full support
- ✅ **Type Safety**: Comprehensive type annotations

## 📁 Project Structure

```
symfony-kritek-coding-test/
├── src/
│   ├── Controller/
│   │   └── InvoiceController.php      # Main application logic
│   ├── Entity/
│   │   ├── Invoice.php                 # Invoice entity
│   │   └── InvoiceLine.php            # Invoice line entity
│   ├── Form/
│   │   ├── InvoiceType.php             # Invoice form type
│   │   └── InvoiceLineType.php         # Invoice line form type
│   └── Repository/
│       ├── InvoiceRepository.php       # Invoice data access
│       └── InvoiceLineRepository.php   # Invoice line data access
├── templates/
│   ├── base.html.twig                  # Base template
│   └── invoice/
│       ├── index.html.twig            # Invoice listing
│       ├── new.html.twig              # Invoice creation
│       └── show.html.twig             # Invoice details
├── sql/
│   ├── database_schema.sql            # Database schema dump
│   └── database_dump.sql              # Sample data dump
├── public/                            # Web root directory
├── var/                              # Cache and logs
├── vendor/                           # Composer dependencies
├── .env.local                        # Environment configuration
├── composer.json                     # Dependencies definition
├── phpstan.neon                      # PHPStan configuration
├── phpcs.xml                         # CodeSniffer configuration
└── .editorconfig                     # Editor configuration
```

## 🔧 Development

### Available Commands

```bash
# Cache management
php bin/console cache:clear
php bin/console cache:warmup

# Database operations
php bin/console doctrine:schema:update --force
php bin/console doctrine:schema:validate

# Code quality
./vendor/bin/phpcs --standard=PSR12 src/
./vendor/bin/phpstan analyse src --level=6

# Development server
php -S localhost:8000 -t public
```

### Environment Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `DATABASE_URL` | Database connection string | `sqlite:///%kernel.project_dir%/var/app.db` |
| `APP_ENV` | Application environment | `dev` |
| `APP_DEBUG` | Debug mode | `true` |

## 🤝 Contributing

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/amazing-feature`)
3. **Commit** your changes (`git commit -m 'Add amazing feature'`)
4. **Push** to the branch (`git push origin feature/amazing-feature`)
5. **Open** a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write comprehensive tests
- Update documentation
- Ensure PHPStan level 6 compliance

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Andrew Ntwali** - [GitHub Profile](https://github.com/ntwaliandy)

## 🙏 Acknowledgments

- **Symfony Team** for the excellent framework
- **Doctrine Team** for the powerful ORM
- **Bootstrap Team** for the responsive UI framework
- **PHP Community** for continuous improvements

---

<div align="center">

**Built with ❤️ using Symfony 5.4.x and PHP 8.2+**

[![Symfony](https://img.shields.io/badge/Symfony-5.4.x-green.svg)](https://symfony.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)

</div>
