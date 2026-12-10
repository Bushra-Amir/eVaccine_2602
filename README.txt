eVaccine Vaccination Management System

SETUP
1. Place the project in C:\xampp\htdocs\e_vaccine.
2. For a fresh install, import vaccination_db.sql into MySQL/MariaDB.
3. For an existing database, back it up and apply:
   mysql -u root vaccination_db < migrations\20261202_hospital_role.sql
4. Check the database host, username, and password in config.php.
   The database name defaults to vaccination_db. Set EVACCINE_DB_NAME to
   use another database name.
5. Open http://localhost/e_vaccine/.

ACCOUNTS
- Admin: admin@vms.com / admin123 (if present in the imported seed data).
- Parent accounts are created through Patient Registration; no parent is seeded.
- Hospital accounts are created when an administrator approves a registration.

WORKFLOW
- A parent adds a child profile before booking a vaccination.
- Appointment requests remain pending until an administrator reviews them.
- An approved appointment can be marked completed or missed by an administrator.
- Completed appointments appear in the child vaccination report and admin records.

The UI loads Bootstrap 5.3.8 from jsDelivr and uses the shared eVaccine theme
and logo across the public, patient, admin, hospital, and report pages.
The reusable SVG logo is at assets\images\evaccine-logo.svg and the SVG
favicon is at assets\favicon.svg.
The human-readable website sitemap is available at /sitemap.php. Bootstrap
Icons are loaded from jsDelivr for interface iconography.
