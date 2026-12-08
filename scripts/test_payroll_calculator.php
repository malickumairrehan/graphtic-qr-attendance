<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/Services/PayrollService.php';

use App\Services\PayrollService;

$salary = [
    'method' => 'monthly',
    'basic_salary' => 60000,
    'house_rent_allowance' => 3000,
    'medical_allowance' => 0,
    'transport_allowance' => 0,
    'other_allowances' => 0,
    'overtime_rate' => 0,
    'tax_deduction' => 0,
    'other_deductions' => 1000,
    'working_days' => 26,
    'working_hours' => 8,
];
$facts = [
    'calendar_days' => 30,
    'scheduled_working_days' => 26,
    'present_days' => 24,
    'paid_leave_days' => 0,
    'holiday_days' => 0,
    'unpaid_leave_days' => 2,
    'absence_days' => 0,
    'overtime_hours' => 0,
    'payable_days' => 24,
    'payable_hours' => 0,
    'warnings' => [],
];
$policy = ['payroll_divisor_type' => 'fixed30', 'payroll_absence_policy' => 'deduct', 'payroll_rounding' => '2'];

$r = PayrollService::calculate($salary, $facts, $policy);
// gross = 63000; deductions = 4000 (unpaid leave) + 1000 (other) = 5000; net = 58000
if (abs($r['net_amount'] - 58000) > 0.001) {
    fwrite(STDERR, "Monthly scenario failed: expected 58000, got {$r['net_amount']}\n");
    exit(1);
}
if (abs($r['deduction_amount'] - 5000) > 0.001) {
    fwrite(STDERR, "Deduction total failed: expected 5000, got {$r['deduction_amount']}\n");
    exit(1);
}

// Daily wage: 20 present days * 500 = 10000 gross, no deductions.
$daily = PayrollService::calculate(
    ['method' => 'daily', 'daily_rate' => 500, 'working_hours' => 8],
    ['payable_days' => 20, 'payable_hours' => 0, 'unpaid_leave_days' => 0, 'absence_days' => 0, 'overtime_hours' => 0, 'warnings' => []],
    ['payroll_divisor_type' => 'fixed30', 'payroll_absence_policy' => 'review', 'payroll_rounding' => '2']
);
if (abs($daily['gross_amount'] - 10000) > 0.001) {
    fwrite(STDERR, "Daily scenario failed: expected 10000, got {$daily['gross_amount']}\n");
    exit(1);
}

// Hourly: 160 hours * 20 = 3200.
$hourly = PayrollService::calculate(
    ['method' => 'hourly', 'hourly_rate' => 20],
    ['payable_days' => 0, 'payable_hours' => 160, 'unpaid_leave_days' => 0, 'absence_days' => 0, 'overtime_hours' => 0, 'warnings' => []],
    ['payroll_rounding' => '2']
);
if (abs($hourly['gross_amount'] - 3200) > 0.001) {
    fwrite(STDERR, "Hourly scenario failed: expected 3200, got {$hourly['gross_amount']}\n");
    exit(1);
}

echo "Payroll calculator scenarios passed\n";
