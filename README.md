# ✈️ SkyHigh Airlines – Airline Management System

A web-based Airline Management System developed using **Core PHP, MySQL, HTML, CSS, and JavaScript**. The application provides functionality to manage flights, passengers, ticket bookings, and booking cancellations through a simple web interface.

🌐 **Live Demo:** [SkyHigh Airlines](https://skyhigh-airlines.freedev.app)

## 📌 Project Overview

SkyHigh Airlines is a PHP and MySQL-based web application designed to simplify basic airline management operations. It provides an interface for managing passenger information, viewing available flights, and handling ticket bookings.

## ✨ Features

- **Flight Management:** View available flights and their details.
- **Passenger Management:** Add and manage passenger information.
- **Ticket Booking:** Book tickets for available flights.
- **Booking Management:** View existing bookings.
- **Booking Cancellation:** Cancel existing reservations.
- **Database Integration:** Store and retrieve application data using MySQL.
- **Responsive Interface:** User-friendly layout for different screen sizes.

## 🛠️ Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Page structure |
| CSS3 | Styling and responsive layout |
| JavaScript | Client-side functionality |
| PHP | Backend development |
| MySQL | Database management |
| XAMPP | Local development environment |
| InfinityFree | Free PHP hosting |
| Git & GitHub | Version control |

## 📂 Project Structure

```text
Airline-Management-System/
│
├── css/
│   └── style.css
│
├── index.php
├── db.php
├── header.php
├── footer.php
├── addPassenger.php
├── passengers.php
├── showFlights.php
├── bookTicket.php
├── showBookings.php
├── cancel.php
│
└── image assets
```

*The structure above highlights the main application files; additional assets and PHP files may also be present.*

## ⚙️ Run Locally

### Prerequisites

- XAMPP
- PHP
- MySQL
- Web browser

### Installation

1. Clone the repository:

```bash
git clone https://github.com/codewithaavej981/Airline-Management-System.git
```

2. Move the project folder into XAMPP's `htdocs` directory.

3. Start Apache and MySQL from XAMPP Control Panel.

4. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

5. Create a MySQL database named:

```text
airline_db
```

6. Import your database SQL backup into the database.

7. Configure `db.php` with your local database credentials:

```php
<?php
$conn = new mysqli("localhost", "root", "", "airline_db");

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
```

8. Open the project:

```text
http://localhost/Airline-Management-System/
```

## 🌐 Deployment

The application is deployed using InfinityFree free PHP hosting.

**Live Website:** https://skyhigh-airlines.freedev.app

## 🔒 Security Notes

- Never commit database passwords or production credentials.
- Keep database backups private.
- Do not upload real passenger information to a public repository.
- Configure production database credentials separately from local development credentials.

## 👨‍💻 Developer

**Aavej Pirjade**

Computer Engineering Student | Web Development Enthusiast

GitHub: [@codewithaavej981](https://github.com/codewithaavej981)

## 📄 License

This project is available for educational and learning purposes. Add an explicit open-source license before granting others permission to reuse or redistribute the code.
