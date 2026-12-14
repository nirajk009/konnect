<?php
$safe = function ($value) { return esc((string) ($value ?? '')); };
$base = site_url('admin/rules_management');
$isCharter = $section === 'charter';
$pageTitle = $isCharter ? 'Edit Charter' : ($edit ? 'Edit Article' : 'Add Article');
$categoryNames = array(
    'ethics_conduct' => 'Ethics & Conduct',
    'fees' => 'Fees & Payments',
    'membership' => 'Membership',
    'meetings' => 'Meetings',
    'business' => 'Business Activity',
    'other' => 'Other'
);
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="row"><div class="col-lg-12"><div class="page-title-box">
        <h4 class="page-title"><?= $safe($pageTitle) ?></h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= $base ?>">Rules &amp; Regulations</a></li>
            <li class="breadcrumb-item active"><?= $safe($pageTitle) ?></li>
        </ol>
    </div></div></div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>

    <?php if ($isCharter): ?>
    <form method="post" action="<?= $base.'/save_charter' ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-box">
            <div class="row">
                <div class="col-md-6 form-group"><label>Title *</label><input class="form-control" name="title" maxlength="255" required value="<?= $safe($charter['title'] ?? 'Konnect Partner Rules & Regulations') ?>"></div>
                <div class="col-md-3 form-group"><label>Version label *</label><input class="form-control" name="version_label" maxlength="100" required value="<?= $safe($charter['version_label'] ?? 'Current edition') ?>"></div>
                <div class="col-md-3 form-group"><label>Ratified on (if approved)</label><input class="form-control" type="date" name="ratified_on" value="<?= $safe($charter['ratified_on'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Ratified by (if approved)</label><input class="form-control" name="ratified_by" maxlength="150" value="<?= $safe($charter['ratified_by'] ?? '') ?>"></div>
                <div class="col-md-6 form-group"><label>Full charter PDF (5 MB maximum)</label><input class="form-control" type="file" name="pdf" accept="application/pdf,.pdf">
                    <?php if (!empty($charter['pdf_name'])): ?><small>Current: <a href="<?= $base.'/document?type=charter' ?>" target="_blank" rel="noopener"><?= $safe($charter['pdf_name']) ?></a> (<?= number_format((int) $charter['pdf_size'] / 1024, 1) ?> KB)</small>
                    <label class="d-block"><input type="checkbox" name="remove_pdf" value="1"> Remove current PDF</label><?php endif; ?>
                </div>
                <div class="col-md-12 form-group"><label>Short introduction</label><textarea class="form-control" name="intro" rows="3" maxlength="2000"><?= $safe($charter['intro'] ?? '') ?></textarea></div>
            </div>
            <label class="d-block"><input type="checkbox" name="published" value="1" <?= !empty($charter['published']) ? 'checked' : '' ?>> Publish charter in the app</label>
            <?php if ($charter): ?><p class="text-muted">Current revision <?= (int) $charter['revision'] ?>. Saving creates a new revision for members to acknowledge.</p><?php endif; ?>
            <button class="btn btn-primary submitbtncls" type="submit">Save</button>
            <a class="btn btn-secondary waves-effect m-l-5" href="<?= $base ?>">Cancel</a>
        </div>
    </form>
    <?php else: ?>
    <form method="post" action="<?= $base.'/save_article' ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="article_id" value="<?= (int) ($edit['id'] ?? 0) ?>">
        <div class="card-box">
            <div class="row">
                <div class="col-md-3 form-group"><label>Code *</label><input class="form-control" name="code" maxlength="30" required value="<?= $safe($edit['code'] ?? '') ?>" placeholder="RULE-26"></div>
                <div class="col-md-6 form-group"><label>Title *</label><input class="form-control" name="title" maxlength="255" required value="<?= $safe($edit['title'] ?? '') ?>"></div>
                <div class="col-md-3 form-group"><label>Category *</label><select class="form-control" name="category">
                    <?php foreach ($categoryNames as $key => $label): ?><option value="<?= $safe($key) ?>" <?= ($edit['category'] ?? 'other') === $key ? 'selected' : '' ?>><?= $safe($label) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-md-9 form-group"><label>Short summary</label><textarea class="form-control" name="summary" rows="2" maxlength="500"><?= $safe($edit['summary'] ?? '') ?></textarea></div>
                <div class="col-md-3 form-group"><label>Display order</label><input class="form-control" type="number" name="sort_order" min="0" value="<?= (int) ($edit['sort_order'] ?? 0) ?>"></div>
                <div class="col-md-12 form-group"><label>Full article text *</label><textarea class="form-control" name="content" rows="6" required><?= $safe($edit['content'] ?? '') ?></textarea></div>
                <div class="col-md-6 form-group"><label>Article PDF (5 MB maximum)</label><input class="form-control" type="file" name="pdf" accept="application/pdf,.pdf">
                    <?php if (!empty($edit['pdf_name'])): ?><small>Current: <a href="<?= $base.'/document?article_id='.(int) $edit['id'] ?>" target="_blank" rel="noopener"><?= $safe($edit['pdf_name']) ?></a></small>
                    <label class="d-block"><input type="checkbox" name="remove_pdf" value="1"> Remove current PDF</label><?php endif; ?>
                </div>
                <div class="col-md-6 form-group">
                    <label class="d-block"><input type="checkbox" name="is_mandatory" value="1" <?= !empty($edit['is_mandatory']) ? 'checked' : '' ?>> Mark mandatory</label>
                    <label class="d-block"><input type="checkbox" name="is_binding" value="1" <?= !empty($edit['is_binding']) ? 'checked' : '' ?>> Mark binding (only if approved)</label>
                    <label class="d-block"><input type="checkbox" name="published" value="1" <?= !empty($edit['published']) ? 'checked' : '' ?>> Publish article</label>
                </div>
            </div>
            <button class="btn btn-primary submitbtncls" type="submit">Save</button>
            <a class="btn btn-secondary waves-effect m-l-5" href="<?= $base ?>">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div></div></div>
