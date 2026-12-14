<?php
$base = site_url('admin/income_activity_management');
$safe = function ($value) { return esc((string) $value); };
$entry = $edit_row ?: array();
$selectedUser = $entry ? (int) $entry['user_id'] : $user_id;
$defaultDate = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d\TH:i');
$categoryLabels = array(
    'referral_fees' => 'Referral Fees', 'membership_dues' => 'Membership Dues',
    'event_royalties' => 'Event Royalties', 'other' => 'Other'
);
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Income Activity</h4></div></div></div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>

    <div class="card"><div class="card-body">
        <h5>Find a member's income</h5>
        <form method="get" action="<?= $base ?>" class="form-inline">
            <input class="form-control mr-2 mb-2" type="number" min="1" name="user_id" value="<?= $user_id ?: '' ?>" placeholder="Member user ID">
            <input class="form-control mr-2 mb-2" name="q" value="<?= $safe($search) ?>" placeholder="Title, counterparty, invoice, email">
            <button class="btn btn-secondary mb-2" type="submit">Search</button>
        </form>
        <p class="mb-0"><?= (int) $total ?> records found. Use a member ID from User Management.</p>
    </div></div>

    <?php if ($can_edit): ?><div class="card"><div class="card-body">
        <h5>Monthly target</h5>
        <p>This target drives the progress and run rate shown in the app. It does not change older business goals.</p>
        <form method="post" action="<?= $base.'/target' ?>" class="form-inline">
            <input class="form-control mr-2 mb-2" type="number" min="1" name="user_id" value="<?= $user_id ?: '' ?>" placeholder="Member user ID" required>
            <input class="form-control mr-2 mb-2" type="number" min="0" max="9999999999" step="0.01" name="monthly_target" value="<?= $safe($target['monthly_target'] ?? '') ?>" placeholder="Monthly target in INR" required>
            <button class="btn btn-primary mb-2" type="submit">Save target</button>
        </form>
    </div></div><?php endif; ?>

    <?php if ($can_add || ($can_edit && $entry)): ?><div class="card"><div class="card-body">
        <h5><?= $entry ? 'Edit income entry #'.(int) $entry['id'] : 'Add income entry' ?></h5>
        <p>Record a real amount for the member. Pending entries are not counted as collected deposits.</p>
        <form method="post" action="<?= $base.'/save' ?>" class="row">
            <?php if ($entry): ?><input type="hidden" name="id" value="<?= (int) $entry['id'] ?>"><?php endif; ?>
            <div class="col-md-2 form-group"><label>Member user ID</label><input class="form-control" type="number" name="user_id" min="1" value="<?= $selectedUser ?: '' ?>" <?= $entry ? 'readonly' : 'required' ?>></div>
            <div class="col-md-2 form-group"><label>Category</label><select class="form-control" name="category">
                <?php foreach ($categories as $category): ?><option value="<?= $category ?>" <?= ($entry['category'] ?? '') === $category ? 'selected' : '' ?>><?= $categoryLabels[$category] ?></option><?php endforeach; ?>
            </select></div>
            <div class="col-md-4 form-group"><label>Title</label><input class="form-control" name="title" maxlength="180" value="<?= $safe($entry['title'] ?? '') ?>" required></div>
            <div class="col-md-4 form-group"><label>Member, company or syndicate</label><input class="form-control" name="counterparty_name" maxlength="180" value="<?= $safe($entry['counterparty_name'] ?? '') ?>" required></div>
            <div class="col-md-2 form-group"><label>Amount (INR)</label><input class="form-control" type="number" min="0.01" max="9999999999" step="0.01" name="amount" value="<?= $safe($entry['amount'] ?? '') ?>" required></div>
            <div class="col-md-2 form-group"><label>Status</label><select class="form-control" name="status">
                <option value="pending" <?= ($entry['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="collected" <?= ($entry['status'] ?? '') === 'collected' ? 'selected' : '' ?>>Collected</option>
            </select></div>
            <div class="col-md-2 form-group"><label>Recorded at</label><input class="form-control" type="datetime-local" name="recorded_at" value="<?= $safe($entry ? str_replace(' ', 'T', substr($entry['recorded_at'], 0, 16)) : $defaultDate) ?>" required></div>
            <div class="col-md-2 form-group"><label>Settled at, if collected</label><input class="form-control" type="datetime-local" name="settled_at" value="<?= $safe(!empty($entry['settled_at']) ? str_replace(' ', 'T', substr($entry['settled_at'], 0, 16)) : '') ?>"></div>
            <div class="col-md-2 form-group"><label>Invoice number, if any</label><input class="form-control" name="invoice_number" maxlength="80" value="<?= $safe($entry['invoice_number'] ?? '') ?>"></div>
            <div class="col-md-2 form-group"><label>Payment method</label><input class="form-control" name="payment_method" maxlength="60" value="<?= $safe($entry['payment_method'] ?? '') ?>" placeholder="Bank transfer, UPI, cash..."></div>
            <div class="col-12 form-group"><label>Internal notes</label><textarea class="form-control" name="notes" rows="2"><?= $safe($entry['notes'] ?? '') ?></textarea></div>
            <div class="col-12"><button class="btn btn-primary" type="submit"><?= $entry ? 'Save changes' : 'Add income' ?></button>
                <?php if ($entry): ?><a class="btn btn-light" href="<?= $base.'?user_id='.$selectedUser ?>">Cancel edit</a><?php endif; ?>
            </div>
        </form>
    </div></div><?php endif; ?>

    <div class="card"><div class="card-body">
        <h5>Income entries</h5>
        <div class="table-responsive"><table class="table table-bordered table-striped">
            <thead><tr><th>Date</th><th>Member</th><th>Category / title</th><th>Counterparty / invoice</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $safe($row['recorded_at']) ?></td>
                    <td><?= $safe(trim($row['first_name'].' '.$row['last_name'])) ?><br><small>ID <?= (int) $row['user_id'] ?> · <?= $safe($row['email']) ?></small></td>
                    <td><?= $safe($categoryLabels[$row['category']] ?? $row['category']) ?><br><strong><?= $safe($row['title']) ?></strong></td>
                    <td><?= $safe($row['counterparty_name']) ?><br><small><?= $safe($row['invoice_number']) ?></small></td>
                    <td>₹<?= number_format((float) $row['amount'], 2) ?></td>
                    <td><?= $safe(ucfirst($row['status'])) ?></td>
                    <td>
                        <?php if ($can_edit): ?><a class="btn btn-sm btn-primary mb-1" href="<?= $base.'?user_id='.(int) $row['user_id'].'&edit_id='.(int) $row['id'] ?>">Edit</a><?php endif; ?>
                        <?php if ($can_delete): ?><form method="post" action="<?= $base.'/delete' ?>" onsubmit="return confirm('Permanently delete this income entry?')"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7">No income entries found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php if ($page > 1): ?><a class="btn btn-light" href="<?= $base.'?'.http_build_query(array('user_id' => $user_id, 'q' => $search, 'page' => $page - 1)) ?>">Previous</a><?php endif; ?>
        <?php if ($page * 30 < $total): ?><a class="btn btn-light" href="<?= $base.'?'.http_build_query(array('user_id' => $user_id, 'q' => $search, 'page' => $page + 1)) ?>">Next</a><?php endif; ?>
    </div></div>
</div></div></div>
