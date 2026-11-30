# Local testing

Use a separate test database rather than production `white_cab`. A local test database can contain fake names and phone numbers only.

## Syntax and database setup

```powershell
Get-ChildItem -Recurse -Filter '*.php' | ForEach-Object { & 'C:\xampp\php\php.exe' -l $_.FullName }
```

Create a dedicated test database and apply the migration from MySQL CLI. Set `private/config.local.php` to that test database only while smoke-testing.

Run the lightweight automated helper checks with:

```powershell
& 'C:\xampp\php\php.exe' 'C:\xampp\htdocs\yourride\tests\run.php'
```

## Smoke checks

- Open each public page and confirm shared navigation, images, metadata, and links load.
- Submit a valid local or outstation enquiry. Confirm a unique reference appears and the row is saved with initial status `new`.
- Confirm the private enquiry detail page shows email and WhatsApp delivery status. With blank provider settings, both should read `not configured`; use separate SMTP/API test credentials and fake customer details to verify real provider acceptance.
- Submit invalid dates, passenger counts, mobile numbers, and a missing CSRF token; confirm no enquiry is saved.
- Send multiple requests from one test connection; verify the rate limit eventually blocks additional posts.
- Open `/admin/dashboard.php` signed out; confirm it redirects to admin sign-in.
- Create a test admin through the CLI, sign in, view the dashboard, search/filter an enquiry, change its status, then sign out.
- Add/edit/hide/delete a test vehicle and draft/publish/delete a test package. Verify uploaded files are constrained to valid image types and 5 MB.
- Update homepage/about copy and verify the public output is escaped.
- Check narrow mobile and desktop layouts, keyboard navigation, labels, and reduced-motion behavior.
- Attempt direct access to `private/config.local.php`, migration scripts, and PHP files under `uploads/`; they must be denied on the production Apache host.

## Checks completed for this build

- PHP syntax checks passed for all current PHP files using XAMPP PHP 8.2.12.
- The migration ran against an isolated database and created the new tables and six categories with blank passenger capacities and prices.
- Local PHP server smoke checks returned the expected public page responses and redirected protected admin routes to sign-in.
- A valid booking enquiry was saved to the isolated database with a unique `YR-YYYYMMDD-XXXXXXXX` reference and initial status `new`.
- Admin sign-in and authenticated dashboard access were exercised with a test-only account.

Full browser/device coverage, production Apache access rules, business notification delivery, legal content approval, and external hosting remain deployment checks.
