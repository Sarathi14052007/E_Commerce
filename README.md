# Heritage Footwear — Vintage Shoe E-Commerce

A simple vintage-style shoe store built with HTML, CSS, JavaScript, jQuery, PHP, and SQLite.

## Requirements

- PHP 8.0+ with SQLite extension
- A web server (PHP built-in server works for development)

## Quick Start

```bash
# Generate product images
php generate_images.php

# Start the development server
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

The SQLite database (`data/shoes.db`) is created automatically on first visit with 12 vintage shoe products pre-loaded.

## Features

- Home page with hero section and featured collection
- Product catalogue with search, category, and era filters
- Product detail pages with quantity selector
- Session-based shopping cart (AJAX via jQuery)
- Checkout with order storage in SQLite

## Project Structure

```
├── index.php          Home page
├── products.php       Product listing
├── product.php        Product detail
├── cart.php           Shopping cart
├── checkout.php       Checkout & orders
├── api/cart.php       Cart API (add/update/remove)
├── includes/          PHP config, DB, cart, layout
├── assets/css/        Stylesheet
├── assets/js/         jQuery interactions
├── assets/images/     Product images (SVG)
└── data/              SQLite database
```
