<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

$path_comman = $this->config->item('admin_base_url').'user_management/';
$membershipAccess = new \App\Libraries\MemberPlanAccess();
$membershipLabels = [
    'active' => 'Active',
    'expired' => 'Expired',
    'inactive_account' => 'Inactive',
    'no_plan' => 'No plan selected',
];
$canEdit = !empty($this->user_module['edit_module']);
$canDelete = !empty($this->user_module['delete_module']);
$canChangeStatus = !empty($this->user_module['change_status']);
?>
<table class="directory-table" data-offset="<?= (int) $uri_segment ?>">
    <thead>
        <tr>
            <th scope="col">User</th>
            <th scope="col">Contact</th>
            <th scope="col">Chapter &amp; circle</th>
            <th scope="col">Parent user</th>
            <th scope="col">Status</th>
            <?php if ($canEdit || $canDelete) { ?><th scope="col">Actions</th><?php } ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($datalist as $row) {
            $id = (int) $row['id'];
            $name = trim(ucfirst($row['first_name'] ?? '').' '.ucfirst($row['last_name'] ?? ''));
            $photo = $row['profile_photo'] ?? '';
            $pendingRequest = !empty($row['member_inviter_id']) && (int) $row['subscription_amount_paid'] !== 1;
            $status = (int) $row['status'];
            $statusText = $pendingRequest ? 'Pending' : ($status === 1 ? 'Active' : 'Inactive');
            ?>
            <tr data-user-id="<?= $id ?>">
                <td>
                    <div class="directory-user">
                        <?php if ($photo && is_file($this->config->item('user_pic_thumb_path').$photo)) { ?>
                            <img src="<?= esc($this->config->item('user_pic_thumb_url').$photo, 'attr') ?>" alt="" loading="lazy">
                        <?php } else { ?>
                            <span class="directory-initials" aria-hidden="true"><?= esc(strtoupper(mb_substr($row['first_name'] ?? '', 0, 1).mb_substr($row['last_name'] ?? '', 0, 1))) ?></span>
                        <?php } ?>
                        <div>
                            <?php if ($canEdit || $isMentor) { ?>
                                <a href="<?= $path_comman ?>user_income_history/<?= $id ?>" title="View income history"><?= esc($name) ?></a>
                            <?php } else { ?>
                                <strong><?= esc($name) ?></strong>
                            <?php } ?>
                            <small><?= esc(implode(' · ', array_filter([$row['role_name'], $row['unique_code']]))) ?></small>
                        </div>
                    </div>
                </td>
                <td data-label="Contact">
                    <?= esc($row['mobile_primary'] ?? '') ?>
                    <small><?= esc($row['email'] ?? '') ?></small>
                </td>
                <td data-label="Chapter &amp; circle">
                    <?= esc($row['chapter_name'] ?: 'Unassigned') ?>
                    <small><?= esc(implode(' · ', array_filter([$row['forum_name'], $row['city_name']]))) ?></small>
                </td>
                <td data-label="Parent user"><?= esc($row['parent_user'] ?: '—') ?></td>
                <td data-label="Status">
                    <?php if ($pendingRequest) { ?>
                        <span class="request-status">Pending</span>
                    <?php } elseif ($canChangeStatus) { ?>
                        <input type="checkbox" class="record_status" data-value="<?= $id ?>" data-pstatus="<?= esc($row['parent_status'] ?? '', 'attr') ?>"
                               value="<?= $status ?>" id="status_<?= $id ?>" data-switch="teal" <?= $status === 1 ? 'checked' : '' ?>>
                        <label for="status_<?= $id ?>" data-on-label="" data-off-label="" aria-label="Active account"></label>
                        <small><?= $statusText ?></small>
                    <?php } else { ?>
                        <?= $statusText ?>
                    <?php } ?>
                </td>
                <?php if ($canEdit || $canDelete) {
                    $membership = $membershipAccess->statusFromRow($row, $membershipToday);
                    $expiresOn = $membership['plan_selected'] ? $membership['plan']['expires_on'] : null;
                    ?>
                    <td class="directory-actions">
                        <?php if ($canEdit) { ?>
                            <a class="btn btn-sm <?= $pendingRequest ? 'btn-primary' : 'edit-user' ?>" href="<?= $path_comman ?>edit_record/<?= $id ?>"><?= $pendingRequest ? 'Review' : 'Edit' ?></a>
                        <?php } ?>
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm more-actions" data-toggle="dropdown" aria-expanded="false" aria-label="More actions for <?= esc($name, 'attr') ?>">
                                <i class="fas fa-ellipsis-h" aria-hidden="true"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <button type="button" class="dropdown-item view-membership-btn" aria-haspopup="dialog" aria-controls="viewMembership"
                                        data-member-name="<?= esc($name, 'attr') ?>"
                                        data-plan-name="<?= esc($membership['plan']['name'] ?: '—', 'attr') ?>"
                                        data-membership-status="<?= esc($membershipLabels[$membership['reason']], 'attr') ?>"
                                        data-expiry-date="<?= $expiresOn ? date('d M Y', strtotime($expiresOn)) : '—' ?>">View membership</button>
                                <a class="dropdown-item" href="<?= $path_comman ?>view_record/<?= $id ?>">View profile</a>
                                <a class="dropdown-item" href="<?= $path_comman ?>dashboard/<?= $id ?>">Dashboard</a>
                                <a class="dropdown-item" href="<?= site_url('admin/user_connections/view/'.$id) ?>">Member connections</a>
                                <?php if ($canDelete) { ?>
                                    <div class="dropdown-divider"></div>
                                    <button type="button" class="dropdown-item text-danger" onclick="deletepopup1('<?= $id ?>', '<?= rawurlencode(ucfirst(strtolower($row['first_name']))) ?>', '<?= $path_comman ?>')">Delete user</button>
                                <?php } ?>
                            </div>
                        </div>
                    </td>
                <?php } ?>
            </tr>
        <?php } ?>
        <?php if (empty($datalist)) { ?>
            <tr><td class="directory-empty" colspan="6">No <?= $pending ? 'pending requests' : 'users' ?> match these filters.</td></tr>
        <?php } ?>
    </tbody>
</table>
<div class="directory-pagination">
    <div><?= $available_record ?? '' ?></div>
    <div class="theme-pagination" id="common_tb"><?= $pagination ?? '' ?></div>
</div>
