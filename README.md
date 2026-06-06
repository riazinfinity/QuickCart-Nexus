# 🛒 QuickCart-Nexus

> **The Integrated E-Commerce & Secure Wallet Ecosystem**

A comprehensive, production-ready multi-tier e-commerce platform with an integrated digital wallet system, secure payment gateway, and role-based access control for customers, delivery agents, and administrators.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D7.0-blue)](https://www.php.net/)
[![MySQL Version](https://img.shields.io/badge/MySQL-%3E%3D5.7-blue)](https://www.mysql.com/)
[![Code Quality](https://img.shields.io/badge/Code%20Quality-Secure%20%26%20Optimized-brightgreen)]()

---

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [System Architecture](#system-architecture)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Project Structure](#project-structure)
- [Usage Guide](#usage-guide)
- [Database Schema](#database-schema)
- [Security Implementation](#security-implementation)
- [API Endpoints](#api-endpoints)
- [Contributing](#contributing)
- [License](#license)

---

## 🎯 Overview

QuickCart-Nexus is a full-stack e-commerce solution bridging interactions between **Customers**, **Delivery Agents**, and **Administrators**. It provides a seamless shopping experience with secure payment processing through an integrated digital wallet system powered by OTP verification and prepared statements.

### Key Highlights:
- 🔐 **Enterprise-Grade Security**: MySQLi prepared statements prevent SQL injection
- 💳 **Digital Wallet**: Secure balance management with OTP verification
- 📦 **Order Management**: Complete order lifecycle tracking (Confirmed → Packed → Delivered)
- 👥 **Role-Based Access**: Three distinct portals with custom dashboards
- ⭐ **Review System**: Customers can rate both products and delivery agents
- 💰 **Agent Earnings**: Delivery agents track earnings and payment history

---

## ✨ Features

### 👨‍💻 For Customers
- **User Authentication**
  - Secure registration with email verification
  - Password reset via OTP
  - Session-based authentication
  
- **Shopping Experience**
  - Browse products by category
  - Advanced search functionality
  - Real-time inventory tracking
  - Stock status indicators (Available → Selling Fast → Almost Gone)
  - Product ratings and customer reviews
  
- **Cart Management**
  - Add/remove products
  - Update quantities
  - Real-time price calculation
  
- **Digital Wallet**
  - Wallet balance management
  - Top-up functionality with OTP verification
  - Reward points tracking
  - UPI integration support
  
- **Order Management**
  - Place orders from cart
  - View order history
  - Track order status
  - Cancel orders
  
- **Ratings & Reviews**
  - Rate products (1-5 stars)
  - Rate delivery agents
  - Leave detailed comments
  - View community reviews

### 🚚 For Delivery Agents
- **Order Assignment**
  - View assigned orders
  - Accept/pickup orders
  - Real-time order tracking
  
- **Delivery Management**
  - See order details and delivery locations
  - Mark orders as delivered
  - Collect cash on delivery
  
- **Earnings Dashboard**
  - View commission per delivery
  - Track total earnings
  - Payment history
  - UPI withdrawal management
  
- **Availability Management**
  - Set availability status (Available/Busy/Offline)
  - Receive order notifications
  - Performance metrics

### 👨‍💼 For Administrators
- **Order Oversight**
  - View all pending orders
  - Dispatch orders to agents
  - Monitor order status
  - Transaction history
  
- **Product Management**
  - Add/edit/delete products
  - Manage inventory
  - Set pricing
  - Organize by categories
  
- **Category Management**
  - Create product categories
  - Track products per category
  
- **User Management**
  - Manage customer accounts
  - Manage delivery agent profiles
  - View customer statistics
  
- **System Monitoring**
  - Order metrics
  - Sales reports
  - Agent performance
  - Payment tracking

---

## 🏗️ System Architecture

```
QuickCart-Nexus/
├── customer_mode/          # Customer portal
│   ├── customer_login.php
│   ├── customer_registration.php
│   ├── index.php          # Home & product browsing
│   ├── checkout.php       # Cart checkout
│   ├── place_order.php    # Order placement
│   ├── top_up.php         # Wallet top-up
│   ├── profile_page.php   # Customer profile
│   └── [review & order pages]
│
├── admin_mode/            # Admin dashboard
│   ├── admin_login.php
│   ├── index.php          # Admin dashboard
│   └── [order management pages]
│
├── agent_mode/            # Delivery agent portal
│   ├── delivery_login.php
│   ├── index.php          # Agent dashboard
│   └── [delivery management pages]
│
├── functions/
│   └── common_function.php    # Shared utilities & helpers
│
├── includes/
│   ├── connect.php        # Database connection
│   ├── footer.php         # Footer template
│   └── [shared components]
│
├── images/                # Product & asset images
│
├── quickcart.sql          # Database schema & seed data
├── start.php              # Role selection landing page
└── style.css              # Global styles

```

---

## 🔧 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** 7.0 or higher
- **MySQL** 5.7 or higher
- **Apache** with `mod_rewrite` enabled (or any PHP-compatible server)
- **Browser** with JavaScript enabled

### Required PHP Extensions:
```
- mysqli (for database operations)
- json (for data serialization)
- session (for user sessions)
```

---

## 📦 Installation & Setup

### Step 1: Clone the Repository

```bash
git clone https://github.com/riazinfinity/QuickCart-Nexus.git
cd QuickCart-Nexus
```

### Step 2: Database Setup

1. **Import the SQL Schema**
   ```bash
   mysql -u root -p < quickcart/quickcart.sql
   ```
   
   Or via phpMyAdmin:
   - Create a new database named `quickcart`
   - Import `quickcart/quickcart.sql` file

2. **Database Details**
   - Database Name: `quickcart`
   - Default User: `root`
   - Default Password: `` (empty)
   - Host: `127.0.0.1`

### Step 3: Configure Database Connection

Edit `quickcart/includes/connect.php`:

```php
<?php
$con = mysqli_connect("127.0.0.1", "root", "", "quickcart");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

Update the connection parameters if needed:
- `HOST`: Database server address
- `USER`: Database username
- `PASSWORD`: Database password
- `DATABASE`: Database name

### Step 4: Set Up Web Server

**Using Apache (XAMPP/WAMP):**
1. Copy the `quickcart` folder to `htdocs` or `www` directory
2. Start Apache and MySQL services
3. Access the application: `http://localhost/quickcart/start.php`

**Using PHP Built-in Server:**
```bash
cd quickcart
php -S localhost:8000
```
Then visit: `http://localhost:8000/start.php`

### Step 5: Verify Installation

- Navigate to `http://localhost/quickcart/start.php`
- You should see the role selection page with three options:
  - 👨‍💻 Customer
  - 👨‍💼 Admin
  - 🚚 Delivery Agent

---

## 📂 Project Structure

### Key Directories

| Directory | Purpose |
|-----------|---------|
| `customer_mode/` | Customer portal pages and logic |
| `admin_mode/` | Admin dashboard and management |
| `agent_mode/` | Delivery agent interface |
| `functions/` | Reusable PHP helper functions |
| `includes/` | Shared components (DB, headers, footers) |
| `images/` | Product images and assets |
| `PHPMailer/` | Email sending library |

### Key Files

| File | Purpose |
|------|---------|
| `start.php` | Landing page with role selection |
| `quickcart.sql` | Database schema and sample data |
| `style.css` | Global styling |
| `common_function.php` | Core business logic and utilities |
| `connect.php` | Database connection |

---

## 🚀 Usage Guide

### For Customers

1. **Register/Login**
   - Navigate to `customer_mode/customer_login.php`
   - Click "Register" to create an account
   - Login with your credentials

2. **Browse Products**
   - View all products on home page
   - Filter by category
   - Search for specific items
   - Sort by price (low to high / high to low)

3. **Shopping**
   - Click "Add to Cart" on products
   - Proceed to checkout
   - Review order summary
   - Complete payment from wallet

4. **Wallet Management**
   - Go to profile → Wallet
   - Add funds with OTP verification
   - View balance and transaction history

5. **Order Tracking**
   - View all orders in "My Orders"
   - Track delivery status
   - Rate product and delivery agent once delivered

### For Delivery Agents

1. **Login**
   - Navigate to `agent_mode/delivery_login.php`
   - Login with agent credentials

2. **Accept Orders**
   - View assigned orders in dashboard
   - Check order details and delivery location
   - Mark as "Out for Delivery"

3. **Deliver & Collect**
   - Navigate to delivery address
   - Collect payment from customer
   - Mark order as "Delivered"

4. **Earnings**
   - View commission earned per delivery
   - Check total earnings
   - Request withdrawal to UPI

### For Administrators

1. **Login**
   - Navigate to `admin_mode/admin_login.php`
   - Login with admin credentials

2. **Manage Orders**
   - View pending orders in dashboard
   - Assign delivery agents
   - Track order status

3. **Manage Products**
   - Add new products with pricing
   - Update inventory levels
   - Organize into categories

4. **Generate Reports**
   - View sales metrics
   - Agent performance statistics
   - Payment records

---

## 🗄️ Database Schema

### Core Tables

```
📊 CUSTOMERS
├── customerID (PK)
├── first_name, last_name
├── email (UNIQUE)
├── phone_no (UNIQUE)
├── password (hashed)
├── address (street, city, state, pincode)
├── dob, age (derived)
└── gender

📊 DELIVERY_AGENTS
├── agentID (PK)
├── first_name, last_name
├── email (UNIQUE)
├── phone_no (UNIQUE)
├── availabilityStatus
├── password (hashed)
└── age (derived from DOB)

📊 PRODUCTS
├── productID (PK)
├── name, description
├── price, stock
├── brand, qty_bought
├── prod_image
└── categoryID (FK)

📊 ORDERS
├── orderID (PK)
├── status (Confirmed/Packed/Delivered)
├── total_price
├── location, time
├── customerID (FK)
├── agentID (FK)
└── agentPayment

📊 WALLET (Weak Entity)
├── customerID (FK, PK)
├── balance, rewardPoints
└── upiID

📊 REVIEWS
├── ProductReview (product ratings)
├── DeliveryReview (agent ratings)
├── rating (1-5 stars)
└── comment, tip
```

### Relationships

```
Customer ──1:N──→ Order ←──N:1── Delivery Agent
   │                                    │
   │                                    │
   └───N:1───→ Wallet            Delivery_Agent_Wallet
   
Product ←──N:M──→ Order (via OrderConsistsProduct)
   │
   └──N:1──→ Category
```

---

## 🔐 Security Implementation

### 1. **SQL Injection Prevention**
All database queries use **MySQLi Prepared Statements**:

```php
$stmt = $con->prepare("SELECT * FROM customer WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
```

### 2. **OTP Verification**
- Wallet top-ups require OTP verification
- OTP sent via email before transaction
- Prevents unauthorized transactions

### 3. **Session Management**
- Session data stored securely on server
- Session timeout for inactive users
- Proper session destruction on logout

### 4. **Password Security**
- Passwords hashed using PHP's built-in functions
- Never stored in plain text
- Reset tokens with expiration

### 5. **Input Validation**
- All user inputs sanitized with `htmlspecialchars()`
- Email format validation
- Phone number format validation

### 6. **Access Control**
- Role-based access control (RBAC)
- Different portals for different user types
- Admin-only operations protected

### 7. **HTTPS Recommendation**
For production deployment, enable SSL/TLS certificates to encrypt all data in transit.

---

## 📡 API Endpoints

### Customer Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/customer_mode/customer_login.php` | Customer login |
| POST | `/customer_mode/customer_registration.php` | New customer registration |
| GET | `/customer_mode/index.php?customer_id={id}` | View products & cart |
| GET | `/customer_mode/index.php?add_to_cart={id}` | Add product to cart |
| GET | `/customer_mode/checkout.php?customer_id={id}` | Proceed to checkout |
| POST | `/customer_mode/place_order.php` | Place new order |
| GET | `/customer_mode/top_up.php?customer_id={id}` | Wallet top-up |
| POST | `/customer_mode/verify_otp.php` | Verify OTP for transaction |

### Delivery Agent Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/agent_mode/delivery_login.php` | Agent login |
| GET | `/agent_mode/index.php?agent_id={id}` | Agent dashboard |
| POST | `/agent_mode/index.php?deliver_order` | Mark order as delivered |

### Admin Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/admin_mode/admin_login.php` | Admin login |
| GET | `/admin_mode/index.php?admin_id={id}` | Admin dashboard |
| POST | `/admin_mode/index.php?dispatch_order` | Assign delivery agent |

---

## 🎯 Default Test Credentials

### Customer
- **Email**: `jyoti@quickcart.com`
- **Password**: `Jyoti@123$`

### Admin
- **Email**: `admin@quickcart.com`
- **Password**: `aarzoo@008`

### Delivery Agent
- **Email**: `rahul.kumar@delivery.com`
- **Password**: `Rk@123#`

> ⚠️ **Security Warning**: Change all default credentials immediately after installation in a production environment!

---

## 🚀 Performance Optimization

### Database Optimization
- Indexed foreign keys for faster queries
- Optimized joins in product display
- Efficient pagination (ready for implementation)

### Frontend Optimization
- Bootstrap CSS for responsive design
- Lazy loading for product images
- Efficient JavaScript (minimal dependencies)

### Server Optimization
- Connection pooling support
- Query caching ready
- Static file compression recommended

---

## 🐛 Known Limitations & Future Enhancements

### Current Limitations
- Single server deployment (no clustering)
- Basic email notifications (PHPMailer library included)
- Manual transaction status tracking

### Planned Enhancements
- [ ] Payment gateway integration (Stripe/PayPal)
- [ ] Real-time notifications (WebSockets)
- [ ] Mobile app (React Native)
- [ ] Advanced analytics dashboard
- [ ] Multi-language support
- [ ] API versioning for mobile apps
- [ ] Inventory forecasting
- [ ] Customer loyalty program
- [ ] Refund management system
- [ ] Two-factor authentication (2FA)

---

## 🤝 Contributing

We welcome contributions! Here's how you can help:

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/AmazingFeature`)
3. **Commit** your changes (`git commit -m 'Add some AmazingFeature'`)
4. **Push** to the branch (`git push origin feature/AmazingFeature`)
5. **Open** a Pull Request

### Code Standards
- Follow PSR-12 PHP coding standards
- Add comments for complex logic
- Ensure SQL queries use prepared statements
- Test all user flows before submitting PR

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Riaz Infinity**
- GitHub: [@riazinfinity](https://github.com/riazinfinity)
- Project: [QuickCart-Nexus](https://github.com/riazinfinity/QuickCart-Nexus)

---

## 📞 Support & Contact

For issues, questions, or suggestions:

1. **GitHub Issues**: [Report a bug](https://github.com/riazinfinity/QuickCart-Nexus/issues)
2. **Documentation**: Check the [wiki](https://github.com/riazinfinity/QuickCart-Nexus/wiki)
3. **Email**: [Contact the developer](mailto:riaz@quickcart.com)

---

## 🙏 Acknowledgments

- **Bootstrap** for responsive UI framework
- **Font Awesome** for icons
- **MySQLi** for secure database operations
- **PHPMailer** for email functionality
- **Open Source Community** for inspiration and tools

---

## 📊 Project Statistics

- **Language**: PHP (99.8%)
- **Database**: MySQL
- **Lines of Code**: 5000+
- **Database Tables**: 13+
- **User Roles**: 3 (Customer, Agent, Admin)
- **Features**: 40+

---

<div align="center">

### ⭐ If you find this project helpful, please consider giving it a star!

[⬆ Back to top](#quickcart-nexus)

</div>
