# FleetFix Pro (XAMPP)

This project keeps the existing HTML/JavaScript interface and uses PHP sessions and MySQL/MariaDB for shared data and sign-in.

## Install on XAMPP

1. Copy the `FleetFixPro` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and import `schema.sql`.
4. For local development, the default database settings are `127.0.0.1:3307`, database `fleetfix_pro`, user `root`, and an empty password. Change these if your XAMPP MySQL settings differ.
   If MariaDB/MySQL uses a port other than `3306`, set `db_port` in `config.php` or `FLEETFIX_DB_PORT`.
5. Open `http://localhost/FleetFixPro/`.
6. On the first visit, create the initial administrator account. Use a unique password with at least 12 characters.
7. The administrator can add staff, owner, or additional admin accounts in **User Management**.

The first successful sign-in initializes the shared database with the app's sample fleet data. All users then read and write the same MySQL-backed records. Browser storage is used only for the appearance preference, not fleet data or authentication.

The original `schema.sql` remains unchanged. Work-order dates, user change history, driver day/night shifts and overtime hours, and manually entered monthly technician incentives are stored with the existing shared application state. The additive migration in `migrations/001_normalized_records.sql` creates relational tables without removing or rewriting the original JSON record. After that migration is deliberately applied, the API reads collection records from the normalized tables and mirrors each save into those tables in the same transaction.

Staff-submitted work orders remain pending approval and create a notification for Admins and Owners. Their signed-in dashboards check the shared state every five seconds; selecting the notification opens the requested work order. Each Admin or Owner has an independent read state for these alerts.

Inventory supports Excel (`.xlsx` or `.xls`) imports. Use **Template** on the Inventory page to download the required column headings. Required columns are `Name`, `SKU`, `Category`, `Quantity`, `Min Stock`, and `Unit Price`; `Unit` and `Location` are optional. Rows with an SKU already in inventory (or duplicated in the workbook) are skipped rather than overwriting existing parts. Reports can be exported as a monthly Excel workbook with work orders, staff performance, driver shifts, and incentives.

## Backups and normalized migration

Admins and Owners can download an application-data backup from **Reports & Analytics**. Restoring one replaces shared application records and requires the exact phrase `RESTORE FLEETFIX DATA`; user accounts and passwords are not included or changed. Keep a separate backup of the MySQL database if you also need to preserve accounts or other database objects.

The normalized migration is opt-in and is never run by the web app:

1. From the project folder, create a new state backup with XAMPP PHP: `php bin\create_backup.php C:\backups\fleetfix-before-migration.json`.
2. Review the migration without changing data: `php bin\migrate_normalized.php --dry-run`.
3. Only during a planned maintenance window, and after confirming the backup is safe, run: `php bin\migrate_normalized.php --execute --confirm-backup=C:\backups\fleetfix-before-migration.json`.

The migration validates that the backup exactly matches the current `app_state`, creates the additive tables, and backfills them transactionally. If application state changed after the backup, migration stops and asks for a fresh backup. The original `app_state` data remains in place. Do not run the `--execute` command until you have explicitly decided to migrate this database.

The API enforces Staff permissions server-side, generates immutable user-history entries, and records database audit rows once the migration has been applied. Report charts use saved work orders and the selected date/month filters rather than sample values.

The existing interface loads Tailwind, Alpine.js, Chart.js, SheetJS, Lucide icons, and fonts from CDNs, so a browser needs an internet connection for those UI dependencies. The PHP API and database run locally in XAMPP.

## Public deployment checklist

### Railway deployment

The project includes a Docker deployment configuration for Railway:

- Add a MySQL database service to the Railway project.
- Create a dedicated non-root MySQL account for the application, then give it access to the application database.
- Link the MySQL variables to the web service, or set these explicit application variables:
  - `FLEETFIX_ENV=production`
  - `FLEETFIX_DB_HOST`
  - `FLEETFIX_DB_PORT`
  - `FLEETFIX_DB_NAME`
  - `FLEETFIX_DB_USER`
  - `FLEETFIX_DB_PASS`
- Deploy the repository using the included `Dockerfile`.
- Railway injects `PORT` automatically; the container listens on that port.
- The container runs `bin/bootstrap_database.php` on startup to create the base tables if they do not already exist.
- Railway/MySQL variable names such as `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, and `MYSQLPASSWORD` are also detected as fallbacks.

This project is configured for local XAMPP development, not direct public exposure. Before deploying to a public host:

- Set `FLEETFIX_ENV=production` and explicitly provide `FLEETFIX_DB_HOST`, `FLEETFIX_DB_PORT`, `FLEETFIX_DB_NAME`, `FLEETFIX_DB_USER`, and `FLEETFIX_DB_PASS` in the hosting environment. Production mode refuses missing settings and the MySQL `root` account. Use a dedicated database account with only the permissions the app needs; keep credentials out of source control.
- Configure and verify HTTPS at the web server or hosting provider. The API marks its session cookie secure when PHP detects HTTPS; reverse-proxy deployments must configure trusted HTTPS detection correctly. Redirect HTTP to HTTPS and do not expose MySQL or phpMyAdmin publicly.
- Ensure the host honors `.htaccess`, or configure equivalent access rules. The project denies web access to SQL dumps and the `bin` and `migrations` directories. Prefer keeping deployment tools and backups outside the public document root.
- The app still depends on CDN-delivered libraries, including unpinned Tailwind, Lucide, and Chart.js URLs. Before public launch, pin and integrity-check dependencies or build and serve them locally; test the production build and CSP policy.
- Configure host/WAF rate limiting for login attempts before public exposure; the application does not currently enforce a failed-login threshold.
- Configure PHP with `display_errors=Off` and private error logs. The API also enables error logging and disables displayed errors when `FLEETFIX_ENV=production`.
- Take a full database backup and test restoring it before importing real fleet data. The in-app backup omits accounts; a database dump includes password hashes and must be kept private.

The current XAMPP database has had migration `001_normalized_records` applied after a verified full-database backup and matching application-state backup. A separate hosting database still needs its own backup and migration if you want the normalized tables and database audit log there; the migration is not run automatically by the web app.

## Requirements and safety

- XAMPP with PHP 8.0+ and the `pdo_mysql` extension enabled.
- MySQL/MariaDB with the included schema imported before opening the app.
- The default XAMPP configuration assumes MySQL is on `127.0.0.1`, database `fleetfix_pro`, user `root`, and an empty password. Change `config.php` for other local settings.
- This is configured for a local XAMPP development site. Do not expose it directly to the public internet without HTTPS, hardened database credentials, backups, and a production security review.
