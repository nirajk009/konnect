<?php $base = site_url('admin/kyc_requests'); ?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">Re-KYC Requests</h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Re-KYC Requests</li>
        </ol>
    </div>
    <div class="card-box">
        <?php if ($notice): ?><div role="status" class="alert alert-success"><?= esc($notice) ?></div><?php endif; ?>
        <?php if ($error): ?><div role="alert" class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
        <nav class="nav nav-pills mb-3" aria-label="Review status">
            <?php foreach (array('pending', 'approved', 'rejected') as $tab): ?>
                <a class="nav-link <?= $status === $tab ? 'active' : '' ?>" href="<?= $base ?>?status=<?= $tab ?>"><?= ucfirst($tab) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead><tr>
                    <th>Request</th><th>Member</th><th>Submitted</th><th>Documents</th>
                    <th><?= $status === 'pending' ? 'Action' : 'Reviewed' ?></th>
                </tr></thead>
                <tbody>
                <?php foreach ($requests as $row): ?>
                    <tr>
                        <td>#<?= (int) $row['id'] ?></td>
                        <td><?= esc(trim($row['first_name'].' '.$row['last_name'])) ?><br><small><?= esc($row['email']) ?></small></td>
                        <td><?= esc($row['submitted_at']) ?></td>
                        <td><?= esc(implode(', ', array_intersect_key($labels, json_decode($row['documents'], true)))) ?></td>
                        <td>
                            <?php if ($status === 'pending'): ?>
                                <a class="btn btn-primary btn-sm" href="<?= $base ?>/review?id=<?= (int) $row['id'] ?>">Review</a>
                            <?php else: ?>
                                <?= esc($row['reviewed_at']) ?>
                                <?php if ($row['reason']): ?><br><?= esc($row['reason']) ?><?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$requests): ?><tr><td colspan="5" class="text-center">No <?= $status ?> requests.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($page > 1): ?><a class="btn btn-secondary" href="<?= $base ?>?status=<?= $status ?>&amp;page=<?= $page-1 ?>">Previous</a><?php endif; ?>
        <?php if ($has_more): ?><a class="btn btn-secondary" href="<?= $base ?>?status=<?= $status ?>&amp;page=<?= $page+1 ?>">Next</a><?php endif; ?>
    </div>
</div></div></div>
