# Supermarket Management System

A simple web-based mini project built with PHP, MySQL, HTML and CSS. It lets you record customers and products and calculate bill totals.

## Features

- **Customer management:** add customers and view them in a table
- **Product management:** add products with price and quantity, and view the list
- **Billing:** calculate a total from price and quantity
- **Simple interface:** shared stylesheet across all pages

## Tech Stack

- **Frontend:** HTML, CSS
- **Backend:** PHP (mysqli)
- **Database:** MySQL

## Project Structure

```
├── index.php       # Home page
├── customers.php   # Add and list customers
├── products.php    # Add and list products
├── billing.php     # Bill calculator
├── about.php       # About the project
├── db.php          # Database connection
└── style.css       # Styling
```

## Getting Started

1. Install [XAMPP](https://www.apachefriends.org/) or a similar PHP and MySQL stack.
2. Clone this repository into the `htdocs` folder.
3. Start Apache and MySQL.
4. Create the database by running this SQL in phpMyAdmin:

```sql
CREATE DATABASE supermarket;
USE supermarket;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL
);
```

5. Check the database credentials in `db.php`.
6. Open `http://localhost/<folder-name>/index.php` in your browser.

## Future Improvements

- Use prepared statements and validate input
- Escape output to prevent cross-site scripting
- Link billing to products and update stock automatically
- Save bills and add printable invoices
- Add edit, delete, search and user login
