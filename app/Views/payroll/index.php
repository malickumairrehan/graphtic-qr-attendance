<?php if (empty($ready)): ?>
<div class="card"><div class="card-body"><div class="alert alert-warning mb-0"><strong>Payroll is temporarily unavailable.</strong><br><?= e($initError ?? 'The module could not be prepared.') ?></div></div></div>
<?php return; endif; ?>
<?php $currency = setting('payroll_currency', 'PKR'); ?>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info"><div class="inner"><h3><?= (int) $stats['employees'] ?></h3><p>Employees in Payroll</p></div><div class="icon"><i class="fas fa-users"></i></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary"><div class="inner"><h3><?= e(number_format((float) $stats['monthly_payroll'], 2)) ?></h3><p>Monthly Payroll (<?= e($currency) ?>)</p></div><div class="icon"><i class="fas fa-money-check-alt"></i></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success"><div class="inner"><h3><?= e(number_format((float) $stats['paid'], 2)) ?></h3><p>Salary Paid</p></div><div class="icon"><i class="fas fa-check-circle"></i></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning"><div class="inner"><h3><?= e(number_format((float) $stats['pending'], 2)) ?></h3><p>Pending Payments</p></div><div class="icon"><i class="fas fa-hourglass-half"></i></div></div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 col-6"><div class="small-box bg-secondary"><div class="inner"><h3><?= e(number_format((float) $stats['deductions'], 2)) ?></h3><p>Total Deductions</p></div><div class="icon"><i class="fas fa-minus-circle"></i></div></div></div>
    <div class="col-md-3 col-6"><div class="small-box bg-info"><div class="inner"><h3><?= e(number_format((float) $stats['overtime'], 2)) ?></h3><p>Overtime Hours</p></div><div class="icon"><i class="fas fa-clock"></i></div></div></div>
    <div class="col-md-3 col-6"><div class="small-box bg-danger"><div class="inner"><h3><?= (int) $stats['attendance_issues'] ?></h3><p>Attendance Issues</p></div><div class="icon"><i class="fas fa-exclamation-triangle"></i></div></div></div>
</div>

<?php if ($pendingLeaves): ?>
<div class="card"><div class="card-header"><h3 class="card-title"><i class="fas fa-envelope-open-text mr-2"></i>Pending Leave Requests</h3><span class="badge badge-warning"><?= count($pendingLeaves) ?> new</span></div><div class="card-body table-responsive">
<table class="table table-sm table-hover"><thead><tr><th>Employee</th><th>Leave Type</th><th>Dates</th><th>Days</th><th>Reason</th><th></th></tr></thead><tbody>
<?php foreach ($pendingLeaves as $l): ?>
<tr>
<td><?= e($l['employee_id'] . ' — ' . $l['full_name']) ?></td>
<td><?= e($l['leave_name']) ?><?= $l['paid'] ? '' : ' <span class="badge badge-secondary">Unpaid</span>' ?></td>
<td><?= e($l['start_date'] . ' to ' . $l['end_date']) ?></td>
<td><?= e($l['days']) ?></td>
<td><?= e($l['reason'] ?: '—') ?></td>
<td class="text-nowrap">
<form method="post" action="<?= url('payroll/leave/review') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $l['id'] ?>"><button name="status" value="Approved" class="btn btn-xs btn-success">Approve</button> <button name="status" value="Rejected" class="btn btn-xs btn-danger">Reject</button></form>
</td>
</tr>
<?php endforeach; ?>
</tbody></table>
</div></div>
<?php endif; ?>

<div class="card filter-card"><div class="card-body">
    <form method="get" class="form-row align-items-end">
        <input type="hidden" name="route" value="payroll">
        <div class="form-group col-md-2"><label>Organization</label><select name="organization_id" class="form-control"><option value="">All</option><?php foreach ($orgs as $o): ?><option value="<?= $o['id'] ?>" <?= (int) $orgId === (int) $o['id'] ? 'selected' : '' ?>><?= e($o['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group col-md-2"><label>Department</label><select name="department_id" class="form-control"><option value="">All</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= (int) $deptId === (int) $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-group col-md-2"><label>Month</label><select name="month" class="form-control"><?php for ($m = 1; $m <= 12; $m++): ?><option value="<?= $m ?>" <?= (int) $month === $m ? 'selected' : '' ?>><?= e(date('F', mktime(0, 0, 0, $m, 1))) ?></option><?php endfor; ?></select></div>
        <div class="form-group col-md-2"><label>Year</label><select name="year" class="form-control"><?php for ($y = (int) date('Y') - 2; $y <= (int) date('Y') + 1; $y++): ?><option value="<?= $y ?>" <?= (int) $year === $y ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?></select></div>
        <div class="form-group col-md-2"><button class="btn btn-primary btn-block">Apply</button></div>
    </form>
</div></div>

<div class="card"><div class="card-header"><h3 class="card-title"><?= e($period ? $period['period_start'] . ' to ' . $period['period_end'] . ' — ' . $period['status'] : 'No payroll period for this month') ?></h3><div class="card-tools"><a href="<?= url('payroll/periods') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-calendar-plus mr-1"></i>Manage Periods</a></div></div><div class="card-body table-responsive">
    <table class="table table-sm table-hover">
        <thead><tr><th>Employee</th><th>Department</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Paid</th><th>Remaining</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= e($it['employee_id'] . ' — ' . $it['full_name']) ?></td>
                <td><?= e($it['department_name'] ?? '—') ?></td>
                <td><?= e(number_format((float) $it['gross_amount'], 2)) ?></td>
                <td><?= e(number_format((float) $it['deduction_amount'], 2)) ?></td>
                <td><strong><?= e(number_format((float) $it['net_amount'], 2)) ?></strong></td>
                <td><?= e(number_format((float) $it['paid_amount'], 2)) ?></td>
                <td><?= e(number_format((float) $it['remaining_amount'], 2)) ?></td>
                <td><span class="badge badge-<?= $it['status'] === 'Paid' ? 'success' : ($it['status'] === 'Partially Paid' ? 'info' : ($it['status'] === 'Approved' ? 'primary' : 'secondary')) ?>"><?= e($it['status']) ?></span></td>
                <td><a class="btn btn-xs btn-outline-secondary" href="<?= url('payroll/item', ['item_id' => $it['id']]) ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$items): ?><tr><td colspan="9" class="text-center text-muted">No payroll records. Generate a payroll period first.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>

<div class="card"><div class="card-header"><h3 class="card-title">Recent Payroll Periods</h3></div><div class="card-body table-responsive">
    <table class="table table-sm"><thead><tr><th>Organization</th><th>Period</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($recentPeriods as $rp): ?><tr><td><?= e($rp['organization_id']) ?></td><td><?= e($rp['period_start'] . ' to ' . $rp['period_end']) ?></td><td><?= e($rp['status']) ?></td><td><a class="btn btn-xs btn-outline-primary" href="<?= url('payroll/review', ['period_id' => $rp['id']]) ?>">Review</a></td></tr><?php endforeach; ?>
    </tbody></table>
</div></div>
