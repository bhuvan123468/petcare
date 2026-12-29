# Pawsome Care

A PHP 8 and MariaDB pet-care booking site for customers, staff and administrators. Requires PDO MySQL. Tested with XAMPP PHP 8.0.30 and MariaDB 10.4.32.

## Fresh local installation

1. Put this repository in an unused folder under C:\xampp\htdocs, for example starter-petcare-test. Start Apache and MySQL in XAMPP.
2. In phpMyAdmin create an empty database such as petcare_test using utf8mb4. Select it and import schema.sql. No customer records or logins are included.
3. Copy config.example.php to config.local.php. Set database to petcare_test and enter the local database connection details. The default without an override is petcare on port 3306 with the XAMPP local root account and a blank password. Use a separate database user outside local development.
4. In PowerShell from the repository folder run `C:\xampp\php\php.exe manage.php create-admin`. The password prompt is visible, so use a private terminal.
5. Open [the test installation](http://localhost/starter-petcare-test/index.php). Choose Admin login, then Add staff. At least one staff member is needed to book. Log out and create a customer account.
6. For a folder named starter-petcare the [home page](http://localhost/starter-petcare/index.php) uses the original URL. Keep local database settings out of commits.

## Existing XAMPP installation

Back up the original PHP files and database first. Use a separate database copy to test upgrades. Do not import schema.sql over existing tables. Point config.local.php at the copy and run the following command from the new repository.

```powershell
C:\xampp\php\php.exe manage.php migrate-passwords
```

This widens password columns and hashes unrecognized plain-text values in users, admins and staff. It skips recognized PHP hashes. The earlier login handlers cannot use migrated passwords. Keep the old code on the original database until the new installation has been tested. Check that staff emails are unique and use numeric staff IDs if the older table requires them. The schema supplied here is for new installations, not an export of live data.

## Form destinations

| Start | Handler | Result |
| --- | --- | --- |
| Menu → Login | auth.php | Choose customer, staff or admin |
| Customer registration | user.php?signup | Create account and return to login |
| Customer login | user.php | Return to the requested booking, appointments, rating or settings page, otherwise home |
| Pricing → Book Now | appointment_form.php?plan=basic, standard or premium | Preserve selection through login, assign available staff at random and open appointments.php |
| My appointments | appointments.php | Edit or cancel a single customer appointment by ID |
| Rate staff | rate_staff.php | Record a 1–5 rating for the admin dashboard |
| Contact | feedback.php | Store feedback and return to index.php#contact |
| Staff login | staff_login.php | View, update and cancel assigned appointments |
| Admin login | admin_login.php → dashboard.php | Manage staff and customer appointments, view ratings |
| Account settings | delete_account.php | Confirm password and delete an account without linked appointments or ratings |
| Log out | logout.php | Clear session and return home |

Shared logic lives in bootstrap.php, account.php, bookings.php and nav.php. Plans cost ₹1,000, ₹2,000 and ₹3,500. Payment method is recorded only. There is no payment gateway, email delivery or staff scheduling calendar.

## Before publishing

Review the public contact details and credits in index.php. Keep database exports, local configuration and backups private. The repository contains only the PHP site and its assets. Earlier HTML mockups and duplicate login handlers are excluded.

## Quick verification

Use a disposable database. Send feedback, create staff as admin, then sign out. Choose Premium as a guest, register and log in. Verify the selected plan and create two identical appointments. Edit one to Standard and check that only its price changes to ₹2,000. Submit a rating, log out and log in as the assigned staff member. Cancel one record and verify the other remains. Check the rating on the admin dashboard.
