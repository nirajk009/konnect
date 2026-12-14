<?php $safe = function ($value) { return esc((string) ($value ?? '')); }; ?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">Review <?= $type === 'event' ? 'Event Registration' : 'Workshop Enrollment' ?></h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= site_url('admin/activity_registrations?type='.$type) ?>">Registrations</a></li>
            <li class="breadcrumb-item active">Review</li>
        </ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>
    <div class="card-box">
        <p><strong>Member:</strong> <?= $safe(trim($row['first_name'].' '.$row['last_name'])) ?> (<?= $safe($row['email']) ?>)</p>
        <p><strong><?= ucfirst($type) ?>:</strong> <?= $safe($row['activity_name']) ?></p>
        <p><strong>Registered:</strong> <?= $safe($row['created_at']) ?></p>
        <p><strong>Method:</strong> <?= $safe($row['payment_method']) ?> &nbsp; <strong>Amount:</strong> â‚¹<?= number_format((float) $row['amount'], 2) ?></p>
        <p><strong>Status:</strong> <?= $safe($row['status']) ?> &nbsp; <strong>Payment:</strong> <?= $safe($row['payment_status']) ?></p>
        <?php if ($row['notes']): ?><p><strong>Booking notes:</strong> <?= $safe($row['notes']) ?></p><?php endif; ?>
        <?php if ($row['cancelled_at']): ?><p><strong>Cancelled:</strong> <?= $safe($row['cancelled_at']) ?> <?= $safe($row['cancellation_reason']) ?></p><?php endif; ?>
        <?php if ($row['checked_in_at']): ?><p><strong>Checked in:</strong> <?= $safe($row['checked_in_at']) ?></p><?php endif; ?>
        <?php if ($can_checkin && $row['status'] === 'confirmed' && !$row['checked_in_at']): ?>
            <form method="post" action="<?= site_url('admin/activity_registrations/checkin') ?>" class="mb-3">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <input type="hidden" name="type" value="<?= $safe($type) ?>">
                <input type="hidden" name="form_token" value="<?= $safe($form_token) ?>">
                <button class="btn btn-primary" type="submit">Check in member</button>
            </form>
        <?php endif; ?>
        <?php if ($row['payment_url']): ?><p><strong>Payment link:</strong> <a href="<?= $safe($row['payment_url']) ?>" target="_blank" rel="noopener noreferrer">Open provider page</a></p><?php endif; ?>
        <?php if ($row['confirmed_at']): ?><p><strong>Confirmed:</strong> <?= $safe($row['confirmed_at']) ?> &nbsp; <strong>Reference:</strong> <?= $safe($row['payment_reference']) ?></p><?php endif; ?>
        <?php if (in_array($row['status'], array('pending_cash', 'pending_online'), true)): ?>
            <form method="post" action="<?= site_url('admin/activity_registrations/save') ?>">
                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                <input type="hidden" name="type" value="<?= $safe($type) ?>">
                <input type="hidden" name="form_token" value="<?= $safe($form_token) ?>">
                <div class="form-group"><label for="payment_reference">Payment reference (optional)</label>
                    <input class="form-control" id="payment_reference" name="payment_reference" maxlength="100" value="<?= $safe($row['payment_reference']) ?>">
                </div>
                <p>Confirm only after checking cash was collected or the external provider reports a successful payment.</p>
                <button class="btn btn-primary" type="submit">Confirm payment and registration</button>
                <a class="btn btn-default" href="<?= site_url('admin/activity_registrations?type='.$type) ?>">Cancel</a>
            </form>
        <?php else: ?>
            <a class="btn btn-default" href="<?= site_url('admin/activity_registrations?type='.$type) ?>">Back to list</a>
        <?php endif; ?>
    </div>
</div></div></div>
