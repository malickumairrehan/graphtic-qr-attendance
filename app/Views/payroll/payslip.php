<?php $currency = setting('payroll_currency', 'PKR'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Payslip <?= e($payslip['payslip_no'] ?? '') ?></title>
    <link rel="stylesheet" href="assets/vendor/adminlte.min.css">
    <style>
        body { background:#fff; font-size:14px; }
        .payslip-wrap { max-width: 820px; margin: 20px auto; padding: 24px; border:1px solid #e4ebf3; }
        .brand { font-weight:700; font-size:18px; }
        table { width:100%; }
        th, td { padding:6px 8px; }
        .amount { text-align:right; }
        .total-row td { font-weight:700; }
        @media print { .no-print { display:none; } }
    </style>
</head>
<body>
<div class="payslip-wrap">
    <div class="d-flex justify-content-between mb-3">
        <div>
            <div class="brand"><?= e($item['organization_name'] ?? organization_name()) ?></div>
            <div>Payslip: <?= e($payslip['payslip_no'] ?? '—') ?></div>
        </div>
        <div class="no-print">
            <button class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        </div>
    </div>

    <table class="table table-bordered table-sm mb-3">
        <tr><th>Employee</th><td><?= e($item['full_name']) ?></td><th>Employee ID</th><td><?= e($item['employee_id']) ?></td></tr>
        <tr><th>Department</th><td><?= e($item['department_name'] ?? '—') ?></td><th>Designation</th><td><?= e($item['position_role'] ?? '—') ?></td></tr>
        <tr><th>Payroll Period</th><td colspan="3"><?= e($item['period_start'] ?? '') ?> to <?= e($item['period_end'] ?? '') ?></td></tr>
    </table>

    <div class="row">
        <div class="col-6">
            <h6>Earnings</h6>
            <table class="table table-sm">
                <thead><tr><th>Item</th><th class="amount">Amount</th></tr></thead>
                <tbody><?php foreach ($earnings as $e): ?><tr><td><?= e($e['label']) ?></td><td class="amount"><?= e(number_format((float) $e['amount'], 2)) ?></td></tr><?php endforeach; ?></tbody>
            </table>
        </div>
        <div class="col-6">
            <h6>Deductions</h6>
            <table class="table table-sm">
                <thead><tr><th>Item</th><th class="amount">Amount</th></tr></thead>
                <tbody><?php foreach ($deductions as $d): ?><tr><td><?= e($d['label']) ?></td><td class="amount"><?= e(number_format((float) $d['amount'], 2)) ?></td></tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </div>

    <table class="table table-bordered table-sm">
        <tr class="total-row"><td>Gross Salary</td><td class="amount"><?= e(number_format((float) $item['gross_amount'], 2)) ?></td></tr>
        <tr class="total-row"><td>Total Deductions</td><td class="amount"><?= e(number_format((float) $item['deduction_amount'], 2)) ?></td></tr>
        <tr class="total-row"><td>Net Salary (<?= e($currency) ?>)</td><td class="amount"><?= e(number_format((float) $item['net_amount'], 2)) ?></td></tr>
        <tr><td>Paid</td><td class="amount"><?= e(number_format((float) $item['paid_amount'], 2)) ?></td></tr>
        <tr><td>Remaining</td><td class="amount"><?= e(number_format((float) $item['remaining_amount'], 2)) ?></td></tr>
        <tr><td>Status</td><td><?= e($item['status']) ?></td></tr>
    </table>

    <h6>Payment History</h6>
    <table class="table table-sm table-bordered">
        <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th class="amount">Amount</th></tr></thead>
        <tbody><?php foreach ($payments as $pm): ?><tr><td><?= e($pm['payment_date']) ?></td><td><?= e(ucwords(str_replace('_', ' ', $pm['payment_method']))) ?></td><td><?= e($pm['transaction_ref'] ?? '—') ?></td><td class="amount"><?= e(number_format((float) $pm['amount'], 2)) ?></td></tr><?php endforeach; ?></tbody>
    </table>
</div>
</body>
</html>
