<?php
$base = site_url('admin/referral_management');
$title = $referral ? ($editable ? 'Edit Referral' : 'View Referral') : 'New Referral';
$value = static function ($key) use ($fields) {
    return esc(is_scalar($fields[$key] ?? null) ? (string) $fields[$key] : '');
};
$status = \App\Libraries\BusinessReferral::STATUSES[$referral['is_approved'] ?? 1] ?? 'pending';
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title"><?= $title ?></h4>
        <ol class="breadcrumb p-0 m-0"><li class="breadcrumb-item"><a href="<?= $base ?>">Business Referrals</a></li><li class="breadcrumb-item active"><?= $title ?></li></ol>
    </div>
    <div class="card-box">
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif; ?>
        <form method="post" action="<?= $base ?>/save">
            <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
            <?php if ($referral): ?><input type="hidden" name="id" value="<?= (int) $referral['id'] ?>"><?php endif; ?>
            <fieldset <?= $editable ? '' : 'disabled' ?>>
                <div class="row">
                    <?php foreach (array('from_user_id' => 'Given by', 'to_user_id' => 'Given to') as $key => $label): ?>
                        <div class="col-md-6 form-group">
                            <label for="<?= $key ?>"><?= $label ?></label>
                            <?php if ($referral): ?>
                                <input id="<?= $key ?>" class="form-control" readonly value="<?= esc($referral[$key === 'from_user_id' ? 'giver_name' : 'recipient_name']) ?>">
                            <?php else: ?>
                                <select id="<?= $key ?>" name="<?= $key ?>" class="form-control" required>
                                    <option value="">Select a member</option>
                                    <?php foreach ($members as $member): ?>
                                        <option value="<?= (int) $member['id'] ?>" <?= (string) $member['id'] === $value($key) ? 'selected' : '' ?>>
                                            <?= esc(trim($member['first_name'].' '.$member['last_name']).' · '.$member['company_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($referral): ?>
                    <p>Status <strong><?= ucfirst($status) ?></strong><?= $referral['reason'] ? ' · '.esc($referral['reason']) : '' ?></p>
                <?php endif; ?>
                <?php if ($editable): ?>
                    <div class="form-group">
                        <label for="referred_member_id">Referred contact</label>
                        <select id="referred_member_id" name="referred_member_id" class="form-control">
                            <option value="">Enter contact details below</option>
                            <?php foreach ($members as $member): ?>
                                <option value="<?= (int) $member['id'] ?>" <?= (string) $member['id'] === $value('referred_member_id') ? 'selected' : '' ?>>
                                    <?= esc(trim($member['first_name'].' '.$member['last_name']).' · '.$member['company_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="row" id="manual-contact">
                    <?php foreach (array('first_name' => 'First name', 'last_name' => 'Last name', 'email' => 'Email', 'phone' => 'Mobile', 'role' => 'Role or designation') as $key => $label): ?>
                        <div class="col-md-4 form-group"><label for="<?= $key ?>"><?= $label ?></label>
                            <input id="<?= $key ?>" name="<?= $key ?>" class="form-control" value="<?= $value($key) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="row">
                    <?php foreach (array('business_name' => 'Company or business', 'category' => 'Business category', 'address' => 'Business address') as $key => $label): ?>
                        <div class="col-md-4 form-group"><label for="<?= $key ?>"><?= $label ?></label>
                            <input id="<?= $key ?>" name="<?= $key ?>" class="form-control" value="<?= $value($key) ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="form-group"><label for="notes">Notes or requirements</label>
                    <textarea id="notes" name="notes" class="form-control" maxlength="1000" rows="3"><?= $value('notes') ?></textarea>
                </div>
            </fieldset>
            <?php if ($editable): ?><button class="btn btn-primary" type="submit">Save</button><?php endif; ?>
            <a class="btn btn-secondary" href="<?= $base ?>"><?= $editable ? 'Cancel' : 'Back' ?></a>
        </form>
    </div>
</div></div></div>
<?php if ($editable): ?>
<script>
    const contactMember = document.getElementById('referred_member_id');
    const contactFields = document.getElementById('manual-contact');
    function showContactFields() {
        contactFields.hidden = contactMember.value !== '';
    }
    contactMember.addEventListener('change', showContactFields);
    showContactFields();
</script>
<?php endif; ?>
