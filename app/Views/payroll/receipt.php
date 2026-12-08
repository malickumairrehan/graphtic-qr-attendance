<?php $currency = setting('payroll_currency', 'PKR'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Payment Receipt <?= e($payment['receipt_no'] ?? '') ?></title>
    <link rel="stylesheet" href="assets/vendor/adminlte.min.css">
    <style>body{background:#fff;font-size:14px}.receipt-wrap{max-width:560px;margin:20px auto;padding:24px;border:1px solid #e4ebf3}.amount{text-align:right}@media print{.no-print{display:none}}</style>
</head>
<body>
<div class="receipt-wrap">
    <div class="d-flex justify-content-between mb-3">
        <div><div class="font-weight-bold"><?= e($payment['organization_name'] ?? organization_name()) ?></div><div>Payment Receipt</div></div>
        <div class="no-print"><button class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
    </div>
    <table class="table table-bordered table-sm">
        <tr><th>Receipt No</th><td><?= e($payment['receipt_no'] ?? '—') ?></td></tr>
        <tr><th>Employee</th><td><?= e($payment['employee_id'] . ' — ' . $payment['full_name']) ?></td></tr>
        <tr><th>Payment Date</th><td><?= e($payment['payment_date']) ?></td></tr>
        <tr><th>Method</th><td><?= e(ucwords(str_replace('_', ' ', $payment['payment_method']))) ?></td></tr>
        <tr><th>Transaction Ref</th><td><?= e($payment['transaction_ref'] ?? '—') ?></td></tr>
        <tr><th>Amount (<?= e($currency) ?>)</th><td class="amount"><strong><?= e(number_format((float) $payment['amount'], 2)) ?></strong></td></tr>
        <tr><th>Status</th><td><?= e(ucfirst($payment['status'])) ?></td></tr>
        <?php if (!empty($payment['notes'])): ?><tr><th>Notes</th><td><?= e($payment['notes']) ?></td></tr><?php endif; ?>
    </table>
</div>
</body>
</html>
