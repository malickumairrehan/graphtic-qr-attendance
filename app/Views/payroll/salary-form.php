<div class="row">
    <div class="col-lg-8">
        <div class="card"><div class="card-header"><h3 class="card-title"><?= $salary ? 'Edit Salary Structure' : 'Configure Salary' ?></h3></div><div class="card-body">
            <form method="post" action="<?= url('payroll/salaries/save') ?>"><?= csrf_field() ?>
                <div class="form-row">
                    <div class="form-group col-md-6"><label class="required">Employee</label><select name="person_id" class="form-control" required <?= $salary ? 'disabled' : '' ?>>
                        <option value="">Select employee</option>
                        <?php foreach ($people as $p): ?><option value="<?= $p['id'] ?>" <?= ($personId === (int) $p['id']) ? 'selected' : '' ?>><?= e($p['person_id'] . ' — ' . $p['full_name']) ?></option><?php endforeach; ?>
                    </select><?php if ($salary): ?><input type="hidden" name="person_id" value="<?= $salary['person_id'] ?>"><?php endif; ?></div>
                    <div class="form-group col-md-3"><label class="required">Salary Type</label><select name="method" class="form-control">
                        <?php foreach (['monthly' => 'Fixed Monthly', 'daily' => 'Daily Wage', 'hourly' => 'Hourly Wage', 'contract' => 'Contract'] as $k => $label): ?>
                            <option value="<?= $k ?>" <?= ($salary['method'] ?? old('method', 'monthly')) === $k ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select></div>
                    <div class="form-group col-md-3"><label class="required">Effective From</label><input type="date" name="effective_from" class="form-control" required value="<?= e($salary['effective_from'] ?? old('effective_from', date('Y-m-d'))) ?>"></div>
                </div>

                <h5 class="mt-2">Earnings</h5>
                <div class="form-row">
                    <div class="form-group col-md-3"><label>Basic Salary</label><input type="number" step="0.01" min="0" name="basic_salary" class="form-control" value="<?= e($salary['basic_salary'] ?? old('basic_salary', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>House Rent</label><input type="number" step="0.01" min="0" name="house_rent_allowance" class="form-control" value="<?= e($salary['house_rent_allowance'] ?? old('house_rent_allowance', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Medical</label><input type="number" step="0.01" min="0" name="medical_allowance" class="form-control" value="<?= e($salary['medical_allowance'] ?? old('medical_allowance', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Transport</label><input type="number" step="0.01" min="0" name="transport_allowance" class="form-control" value="<?= e($salary['transport_allowance'] ?? old('transport_allowance', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Other Allowances</label><input type="number" step="0.01" min="0" name="other_allowances" class="form-control" value="<?= e($salary['other_allowances'] ?? old('other_allowances', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Daily Rate</label><input type="number" step="0.01" min="0" name="daily_rate" class="form-control" value="<?= e($salary['daily_rate'] ?? old('daily_rate', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Hourly Rate</label><input type="number" step="0.01" min="0" name="hourly_rate" class="form-control" value="<?= e($salary['hourly_rate'] ?? old('hourly_rate', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Overtime Rate</label><input type="number" step="0.01" min="0" name="overtime_rate" class="form-control" value="<?= e($salary['overtime_rate'] ?? old('overtime_rate', 0)) ?>"></div>
                </div>

                <h5 class="mt-2">Working &amp; Deductions</h5>
                <div class="form-row">
                    <div class="form-group col-md-3"><label>Working Days</label><input type="number" step="0.01" min="1" name="working_days" class="form-control" value="<?= e($salary['working_days'] ?? old('working_days', 26)) ?>"></div>
                    <div class="form-group col-md-3"><label>Working Hours</label><input type="number" step="0.01" min="1" name="working_hours" class="form-control" value="<?= e($salary['working_hours'] ?? old('working_hours', 8)) ?>"></div>
                    <div class="form-group col-md-3"><label>Overtime Multiplier</label><input type="number" step="0.01" min="0" name="overtime_multiplier" class="form-control" value="<?= e($salary['overtime_multiplier'] ?? old('overtime_multiplier', 1.5)) ?>"></div>
                    <div class="form-group col-md-3 d-flex align-items-end"><label class="mb-0"><input type="checkbox" name="overtime_eligible" <?= !empty($salary['overtime_eligible']) ? 'checked' : '' ?>> Overtime eligible</label></div>
                    <div class="form-group col-md-3"><label>Tax Deduction</label><input type="number" step="0.01" min="0" name="tax_deduction" class="form-control" value="<?= e($salary['tax_deduction'] ?? old('tax_deduction', 0)) ?>"></div>
                    <div class="form-group col-md-3"><label>Other Deductions</label><input type="number" step="0.01" min="0" name="other_deductions" class="form-control" value="<?= e($salary['other_deductions'] ?? old('other_deductions', 0)) ?>"></div>
                </div>

                <div class="form-group"><label>Revision Reason</label><input name="reason" class="form-control" placeholder="Optional reason for this salary change" value="<?= e(old('reason', '')) ?>"></div>
                <button class="btn btn-primary">Save Salary Structure</button>
                <a href="<?= url('payroll/salaries') ?>" class="btn btn-light">Cancel</a>
            </form>
        </div></div>
    </div>

    <div class="col-lg-4">
        <div class="card"><div class="card-header"><h3 class="card-title">Revision History</h3></div><div class="card-body">
            <?php if ($history): ?>
                <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Changed</th><th>By</th><th>Reason</th></tr></thead><tbody>
                <?php foreach ($history as $h): ?><tr><td><?= e(date('d M Y', strtotime($h['created_at']))) ?></td><td><?= e($h['changed_by_name'] ?? '—') ?></td><td><?= e($h['reason'] ?: '—') ?></td></tr><?php endforeach; ?>
                </tbody></table></div>
            <?php else: ?><p class="text-muted mb-0">No revision history yet.</p><?php endif; ?>
        </div></div>
    </div>
</div>
