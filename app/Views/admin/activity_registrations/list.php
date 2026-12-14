<?php
$safe = function ($value) { return esc((string) ($value ?? '')); };
$listUrl = site_url('admin/activity_registrations?type='.$type.($activity ? '&'.$type.'_id='.(int) $activity['id'] : ''));
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title"><?= $type === 'event' ? 'Event Registrations' : 'Workshop Enrollments' ?></h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active"><?= $type === 'event' ? 'Event Registrations' : 'Workshop Enrollments' ?></li>
        </ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>
    <?php if ($activity): ?><h5><?= $safe($activity['name']) ?> · <?= (int) $total ?> <?= $type === 'event' ? 'registrations' : 'enrollments' ?></h5><?php endif; ?>
    <p>Free registrations confirm automatically. Check cash receipts or your payment provider before confirming a paid registration here.</p>
    <p>
        <a class="btn btn-default" href="<?= site_url('admin/activity_registrations?type=event') ?>">Events</a>
        <a class="btn btn-default" href="<?= site_url('admin/activity_registrations?type=workshop') ?>">Workshops</a>
        <a class="btn btn-default" href="<?= site_url('admin/'.($type === 'event' ? 'event_management' : 'workshop_management')) ?>">Manage <?= $type === 'event' ? 'events' : 'workshops' ?></a>
    </p>
    <div class="card-box table-responsive"><table class="table table-bordered table-striped">
        <thead><tr><th>Registered</th><th>Member</th><th><?= ucfirst($type) ?></th><th>Amount</th><th>Method</th><th>Status</th><th>Check-in</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= $safe($row['created_at']) ?></td>
                <td><?= $safe(trim($row['first_name'].' '.$row['last_name'])) ?><br><small><?= $safe($row['email']) ?></small></td>
                <td><?= $safe($row['activity_name']) ?> <small>#<?= (int) $row['activity_id'] ?></small></td>
                <td>â‚¹<?= number_format((float) $row['amount'], 2) ?></td>
                <td><?= $safe(ucfirst($row['payment_method'])) ?></td>
                <td><?= $safe(str_replace('_', ' ', ucfirst($row['status']))) ?></td>
                <td><?= $row['checked_in_at'] ? $safe($row['checked_in_at']) : '—' ?></td>
                <td><a class="btn btn-primary btn-sm" href="<?= site_url('admin/activity_registrations/form?type='.$type.'&id='.(int) $row['id']) ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="8">No registrations yet.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
    <?php if ($total > 50): ?>
        <nav aria-label="Registrations pages">
            <?php if ($page > 1): ?><a class="btn btn-default btn-sm" href="<?= esc($listUrl.'&page='.($page - 1)) ?>">Previous</a><?php endif; ?>
            <span>Page <?= (int) $page ?> of <?= (int) ceil($total / 50) ?></span>
            <?php if ($page * 50 < $total): ?><a class="btn btn-default btn-sm" href="<?= esc($listUrl.'&page='.($page + 1)) ?>">Next</a><?php endif; ?>
        </nav>
    <?php endif; ?>
</div></div></div>
