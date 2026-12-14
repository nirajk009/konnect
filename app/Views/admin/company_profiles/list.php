<?php
$base = site_url('admin/company_profiles');
$safe = function ($value) { return esc((string) ($value ?? '')); };
?>
<style>.company-create-action .create_newbtn { position: static; display: inline-block; float: none; margin-left: 0; }</style>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box"><h4 class="page-title">Company Profiles</h4>
        <ol class="breadcrumb p-0 m-0"><li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li><li class="breadcrumb-item active">Company Profiles</li></ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>
    <div class="card-box">
        <div class="row align-items-center mb-3">
            <div class="col-md-8"><h4>Companies</h4></div>
            <div class="col-md-4 text-md-right company-create-action"><?php if ($can_add): ?><a class="create_newbtn" href="<?= $base.'/form' ?>">Create New</a><?php endif; ?></div>
        </div>
        <form method="get" action="<?= $base ?>" class="form-inline mb-3">
            <input class="form-control mr-2" name="q" value="<?= $safe($search) ?>" placeholder="Search company or owner email">
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
        <div class="table-responsive"><table class="table table-bordered table-striped">
            <thead><tr><th>Company</th><th>Owner</th><th>Type</th><th>Registration</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $safe($row['name']) ?></td>
                    <td><?= $safe(trim($row['first_name'].' '.$row['last_name'])) ?><br><small><?= $safe($row['email']) ?></small></td>
                    <td><?= $safe(ucfirst($row['entity_type'] ?: 'Primary')) ?></td>
                    <td><?= $safe($row['registration_number'] ?: 'Not entered') ?></td>
                    <td><?= (int) $row['status'] === 1 ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <?php if ($can_edit): ?><a class="btn btn-sm btn-primary" href="<?= $base.'/form?entity_id='.(int) $row['id'] ?>">Edit</a><?php endif; ?>
                        <?php if ($can_add): ?><a class="btn btn-sm btn-secondary" href="<?= $base.'/form?owner_user_id='.(int) $row['user_id'] ?>">Add Entity</a><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="6">No companies found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <p class="text-muted">Showing up to 150 companies. Use search to find others.</p>
    </div>
</div></div></div>
