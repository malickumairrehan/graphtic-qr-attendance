<?php
declare(strict_types=1);

namespace App\Core;

final class Permissions
{
    public const CAPABILITIES = [
        'payroll.view',
        'payroll.manage_settings',
        'payroll.manage_salaries',
        'payroll.generate',
        'payroll.approve',
        'payroll.pay',
        'payroll.manage_deductions',
        'payroll.manage_loans_advances',
        'payroll.manage_holidays',
        'payroll.manage_schedules',
        'payroll.reports',
        'payroll.view_self',
    ];

    private const ROLE_CAPABILITIES = [
        'super-administrator' => ['*'],
        'developer' => ['*'],
        'administrator' => [
            'payroll.view',
            'payroll.manage_salaries',
            'payroll.generate',
            'payroll.approve',
            'payroll.pay',
            'payroll.manage_deductions',
            'payroll.manage_loans_advances',
            'payroll.manage_holidays',
            'payroll.manage_schedules',
            'payroll.reports',
        ],
        'organization-admin' => [
            'payroll.view',
            'payroll.manage_salaries',
            'payroll.generate',
            'payroll.approve',
            'payroll.pay',
            'payroll.reports',
        ],
        'hr-manager' => [
            'payroll.view',
            'payroll.manage_salaries',
            'payroll.manage_holidays',
            'payroll.manage_schedules',
        ],
        'accountant' => [
            'payroll.view',
            'payroll.pay',
            'payroll.manage_deductions',
            'payroll.manage_loans_advances',
            'payroll.reports',
        ],
        'employee' => ['payroll.view_self'],
        'staff-operator' => [],
    ];

    public static function can(string $capability, ?string $role = null): bool
    {
        if ($role === null || $role === '') {
            return false;
        }
        $capabilities = self::ROLE_CAPABILITIES[$role] ?? [];
        if (in_array('*', $capabilities, true)) {
            return true;
        }
        return in_array($capability, $capabilities, true);
    }
}
