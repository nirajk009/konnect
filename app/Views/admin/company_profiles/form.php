<?php
$base = site_url('admin/company_profiles');
$safe = function ($value) { return esc((string) ($value ?? '')); };
$id = (int) ($row['id'] ?? 0);
$title = $id ? 'Edit Company' : 'Add Company';
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box"><h4 class="page-title"><?= $title ?></h4>
        <ol class="breadcrumb p-0 m-0"><li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li><li class="breadcrumb-item"><a href="<?= $base ?>">Company Profiles</a></li><li class="breadcrumb-item active"><?= $title ?></li></ol>
    </div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>
    <form method="post" action="<?= $base.'/save' ?>">
        <?= csrf_field() ?><input type="hidden" name="entity_id" value="<?= $id ?>">
        <div class="card-box">
            <h4>Company details</h4>
            <div class="row">
                <?php if (!$id && $owners): ?><div class="col-md-6 form-group"><label>Owner *</label><select class="form-control" name="owner_user_id" required onchange="window.location='<?= $base.'/form?owner_user_id=' ?>'+encodeURIComponent(this.value)"><option value="">Choose member</option>
                    <?php foreach ($owners as $owner): ?><option value="<?= (int) $owner['id'] ?>" <?= (int) ($owner['id']) === (int) ($_GET['owner_user_id'] ?? 0) ? 'selected' : '' ?>><?= $safe(trim($owner['first_name'].' '.$owner['last_name']).' — '.$owner['email']) ?></option><?php endforeach; ?>
                </select></div><?php endif; ?>
                <div class="col-md-6 form-group"><label>Company name *</label><input class="form-control" name="name" maxlength="255" required value="<?= $safe($row['name'] ?? '') ?>"></div>
                <div class="col-md-3 form-group"><label>Entity type *</label><select class="form-control" name="entity_type"><option value="primary" <?= ($row['entity_type'] ?? 'primary') === 'primary' ? 'selected' : '' ?>>Primary</option><option value="subsidiary" <?= ($row['entity_type'] ?? '') === 'subsidiary' ? 'selected' : '' ?>>Subsidiary</option></select></div>
                <div class="col-md-3 form-group"><label>Parent entity (for subsidiary)</label><select class="form-control" name="parent_entity_id"><option value="">Choose parent</option>
                    <?php foreach ($parents as $parent): if ((int) $parent['id'] === $id) continue; ?><option value="<?= (int) $parent['id'] ?>" <?= (int) ($row['parent_business_id'] ?? 0) === (int) $parent['id'] ? 'selected' : '' ?>><?= $safe($parent['name']) ?></option><?php endforeach; ?>
                </select><small>Select the owner first to load their companies.</small></div>
                <div class="col-md-6 form-group"><label>Registration number</label><input class="form-control" name="registration_number" maxlength="100" value="<?= $safe($row['registration_number'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Sector</label><input class="form-control" name="sector_label" maxlength="150" value="<?= $safe($row['sector_label'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Institutional tier (self reported)</label><input class="form-control" name="institutional_tier" maxlength="150" value="<?= $safe($row['institutional_tier'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Jurisdiction</label><input class="form-control" name="jurisdiction" maxlength="150" value="<?= $safe($row['jurisdiction'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Vehicle class</label><input class="form-control" name="vehicle_class" maxlength="150" value="<?= $safe($row['vehicle_class'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Office email</label><input class="form-control" type="email" name="office_email" maxlength="190" value="<?= $safe($row['office_email'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Direct phone</label><input class="form-control" name="direct_phone" maxlength="50" value="<?= $safe($row['mobile_number'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Tax ID / TRN</label><input class="form-control" name="tax_id" maxlength="150" value="<?= $safe($row['tax_id'] ?? '') ?>"></div>
                <div class="col-md-12 form-group"><label>Registered office</label><textarea class="form-control" name="registered_office" rows="3"><?= $safe($row['address'] ?? '') ?></textarea></div>
            </div>
        </div>
        <div class="card-box">
            <h4>Executive representative</h4>
            <div class="row">
                <div class="col-md-6 form-group"><label>Name</label><input class="form-control" name="executive_name" maxlength="150" value="<?= $safe($row['executive_name'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Title</label><input class="form-control" name="executive_title" maxlength="150" value="<?= $safe($row['executive_title'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Chapter</label><input class="form-control" name="executive_chapter" maxlength="150" value="<?= $safe($row['executive_chapter'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Fiduciary role (self reported)</label><input class="form-control" name="fiduciary_role" maxlength="150" value="<?= $safe($row['fiduciary_role'] ?? '') ?>"></div>
                <div class="col-md-12 form-group"><label>Bio</label><textarea class="form-control" name="executive_bio" rows="4"><?= $safe($row['executive_bio'] ?? '') ?></textarea></div>
                <div class="col-md-12 form-group"><label>Photo URL (optional)</label><input class="form-control" name="executive_photo" maxlength="255" value="<?= $safe($row['executive_photo'] ?? '') ?>"></div>
            </div>
            <p class="text-muted">This form does not verify registration, tax, KYC or legal standing.</p>
            <button class="btn btn-primary submitbtncls" type="submit">Save</button>
            <a class="btn btn-secondary waves-effect m-l-5" href="<?= $base ?>">Cancel</a>
        </div>
    </form>
    <?php if ($id && $can_edit): ?>
    <div class="card-box"><h4>Cap table (manually entered)</h4>
        <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Holder</th><th>Share class</th><th>Ownership %</th><th>Action</th></tr></thead><tbody>
        <?php foreach ($cap_rows as $cap): ?><tr><td><?= $safe($cap['holder_name']) ?></td><td><?= $safe($cap['share_class']) ?></td><td><?= $safe($cap['ownership_percent']) ?></td><td><form method="post" action="<?= $base.'/delete_cap' ?>" onsubmit="return confirm('Remove this ownership row?')"><?= csrf_field() ?><input type="hidden" name="entity_id" value="<?= $id ?>"><input type="hidden" name="row_id" value="<?= (int) $cap['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Delete</button></form></td></tr><?php endforeach; ?>
        <?php if (!$cap_rows): ?><tr><td colspan="4">No ownership rows on file.</td></tr><?php endif; ?>
        </tbody></table></div>
        <form method="post" action="<?= $base.'/save_cap' ?>"><?= csrf_field() ?><input type="hidden" name="entity_id" value="<?= $id ?>"><div class="row">
            <div class="col-md-5 form-group"><label>Holder name *</label><input class="form-control" name="holder_name" maxlength="150" required></div>
            <div class="col-md-4 form-group"><label>Share class</label><input class="form-control" name="share_class" maxlength="100"></div>
            <div class="col-md-3 form-group"><label>Ownership %</label><input class="form-control" type="number" step="0.01" min="0" max="100" name="ownership_percent"></div>
        </div><button class="btn btn-primary" type="submit">Add holder</button></form>
    </div>
    <?php endif; ?>
</div></div></div>
