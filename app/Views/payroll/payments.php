<div class="card"><div class="card-header"><h3 class="card-title">Salary Payments</h3><div class="card-tools"><form method="get" class="form-inline"><input type="hidden" name="route" value="payroll/payments"><input type="text" name="q" class="form-control form-control-sm mr-2" placeholder="Search" value="<?= e($q) ?>"><button class="btn btn-sm btn-outline-primary">Search</button></form></div></div><div class="card-body table-responsive">
<table class="table table-sm table-hover"><thead><tr><th>Employee</th><th>Date</th><th>Method</th><th>Amount</th><th>Transaction Ref</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($payments as $pm): ?>
    <tr>
        <td><?= e($pm['employee_id'] . ' — ' . $pm['full_name']) ?></td>
        <td><?= e($pm['payment_date']) ?></td>
        <td><?= e(ucwords(str_replace('_', ' ', $pm['payment_method']))) ?></td>
        <td><?= e(number_format((float) $pm['amount'], 2)) ?></td>
        <td><?= e($pm['transaction_ref'] ?? '—') ?></td>
        <td><span class="badge badge-<?= $pm['status'] === 'completed' ? 'success' : ($pm['status'] === 'reversed' ? 'danger' : 'warning') ?>"><?= e($pm['status']) ?></span></td>
        <td class="text-nowrap">
            <a class="btn btn-xs btn-outline-secondary" href="<?= url('payroll/payments/receipt', ['payment_id' => $pm['id']]) ?>">Receipt</a>
            <?php if ($pm['status'] !== 'reversed'): ?>
                <form method="post" action="<?= url('payroll/payments/reverse') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="payment_id" value="<?= $pm['id'] ?>"><input type="hidden" name="reason" value="Manual reversal"><button class="btn btn-xs btn-outline-danger">Reverse</button></form>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
<?php if (!$payments): ?><tr><td colspan="7" class="text-center text-muted">No payments found.</td></tr><?php endif; ?>
</tbody></table>
<?= pagination_links($p) ?>
</div></div>
