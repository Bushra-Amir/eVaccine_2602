HOSPITAL REGISTRATION MODULE
=============================

IMPORTANT
---------
This module is designed to be copied into your existing Vaccination Management
System project. It assumes your existing config.php:
1. Creates a PDO connection variable named $pdo.
2. Defines require_role('admin') for admin-only pages.

INSTALLATION
------------
1. BACK UP your existing project and database first.
2. Copy hospital_register.php and hospital_save.php into your project root
   (same folder as config.php).
3. Copy the admin folder files into your existing admin folder. If an admin
   folder already exists, copy only these two PHP files into it; do not replace
   your existing files.
4. Open phpMyAdmin, select vaccination_db, open the SQL tab and run database.sql.
5. Add a link to hospital_register.php in your public navbar:
   <a href="hospital_register.php">Register Your Hospital</a>
6. Add an admin-only link to admin/hospital_requests.php in your admin menu.

CURRENT SCOPE / IMPORTANT LIMITATION
------------------------------------
This module saves external hospital applications in hospital_requests.
Admin can approve or reject them. Approval currently changes the request status
only. It does NOT yet insert the hospital into your existing hospitals table
or create a working hospital login account. That integration depends on the
exact columns and login structure of your existing hospitals table.

SECURITY NOTES
--------------
- Passwords are stored using password_hash().
- Admin request pages call require_role('admin').
- Do not make hospital_requests.php or hospital_approve.php public.
- For a live public website, add CSRF protection, rate limiting, email
  verification, and verify the hospital's registration documents before approval.
- The current form does not upload documents or logos.
