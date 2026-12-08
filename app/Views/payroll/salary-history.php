<div class="card"><div class="card-header"><h3 class="card-title">Salary Revision History — <?= e($person['person_id'] . ' — ' . $person['full_name']) ?></h3><div class="card-tools"><a href="<?= url('payroll/salaries') ?>" class="btn btn-sm btn-light">Back</a></div></div><div class="card-body table-responsive">
<table class="table table-sm table-hover"><thead><tr><th>Date</th><th>Changed By</th><th>Reason</th><th>Details</th></tr></thead><tbody>
<?php foreach ($history as $h): ?>
    <?php $after = json_decode($h['after_json'] ?? '[]', true) ?: []; ?>
    <tr>
        <td><?= e(date('d M Y H:i', strtotime($h['created_at']))) ?></td>
        <td><?= e($h['changed_by_name'] ?? '—') ?></td>
        <td><?= e($h['reason'] ?: '—') ?></td>
        <td>
            <small>
                Basic: <?= e(number_format((float) ($after['basic_salary'] ?? 0), 2)) ?>,
                Allowances: <?= e(number_format((float) ($after['house_rent_allowance'] ?? 0) + (float) ($after['medical_allowance'] ?? 0) + (float) ($after['transport_allowance'] ?? 0) + (float) ($after['other_allowances'] ?? 0), 2)) ?>,
                Type: <?= e($after['method'] ?? '—') ?>
            </small>
        </td>
    </tr>
<?php endforeach; ?>
<?php if (!$history): ?><tr><td colspan="4" class="text-center text-muted">No revisions recorded.</td></tr><?php endif; ?>
</tbody></table>
</div></div>
