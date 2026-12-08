<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Services\PayrollService;

final class PortalController extends BaseController
{
    private function linkedPerson(): ?array
    {
        return Database::fetch(
            'SELECT p.*, d.name AS department_name, o.name AS organization_name
             FROM people p
             LEFT JOIN departments d ON d.id = p.department_id
             LEFT JOIN organizations o ON o.id = p.organization_id
             WHERE p.user_id = ? LIMIT 1',
            [Auth::id()]
        );
    }

    public function index(): void
    {
        $this->can('payroll.view_self');
        $person = $this->linkedPerson();
        if (!$person) {
            view('portal/payroll', ['title' => 'My Payroll', 'person' => null]);
            return;
        }

        $today = date('Y-m-d');
        $salary = PayrollService::activeStructure((int) $person['id'], $today);
        $start = date('Y-m-01');
        $end = date('Y-m-t');
        $facts = $salary ? PayrollService::periodFacts($person, $start, $end) : null;

        PayrollService::recalculateLeaveBalances((int) $person['id'], (int) date('Y'));
        $leaves = Database::fetchAll(
            'SELECT elb.*, plt.name AS leave_name, plt.paid
             FROM employee_leave_balances elb
             JOIN payroll_leave_types plt ON plt.id = elb.leave_type_id
             WHERE elb.person_id=? AND elb.year=? ORDER BY plt.name',
            [(int) $person['id'], (int) date('Y')]
        );

        $leaveTypes = Database::fetchAll('SELECT * FROM payroll_leave_types WHERE status="Active" ORDER BY name');
        $myLeaves = Database::fetchAll(
            'SELECT lr.*, plt.name AS leave_name, plt.paid
             FROM payroll_leave_requests lr
             JOIN payroll_leave_types plt ON plt.id = lr.leave_type_id
             WHERE lr.person_id=? ORDER BY lr.created_at DESC LIMIT 30',
            [(int) $person['id']]
        );

        $items = Database::fetchAll(
            'SELECT pi.*, pp.period_start, pp.period_end, pp.month, pp.year
             FROM payroll_items pi
             JOIN payroll_periods pp ON pp.id = pi.period_id
             WHERE pi.person_id=? ORDER BY pp.year DESC, pp.month DESC LIMIT 12',
            [(int) $person['id']]
        );

        $payslips = Database::fetchAll(
            'SELECT * FROM payslip_records WHERE person_id=? ORDER BY id DESC',
            [(int) $person['id']]
        );

        view('portal/payroll', compact('person', 'salary', 'facts', 'leaves', 'leaveTypes', 'myLeaves', 'items', 'payslips') + ['title' => 'My Payroll']);
    }

    public function applyLeave(): void
    {
        $this->can('payroll.view_self');
        $this->csrf();
        $person = $this->linkedPerson();
        if (!$person) {
            flash('error', 'Your account is not linked to an employee record.');
            redirect('my/payroll');
        }
        $leaveTypeId = (int) ($_POST['leave_type_id'] ?? 0);
        $start = trim((string) ($_POST['start_date'] ?? ''));
        $end = trim((string) ($_POST['end_date'] ?? ''));
        if ($leaveTypeId <= 0 || $start === '' || $end === '' || $end < $start) {
            flash('error', 'Select a valid leave type and date range.');
            redirect('my/payroll');
        }
        $days = max(1, (int) ((strtotime($end) - strtotime($start)) / 86400) + 1);
        Database::insert(
            'INSERT INTO payroll_leave_requests (person_id, leave_type_id, start_date, end_date, days, reason, status, created_by) VALUES (?,?,?,?,?,?,?,?)',
            [(int) $person['id'], $leaveTypeId, $start, $end, $days, trim((string) ($_POST['reason'] ?? '')), 'Pending', Auth::id()]
        );
        activity('Leave Request Submitted', 'payroll_leave_requests');
        flash('success', 'Leave request submitted for approval.');
        redirect('my/payroll');
    }

    public function payslip(): void
    {
        $this->can('payroll.view_self');
        $person = $this->linkedPerson();
        $itemId = (int) ($_GET['item_id'] ?? 0);
        $item = Database::fetch('SELECT * FROM payroll_items WHERE id=? AND person_id=?', [$itemId, $person['id'] ?? 0]);
        if (!$item) {
            flash('error', 'Payslip not found.');
            redirect('my/payroll');
        }
        PayrollService::generatePayslip($itemId);
        $item = Database::fetch(
            'SELECT pi.*, p.person_id AS employee_id, p.full_name, p.position_role, p.email,
                    d.name AS department_name, o.name AS organization_name,
                    pp.period_start, pp.period_end, pp.month, pp.year
             FROM payroll_items pi JOIN people p ON p.id=pi.person_id
             LEFT JOIN departments d ON d.id=p.department_id LEFT JOIN organizations o ON o.id=pi.organization_id
             LEFT JOIN payroll_periods pp ON pp.id=pi.period_id WHERE pi.id=?',
            [$itemId]
        );
        $earnings = Database::fetchAll('SELECT * FROM payroll_earnings WHERE payroll_item_id=?', [$itemId]);
        $deductions = Database::fetchAll('SELECT * FROM payroll_deductions WHERE payroll_item_id=?', [$itemId]);
        $payments = PayrollService::paymentsForItem($itemId);
        $payslip = Database::fetch('SELECT * FROM payslip_records WHERE payroll_item_id=?', [$itemId]);
        view('payroll/payslip', compact('item', 'earnings', 'deductions', 'payments', 'payslip') + ['title' => 'Payslip'], false);
    }
}
