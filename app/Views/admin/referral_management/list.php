<?php
$base = site_url('admin/referral_management');
$statuses = \App\Libraries\BusinessReferral::STATUSES;
$pageUrl = static function ($number) use ($base, $search, $status) {
    return esc($base.'?'.http_build_query(array('q' => $search, 'status' => $status, 'page' => $number)));
};
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">Business Referrals</h4>
        <ol class="breadcrumb p-0 m-0"><li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li><li class="breadcrumb-item active">Business Referrals</li></ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info" role="status"><?= esc($notice) ?></div><?php endif; ?>
    <div class="card-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="form-inline" method="get" action="<?= $base ?>">
                <input class="form-control mr-2 mb-2" name="q" maxlength="100" value="<?= esc($search) ?>"
                       placeholder="Search contact, business, category" aria-label="Search referrals">
                <select class="form-control mr-2 mb-2" name="status" aria-label="Referral status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $key): ?>
                        <option value="<?= $key ?>" <?= $status === $key ? 'selected' : '' ?>><?= ucfirst($key) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-secondary mb-2" type="submit">Filter</button>
            </form>
            <?php if ($can_add): ?><a class="btn btn-primary" href="<?= $base ?>/form">Create New</a><?php endif; ?>
        </div>
        <div class="table-responsive"><table class="table table-bordered">
            <thead><tr><th>Contact</th><th>Business</th><th>Given by</th><th>Given to</th><th>Status</th><th>Sent</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php $contact = \App\Libraries\BusinessReferral::details($row); $pending = (int) $row['is_approved'] === 1; ?>
                <tr>
                    <td><?= esc($row['referral_name']) ?></td>
                    <td><?= esc($contact['business_name'] ?? '') ?><br><small><?= esc($contact['category'] ?? '') ?></small></td>
                    <td><?= esc($row['giver_name']) ?></td>
                    <td><?= esc($row['recipient_name']) ?></td>
                    <td><?= ucfirst($statuses[$row['is_approved']] ?? 'pending') ?></td>
                    <td><?= esc($row['created_date']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="<?= $base ?>/form?id=<?= (int) $row['id'] ?>"><?= $pending && $can_edit ? 'Edit' : 'View' ?></a>
                        <?php if ($pending && $can_delete): ?>
                            <form method="post" action="<?= $base ?>/delete" class="d-inline" onsubmit="return confirm('Delete this pending referral?');">
                                <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7">No referrals found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php if ($pages > 1): ?>
            <?php if ($page > 1): ?><a class="btn btn-default" href="<?= $pageUrl($page - 1) ?>">Previous</a><?php endif; ?>
            <span>Page <?= $page ?> of <?= $pages ?></span>
            <?php if ($page < $pages): ?><a class="btn btn-default" href="<?= $pageUrl($page + 1) ?>">Next</a><?php endif; ?>
        <?php endif; ?>
    </div>
</div></div></div>
