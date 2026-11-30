# Driving School Management System (DSMS) — Laravel 11

A complete, full-stack Driving School Management System built with **Laravel 11**, **PHP 8.2+**, **MySQL 8.0 / MariaDB**, and **Bootstrap 5.3** for local deployment on **Laragon** and **Visual Studio Code**.

## 1. System Requirements
- **PHP**: 8.2 or higher (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
- **Composer**: 2.x
- **Database**: MySQL 8.0+ or MariaDB 10.6+
- **Local Server**: Laragon (Windows)

## 2. Installation Steps (Laragon + VS Code)

1. **Create a Fresh Laravel 11 Skeleton & Overlay This Archive:**
   Open Laragon Terminal inside `C:\laragon\www` and run:
   ```bash
   composer create-project laravel/laravel dsms
   cd dsms
   ```
   Extract the contents of `dsms-laravel/` from this ZIP archive directly into `C:\laragon\www\dsms` (overwriting `routes/web.php`, `bootstrap/app.php`, `database/seeders/DatabaseSeeder.php`, etc.).

2. **Database Setup (phpMyAdmin / HeidiSQL):**
   - Start **Apache/Nginx** and **MySQL** in Laragon.
   - Open HeidiSQL or `http://localhost/phpmyadmin` and create the database:
     ```sql
     CREATE DATABASE dsms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```

3. **Environment Configuration:**
   ```bash
   copy .env.example .env
   ```
   Verify `DB_DATABASE=dsms_db`, `DB_USERNAME=root`, and `DB_PASSWORD=` in `.env`.

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations & Seed Sample Data:**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the Development Server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` (or `http://dsms.test` via Laragon virtual host).

## 3. Default Login Credentials
- **Administrator:** `admin@dsms.test` / `Admin@12345`
- **Staff:** `staff@dsms.test` / `Staff@12345`

## 4. Running Feature Tests
```bash
php artisan test
```

## 5. Troubleshooting
- **419 Page Expired / Session Errors:** Ensure the `sessions` table exists (`php artisan migrate`) or set `SESSION_DRIVER=file` in `.env` and run `php artisan config:clear`.
- **SQLSTATE[HY000] [1049] Unknown database:** Verify `dsms_db` has been created in HeidiSQL / phpMyAdmin.
- **Class "RoleMiddleware" not found:** Run `composer dump-autoload` and confirm `bootstrap/app.php` registers the `role` alias.
