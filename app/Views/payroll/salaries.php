<div class="card"><div class="card-header"><h3 class="card-title"><i class="fas fa-user-tag mr-2"></i>Salary Structures</h3><div class="card-tools"><a href="<?= url('payroll/salaries/form') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i>Configure Salary</a></div></div><div class="card-body">
<form method="get" class="form-row mb-3">
    <input type="hidden" name="route" value="payroll/salaries">
    <div class="form-group col-md-3"><input type="text" name="q" class="form-control" placeholder="Search name or ID" value="<?= e($filters['q']) ?>"></div>
    <div class="form-group col-md-2"><select name="organization_id" class="form-control"><option value="">All orgs</option><?php foreach ($organizations as $o): ?><option value="<?= $o['id'] ?>" <?= (int) $filters['organization_id'] === (int) $o['id'] ? 'selected' : '' ?>><?= e($o['name']) ?></option><?php endforeach; ?></select></div>
    <div class="form-group col-md-2"><select name="department_id" class="form-control"><option value="">All departments</option><?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= (int) $filters['department_id'] === (int) $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
    <div class="form-group col-md-2"><select name="status" class="form-control"><option value="">All statuses</option><option value="Active" <?= $filters['status'] === 'Active' ? 'selected' : '' ?>>Active</option><option value="Inactive" <?= $filters['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div class="form-group col-md-2"><button class="btn btn-outline-primary btn-block">Filter</button></div>
</form>
<div class="table-responsive"><table class="table table-sm table-hover">
<thead><tr><th>Employee</th><th>Dept</th><th>Type</th><th>Basic</th><th>Allowances</th><th>Effective From</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach ($salaries as $s): ?>
    <?php $allow = (float) $s['house_rent_allowance'] + (float) $s['medical_allowance'] + (float) $s['transport_allowance'] + (float) $s['other_allowances']; ?>
    <tr>
        <td><?= e($s['employee_id'] . ' — ' . $s['full_name']) ?></td>
        <td><?= e($s['department_name'] ?? '—') ?></td>
        <td><span class="badge badge-secondary"><?= e(ucfirst($s['method'])) ?></span></td>
        <td><?= e(number_format((float) $s['basic_salary'], 2)) ?></td>
        <td><?= e(number_format($allow, 2)) ?></td>
        <td><?= e($s['effective_from']) ?></td>
        <td><span class="badge badge-<?= $s['status'] === 'Active' ? 'success' : 'secondary' ?>"><?= e($s['status']) ?></span></td>
        <td>
            <a class="btn btn-xs btn-outline-secondary" href="<?= url('payroll/salaries/form', ['id' => $s['id']]) ?>">Edit</a>
            <a class="btn btn-xs btn-outline-info" href="<?= url('payroll/salaries/history', ['person_id' => $s['person_id']]) ?>">History</a>
        </td>
    </tr>
<?php endforeach; ?>
<?php if (!$salaries): ?><tr><td colspan="8" class="text-center text-muted">No salary structures found.</td></tr><?php endif; ?>
</tbody></table></div>
</div></div>

<div class="row">
    <div class="col-lg-5">
        <div class="card"><div class="card-header"><h3 class="card-title">Leave Types</h3></div><div class="card-body">
            <form method="post" action="<?= url('payroll/leave-type') ?>"><?= csrf_field() ?>
                <div class="form-row">
                    <div class="form-group col-6"><label>Name</label><input name="name" class="form-control" required placeholder="Annual Leave"></div>
                    <div class="form-group col-6"><label>Annual allowance</label><input type="number" min="0" step="0.5" name="annual_allowance" class="form-control" value="0"></div>
                    <div class="form-group col-6"><label>Accrual</label><select name="accrual_method" class="form-control"><option value="annual">Annual</option><option value="monthly">Monthly</option><option value="manual">Manual</option></select></div>
                    <div class="form-group col-6 d-flex align-items-end"><label class="mb-0"><input type="checkbox" name="paid" checked> Paid leave</label></div>
                </div>
                <button class="btn btn-primary btn-block">Save Leave Type</button>
            </form>
            <ul class="list-group list-group-flush mt-3"><?php foreach ($leaveTypes as $t): ?><li class="list-group-item px-0 d-flex justify-content-between"><span><?= e($t['name']) ?></span><span class="badge badge-<?= $t['paid'] ? 'success' : 'secondary' ?>"><?= e($t['annual_allowance']) ?> days</span></li><?php endforeach; ?></ul>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card"><div class="card-header"><h3 class="card-title">Leave Requests</h3></div><div class="card-body">
            <form method="post" action="<?= url('payroll/leave') ?>"><?= csrf_field() ?>
                <div class="form-row">
                    <div class="form-group col-md-3"><label>Employee</label><select name="person_id" class="form-control" required><?php foreach ($people as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['full_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group col-md-2"><label>Type</label><select name="leave_type_id" class="form-control" required><?php foreach ($leaveTypes as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group col-md-2"><label>Start</label><input type="date" name="start_date" class="form-control" required></div>
                    <div class="form-group col-md-2"><label>End</label><input type="date" name="end_date" class="form-control" required></div>
                    <div class="form-group col-md-3"><label>Reason</label><input name="reason" class="form-control"></div>
                </div>
                <button class="btn btn-outline-primary">Submit Leave Request</button>
            </form>
            <div class="table-responsive mt-3"><table class="table table-sm"><thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Status</th><th></th></tr></thead><tbody>
            <?php foreach ($leaveRequests as $l): ?><tr><td><?= e($l['full_name']) ?></td><td><?= e($l['leave_name']) ?></td><td><?= e($l['start_date'] . ' to ' . $l['end_date']) ?></td><td><span class="badge badge-<?= $l['status'] === 'Approved' ? 'success' : ($l['status'] === 'Rejected' ? 'danger' : 'warning') ?>"><?= e($l['status']) ?></span></td><td><?php if ($l['status'] === 'Pending'): ?><form method="post" action="<?= url('payroll/leave/review') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $l['id'] ?>"><button name="status" value="Approved" class="btn btn-xs btn-success">Approve</button> <button name="status" value="Rejected" class="btn btn-xs btn-danger">Reject</button></form><?php endif; ?></td></tr><?php endforeach; ?>
            </tbody></table></div>
        </div></div>
    </div>
</div>
