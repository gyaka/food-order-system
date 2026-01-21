# Food Order System

A complete web-based food ordering system built with PHP and MySQL, designed for restaurants to manage orders, menu items, and table service.

## Features

### Customer Features
- 🍽️ Browse menu items with images and descriptions
- 🛒 Add items to cart with customizable options
  - Select quantity
  - Choose order type (Eat Here / Take Away)
  - Add extras (Extra Cheese, Bacon, Fries)
  - Add special instructions/comments
- 📋 Review cart before placing order
- ✅ Confirm and submit orders
- 🪑 QR code table selection support

### Admin Features
- 👨‍💼 Admin authentication system
- 📝 Add, edit, and manage menu items
- 🖼️ Upload menu item images
- 🏷️ Categorize items with tags
- 📊 View and manage orders
- ✅ Mark orders as completed

### Counter/Kitchen Features
- 🧾 View incoming orders
- 📦 Process payments
- 🔄 Track order status
- 📍 Table-based order management

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **QR Code**: PHP QR Code library
- **Server**: XAMPP (Apache + MySQL)

## Installation

### Prerequisites
- XAMPP or similar (Apache + MySQL + PHP)
- Web browser
- Git (for version control)

### Setup Steps

1. **Clone or download the repository**
   ```bash
   git clone https://github.com/gyaka/food-order-system.git
   cd food-order-system
   ```

2. **Place in XAMPP directory**
   - Copy the project folder to `C:\xampp\htdocs\`

3. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create a new database named `food_order_system`
   - Import the database schema (if provided) or create tables manually

4. **Database Schema**
   
   **Tables Required:**
   
   - `menu_items` - Stores menu items
   - `orders` - Stores order records with columns:
     - id, user_id, item_name, quantity, price, addons, comment, total_price, status, order_type, created_at, table_id, updated_at
   - `tables` - Stores restaurant tables
   - `users` - Stores user accounts
   - `counter` - Stores counter/payment information

5. **Configure Database Connection**
   - Edit `food_database.php`:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "YOUR_PASSWORD";
   $dbname = "food_order_system";
   ```

6. **Start XAMPP**
   - Start Apache and MySQL services

7. **Access the Application**
   - Customer Menu: `http://localhost/food%20order%20system/menu.php`
   - Admin Login: `http://localhost/food%20order%20system/admin_login.php`
   - Select Table: `http://localhost/food%20order%20system/select_table.php`

## File Structure

```
food-order-system/
├── admin_login.php          # Admin login page
├── admin_register.php       # Admin registration
├── admin.php                # Admin dashboard
├── menu.php                 # Customer menu page
├── send_order.php           # Order confirmation page
├── order.php                # Order details view
├── counter.php              # Counter/payment interface
├── completed_orders.php     # View completed orders
├── process_payment.php      # Payment processing
├── select_table.php         # Table selection
├── create_table.php         # Create new tables
├── login.php                # User login
├── register.php             # User registration
├── logout.php               # Logout handler
├── review.php               # Order review page
├── food_database.php        # Database connection
├── phpqrcode/               # QR code library
├── uploads/                 # Menu item images
├── qr_codes/                # Generated QR codes
└── README.md                # This file
```

## Usage

### For Customers

1. **Select Table**
   - Scan QR code on table OR
   - Visit select_table.php and choose a table

2. **Browse Menu**
   - View available menu items with prices and descriptions

3. **Add to Cart**
   - Select quantity
   - Choose "Eat Here" or "Take Away"
   - Add any extras (optional)
   - Add special instructions (optional)
   - Click "Add to Cart"

4. **Review Cart**
   - Check your cart at the bottom of the menu page
   - Review items, quantities, and total price

5. **Confirm Order**
   - Click "Confirm Order" button
   - Review final order details
   - Click "Send Order" to submit

### For Admins

1. **Login**
   - Navigate to admin_login.php
   - Enter admin credentials

2. **Manage Menu**
   - Add new menu items with images
   - Set prices and descriptions
   - Categorize items with tags

3. **View Orders**
   - Monitor incoming orders
   - Track order status
   - Mark orders as completed

## Database Configuration

The system requires the following database configuration in `food_database.php`:

```php
$servername = "localhost";
$username = "root";
$password = "123456";  // Change this
$dbname = "food_order_system";
$conn = new mysqli($servername, $username, $password, $dbname, 3306);
```

## Session Management

The system uses PHP sessions to manage:
- User authentication (`$_SESSION['user_id']`, `$_SESSION['user_role']`)
- Shopping cart (`$_SESSION['cart']`)
- Table selection (`$_SESSION['table_id']`, `$_SESSION['table_name']`)

## Security Features

- Input sanitization using `htmlspecialchars()`
- Prepared statements for SQL queries
- Session-based authentication
- Admin role verification

## Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For issues, questions, or contributions, please open an issue on GitHub.

## Author

**gyaka**
- GitHub: [@gyaka](https://github.com/gyaka)

## Acknowledgments

- Bootstrap 5 for UI components
- PHP QR Code library for QR code generation
- XAMPP for local development environment

---

**Note**: This is a development project. For production use, please implement additional security measures, input validation, and error handling.
