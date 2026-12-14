<?php
$safe = function ($value) { return esc((string) ($value ?? '')); };
$action = site_url('admin/visitor_fees');
$visitValue = !empty($edit['visit_at']) ? $edit['visit_at'] : (($edit['visit_date'] ?? '').' 00:00:00');
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box"><h4 class="page-title">Visitor Admissions &amp; Fees</h4></div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>
    <p>Visitors are registered in <a href="<?= site_url('admin/visitors') ?>">Visitors</a>. Set their admission and payment details here. A paid status is an admin record of payment, not a gateway confirmation.</p>

    <?php if ($edit && $can_edit): ?>
    <div class="card-box">
        <h4><?= $safe(trim($edit['first_name'].' '.$edit['last_name'])) ?> · ID <?= (int) $edit['id'] ?></h4>
        <?php if (!empty($edit['host_registration_id'])): ?>
            <p><a href="<?= site_url('admin/visitors/edit_record/'.(int) $edit['id']) ?>">View guest request and decision</a></p>
        <?php endif ?>
        <form action="<?= $action.'/save' ?>" method="post">
            <input type="hidden" name="visitor_id" value="<?= (int) $edit['id'] ?>">
            <div class="row">
                <div class="col-md-3 form-group"><label>Visit date and time</label><input class="form-control" type="datetime-local" name="visit_at" value="<?= $safe($visitValue ? str_replace(' ', 'T', substr($visitValue, 0, 16)) : '') ?>" <?= !empty($edit['host_registration_id']) ? 'readonly' : '' ?>></div>
                <div class="col-md-5 form-group"><label>Meeting or event</label><input class="form-control" name="event_title" maxlength="180" value="<?= $safe($edit['event_title'] ?? '') ?>" <?= !empty($edit['host_registration_id']) ? 'readonly' : '' ?>></div>
                <div class="col-md-4 form-group"><label>Admission</label><select class="form-control" name="admission_status">
                    <?php foreach (array('registered' => 'Registered', 'admitted' => 'Admitted', 'rejected' => 'Rejected') as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($edit['admission_status'] ?? 'registered') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select></div>
                <div class="col-md-3 form-group"><label>Fee amount (INR)</label><input class="form-control" name="fee_amount" type="number" step="0.01" min="0" value="<?= $safe($edit['fee_amount'] ?? '0.00') ?>" required></div>
                <div class="col-md-3 form-group"><label>Fee status</label><select class="form-control" name="fee_status">
                    <?php foreach (array('unrecorded' => 'Not set', 'pending' => 'Pending', 'paid' => 'Paid', 'exempt' => 'Exempt') as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($edit['fee_status'] ?? 'unrecorded') === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select></div>
                <div class="col-md-3 form-group"><label>Payment method (paid only)</label><input class="form-control" name="payment_method" maxlength="60" value="<?= $safe($edit['payment_method'] ?? '') ?>" placeholder="Cash, transfer, Stripe…"></div>
                <div class="col-md-3 form-group"><label>Paid at</label><input class="form-control" type="datetime-local" name="paid_at" value="<?= $safe(!empty($edit['paid_at']) ? str_replace(' ', 'T', substr($edit['paid_at'], 0, 16)) : '') ?>"></div>
                <div class="col-md-4 form-group"><label>Invoice number</label><input class="form-control" name="invoice_number" maxlength="80" value="<?= $safe($edit['invoice_number'] ?? '') ?>"></div>
                <div class="col-md-8 form-group"><label>Payment URL (pending only)</label><input class="form-control" name="payment_url" type="url" maxlength="500" value="<?= $safe($edit['payment_url'] ?? '') ?>" placeholder="https://…"><small>The app can share this link. Saving it does not send a message or collect payment.</small></div>
            </div>
            <button class="btn btn-primary" type="submit">Save admission &amp; fee</button>
            <a class="btn btn-secondary" href="<?= $action ?>">Close</a>
        </form>
    </div>
    <?php endif; ?>

    <div class="card-box">
        <form method="get" action="<?= $action ?>" class="form-inline mb-3">
            <input class="form-control mr-2" name="q" value="<?= $safe($search) ?>" placeholder="Visitor, company or invoice">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
        <div class="table-responsive"><table class="table table-bordered table-striped">
            <thead><tr><th>Visitor</th><th>Company</th><th>Visit</th><th>Host</th><th>Admission</th><th>Fee</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $safe(trim($row['first_name'].' '.$row['last_name'])) ?><br><small>ID <?= (int) $row['id'] ?> · <?= $safe($row['email']) ?></small></td>
                    <td><?= $safe($row['profession']) ?></td>
                    <td><?= $safe($row['visit_at'] ?: $row['visit_date']) ?><br><small><?= $safe($row['event_title']) ?></small></td>
                    <td><?= $safe(trim($row['host_first'].' '.$row['host_last'])) ?></td>
                    <td><?= $safe(ucfirst($row['admission_status'] ?: 'registered')) ?></td>
                    <td>₹<?= number_format((float) $row['fee_amount'], 2) ?><br><small><?= $safe(ucfirst($row['fee_status'] ?: 'unrecorded')) ?> · <?= $safe($row['invoice_number']) ?></small></td>
                    <td><?php if ($can_edit): ?><a class="btn btn-sm btn-primary" href="<?= $action.'?visitor_id='.(int) $row['id'] ?>">Edit fee</a><?php endif; ?>
                        <a class="btn btn-sm btn-light" href="<?= site_url('admin/visitors/edit_record/'.(int) $row['id']) ?>">Edit visitor</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7">No visitors found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <p class="text-muted">Showing up to 50 visitors. Narrow the list with search to edit an older record.</p>
    </div>
</div></div></div>
