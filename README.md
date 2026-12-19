# Aurum Fine Jewelry — E-Commerce Web Application

A full-stack luxury jewelry store website built with **HTML, CSS, JavaScript, PHP (PDO), and MySQL**, designed to run locally on **XAMPP** (Ubuntu/Linux).

## Features

### Pages
- **Home (`index.php`)** — Auto-advancing JavaScript hero image slider, store introduction, call-to-action to the shop, and 4 featured products loaded dynamically from MySQL.
- **About Us (`about.php`)** — Brand story, mission and vision statements, and a 6-member team showcase (photo, name, and role).
- **Shop (`shop.php`)** — Product grid with 12+ seeded items, live category filtering, real-time search box, `localStorage` shopping cart with quantity controls and total calculation, and a checkout form (restricted to logged-in users with server-side stock validation).
- **Gallery & Events (`gallery.php`)** — 6+ exhibitions and stories pulled from MySQL with an interactive JavaScript lightbox detail modal.
- **Contact Us (`contact.php`)** — Contact form (`name`, `email`, `phone`, `subject`, `message`) with JS and PHP validation, embedded Google Map, boutique address, and opening hours.

### Accounts, Security & Admin
- **User Authentication (`register.php`, `login.php`, `logout.php`)** — PHP session-based registration and login using `password_hash()` and `password_verify()`, with role-based access (`customer` / `admin`).
- **Admin Dashboard (`admin.php`)** — Password-protected panel to add, edit, and delete products (supports image uploads to `uploads/` or external URLs), view customer orders with itemized breakdowns and update order statuses, and read submitted contact messages.
- **Validation & Feedback** — Client-side JavaScript form validation and server-side PHP validation with flash success/error alerts after every form submission.

## Tech Stack
- **Frontend:** HTML5, CSS3 (Luxury Editorial theme using *Cormorant Garamond* & *Montserrat*), Vanilla JavaScript
- **Backend:** PHP 8+ (PDO with prepared statements, sessions)
- **Database:** MySQL / MariaDB
- **Local Server:** XAMPP (Apache + MySQL)

## Project Structure

```text
jewelry_store/
├── database.sql
├── index.php
├── about.php
├── shop.php
├── gallery.php
├── contact.php
├── register.php
├── login.php
├── logout.php
├── admin.php
├── includes/
│   ├── db.php
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
└── uploads/
