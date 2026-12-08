# GraphTick — QR Attendance & Payroll Management System

<p align="center">
  <img src="public/assets/graphtick-logo.png" alt="GraphTick Logo" height="120" />
</p>

**GraphTick** is a PHP 8.2+ and MySQL/MariaDB web application combining QR-code attendance tracking, a public attendance kiosk, role-based administration, leave management, and an integrated payroll & salary engine.

---

## © Copyright & License

**Copyright © 2026 Seakumb Digital**
**Developer: Malick Umair Rehan**
**Contact: +0312-2384584**

This project is distributed under the **Educational Non-Commercial License** — see [LICENSE.txt](LICENSE.txt) for the full terms.

In short:

- ✅ You may study, run, modify, and share it for **educational and non-commercial** purposes.
- ❌ Commercial use, selling, SaaS hosting, and paid redistribution require **prior written permission**.
- Keep the copyright and license notices intact when redistributing.

---

## Features

- **QR attendance** — generate printable QR badges, scan time-in / time-out, breaks.
- **Public kiosk** — self-service touchscreen scanning with a separate `kiosk.php` endpoint.
- **People & rules** — employees, categories, departments, schedules, holidays, announcements.
- **Roles & permissions** — Super Admin, Admin, Organization Admin, HR Manager, Accountant, Employee.
- **Payroll & salary** — salary structures, revisions, allowances, deductions, overtime, loans/advances, partial payments, payslips, reports.
- **Leave management** — employee self-service leave requests, approvals, automatic balance deduction, payroll integration.
- **Reports** — CSV, Excel (XLSX), and PDF exports.
- Mobile-friendly, responsive AdminLTE interface.

---

## Requirements

- PHP **8.2+** with extensions:
  - `pdo_mysql`, `json`, `mbstring`, `zip`, **`gd`** (required for QR images)
- MySQL **5.7+** or MariaDB **10.x+**
- [Composer](https://getcomposer.org/)
- A web server (Apache/XAMPP recommended, or PHP's built-in server)

---

## Developer Installation

### 1. Clone the repository

```bash
git clone https://github.com/malickumairrehan/graphtic-qr-attendance.git
cd graphtic-qr-attendance
```

### 2. Install PHP dependencies

```bash
composer install
```

> `vendor/` is intentionally git-ignored. If `composer install` fails, ensure the PHP extensions listed above are enabled.

### 3. Configure the environment

```bash
cp .env.example .env
```

Edit `.env` and set your database and app values:

```env
APP_NAME="GraphTick Attendance Management System"
APP_URL="http://localhost/graphtic-qr-attendance/public"
APP_ENV="local"
APP_DEBUG=true
APP_KEY="change-this-to-a-long-random-secret"

DB_HOST="127.0.0.1"
DB_PORT="3306"
DB_NAME="graphtic_qr_attendance"
DB_USER="root"
DB_PASS=""
```

> **Never commit `.env`.** It contains credentials and is git-ignored.

### 4. Create the database and import the schema

```bash
mysql -u root -p -e "CREATE DATABASE graphtic_qr_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

mysql -u root -p graphtic_qr_attendance < database/schema.sql
mysql -u root -p graphtic_qr_attendance < database/migrations/001_payroll_leave.sql
```

### 5. Apply the payroll & salary migration

```bash
php scripts/migrate.php
```

This is **idempotent** — it creates the payroll/leave/organization tables, adds the required columns to existing tables, seeds roles and the default organization, and backfills organization links. Run it again after pulling updates.

### 6. Create the first admin user

The schema does **not** seed a login account. Use the web installer:

```
http://localhost/graphtic-qr-attendance/public/setup.php
```

or

```
http://localhost/graphtic-qr-attendance/public/install.php
```

### 7. Serve the application

Point your web server's document root at the **`public/`** directory, or run the built-in server:

```bash
php -S localhost:8000 -t public
```

Then open `http://localhost:8000`.

---

## Payroll Module Setup

1. Log in as Super Admin.
2. Go to **Payroll → Payroll Settings** and configure currency, salary divisor, late/absence policies, and overtime.
3. Add **Organizations**, **Departments**, and **Employees** under *People & Rules*.
4. Configure **Employee Salaries** (monthly/daily/hourly/contract + allowances/deductions).
5. Configure **Schedules** and **Holidays** (working days, overtime, holiday scope).
6. Create a **Monthly Payroll** period, then **Generate** and **Review** it.
7. Approve, pay (partial or bulk), and download **Payslips**.

Employees can view their own salary, attendance, leaves, and payslips via **My Payroll**.

---

## Useful Scripts

```bash
php scripts/check_requirements.php   # runtime, extensions, dependencies, writable dirs
php scripts/diagnose_assets.php      # URLs, logo, photos, QR assets, kiosk
php scripts/migrate.php              # apply/verify payroll & salary migrations
php scripts/test_payroll_calculator.php
```

---

## Directory Structure

```
app/           Controllers, Core (Auth, Database, View, Permissions), Services, Views
config/        Application configuration
database/      schema.sql and additive migrations
public/        Web root (index.php, kiosk.php, assets, uploads)
scripts/       CLI helpers (migrations, checks, tests)
docs/          Deployment and setup guides
private/       Developer attribution and deployment exclusions
storage/       Logs and backups (git-ignored)
vendor/        Composer dependencies (git-ignored)
```

---

## Security Notes

- Keep `.env`, database backups, and logs out of public/committed paths.
- Enable `gd` for QR generation.
- Use HTTPS in production.
- Review `docs/deployment/14-SECURITY-CHECKLIST.md` before public deployment.

---

## License

**Educational Non-Commercial License v1.0** — see [LICENSE.txt](LICENSE.txt).

Copyright © 2026 Seakumb Digital — Developer: Malick Umair Rehan.
