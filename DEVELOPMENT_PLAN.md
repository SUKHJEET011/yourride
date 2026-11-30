# YourRide project audit and build plan

## Current state

- The Desktop project contains 16 PHP pages, but no CSS/JS modules, SQL export, or local vehicle image directory.
- XAMPP is installed and MySQL is running. The `white_cab` database contains `cabs`, `customers`, and `users`; `cabs` and `customers` are empty and `users` has one row. The schema is simple InnoDB and currently has no admin roles or enquiry status tracking.
- Existing pages provide a booking form, customer sign-up/login, vehicle CRUD stored in `cars_data.php`, and booking management. There is no authorization check around vehicle or booking management.
- The booking insert and sign-up use interpolated SQL; booking display/update is not consistently escaped or parameterized. Errors are displayed to visitors. Vehicle uploads validate only extensions and paths point outside this project. Public registration can create accounts, but admin access is not separated.
- The supplied vehicle photos and logo exist in `C:\xampp\htdocs\php\pics`, rather than in the Desktop project. The project contains conflicting sample branding (“RoyalRoute”, “AutoHub”) and the YourRide navbar.
- The supplied contact number is not present in the project files; keep contact channels configurable and unset until verified.

## Build plan

1. Preserve the Desktop source untouched and work in this workspace copy. Keep migrations additive; never drop or recreate existing tables.
2. Add shared configuration, secure database access, escaping, CSRF, session/auth helpers, and a public/private page boundary.
3. Rebuild the public experience around verified YourRide services and existing vehicle imagery; add responsive booking/enquiry forms and real confirmation/reference handling.
4. Add additive MySQL migrations for enquiries, vehicles, packages, and administrator accounts; import the known vehicle categories as quotation-based entries without invented specs/prices.
5. Build protected admin views for enquiries, vehicle inventory, and packages; add search, date/status filters, and status updates.
6. Add verified business configuration, contact/WhatsApp links, privacy/terms pages, SEO metadata, sitemap, robots, and deployment/setup/backup docs.
7. Run PHP syntax checks and focused local smoke/security checks where the available XAMPP setup permits; document checks that require real business data, email delivery, or a public hosting account.

## Known production inputs still needed

- Verified complete phone/WhatsApp number and business email/address, if any.
- Verified vehicle capacities/specifications and any prices the business chooses to publish.
- The destination website domain and hosting account. Google Workspace is not a web host; Google Cloud or another PHP/MySQL host is needed for deployment.
- A business-approved initial administrator account and email-delivery provider if email notifications are desired.

## Scope estimate

The existing prototype is a useful starting point, but the requested secure booking/admin/SEO/deployment scope is a substantial upgrade. A careful solo developer estimate is about 4–8 weeks of focused work, depending on final design review, verification of business information, hosting setup, and whether payment/live-tracking features are added.
