# Job Portal — Installation & Setup Guide

This guide provides step-by-step instructions to get the Job Portal web application running locally on your laptop using **XAMPP**.

---

## Prerequisites
Before starting, make sure you have:
1. **XAMPP** downloaded and installed.
2. The project directory (`php-job-portal`) opened in your terminal or editor.

---

## Step 1: Start Apache and MySQL in XAMPP
1. Launch the **XAMPP Control Panel** on your system.
2. Click **Start** next to **Apache** (so the label turns green).
3. Click **Start** next to **MySQL** (so the label turns green).

---

## Step 2: Configure Environment Settings (`.env`)
The database setup script needs to know the correct port and credentials.

1. Locate the `.env` file in the root directory: `php-job-portal/.env`
2. Open it and verify the database configuration matches XAMPP:
   ```ini
   DB_HOST=127.0.0.1
   DB_PORT=3307        # Double check your MySQL port in the XAMPP Control Panel (default: 3306 or 3307)
   DB_DATABASE=job_portal
   DB_USERNAME=root
   DB_PASSWORD=        # Keep empty for default XAMPP setups
   ```

---

## Step 3: Run the Database Setup Script
We will run a script that creates the database, creates the tables, and seeds the default roles and user accounts.

1. Open your terminal (PowerShell, Command Prompt, or Git Bash) inside the project root folder.
2. Execute the setup script using your XAMPP PHP path:
   ```powershell
   D:\Softwares\xampp-new-install\php\php.exe database/setup_database.php
   ```
3. Wait for the confirmation message:
   ```text
   ✔  All done! Database 'job_portal' is ready.
   ```

---

## Step 4: Run the Local Development Server
Start PHP's built-in web server pointing to the `public/` directory:

1. In your terminal, run the following command:
   ```powershell
   D:\Softwares\xampp-new-install\php\php.exe -S localhost:8000 -t public/
   ```
2. Keep this terminal open while using the application.

---

## Step 5: Access the Web App in Your Browser
Open your browser and navigate to:
👉 **[http://localhost:8000](http://localhost:8000)**

---

## Step 6: Log In to the Admin Panel
The database setup seeds a default administrator account:

1. Navigate to: **[http://localhost:8000/login](http://localhost:8000/login)**
2. Log in using the default credentials:
   - **Email:** `admin@jobportal.com`
   - **Password:** `password` *(Note: The seeder comment mentions Admin@123, but the actual password hash matches the word `password`)*
3. Once logged in, you will be redirected automatically to the Admin Dashboard: **[http://localhost:8000/admin/dashboard](http://localhost:8000/admin/dashboard)**

---

## Troubleshooting

### Database Connection Error (`Access denied for user...`)
Ensure the `DB_PASSWORD` is empty in `.env` if your local MySQL has no password set (default for XAMPP), or ensure it has the correct password if you set one up.

### Table / Column Not Found Error
If you previously ran older migrations, open **[http://localhost/phpmyadmin](http://localhost/phpmyadmin)** in your browser, drop the `job_portal` database, and re-run Step 3.
