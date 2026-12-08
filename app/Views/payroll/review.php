<div class="card"><div class="card-header"><h3 class="card-title">Payroll Review — <?= e($period['period_start'] . ' to ' . $period['period_end']) ?></h3><div class="card-tools">
    <span class="badge badge-<?= $period['status'] === 'Paid' ? 'success' : ($period['status'] === 'Finalized' ? 'primary' : 'secondary') ?> mr-2"><?= e($period['status']) ?></span>
    <a href="<?= url('payroll/periods') ?>" class="btn btn-sm btn-light">Back</a>
</div></div><div class="card-body">
    <div class="row mb-3">
        <div class="col-md-3"><strong>Gross:</strong> <?= e(number_format((float) $totals['gross'], 2)) ?></div>
        <div class="col-md-3"><strong>Deductions:</strong> <?= e(number_format((float) $totals['deductions'], 2)) ?></div>
        <div class="col-md-3"><strong>Net:</strong> <?= e(number_format((float) $totals['net'], 2)) ?></div>
        <div class="col-md-3">
            <?php if ($items && !in_array($period['status'], ['Locked', 'Finalized', 'Paid'], true)): ?>
                <form method="post" action="<?= url('payroll/payments/bulk') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="period_id" value="<?= $period['id'] ?>"><input type="hidden" name="method" value="bank_transfer"><input type="hidden" name="payment_date" value="<?= date('Y-m-d') ?>"><button class="btn btn-sm btn-success"><i class="fas fa-check-double mr-1"></i>Bulk Pay All</button></form>
            <?php endif; ?>
        </div>
    </div>
    <div class="table-responsive"><table class="table table-sm table-hover">
        <thead><tr><th>Employee</th><th>Dept</th><th>Gross</th><th>Deductions</th><th>Net</th><th>Paid</th><th>Remaining</th><th>Status</th><th></th></tr></thead>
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
                <td class="text-nowrap">
                    <a class="btn btn-xs btn-outline-secondary" href="<?= url('payroll/item', ['item_id' => $it['id']]) ?>">View</a>
                    <?php if (in_array($it['status'], ['Draft', 'Under Review', 'On Hold'], true)): ?>
                        <form method="post" action="<?= url('payroll/approve') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="item_id" value="<?= $it['id'] ?>"><button class="btn btn-xs btn-primary">Approve</button></form>
                    <?php endif; ?>
                    <a class="btn btn-xs btn-outline-info" href="<?= url('payroll/payslip', ['item_id' => $it['id']]) ?>">Payslip</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$items): ?><tr><td colspan="9" class="text-center text-muted">No records. Generate payroll first.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div></div>
