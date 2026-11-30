# Production deployment checklist

1. Choose a host that explicitly supports PHP 8.1+, MySQL/MariaDB, HTTPS, private configuration, and writable session/upload folders. Google Workspace does not run PHP/MySQL websites; Google Cloud requires a web runtime and database to be configured.
2. Set up a domain and HTTPS before accepting customer data. Use HTTPS-only secure session cookies.
3. Create a separate production database and a database user with only the privileges YourRide requires. Do not use the MySQL root account or a blank password.
4. Back up and review any existing production data. Apply `migrations/001_business_platform.sql` only to the intended database.
5. Set `private/config.local.php` on the host with the production database credentials, the canonical HTTPS URL, verified business phone/WhatsApp/email, `secure_cookies => true`, and a cryptographically random `app_key` of at least 32 characters. Do not upload the local test config.
6. Configure the web server to deny all requests to `private/`, `migrations/`, `scripts/`, `tests/`, and `docs/`; disable directory listing; and prevent script execution in `uploads/`. The included `.htaccess` provides these protections for Apache hosts that allow overrides. Verify protections from a browser after deployment.
7. Make only `private/sessions/` and `uploads/` writable by the PHP runtime. Keep database configuration and backups outside public access.
8. Create the first administrator from a trusted command-line session with `scripts/create_admin.php`. Use a unique password of at least 12 characters and store it in a password manager.
9. Verify business phone, exact WhatsApp number, contact email, vehicle photo rights, vehicle capacity/specification data, tour copy, privacy policy, terms, cancellation/payment terms, and booking workflow with the business owner.
10. Test a real enquiry, confirm it appears in the dashboard, verify the team can contact the customer, test status updates, check mobile/desktop layouts, and verify the public sitemap and SEO metadata.
11. Configure automated encrypted database backups and retention. Test a restore to a separate database.
12. Configure SMTP email and Meta WhatsApp Cloud API owner alerts in `private/config.local.php`. Create and approve the WhatsApp template named in the configuration, use a least-privilege access token, and send a fake enquiry to verify both channels and their failure status in the private enquiry detail view. Provider credentials and a verified recipient email/phone are required before external alerts can be delivered.
13. Add the domain to Google Search Console and submit `/sitemap.php`. Set up the Google Business Profile separately if desired.

The provided project has not been deployed to an external hosting account. Hosting credentials, DNS, legal review, verified business contact data, and email provider settings are not present locally.
