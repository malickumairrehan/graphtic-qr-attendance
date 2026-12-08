# GraphTick Payroll & Leave Setup

## Automatic activation

Payroll & Leave is initialized automatically through the normal application page. Sign in with an authorized Administrator, Developer, or Super Administrator account and open **Payroll & Leave**. The application verifies the existing base tables, creates only missing payroll/leave-owned tables, and inserts only missing default leave types and payroll settings.

Customers do not need to open phpMyAdmin, import SQL, run a migration command, or edit database tables. The initializer is idempotent and safe to retry. Existing attendance, people, QR, users, roles, schedules, settings, and reports tables are not altered.

Create a normal database backup before major production changes. The file `database/migrations/001_payroll_leave.sql` remains as a technical reference and compatibility record; it is not a required customer procedure.

## Current implemented workflow

- Configure payment cycle, salary method, divisor, late policy, absence policy, currency, rounding, overtime flag, and approval requirement.
- Add effective-dated monthly, daily, or hourly salary structures for active people.
- Create leave types with allowance, paid/unpaid classification, and accrual method.
- Submit and approve/reject leave requests.
- Open a deterministic payroll preview for a date range.
- Calculate a draft payroll batch with itemized earnings/deductions JSON and a rule snapshot.

Payroll calculation uses existing attendance records and approved leave. Pending or rejected leave is not treated as approved leave.

## If automatic initialization fails

The page displays a safe error without exposing SQL, credentials, or filesystem paths. Check that the configured database is reachable, the application database account has the normal permissions required by the installation, and the existing base tables are present. Reload Payroll & Leave after correcting the connection. No destructive reset is performed.

## Important limitations in this release

The storage and core workflow exist for payroll batches, adjustments, audit events, and leave. The current interface does not yet expose every advanced workflow, including overtime approval entry, loan/advance ledger screens, payslip PDF generation, full payroll finalization/reversal screens, scheduled jobs, and payroll-specific exports. Do not represent a calculated draft as finalized or paid.

Tax and statutory deductions are intentionally not hardcoded. Configure and review them for the applicable jurisdiction before production use.

## Calculation behavior

The service supports monthly, daily, and hourly methods and configurable divisors. Payroll uses actual attendance and approved leave records for the selected period and reports missing or incomplete data through calculation warnings where applicable.