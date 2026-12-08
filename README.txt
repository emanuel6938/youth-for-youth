YOUTH FOR YOUTH WEBSITE - LARAGON INSTALLATION
================================================

REQUIREMENTS
- Laragon with Apache, PHP and MySQL enabled.
- A modern browser.

INSTALLATION
1. Extract the youth-for-youth folder into C:\laragon\www\
   The final location should be C:\laragon\www\youth-for-youth\index.php
2. Start Laragon and click Start All. Confirm Apache and MySQL are running.
3. Open http://localhost/phpmyadmin/ (or use HeidiSQL from Laragon).
4. Import database/youth_for_youth.sql. This creates the youth_for_youth database and tables.
5. Check config/config.php. Laragon commonly uses DB_USER=root and an empty DB_PASS.
   If your MySQL password is different, change DB_PASS to your own password.
6. Open http://localhost/youth-for-youth/setup_admin.php
7. Create your administrator account with a unique email and a strong password of at least 12 characters.
8. IMPORTANT: Delete setup_admin.php from the project folder immediately after the first admin is created.
9. Open http://localhost/youth-for-youth/ to view the public website.
10. Open http://localhost/youth-for-youth/login.php to sign in to the admin area.

ADMIN FEATURES
- View total registrations and member records.
- Search by name, email, phone or county.
- Export records as CSV (opens in Excel).
- Delete a registration after confirmation.

IMPORTANT BEFORE PUBLIC HOSTING
- This is a local development starter, not a fully audited production deployment.
- Use HTTPS, a strong unique admin password, secure hosting, regular database backups and updated PHP/MySQL.
- Remove setup_admin.php after use.
- Review and complete privacy.php with verified organisational contact details, retention rules, lawful basis and rights/complaint information. Obtain appropriate advice to comply with Kenya's Data Protection Act and regulations.
- Collect only information genuinely needed. This form intentionally does not collect national ID numbers.
- Add verified official contact details before publishing.
- The homepage background image is loaded from Unsplash and needs an internet connection; the site layout and code are local.

TROUBLESHOOTING
- 404: check the folder path and ensure the URL is http://localhost/youth-for-youth/.
- Database error: ensure MySQL is running, import the SQL file, and check config/config.php.
- Blank page: check Laragon > Menu > PHP > Extensions and ensure pdo_mysql is enabled; restart Apache after changing PHP extensions.
