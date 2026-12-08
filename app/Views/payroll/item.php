<?php $facts = json_decode($item['attendance_summary_json'] ?? '[]', true) ?: []; $currency = setting('payroll_currency', 'PKR'); ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card"><div class="card-header"><h3 class="card-title"><?= e($item['employee_id'] . ' — ' . $item['full_name']) ?></h3><div class="card-tools"><a href="javascript:history.back()" class="btn btn-sm btn-light">Back</a></div></div><div class="card-body">
            <div class="row text-center mb-3">
                <div class="col-md-3"><div class="p-2 rounded bg-light"><div class="text-muted">Gross</div><div class="h5 mb-0"><?= e(number_format((float) $item['gross_amount'], 2)) ?></div></div></div>
                <div class="col-md-3"><div class="p-2 rounded bg-light"><div class="text-muted">Deductions</div><div class="h5 mb-0"><?= e(number_format((float) $item['deduction_amount'], 2)) ?></div></div></div>
                <div class="col-md-3"><div class="p-2 rounded bg-light"><div class="text-muted">Net</div><div class="h5 mb-0"><?= e(number_format((float) $item['net_amount'], 2)) ?></div></div></div>
                <div class="col-md-3"><div class="p-2 rounded bg-light"><div class="text-muted">Remaining</div><div class="h5 mb-0"><?= e(number_format((float) $item['remaining_amount'], 2)) ?></div></div></div>
            </div>

            <h5>Attendance Summary</h5>
            <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Calendar Days</th><th>Working Days</th><th>Present</th><th>Absent</th><th>Holidays</th><th>Paid Leave</th><th>Unpaid Leave</th><th>Overtime</th></tr></thead><tbody><tr>
                <td><?= (int) ($facts['calendar_days'] ?? 0) ?></td>
                <td><?= (int) ($facts['scheduled_working_days'] ?? 0) ?></td>
                <td><?= e($facts['present_days'] ?? 0) ?></td>
                <td><?= (int) ($facts['absence_days'] ?? 0) ?></td>
                <td><?= (int) ($facts['holiday_days'] ?? 0) ?></td>
                <td><?= e($facts['paid_leave_days'] ?? 0) ?></td>
                <td><?= e($facts['unpaid_leave_days'] ?? 0) ?></td>
                <td><?= e($facts['overtime_hours'] ?? 0) ?>h</td>
            </tr></tbody></table></div>

            <div class="row">
                <div class="col-md-6">
                    <h5>Earnings</h5>
                    <table class="table table-sm"><thead><tr><th>Item</th><th class="text-right">Amount</th></tr></thead><tbody>
                    <?php foreach ($earnings as $e): ?><tr><td><?= e($e['label']) ?></td><td class="text-right"><?= e(number_format((float) $e['amount'], 2)) ?></td></tr><?php endforeach; ?>
                    </tbody></table>
                </div>
                <div class="col-md-6">
                    <h5>Deductions</h5>
                    <table class="table table-sm"><thead><tr><th>Item</th><th class="text-right">Amount</th></tr></thead><tbody>
                    <?php foreach ($deductions as $d): ?><tr><td><?= e($d['label']) ?><?= $d['reason'] ? '<br><small class="text-muted">' . e($d['reason']) . '</small>' : '' ?></td><td class="text-right"><?= e(number_format((float) $d['amount'], 2)) ?></td></tr><?php endforeach; ?>
                    </tbody></table>
                </div>
            </div>
        </div></div>
    </div>

    <div class="col-lg-4">
        <div class="card"><div class="card-header"><h3 class="card-title">Record Payment</h3></div><div class="card-body">
            <form method="post" action="<?= url('payroll/payments/store') ?>"><?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                <div class="form-group"><label>Amount (max <?= e(number_format((float) $item['remaining_amount'], 2)) ?>)</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
                <div class="form-row">
                    <div class="form-group col-6"><label>Method</label><select name="method" class="form-control"><?php foreach (['cash', 'bank_transfer', 'online', 'cheque', 'other'] as $m): ?><option value="<?= $m ?>"><?= e(ucwords(str_replace('_', ' ', $m))) ?></option><?php endforeach; ?></select></div>
                    <div class="form-group col-6"><label>Date</label><input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                </div>
                <div class="form-group"><label>Transaction Ref (optional)</label><input name="transaction_ref" class="form-control"></div>
                <div class="form-group"><label>Notes</label><input name="notes" class="form-control"></div>
                <button class="btn btn-primary btn-block">Record Payment</button>
            </form>
        </div></div>

        <div class="card"><div class="card-header"><h3 class="card-title">Payment History</h3></div><div class="card-body table-responsive">
            <table class="table table-sm"><thead><tr><th>Date</th><th>Method</th><th>Amount</th><th></th></tr></thead><tbody>
            <?php foreach ($payments as $pm): ?><tr><td><?= e($pm['payment_date']) ?></td><td><?= e(ucwords(str_replace('_', ' ', $pm['payment_method']))) ?></td><td><?= e(number_format((float) $pm['amount'], 2)) ?></td><td><a href="<?= url('payroll/payments/receipt', ['payment_id' => $pm['id']]) ?>" class="btn btn-xs btn-outline-secondary">Receipt</a></td></tr><?php endforeach; ?>
            <?php if (!$payments): ?><tr><td colspan="4" class="text-center text-muted">No payments yet.</td></tr><?php endif; ?>
            </tbody></table>
        </div></div>

        <div class="card"><div class="card-header"><h3 class="card-title">Authorized Override</h3></div><div class="card-body">
            <form method="post" action="<?= url('payroll/override') ?>"><?= csrf_field() ?>
                <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                <div class="form-group"><label>New Net Amount</label><input type="number" step="0.01" min="0" name="net_amount" class="form-control" value="<?= e($item['net_amount']) ?>"></div>
                <div class="form-group"><label class="required">Reason</label><textarea name="reason" class="form-control" required></textarea></div>
                <button class="btn btn-warning btn-block">Apply Override</button>
            </form>
        </div></div>
    </div>
</div>
