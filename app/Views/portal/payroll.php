<?php if (!$person): ?>
<div class="card"><div class="card-body"><div class="alert alert-info mb-0">Your account is not linked to an employee record. Contact an administrator.</div></div></div>
<?php return; endif; ?>
<?php $currency = setting('payroll_currency', 'PKR'); ?>
<div class="row">
    <div class="col-md-4 col-6"><div class="small-box bg-primary"><div class="inner"><h3><?= e(number_format((float) ($salary['basic_salary'] ?? 0), 2)) ?></h3><p>Basic Salary</p></div><div class="icon"><i class="fas fa-money-bill"></i></div></div></div>
    <div class="col-md-4 col-6"><div class="small-box bg-info"><div class="inner"><h3><?= e(number_format((float) ($facts['present_days'] ?? 0), 1)) ?></h3><p>Present Days (<?= e($facts['scheduled_working_days'] ?? 0) ?> working)</p></div><div class="icon"><i class="fas fa-clipboard-check"></i></div></div></div>
    <div class="col-md-4 col-6"><div class="small-box bg-success"><div class="inner"><h3><?= e(number_format((float) ($facts['overtime_hours'] ?? 0), 1)) ?></h3><p>Overtime Hours</p></div><div class="icon"><i class="fas fa-clock"></i></div></div></div>
</div>

<div class="card"><div class="card-header"><h3 class="card-title">My Payroll History</h3></div><div class="card-body table-responsive">
<table class="table table-sm table-hover"><thead><tr><th>Period</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Paid</th><th>Remaining</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($items as $it): ?>
    <tr>
        <td><?= e($it['month'] . '/' . $it['year']) ?></td>
        <td><?= e(number_format((float) $it['gross_amount'], 2)) ?></td>
        <td><?= e(number_format((float) $it['deduction_amount'], 2)) ?></td>
        <td><strong><?= e(number_format((float) $it['net_amount'], 2)) ?></strong></td>
        <td><?= e(number_format((float) $it['paid_amount'], 2)) ?></td>
        <td><?= e(number_format((float) $it['remaining_amount'], 2)) ?></td>
        <td><span class="badge badge-<?= $it['status'] === 'Paid' ? 'success' : ($it['status'] === 'Partially Paid' ? 'info' : 'secondary') ?>"><?= e($it['status']) ?></span></td>
        <td><a class="btn btn-xs btn-outline-info" href="<?= url('my/payslip', ['item_id' => $it['id']]) ?>">Payslip</a></td>
    </tr>
<?php endforeach; ?>
<?php if (!$items): ?><tr><td colspan="8" class="text-center text-muted">No payroll history yet.</td></tr><?php endif; ?>
</tbody></table>
</div></div>

<div class="row">
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><h3 class="card-title">Apply for Leave</h3></div><div class="card-body">
            <form method="post" action="<?= url('my/leave') ?>"><?= csrf_field() ?>
                <div class="form-group"><label>Leave Type</label><select name="leave_type_id" class="form-control" required><option value="">Select leave type</option><?php foreach ($leaveTypes as $lt): ?><option value="<?= $lt['id'] ?>"><?= e($lt['name']) ?><?= $lt['paid'] ? '' : ' (Unpaid)' ?></option><?php endforeach; ?></select></div>
                <div class="form-row">
                    <div class="form-group col-6"><label>Start Date</label><input type="date" name="start_date" class="form-control" required></div>
                    <div class="form-group col-6"><label>End Date</label><input type="date" name="end_date" class="form-control" required></div>
                </div>
                <div class="form-group"><label>Reason</label><textarea name="reason" class="form-control" rows="2"></textarea></div>
                <button class="btn btn-primary btn-block">Submit Leave Request</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><h3 class="card-title">My Leave Requests</h3></div><div class="card-body table-responsive">
            <table class="table table-sm"><thead><tr><th>Type</th><th>Dates</th><th>Days</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($myLeaves as $l): ?><tr><td><?= e($l['leave_name']) ?></td><td><?= e($l['start_date'] . ' to ' . $l['end_date']) ?></td><td><?= e($l['days']) ?></td><td><span class="badge badge-<?= $l['status'] === 'Approved' ? 'success' : ($l['status'] === 'Rejected' ? 'danger' : 'warning') ?>"><?= e($l['status']) ?></span></td></tr><?php endforeach; ?>
            <?php if (!$myLeaves): ?><tr><td colspan="4" class="text-center text-muted">No leave requests yet.</td></tr><?php endif; ?>
            </tbody></table>
        </div></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><h3 class="card-title">My Leave Balances</h3></div><div class="card-body table-responsive">
            <table class="table table-sm"><thead><tr><th>Type</th><th>Entitled</th><th>Used</th><th>Remaining</th></tr></thead><tbody>
            <?php foreach ($leaves as $l): ?><tr><td><?= e($l['leave_name']) ?></td><td><?= e($l['entitled_days']) ?></td><td><?= e($l['used_days']) ?></td><td><?= e($l['balance']) ?></td></tr><?php endforeach; ?>
            <?php if (!$leaves): ?><tr><td colspan="4" class="text-center text-muted">No leave balances recorded.</td></tr><?php endif; ?>
            </tbody></table>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><h3 class="card-title">My Payslips</h3></div><div class="card-body">
            <?php if ($payslips): ?><ul class="list-group"><?php foreach ($payslips as $ps): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($ps['payslip_no']) ?></span><a class="btn btn-xs btn-outline-secondary" href="<?= url('my/payslip', ['item_id' => $ps['payroll_item_id']]) ?>">View</a></li><?php endforeach; ?></ul><?php else: ?><p class="text-muted mb-0">No payslips yet.</p><?php endif; ?>
        </div></div>
    </div>
</div>
