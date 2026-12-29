# Pawsome Care

**[Live demo](https://pawsome-care-gamma.vercel.app/)** · [Try a booking](https://pawsome-care-gamma.vercel.app/#book-standard) · [Explore the admin dashboard](https://pawsome-care-gamma.vercel.app/#admin)

Select **Try demo account** to explore customer, staff and admin views, or create a temporary customer profile. Login is simulated and requires no password. The Vercel demo keeps changes in your browser tab. To test authentication and database storage, [run the full PHP app locally](#run-locally).

**Pet care booking and staff management built with PHP and MariaDB**

Pawsome Care takes a customer from choosing a service plan to managing a booked appointment. Customers can reschedule visits, staff can review their assignments, and administrators can manage the team and track ratings.

![Pawsome Care homepage with the service introduction and contact button](docs/screenshots/home.png)

[Local setup](docs/setup.md#fresh-local-installation) · [Form flows](docs/setup.md#form-destinations) · [Database schema](schema.sql) · [Manual test guide](docs/setup.md#quick-verification)

## Product walkthrough

| Customer booking | Admin dashboard |
| :--- | :--- |
| ![Booking form with Premium selected](docs/screenshots/booking.png) | ![Admin dashboard showing staff ratings and three appointments](docs/screenshots/admin.png) |
| The selected plan carries through registration and login. Customers choose a date and payment method and can add care instructions. | Administrators manage staff, book visits for existing customers and review individual and average staff ratings. |

### Managing a visit

![Customer appointment history showing three pets, visit dates and prices](docs/screenshots/appointments.png)

Customers expand a booking to change its details or cancel it. Staff see only visits assigned to them. Each booking has its own ID, so two visits for the same pet can be edited independently.

*All screenshots use sample data from a local installation.*

## Engineering decisions

| Area | Implementation |
| --- | --- |
| Access control | PHP sessions identify the signed-in role. Database queries restrict customer and staff changes to the relevant appointments. |
| Pricing | A shared PHP plan list drives the homepage and booking form. The server recalculates the price when a plan changes. |
| Data integrity | The [six-table schema](schema.sql) links appointments and ratings to customers and staff through foreign keys. |
| Authentication and forms | PHP password hashing, prepared PDO statements, CSRF tokens and escaped HTML output protect form workflows. |
| Frontend | Server-rendered HTML, CSS and vanilla JavaScript share navigation across the public site and account pages. |

## Run locally

Requires PHP 8 with PDO MySQL and MariaDB. Tested on XAMPP with PHP 8.0.30 and MariaDB 10.4.32.

1. Clone the repository and enter the project folder.

   ```bash
   git clone https://github.com/bhuvan123468/petcare.git
   cd petcare
   ```

2. Start MariaDB, create an empty database and import [schema.sql](schema.sql).
3. Copy [config.example.php](config.example.php) to `config.local.php` and set your database connection details.
4. Create an administrator and start the local PHP server.

   ```bash
   php manage.php create-admin
   php -S 127.0.0.1:8000
   ```

5. Open [Pawsome Care](http://127.0.0.1:8000), sign in as the administrator and add a staff member. Log out and register as a customer to try booking.

For XAMPP installation, existing account migration and verification steps, see the [setup guide](docs/setup.md).

## Project scope

The app records a preferred payment method without processing payments. It assigns a staff member at random and does not check calendar availability. Contact messages are stored in MariaDB.
