KGVS NGO Website Project
------------------------

Project Name:
Krishi Gram Vikash Samiti, Latehar – NGO Management Website

Technology Used:
- HTML
- CSS
- PHP
- MySQL
- XAMPP (Apache + MySQL)

Project Features:
- Public NGO Website
- Admin Dashboard
- Member Management (Add / Edit / Delete)
- Program Management
- Blog Management
- Donation Records
- Contact Messages
- Dynamic Homepage Statistics

------------------------------------------------
INSTALLATION & SETUP GUIDE
------------------------------------------------

1. Install XAMPP
   Download from: https://www.apachefriends.org

2. Copy Project Folder
   Extract this ZIP.
   Copy the folder "kgvs-ngo" into:
   C:\xampp\htdocs\

3. Start Server
   Open XAMPP Control Panel
   Start Apache
   Start MySQL

4. Create Database
   Open browser and go to:
   http://localhost/phpmyadmin

   Create a database named:
   kgvs_ngo

5. Import Database
   Select database "kgvs_ngo"
   Click Import
   Choose file: database.sql
   Click Go

6. Run Website
   User Website:
   http://localhost/kgvs-ngo/public/

   Admin Login:
   http://localhost/kgvs-ngo/admin/login.php

------------------------------------------------
ADMIN LOGIN DETAILS
------------------------------------------------
Email: admin@gmail.com
Password: admin123

------------------------------------------------
DEVELOPER NOTES
------------------------------------------------
- Admin can manage members, programs, blogs and messages
- Homepage statistics are database-driven
- Secure session-based admin login is used
