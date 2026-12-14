<?php
$baseUrl = $this->config->item('admin_base_url');
$memberId = (int) $member['id'];
$saveUrl = $baseUrl.'user_connections/update/'.$memberId;
$memberName = trim($member['first_name'].' '.$member['last_name']);
?>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Member Connections: <?= htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8') ?></h4>
                        <ol class="breadcrumb p-0 m-0">
                            <li class="breadcrumb-item"><a href="<?= $baseUrl ?>dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="<?= $baseUrl ?>user_management">User Management</a></li>
                            <li class="breadcrumb-item"><a href="<?= $baseUrl ?>user_management/edit_record/<?= $memberId ?>">Edit Member</a></li>
                            <li class="breadcrumb-item active">Connections</li>
                        </ol>
                    </div>
                </div>
            </div>

            <?php if (!empty($notice)) { ?>
                <div class="alert alert-<?= $notice['type'] === 'success' ? 'success' : 'warning' ?>">
                    <?= htmlspecialchars($notice['message'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php } ?>

            <div class="card-box">
                <h3>Connections in the app</h3>
                <p><strong><?= htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8') ?></strong>
                    (<?= htmlspecialchars($member['email'], ENT_QUOTES, 'UTF-8') ?>)
                    &mdash; Category: <?= htmlspecialchars(ucfirst($member['network_category']), ENT_QUOTES, 'UTF-8') ?>.
                    Change the category on the <a href="<?= $baseUrl ?>user_management/edit_record/<?= $memberId ?>">member edit page</a>.
                </p>
                <p>This page shows accepted connections and requests used by the My Network app screen. The older My Network admin tab shows referral downline.</p>
                <div class="row">
                    <div class="col-md-3"><strong>Accepted:</strong> <?= $counts['accepted'] ?></div>
                    <div class="col-md-3"><strong>Incoming:</strong> <?= $counts['incoming'] ?></div>
                    <div class="col-md-3"><strong>Outgoing:</strong> <?= $counts['outgoing'] ?></div>
                    <div class="col-md-3"><strong>Saved profiles:</strong> <?= count($bookmarks) ?></div>
                </div>
            </div>

            <?php if ($can_edit_connections) { ?>
                <div class="card-box">
                    <h4>Add an accepted connection</h4>
                    <p>Enter an active member's exact email or ID. This adds the connection for both members immediately, including members in different chapters.</p>
                    <form method="post" action="<?= $saveUrl ?>" class="form-inline">
                        <input type="hidden" name="form_token" value="<?= htmlspecialchars($form_token, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="action" value="add">
                        <label class="sr-only" for="other_member">Member email or ID</label>
                        <input class="form-control mr-2 mb-2" id="other_member" type="text" name="other_member"
                            placeholder="Member email or ID" required maxlength="255">
                        <button class="btn btn-primary mb-2" type="submit">Add connection</button>
                    </form>
                </div>
            <?php } ?>

            <div class="card-box">
                <h4>Connections and requests</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Member</th><th>Category</th><th>Status</th><th>Requested (IST)</th><th>Connected (IST)</th><th>Action</th></tr></thead>
                        <tbody>
                        <?php if (empty($connections)) { ?>
                            <tr><td colspan="6">No connections or requests yet.</td></tr>
                        <?php } else { foreach ($connections as $connection) {
                            $otherId = (int) ($connection['user_one_id'] == $memberId
                                ? $connection['user_two_id'] : $connection['user_one_id']);
                            $other = $people[$otherId] ?? null;
                            $otherName = $other ? trim($other['first_name'].' '.$other['last_name']) : 'Deleted member #'.$otherId;
                            $incoming = $connection['status'] === 'pending'
                                && (int) $connection['requested_by_user_id'] !== $memberId;
                            $outgoing = $connection['status'] === 'pending' && !$incoming;
                            $status = $incoming ? 'Incoming request' : ($outgoing ? 'Outgoing request' : 'Connected');
                        ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($otherName, ENT_QUOTES, 'UTF-8') ?></strong>
                                    <small>#<?= $otherId ?><?= $other ? ' · '.htmlspecialchars($other['email'], ENT_QUOTES, 'UTF-8') : '' ?></small></td>
                                <td><?= htmlspecialchars(ucfirst($other['network_category'] ?? 'Other'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $status ?><?= $other && ((int) $other['status'] !== 1 || (int) $other['is_deleted'] !== 0) ? ' (inactive)' : '' ?></td>
                                <td><?= htmlspecialchars((string) $connection['requested_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($connection['accepted_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($can_edit_connections) { ?>
                                        <?php if ($incoming) { ?>
                                            <form method="post" action="<?= $saveUrl ?>" style="display:inline">
                                                <input type="hidden" name="form_token" value="<?= htmlspecialchars($form_token, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="connection_id" value="<?= (int) $connection['id'] ?>">
                                                <input type="hidden" name="action" value="accept">
                                                <button class="btn btn-sm btn-success" type="submit">Accept</button>
                                            </form>
                                        <?php } ?>
                                        <form method="post" action="<?= $saveUrl ?>" style="display:inline">
                                            <input type="hidden" name="form_token" value="<?= htmlspecialchars($form_token, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="connection_id" value="<?= (int) $connection['id'] ?>">
                                            <input type="hidden" name="action" value="<?= $incoming ? 'decline' : 'remove' ?>">
                                            <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Are you sure?')">
                                                <?= $incoming ? 'Decline' : ($outgoing ? 'Cancel' : 'Remove') ?>
                                            </button>
                                        </form>
                                    <?php } else { ?>
                                        View only
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-box">
                <h4>Saved profiles</h4>
                <p>These are this member's personal bookmarks. The member can change them in the app.</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead><tr><th>Member</th><th>Saved on (IST)</th></tr></thead>
                        <tbody>
                        <?php if (empty($bookmarks)) { ?>
                            <tr><td colspan="2">No saved profiles yet.</td></tr>
                        <?php } else { foreach ($bookmarks as $bookmark) {
                            $savedId = (int) $bookmark['saved_user_id'];
                            $saved = $people[$savedId] ?? null;
                            $savedName = $saved ? trim($saved['first_name'].' '.$saved['last_name']) : 'Deleted member #'.$savedId;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($savedName, ENT_QUOTES, 'UTF-8') ?> (#<?= $savedId ?>)</td>
                                <td><?= htmlspecialchars((string) $bookmark['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
