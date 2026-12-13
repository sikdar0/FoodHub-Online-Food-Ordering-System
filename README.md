# FoodHub – Online Food Ordering System

## Academic Information

- **University:** Daffodil International University
- **Department:** Computer Science and Engineering (CSE)
- **Course Title:** Web Engineering
- **Course Code:** CSE415
- **Submitted To:** Md Zafor Iqbal
- **Project Type:** Academic Group Project

## Group Members

| SL | Student Name | Student ID |
|---|---|---|
| 01 | Bushra Sikdar | 191-15-12955 |
| 02 | Songeeta Paul | 211-15-3998 |
| 03 | Habibur Rahman Habib | 213-15-4487 |
| 04 | MD. Shahriar Hossain | 213-15-4401 |

## Project Overview

FoodHub is a dynamic web-based online food ordering system developed for the Web Engineering course at Daffodil International University.

The system allows customers to browse food items, search and filter menus, manage shopping carts, place orders, track order status, and generate printable invoices.

The admin panel enables administrators to manage food items, update customer orders, monitor sales, and generate revenue reports.

## Project Objectives

- Develop a user-friendly online food ordering platform.
- Automate food ordering and management operations.
- Implement secure user authentication and authorization.
- Integrate frontend, backend, and relational database technologies.
- Provide order tracking, invoice generation, and sales analytics.

## Customer Features

- Responsive homepage
- User registration and login
- Food menu browsing
- Food search and category filtering
- Shopping cart management
- Automatic price calculation
- Checkout system
- Cash on Delivery
- Order history
- Visual order tracking
- Customer profile management
- Printable invoice
- Invoice PDF export

## Admin Features

- Admin authentication
- Admin dashboard
- Add, edit, and delete food items
- Direct food image upload
- Food category management
- Customer order management
- Order status updates
- Sales reports and analytics
- Best-selling food analysis
- Revenue calculation

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Website structure |
| CSS | Responsive design and styling |
| JavaScript | Image preview and printing |
| PHP | Backend development |
| MySQL / MariaDB | Database management |
| Apache | Web server |
| XAMPP | Local development environment |
| Visual Studio Code | Code editor |
| GitHub | Source code management |

## Security Features

- Password hashing
- Prepared SQL statements
- Session-based authentication
- Role-based access control
- CSRF protection
- Input validation
- Image upload validation
- Database transactions
- User-specific order and invoice access

## Database Design

The system uses a relational database named `foodhub`.

The database contains four primary tables:

| Table Name | Description |
|---|---|
| users | Stores customer and administrator information |
| foods | Stores food items, prices, categories, and images |
| orders | Stores customer orders, addresses, and order status |
| order_items | Stores individual food items within each order |

## Project Structure

```text
foodhub/
├── admin/
│   ├── add_food.php
│   ├── dashboard.php
│   ├── delete_food.php
│   ├── edit_food.php
│   ├── orders.php
│   ├── reports.php
│   └── upload.php
├── images/
├── cart.php
├── checkout.php
├── db.php
├── header.php
├── index.php
├── invoice.php
├── login.php
├── logout.php
├── orders.php
├── profile.php
├── register.php
├── tracking.php
├── style.css
├── foodhub.sql
└── README.md
```

## Installation and Setup

1. Install XAMPP on your computer.
2. Download or clone this GitHub repository.
3. Open the XAMPP installation folder.
4. Place the project folder inside the htdocs folder.
5. Rename the project folder to `foodhub`.
6. Open the XAMPP Control Panel.
7. Start Apache and MySQL.
8. Import the `foodhub.sql` file using phpMyAdmin or the MySQL command-line interface.
9. Open the following address in your browser:

```text
http://localhost/foodhub/
```

10. Register a new customer account and start using the system.

## Admin Account Setup

Register a new account through the registration page.

Select the foodhub database in MySQL and execute the following SQL command using the registered email address:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'your-email@example.com';
```

Log in using the newly created admin account to access the admin dashboard.

## Order Workflow

1. Customer registration and login
2. Browse and select food items
3. Add food items to the shopping cart
4. Confirm quantity and total price
5. Complete checkout
6. Place order using Cash on Delivery
7. Admin receives and processes the order
8. Customer tracks the order status
9. Order delivery
10. Invoice generation

## Future Enhancements

- Online payment gateway integration
- Real-time delivery location tracking
- Email and SMS notifications
- Food reviews and ratings
- Discount and coupon management
- Multiple restaurant support
- Mobile application development

## Conclusion

FoodHub demonstrates the practical implementation of a database-driven web application using modern web engineering concepts. The project integrates frontend design, backend development, relational database management, authentication, order processing, and sales analytics within a single platform.

---

**Developed by the FoodHub Project Team**

Department of Computer Science and Engineering

Daffodil International University

Course: Web Engineering (CSE415)

Submitted to: Md Zafor Iqbal