# PERIPHERAL

A responsive, server-rendered computer accessories catalog for WEBPROG / IT251, Finals Activity 7: PHP Foundation.

**Author:** Railee Lime A. Policarpio

## Features

- Six sample products from a multidimensional associative array
- PHP-generated product cards with `foreach`
- Conditional availability badges for out of stock, low stock and in stock
- Peso prices formatted with `number_format()`
- Inventory summary calculated from product data
- Shared header and footer loaded using `require`, with an automatic server year
- Responsive custom CSS, without a database, JavaScript or an external stylesheet dependency

## Run locally

PHP 8 is recommended. From the repository directory, use PHP's development server:

```cmd
php -S localhost:8000
```

If PHP is installed through XAMPP but not on your Windows PATH:

```cmd
C:\xampp\php\php.exe -S localhost:8000
```

Open [http://localhost:8000/](http://localhost:8000/). Press Ctrl+C in the terminal to stop the development server.

Alternatively, copy the project folder into XAMPP's `htdocs`, start Apache and open its folder under `http://localhost/`.

GitHub hosts this repository's source code; the page requires a PHP server to execute.

## Project structure

```text
peripheral-php-catalog/
├── index.php
├── partials/
│   ├── header.php
│   └── footer.php
├── assets/
│   └── css/
│       └── style.css
├── .gitignore
└── README.md
```

## Verification checklist

- Six cards; 35 total stock units.
- Out of Stock: 0 units; Low Stock: 1–5 units; In Stock: 6 or more units.
- Correctly formatted prices, including the peso symbol and two decimal places.
- Current year appears in the footer.
- Desktop and mobile layouts remain readable.
- Chrome View Page Source (Ctrl+U) shows generated HTML rather than raw PHP.

The catalog data is illustrative for coursework and does not represent a live inventory.
