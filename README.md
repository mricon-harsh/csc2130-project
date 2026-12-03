# NESTORA - Hostel Booking and Management System

Find Your Space. Make It Home.

A simple website where students can find hostel rooms, book them and send complaints,
and where the admin manages rooms, bookings, students and messages.

Built only with **HTML, CSS, JavaScript, PHP** and **XAMPP (Apache + MySQL)**.

## How to run it

1. Install and open **XAMPP**. Start **Apache** and **MySQL**.
2. Copy the whole `nestora` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin` -> click **Import** -> choose `database/nestora.sql` -> click **Import**.
4. Open `http://localhost/nestora/` in your browser.

## Demo accounts

| Role    | Email               | Password   |
|---------|---------------------|------------|
| Admin   | admin@nestora.com   | admin123   |
| Student | student@nestora.com | student123 |

If your MySQL has a password, change it in `includes/db.php`.

## Folder guide

| Folder / file | What is inside |
|---------------|----------------|
| `index.php`, `hostels.php`, `room-details.php`, `booking.php`, `contact.php`, `login.php`, `register.php`, `logout.php` | Public pages |
| `student/` | Student dashboard, bookings, complaints |
| `admin/` | Admin dashboard, rooms, bookings, students, complaints, messages |
| `includes/` | Shared pieces: database connection, helper functions, header, footer, menus |
| `css/` | `style.css` (all pages) + one CSS file per page group |
| `js/` | `main.js` (all pages), `validation.js`, `booking.js` |
| `database/nestora.sql` | Creates the database and sample data |
| `assets/images/` | Pictures (see the list below) |

## Pictures needed

- `assets/images/hero.jpg` (home page banner)
- `assets/images/rooms/single.jpg`
- `assets/images/rooms/bedsitter.jpg`
- `assets/images/rooms/one-bedroom.jpg`
- `assets/images/rooms/two-bedroom.jpg`
