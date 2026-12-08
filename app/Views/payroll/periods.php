<div class="card"><div class="card-header"><h3 class="card-title">Create Payroll Period</h3></div><div class="card-body">
<form method="post" action="<?= url('payroll/periods/create') ?>" class="form-row align-items-end"><?= csrf_field() ?>
    <div class="form-group col-md-3"><label>Organization</label><select name="organization_id" class="form-control" required><?php foreach ($organizations as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['name']) ?></option><?php endforeach; ?></select></div>
    <div class="form-group col-md-3"><label>Month</label><select name="month" class="form-control"><?php for ($m = 1; $m <= 12; $m++): ?><option value="<?= $m ?>" <?= (int) date('n') === $m ? 'selected' : '' ?>><?= e(date('F', mktime(0, 0, 0, $m, 1))) ?></option><?php endfor; ?></select></div>
    <div class="form-group col-md-3"><label>Year</label><select name="year" class="form-control"><?php for ($y = (int) date('Y') - 1; $y <= (int) date('Y') + 1; $y++): ?><option value="<?= $y ?>" <?= (int) date('Y') === $y ? 'selected' : '' ?>><?= $y ?></option><?php endfor; ?></select></div>
    <div class="form-group col-md-3"><button class="btn btn-primary btn-block">Create Period</button></div>
</form>
</div></div>

<div class="card"><div class="card-header"><h3 class="card-title">Payroll Periods</h3></div><div class="card-body table-responsive">
<table class="table table-sm table-hover"><thead><tr><th>Organization</th><th>Period</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($periods as $pp): ?>
    <tr>
        <td><?= e($pp['organization_name']) ?></td>
        <td><?= e($pp['period_start'] . ' to ' . $pp['period_end']) ?></td>
        <td><span class="badge badge-<?= $pp['status'] === 'Paid' ? 'success' : ($pp['status'] === 'Finalized' ? 'primary' : ($pp['status'] === 'Locked' ? 'warning' : 'secondary')) ?>"><?= e($pp['status']) ?></span></td>
        <td>
            <a class="btn btn-xs btn-outline-primary" href="<?= url('payroll/review', ['period_id' => $pp['id']]) ?>">Review</a>
            <?php if (!in_array($pp['status'], ['Locked', 'Finalized', 'Paid'], true)): ?>
                <form method="post" action="<?= url('payroll/generate') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="period_id" value="<?= $pp['id'] ?>"><button class="btn btn-xs btn-success">Generate</button></form>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
<?php if (!$periods): ?><tr><td colspan="4" class="text-center text-muted">No periods yet.</td></tr><?php endif; ?>
</tbody></table>
</div></div>
