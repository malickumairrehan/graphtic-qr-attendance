# GraphTick Payroll & Leave Module

Payroll & Leave uses an additive, automatic initializer in `app/Services/PayrollService.php`. When an authorized user opens the module or submits a payroll/leave action, the application checks the existing base tables and creates only missing payroll-owned structures with `CREATE TABLE IF NOT EXISTS`.

The initializer also inserts default leave types and payroll settings only when those records are missing. It does not alter existing attendance, people, users, QR, settings, schedules, or reporting tables, and it never deletes or resets payroll data.

The SQL file `database/migrations/001_payroll_leave.sql` is retained as a technical reference. Manual SQL import is not required for normal installation or activation.