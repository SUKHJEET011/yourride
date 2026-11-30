# YourRide

YourRide is a PHP 8 and MySQL taxi booking and customer enquiry site for local and outstation travel enquiries across Punjab, Delhi, Delhi Airport, Himachal, and destinations customers request. The project includes a public website, a secure booking enquiry flow, and a separate administrator area.

## Features

- Responsive home, services, vehicle, destination, tour package, about, contact, privacy, and terms pages.
- A polished trip-planning section, subtle hero and route motion, scroll reveals, interactive cards, and a reading-progress line, with reduced-motion support.
- Booking enquiries saved in MySQL with a unique reference, date/trip validation, spam controls, and status tracking.
- Private admin sign-in, dashboard, enquiry search and filters, vehicle/package management, and editable homepage/about copy.
- Automatic owner email and WhatsApp alert attempts after a customer enquiry is saved, with per-channel delivery status in the admin enquiry detail.
- Prepared SQL statements, output escaping, CSRF protection, password hashing, secure session cookies, upload validation, login throttling, and privacy/security headers.
- Page metadata, canonical and Open Graph tags, local-business structured data using configured details, sitemap, and robots file.
- Existing vehicle images copied from the local XAMPP asset folder into `assets/pics/`.

## Requirements

- XAMPP with PHP 8.1+ (the development machine used PHP 8.2) and MySQL/MariaDB.
- PHP extensions: PDO MySQL, mbstring, and fileinfo.
- Apache `mod_rewrite` and `.htaccess` support for private-folder protection. If your host does not support `.htaccess`, configure equivalent access rules at the server level.

## Install locally with XAMPP

1. Copy this project folder to `C:\xampp\htdocs\yourride`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. The current local database is named `white_cab`. Back it up before applying the migration (see `docs/BACKUP_RESTORE.md`).
4. Apply the additive migration from Command Prompt or PowerShell:

   ```powershell
   & 'C:\xampp\mysql\bin\mysql.exe' --user=root --database=white_cab --execute="source C:/xampp/htdocs/yourride/migrations/001_business_platform.sql"
   ```

   The migration adds enquiry, notification-delivery, vehicle, tour package, administrator, login-throttle, and editable site-content tables. It does not drop or recreate the existing `cabs`, `customers`, or `users` tables. It seeds the six known vehicle categories with blank capacity/price fields.

5. Copy `private/config.local.example.php` to `private/config.local.php`. For a default local XAMPP install, the example uses `root` with a blank password. Keep those credentials local only. The website folder is `yourride`; the existing MySQL database remains `white_cab`. Set `site.url` to `http://localhost/yourride`, set `security.app_key` to a random secret of at least 32 characters, and add the verified phone, WhatsApp, and email information. Keep `secure_cookies` false only for local HTTP development.
6. Make `private/sessions/` writable by Apache. Make `uploads/` writable only if admins will upload images. Both folders are protected from direct browsing by `.htaccess`.
7. Create the first administrator from a local terminal:

   ```powershell
   & 'C:\xampp\php\php.exe' 'C:\xampp\htdocs\yourride\scripts\create_admin.php'
   ```

   Enter a valid email, name, and unique password of at least 12 characters. Do not create an administrator through public registration; there is none.

8. Open `http://localhost/yourride/` to view the website and `http://localhost/yourride/admin/login.php` to sign in.

### Optional PHP development server

From a terminal in the project folder, start a local-only preview with the included router. The router blocks Git metadata and private project folders that PHP's built-in server does not protect with Apache `.htaccess` rules:

```powershell
Set-Location 'C:\Users\HP\Desktop\yourride'
& 'C:\xampp\php\php.exe' -S 127.0.0.1:8081 -t . scripts/dev_router.php
```

## Configuration

`private/config.local.php` contains database credentials, public contact information, the public base URL, timezone, cookie settings, and the application key. It is excluded from version control and denied by the included `.htaccess` file. Do not place secrets in a public web directory on a host that ignores access rules.

The full contact number and business email were not available in the supplied project. Public phone and WhatsApp links remain hidden until verified values are entered. The WhatsApp setting must contain international digits only. The Instagram address is configured as `@yourride.65`.

### Owner enquiry alerts

Every saved enquiry attempts an email alert and a WhatsApp alert for the business owner. Delivery is recorded on the private enquiry detail page. An enquiry remains saved if a provider is unavailable.

- **Email:** Fill `notifications.email_to` (or set the verified `site.email` to use it as the recipient), `notifications.email_from`, and `notifications.smtp` host, port, username, password, and encryption in `private/config.local.php`. Use credentials from an SMTP mail provider; never put them in public files.
- **WhatsApp:** Set `notifications.whatsapp` with the Meta WhatsApp Cloud API access token, sending phone-number ID, owner's destination number in international digits, and an approved template name/language. The example template is `yourride_new_enquiry`, with a body such as `New YourRide enquiry: {{1}}`. Create and approve that template in Meta before testing. The website's click-to-chat link is separate from these server-sent alerts.
- The sample configuration has blank credentials and recipients. Email and WhatsApp alerts will show as `not configured` until you add real business settings. Use fake enquiry details while testing; provider credentials and real recipients are required to verify delivery.
- The admin overview counts failed and unconfigured alerts. The enquiry list can filter for channels needing attention, and an administrator can retry one unsent channel from the enquiry detail page after fixing its settings.

The vehicle photographs came from the existing local XAMPP `htdocs/php/pics` folder. Confirm the business has the right to publish each image before launch. Passenger capacity, luggage capacity, vehicle models, and prices remain blank until the business verifies them.

## Admin use

- **Overview:** enquiry counts and latest requests.
- **Enquiries:** search by reference, name, mobile, or destination; filter by travel date, enquiry status, and alert status; view email and WhatsApp delivery results; retry only an unsent alert; set status to New, Pending, Contacted, Confirmed, or Cancelled.
- **Vehicles:** add, edit, hide, display, and remove categories; enter only verified capacity, specifications, luggage information, and price notes. Image uploads accept JPG, PNG, and WebP up to 5 MB.
- **Tour packages:** create drafts or publish verified descriptions, durations, and quotations.
- **Website text:** update selected home and about page text. Business contact details are set in private configuration.

Customer enquiries are private and require an administrator session. Do not share admin credentials. Remove unused administrators directly from the `administrators` table after verifying the account.

## Database and existing records

The current `white_cab` database has legacy `cabs`, `customers`, and `users` tables. The supplied local database had no cab or customer records and one user record when inspected. The new enquiry flow writes to `enquiries`; legacy account records are left intact but are not administrator accounts. Existing reservations, if present in another copy, are not migrated or deleted by this website migration.

Migration scripts are in `migrations/`. Review and back up before applying them to any database with live business records.

## Notifications

New enquiries appear in the authenticated admin dashboard and are counted as New. The form attempts owner notifications by SMTP email and Meta WhatsApp Cloud API. Configure both providers in the private configuration and check each enquiry's alert status before relying on external delivery.

## Testing

See `docs/TESTING.md` for local checks. The build was syntax-checked and smoke-tested against an isolated local test database. Do not use the test database as the live business database.

## Deployment readiness

This code is a local-first PHP/MySQL project, not a one-click Google Workspace upload. Production needs a PHP/MySQL web host (Google Cloud can be configured for this, or use another provider), a domain with HTTPS, a least-privilege database account, a production app key, secure cookies, protected writable folders, backups, and verified business contact/legal text. Follow `docs/DEPLOYMENT.md` before publishing. Google Business Profile is for business discovery; it does not host this PHP website.
