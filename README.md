# Explore Saudi

Explore Saudi is a local tour listing and booking website for SENG 362 Web Engineering. Visitors can browse Saudi tours, customers can reserve seats, and administrators can manage tours and view bookings.

## Features

- Responsive English-language interface for desktop and mobile.
- Public tour listings and details with departure times, prices in Saudi riyals, and seat availability.
- Customer registration, login, and logout.
- Booking and cancellation for signed-in customers. Customers can view their own bookings.
- Role-protected administration with tour creation, viewing, editing, and deletion, plus a booking overview. Tours with booking history are protected from deletion.

## Technologies and architecture

| Layer | Technologies and responsibilities |
| --- | --- |
| Presentation | HTML, CSS, and JavaScript render the interface and provide form feedback. |
| Application | PHP validates requests, manages sessions and access, and applies booking rules. |
| Data | MySQL or MariaDB stores users, tours, and bookings. PHP accesses the database through PDO prepared statements. |

Apache and PHP run through XAMPP. Passwords are stored as hashes. Git and GitHub support version control, and Lighthouse measures page quality and performance.

## Local setup with XAMPP

1. Install XAMPP with Apache, PHP, MySQL or MariaDB, and phpMyAdmin. The PHP installation needs `pdo_mysql` and `mbstring`.
2. Clone or copy this repository into `C:\xampp\htdocs\ExploreSaudi`.
3. Start **Apache** and **MySQL** in the XAMPP Control Panel.
4. Open [phpMyAdmin](http://localhost/phpmyadmin/), select **Import**, and upload [database/schema.sql](database/schema.sql). The script creates the `explore_saudi` database and the `users`, `tours`, and `bookings` tables. Verify that all three tables appear.
5. Open [Explore Saudi](http://localhost/ExploreSaudi/) and register a local test account.

The schema starts with empty tables. It contains no accounts, passwords, tours, or bookings. It uses `IF NOT EXISTS` so importing it again does not drop existing tables. Existing databases with a different schema require a separate migration.

### Database connection settings

The app reads these environment variables from the PHP process. Apply any overrides through your local Apache or operating system configuration and restart Apache if needed.

| Variable | Local XAMPP default |
| --- | --- |
| `EXPLORE_SAUDI_DB_HOST` | `127.0.0.1` |
| `EXPLORE_SAUDI_DB_PORT` | `3306` |
| `EXPLORE_SAUDI_DB_USER` | `root` |
| `EXPLORE_SAUDI_DB_PASSWORD` | Blank |

These defaults are for local XAMPP. Keep real credentials outside the repository.

### Create a local administrator and test a booking

1. Register a separate test account through the website. New accounts are customers by default.
2. In phpMyAdmin, open the `users` table in `explore_saudi`. Find the test account by its email and change only its `role` to `admin`.
3. Sign out and sign back in as that account. Open [Tour Administration](http://localhost/ExploreSaudi/admin.php), add a tour with a future departure and available seats, then verify that it appears in [Explore Tours](http://localhost/ExploreSaudi/tours.php).
4. Sign in with a separate customer account to book the tour and review it in **My Bookings**.

## Project documents

- [Project plan](PROJECT_PLAN.md)
- [Wireframes](WIREFRAMES.html)
- [Manual test report and mobile Lighthouse results](TEST_REPORT.md)
