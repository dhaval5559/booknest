# BookNest – Online Book Store

## 1. Project Overview

**BookNest** is a web-based Online Book Store developed to make book browsing and purchasing easier for users. It provides a platform where users can explore available books, search for books, add books to their shopping cart, place orders, and submit feedback.

The system also provides an Admin Panel to manage books, monitor orders, and view registered users.

This project is developed using PHP and MySQL with a simple and user-friendly interface.

## 2. Project Objectives

- To develop an online platform for browsing and purchasing books.
- To provide easy book searching and category filtering.
- To allow users to register and log in securely.
- To manage shopping cart and customer orders.
- To provide an administrative panel for managing bookstore activities.
- To maintain book, user, order, and feedback information in a database.

## 3. Technologies Used

### Frontend
- HTML5 – Website structure.
- CSS3 – Website design and styling.
- JavaScript – Client-side interactions.

### Backend
- PHP – Server-side programming and application logic.
- MySQL – Database management.

### Development Tools
- Visual Studio Code – Code editor.
- XAMPP – Local development server.
- Apache – Web server.
- phpMyAdmin – Database management.
- Web Browser – Website testing.

## 4. Main Features

### User Module
- User registration.
- User login and logout.
- Browse available books.
- Search books by title or author.
- Filter books by category.
- View book details.
- Add books to shopping cart.
- Checkout and select payment method.
- View order history.
- Submit feedback.
- View About Us information.

### Admin Module
- Admin login.
- Admin dashboard.
- Add new books.
- Edit existing book details.
- View and manage books.
- Manage customer orders.
- Update order status.
- View registered users.
- View total registered users.
- Monitor bookstore activities.

### Shopping Cart and Order Management
- Add books to cart.
- Manage cart items.
- Calculate order total.
- Place customer orders.
- Select available payment methods.
- Track order status through the order information page.

## 5. Software Requirements

### Frontend Requirements
- HTML5
- CSS3
- JavaScript
- Modern Web Browser

### Backend Requirements
- PHP 8.2 or compatible version
- MySQL Database
- Apache Web Server
- XAMPP Server
- phpMyAdmin

### Hardware Requirements
- Computer or Laptop
- Minimum 4 GB RAM
- Minimum 500 MB free storage
- Keyboard and Mouse

## 6. Database Information

**Database Name:** `bookstore`

The project uses MySQL to store and manage application data.

Main database tables include:

| Table Name | Purpose |
|---|---|
| users | Stores user and admin information. |
| books | Stores book details, author, price, stock and image. |
| categories | Stores book categories. |
| cart | Stores shopping cart information. |
| orders | Stores customer order details. |
| order_items | Stores individual books included in orders. |
| feedback | Stores customer feedback. |

## 7. Project Directory Structure

```text
BookNest/
│
├── index.php
├── books.php
├── book-details.php
├── about.php
├── cart.php
├── checkout.php
├── orders.php
├── feedback.php
├── login.php
├── register.php
├── logout.php
│
├── config/
│   └── database.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── admin/
│   ├── index.php
│   ├── dashboard.php
│   ├── books.php
│   ├── add-book.php
│   ├── edit-book.php
│   └── orders.php
│
├── css/
│   └── style.css
│
├── uploads/
│   └── books/
│
├── database.sql
└── README.md
```

*Note: Directory structure may vary according to the final project files.*

## 8. Installation and Setup

Follow these steps to run BookNest on your local computer.

### Step 1: Install XAMPP

Download and install XAMPP on your computer.

### Step 2: Copy Project Folder

Copy the BookNest project folder into:

```text
C:\xampp\htdocs\
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Create Database

1. Open your browser.
2. Visit `http://localhost/phpmyadmin`
3. Create a database named `bookstore`.
4. Import the provided `database.sql` file if setting up a fresh database.

**Important:** If the database already contains project tables and data, do not import duplicate table definitions or drop existing tables.

### Step 5: Configure Database

Open `config/database.php` and configure the database connection:

```php
<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "bookstore";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
```

### Step 6: Run the Project

Open your browser and visit:

```text
http://localhost/BookNest/
```

If your project folder is named `BookNest1`, use:

```text
http://localhost/BookNest1/
```

## 9. Admin Panel

The Admin Panel provides access to administrative features.

Admin login URL:

```text
http://localhost/BookNest/admin/index.php
```

The administrator can manage books, update order statuses, and view registered users.

**Note:** Admin login credentials depend on the account configured in the project's database.

## 10. Security Features

- Password hashing for user passwords.
- Login authentication.
- Role-based access for admin and normal users.
- Session-based login management.
- Database connection validation.
- Input validation in forms.

## 11. Limitations

- The project requires a local server or suitable web hosting.
- Online payment gateway integration is not included.
- Real-time delivery tracking is not available.
- Automatic email and SMS notifications are not included.
- Advanced sales analytics are limited.
- Book availability depends on database stock information.

## 12. Future Scope

- Integration of online payment gateways.
- Real-time order tracking.
- Wishlist functionality.
- Book ratings and reviews.
- Email and SMS notifications.
- Advanced book recommendation system.
- Improved admin reports and analytics.
- Cloud hosting and deployment.
- Enhanced mobile-responsive interface.

## 13. Conclusion

BookNest is an Online Book Store developed using PHP, MySQL, HTML, CSS, and JavaScript. It provides essential features for users to browse books, manage shopping carts, place orders, and submit feedback.

The Admin Panel helps administrators manage books, customer orders, and registered users.

This project demonstrates the practical implementation of web development concepts, database connectivity, user authentication, session management, and CRUD operations.

---

**Project Name:** BookNest – Online Book Store  
**Project Type:** Web-Based Application  
**Frontend:** HTML, CSS, JavaScript  
**Backend:** PHP  
**Database:** MySQL  
**Development Environment:** XAMPP and Visual Studio Code
