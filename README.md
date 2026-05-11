# Swarna Hastha – Ayurveda Management System

A web-based inventory and order management system built for **Swarna Hastha Ayurveda**, developed as a group academic project for the *Developing Quality Systems I* (CIS4005) module at Cardiff Metropolitan University (ICBT Campus), 2023/24.

## Features

- **Dashboard** – Overview of total products, low stock alerts, total orders, and revenue
- **Brand Management** – Add, edit, and manage medicine brands; bulk import via Excel
- **Category Management** – Organise products into categories
- **Product Management** – Full CRUD with photo upload, stock tracking, and pricing
- **Order Management** – Create and manage customer orders with payment tracking
- **Report Generation** – Generate order reports by date range
- **User Management** – Admin can add/edit/delete users and manage credentials

## Tech Stack

| Layer     | Technology                          |
|-----------|-------------------------------------|
| Backend   | PHP (procedural)                    |
| Database  | MySQL                               |
| Frontend  | HTML, Bootstrap 3, jQuery, DataTables |
| Excel I/O | PHPExcel library                    |

## Getting Started

### Requirements
- PHP 7.x
- MySQL 5.7+
- A local server like XAMPP or WAMP

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/YOUR_USERNAME/swarna-hastha-system.git
   ```

2. Place the project folder inside your server's web root (e.g. `htdocs/` for XAMPP).

3. Import the database:
   - Open phpMyAdmin and create a database named `store`
   - Import `database/store.sql`

4. Configure the database connection:
   ```bash
   cp php_action/db_connect.example.php php_action/db_connect.php
   ```
   Then edit `php_action/db_connect.php` and fill in your own `$localhost`, `$username`, `$password`, and `$store_url`.

5. Visit `http://localhost/swarna-hastha-system/` in your browser.

## Project Structure

```
swarna-hastha-system/
├── assests/             # CSS, JS libraries (Bootstrap, jQuery, Font Awesome, DataTables)
├── custom/              # Project-specific CSS and JS
├── database/            # SQL schema (store.sql)
├── includes/            # Shared header and footer partials
├── libraries/           # PHPExcel library for Excel import/export
├── php_action/          # Backend PHP action files (CRUD operations)
│   ├── db_connect.example.php   # Template – copy and fill in your credentials
│   └── ...
├── dashboard.php
├── brand.php
├── categories.php
├── product.php
├── orders.php
├── report.php
├── importbrand.php
├── setting.php
├── user.php
└── index.php            # Login page
```

## Known Limitations

This was an academic prototype. For production use, the following should be addressed:

- SQL queries should use **prepared statements** (current code is vulnerable to SQL injection)
- Passwords are hashed with **MD5** — replace with `password_hash()` / `password_verify()`
- Minor typo in asset folder name: `assests/` (should be `assets/`)

## Group

Cardiff Metropolitan University – BSc (Hons) Software Engineering / Business Information Systems  
Batch 06 | Study Period 2023/24
