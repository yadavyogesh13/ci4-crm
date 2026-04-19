# Mini CRM Module - CodeIgniter 4

A simple yet powerful CRM module to manage Customers and their Orders.

## Features
- **Customer Management**: Add, Edit, List with DataTables.
- **Order Management**: Add Orders linked to customers, List with AJAX filtering.
- **Deep Linking**: View specific customer orders directly from the customer list.
- **Filtering**: Filter orders by Customer, Date Range, and Status.
- **Dashboard**: Real-time stats for Customers, Orders, and Total Revenue.
- **Validation**: Server-side validation with custom messages and duplicate order prevention.
- **Premium UI**: Dark-themed sidebar, responsive layout, and clean aesthetics using Bootstrap 5.

## Prerequisites
- PHP 8.2+
- MySQL/MariaDB
- Composer

## Setup Instructions

1. **Clone/Extract**: Extract the source code into your web server directory.
2. **Database**:
   - Create a database named `crm_db`.
   - Import the `database.sql` file located in the root directory.
3. **Environment Configuration**:
   - Open `.env` and configure your database credentials:
     ```env
     database.default.hostname = localhost
     database.default.database = crm_db
     database.default.username = your_username
     database.default.password = your_password
     ```
4. **Install Dependencies**:
   ```bash
   composer install
   ```
5. **Run the Application**:
   - Start the CI4 development server:
     ```bash
     php spark serve
     ```
   - Visit `http://localhost:8080` in your browser.

## Technical Details
- **MVC Architecture**: Follows strict CodeIgniter 4 standards.
- **Query Builder**: All database interactions use CI4's Query Builder.
- **AJAX**: Order filtering is implemented via AJAX for a smooth experience.
- **Reusable Layouts**: Uses CI4 View Layouts for consistent design.
