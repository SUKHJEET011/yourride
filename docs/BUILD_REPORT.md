# YourRide build report

## What is included

- A responsive public website for taxi bookings and travel enquiries, with home, about, services, vehicles, destinations, tour packages, contact, privacy, and terms pages.
- Refined the visual palette to deep navy, warm ivory, and champagne accents. Destination pages cover Punjab city routes, Delhi and IGI Airport, Himachal examples, and any destination requested, with per-route availability confirmation.
- A fuller homepage with a concise three-step trip planner, restrained route/hero animation, scroll reveals, card and button feedback, and a scroll progress line. Animations respect reduced-motion preferences.
- A MySQL enquiry flow with server-side validation, prepared statements, CSRF tokens, a unique reference, trip and return-date fields, a hidden spam field, and per-network rate limiting.
- A separate administrator account system and dashboard with enquiry counts, search, travel-date/status filters, enquiry details and status changes, vehicle and package management, and selected page-copy editing.
- A single private configuration file for database access and verified contact values. Phone and WhatsApp buttons stay hidden until the full business details are supplied.
- SMTP email and Meta WhatsApp Cloud API owner-alert integrations run after an enquiry is saved. The admin dashboard and enquiry list show channel delivery state, filter for alerts needing attention, and allow an authorized admin to retry an unsent channel.
- Additive database migration and XAMPP setup, deployment, testing, backup, and restore documentation.
- Optimized WebP copies of the vehicle photographs available in the supplied local XAMPP image folder. Original copies remain in the project.

## Existing project and database preserved

The updated project files were synced to the Desktop `yourride` project folder. Before applying the additive YourRide migration to the existing local `white_cab` database, a SQL backup was saved under the workspace `.backup` folder. The migration created the enquiry, notification, and admin tables and seeded six vehicle categories; it left the legacy `cabs`, `customers`, and `users` tables intact (their row counts remain 0, 0, and 1).

The inspected live schema contains `cabs`, `customers`, and `users`. At inspection, `cabs` and `customers` had no rows and `users` had one row. The provided migration only creates new tables and seed vehicle listings; it does not drop or recreate legacy tables. A schema-only copy of the legacy database was used to verify that those three legacy tables remain after migration.

## Verification completed

- XAMPP PHP 8.2.12 syntax check: all delivered PHP files passed; the temporary local preview configuration also passed.
- Lightweight automated PHP helper checks: all six passed.
- New migration executed successfully on a fresh isolated test database and on a schema-only copy of the legacy tables.
- Public pages, admin sign-in, static assets, robots file, and sitemap returned expected local HTTP responses.
- The revised enquiry form accepted a fake Patiala-to-Delhi-Airport request, displayed its confirmation, and recorded `not_configured` for both alert channels. The temporary enquiry was deleted after verification.
- Admin overview, alert-state filters, per-channel retry, and enquiry status updates were exercised with temporary records in the isolated preview database; those records were removed after verification.
- Valid round-trip booking saved with a unique reference; invalid CSRF was rejected; the sixth enquiry from one test connection was rate-limited.
- Test admin login, protected dashboard access, search/status/date filters, enquiry status updates, vehicle create/delete, valid image upload, package publish/delete, and editable copy were exercised.
- Escaped administrator-edited text rendered as text rather than executable markup.
- Security response headers for framing, content type, referrer behavior, and CSP were checked locally.

## Before public launch

- Confirm the complete business phone and WhatsApp number ending in 6263, business email, and any public address.
- Verify vehicle image usage rights, vehicle-specific capacities/specifications, prices, and package details.
- Review the privacy policy and terms for the business’s actual retention, cancellation, and payment practices.
- Choose and configure a PHP/MySQL host and domain; enable HTTPS and secure cookies, set production credentials and app key, and verify server-level folder protections.
- Enter and verify the business email/WhatsApp recipient, configure SMTP and Meta WhatsApp Cloud API credentials and an approved template, then test delivery using fake customer data.
- Add the verified owner email and phone, configure SMTP and WhatsApp Cloud API credentials plus an approved template, and test external delivery with fake customer details.
- Create the first real administrator locally after migration; the test administrator and isolated test databases are not copied into the deliverable.

This is a tested local PHP/MySQL build. Owner-alert delivery code is included but external email and WhatsApp delivery are not enabled until business credentials and recipients are configured. Complete the launch items above before making it public. It has not been uploaded to a hosting provider or connected to payment processing, driver tracking, DNS, or Google Search Console.
