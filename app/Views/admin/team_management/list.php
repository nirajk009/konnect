<?php
$action = site_url('admin/team_management');
$safe = function ($value) { return esc((string) $value); };
?>
<div class="content-page">
<div class="content">
<div class="container-fluid">
    <div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Team &amp; Users</h4></div></div></div>
    <?php if (!empty($notice)): ?>
        <div class="alert alert-info">
            <?= $safe($notice['message']) ?>
        </div>
    <?php endif; ?>
    <?php if ($can_add): ?><div class="card"><div class="card-body">
        <h5>Invite a person to a company team</h5>
        <p>Enter the company owner's user ID from User Management. Registered people receive an in-app invitation. New people receive an email link.</p>
        <form method="post" action="<?= $action.'/invite' ?>" class="row">
            <div class="col-md-2 form-group"><label>Owner user ID</label><input class="form-control" type="number" name="owner_user_id" min="1" required></div>
            <div class="col-md-2 form-group"><label>Name</label><input class="form-control" name="name" maxlength="150" required></div>
            <div class="col-md-2 form-group"><label>Email</label><input class="form-control" type="email" name="email" maxlength="190" required></div>
            <div class="col-md-2 form-group"><label>Job title</label><input class="form-control" name="job_title" maxlength="150"></div>
            <div class="col-md-2 form-group"><label>Team role</label><select class="form-control" name="role"><?php foreach ($roles as $role): ?><option value="<?= $safe($role) ?>" <?= $role === 'member' ? 'selected' : '' ?>><?= $safe(ucwords(str_replace('_', ' ', $role))) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2 form-group"><label>Permission</label><select class="form-control" name="permission"><?php foreach ($permissions as $permission): ?><option value="<?= $safe($permission) ?>" <?= $permission === 'standard_member' ? 'selected' : '' ?>><?= $safe(ucwords(str_replace('_', ' ', $permission))) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><button class="btn btn-primary" type="submit">Send invitation</button></div>
        </form>
    </div></div><?php endif; ?>
    <div class="card"><div class="card-body">
        <form method="get" action="<?= $action ?>" class="form-inline mb-3">
            <input class="form-control mr-2" name="q" value="<?= $safe($search) ?>" placeholder="Name, email or company">
            <select class="form-control mr-2" name="status"><option value="">All statuses</option><?php foreach (array('active', 'pending', 'inactive', 'declined', 'revoked') as $value): ?><option value="<?= $value ?>" <?= $status_filter === $value ? 'selected' : '' ?>><?= ucfirst($value) ?></option><?php endforeach; ?></select>
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
        <p><?= (int) $total ?> team records. Owners appear in the app automatically and are not listed here.</p>
        <div class="table-responsive"><table class="table table-bordered table-striped">
            <thead><tr><th>Company / owner</th><th>Person</th><th>Team role / permission</th><th>Status</th><th>Invitation</th><th>Save</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $safe($row['owner_company'] ?: trim($row['owner_first_name'].' '.$row['owner_last_name'])) ?><br><small>Owner ID <?= (int) $row['owner_user_id'] ?></small></td>
                    <td><form id="edit-<?= (int) $row['id'] ?>" method="post" action="<?= $action.'/update' ?>"><input type="hidden" name="member_id" value="<?= (int) $row['id'] ?>"><input class="form-control mb-1" name="name" value="<?= $safe($row['full_name']) ?>" maxlength="150" required><small><?= $safe($row['email']) ?></small><input class="form-control mt-1" name="job_title" value="<?= $safe($row['job_title']) ?>" maxlength="150" placeholder="Job title"></form></td>
                    <td><select form="edit-<?= (int) $row['id'] ?>" class="form-control mb-1" name="role"><?php foreach ($roles as $role): ?><option value="<?= $safe($role) ?>" <?= $row['team_role'] === $role ? 'selected' : '' ?>><?= $safe(ucwords(str_replace('_', ' ', $role))) ?></option><?php endforeach; ?></select><select form="edit-<?= (int) $row['id'] ?>" class="form-control" name="permission"><?php foreach ($permissions as $permission): ?><option value="<?= $safe($permission) ?>" <?= $row['permission_level'] === $permission ? 'selected' : '' ?>><?= $safe(ucwords(str_replace('_', ' ', $permission))) ?></option><?php endforeach; ?></select></td>
                    <td><select form="edit-<?= (int) $row['id'] ?>" class="form-control" name="status"><?php foreach ($row['status'] === 'pending' ? array('pending') : (in_array($row['status'], array('active', 'inactive'), true) ? array('active', 'inactive') : array($row['status'])) as $value): ?><option value="<?= $value ?>" <?= $row['status'] === $value ? 'selected' : '' ?>><?= ucfirst($value) ?></option><?php endforeach; ?></select></td>
                    <td><?php if ($row['status'] === 'pending'): ?><small>Sent: <?= $safe($row['invite_sent_at']) ?><br>Expires: <?= $safe($row['invite_expires_at']) ?><br>Via: <?= $safe($row['invite_delivery']) ?></small><?php if ($can_edit): ?><form method="post" action="<?= $action.'/resend' ?>"><input type="hidden" name="member_id" value="<?= (int) $row['id'] ?>"><button class="btn btn-link btn-sm" type="submit">Resend</button></form><?php endif; ?><?php if ($can_revoke): ?><form method="post" action="<?= $action.'/revoke' ?>" onsubmit="return confirm('Revoke this invitation?')"><input type="hidden" name="member_id" value="<?= (int) $row['id'] ?>"><button class="btn btn-link btn-sm text-danger" type="submit">Revoke</button></form><?php endif; ?><?php else: ?><small><?= $safe(ucfirst($row['status'])) ?>: <?= $safe($row['invite_handled_at'] ?: $row['accepted_at']) ?></small><?php endif; ?></td>
                    <td><?php if ($can_edit && in_array($row['status'], array('pending', 'active', 'inactive'), true)): ?><button form="edit-<?= (int) $row['id'] ?>" class="btn btn-primary btn-sm" type="submit">Save</button><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="6">No team records found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php if ($page > 1): ?><a class="btn btn-light" href="<?= $action.'?'.http_build_query(array('q' => $search, 'status' => $status_filter, 'page' => $page - 1)) ?>">Previous</a><?php endif; ?>
        <?php if ($page * 50 < $total): ?><a class="btn btn-light" href="<?= $action.'?'.http_build_query(array('q' => $search, 'status' => $status_filter, 'page' => $page + 1)) ?>">Next</a><?php endif; ?>
    </div></div>
</div>
</div>
</div>
