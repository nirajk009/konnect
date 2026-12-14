<?php $base = site_url('admin/home_screen'); ?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">Home Screen</h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Home Screen</li>
        </ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info" role="status"><?= esc($notice) ?></div><?php endif; ?>
    <div class="card-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0">Home banners</h4>
            <?php if ($can_add): ?><a class="btn btn-primary" href="<?= $base ?>/form">Create New</a><?php endif; ?>
        </div>
        <div class="table-responsive"><table class="table table-bordered">
            <thead><tr><th>Image</th><th>Name</th><th>Button text</th><th>Linked activity</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($banners as $banner): ?>
                <tr>
                    <td>
                        <?php if ($banner['image']): ?>
                            <img width="100" class="rounded" alt="" src="<?= esc(base_url('uploads/banner_image/big/'.rawurlencode(basename($banner['image'])))) ?>">
                        <?php endif; ?>
                    </td>
                    <td><?= esc($banner['title']) ?></td>
                    <td><?= esc($banner['button_text']) ?></td>
                    <td><?= esc($banner['target_name'] ? ucfirst($banner['target_type']).' · '.$banner['target_name'] : 'Needs event or workshop') ?></td>
                    <td><?= (int) $banner['status'] === 1 ? 'Active' : 'Inactive' ?></td>
                    <td>
                        <?php if ($can_edit): ?><a class="btn btn-sm btn-outline-primary" href="<?= $base ?>/form?id=<?= (int) $banner['id'] ?>">Edit</a><?php endif; ?>
                        <?php if ($can_delete): ?>
                            <form action="<?= $base ?>/delete" method="post" class="d-inline" onsubmit="return confirm('Delete this banner?');">
                                <input type="hidden" name="id" value="<?= (int) $banner['id'] ?>">
                                <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$banners): ?><tr><td colspan="6">No Home banners yet.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div></div></div>
