# Albaha Tourism Platform

A responsive Arabic tourism website for discovering destinations and attractions in the Al-Baha region of Saudi Arabia.

## Features

- Tourist pages for forests, villages, farms, hotels, cafés, chalets, producing families, popular markets, and tourist trails
- Responsive RTL interface
- Visitor comments grouped by tourism category
- PHP admin login and dashboard
- MySQL database integration

## Project Structure

```text
.
├── index.html                 # Main landing page
├── *.html                     # Tourism category pages
├── dashboard.php              # Admin comment dashboard
├── login.php                  # Admin login
├── assets/
│   ├── css/                   # Stylesheets
│   ├── images/                # Website images
│   └── js/                    # JavaScript and jQuery
├── includes/
│   ├── config.php             # PDO database connection
│   ├── submit.php             # Submit visitor comments
│   ├── fetch.php              # Fetch comments
│   └── logout.php             # End the admin session
└── database/
    └── tourist_platform.sql   # Database schema and seed data
```

## Requirements

- XAMPP or another Apache server
- PHP 8 or later
- MySQL or MariaDB
- A modern web browser

## Installation

1. Copy or move the project folder to the XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Create a database named `tourist_platform`.
5. Import `database/tourist_platform.sql`.
6. Open the project in a browser:

   ```text
   http://localhost/Albaha-Tourism-Platform/
   ```

## Database Configuration

The default connection settings are in `includes/config.php`:

```php
$dsn = 'mysql:host=localhost;dbname=tourist_platform';
$user = 'root';
$pass = '';
```

Update these values if your MySQL credentials differ.

## Admin Login

The SQL seed file creates the following account:

- Username: `admin`
- Password: `admin`

For a production deployment, change the seeded credentials and replace the SHA-1 password handling with a modern password-hashing method such as `password_hash()` and `password_verify()`.

## Main Pages

- `/index.html` — Home page
- `/forest.html` — Forests and parks
- `/villages.html` — Heritage villages
- `/farmer.html` — Farms
- `/hotels.html` — Hotels
- `/cofee.html` — Cafés
- `/chalets.html` — Chalets
- `/proFamilies.html` — Productive families
- `/popularMarkets.html` — Popular markets
- `/TouristTrails.html` — Tourist trails
- `/login.php` — Admin login
- `/dashboard.php` — Admin dashboard

## License

No license has been specified for this project.