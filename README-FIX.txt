SISTEM ORDER - Database Fix Instructions
========================================

The error 500 you're experiencing is caused by missing database tables. The application is trying to access tables that haven't been created yet.

Follow these steps to fix the issue:

1. RUN THE DIAGNOSTIC SCRIPT
===========================
Open a terminal/command prompt in the project directory and run:

php diagnostic.php

This will check your database connection and tell you which tables are missing.

2. INITIALIZE THE DATABASE
==========================
If the diagnostic shows missing tables, run:

php init_database.php

This script will:
- Create the database if it doesn't exist
- Create all required tables
- Insert initial data (categories, menu items, users, etc.)

3. TEST THE FIX
===============
After running init_database.php, run the diagnostic script again to verify:

php diagnostic.php

If everything is working correctly, you should see:
- Database connection successful
- All required tables exist
- Categories table contains data

4. ACCESS YOUR WEBSITE
======================
Once the database is properly initialized, your website should work without the 500 error.

TROUBLESHOOTING
===============
If you still get errors:

1. Check your database credentials in .config.php
2. Make sure your MySQL server is running
3. Ensure the database user has CREATE and INSERT permissions
4. Check the logs/error.log file for more detailed error messages

COMMON ISSUES
=============
- "Access denied": Check DB_USER and DB_PASS in .config.php
- "Can't connect to MySQL": Make sure MySQL is running and DB_HOST is correct
- "Could not read database.sql": Make sure the file exists and is readable

For additional support, check the logs/error.log file for detailed error messages.