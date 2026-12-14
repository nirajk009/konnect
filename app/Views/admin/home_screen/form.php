<?php
$base = site_url('admin/home_screen');
$isEdit = !empty($banner['id']);
$title = $isEdit ? 'Edit banner' : 'New banner';
$selectedType = ($banner['target_type'] ?? '') === 'workshop' ? 'workshop' : 'event';
$selectedId = (int) ($banner['target_id'] ?? 0);
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title"><?= $title ?></h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= $base ?>">Home Screen</a></li>
            <li class="breadcrumb-item active"><?= $title ?></li>
        </ol>
    </div>
    <div class="card-box">
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif; ?>
        <form action="<?= $base ?>/save" method="post" enctype="multipart/form-data">
            <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $banner['id'] ?>"><?php endif; ?>
            <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
            <div class="row">
                <div class="form-group col-md-8">
                    <label for="banner_title">Name</label>
                    <input id="banner_title" class="form-control" name="title" maxlength="120" required value="<?= esc($banner['title'] ?? '') ?>">
                </div>
                <div class="form-group col-md-4">
                    <label for="banner_button">Button text</label>
                    <input id="banner_button" class="form-control" name="button_text" maxlength="50" value="<?= esc($banner['button_text'] ?? 'Explore More') ?>">
                </div>
                <div class="form-group col-md-12">
                    <label for="banner_description">Short description</label>
                    <textarea id="banner_description" class="form-control" name="description" maxlength="240" rows="2"><?= esc($banner['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group col-md-4">
                    <label for="banner_type">Type</label>
                    <select id="banner_type" name="target_type" class="form-control">
                        <option value="event" <?= $selectedType === 'event' ? 'selected' : '' ?>>Event</option>
                        <option value="workshop" <?= $selectedType === 'workshop' ? 'selected' : '' ?>>Workshop</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <?php foreach ($options as $type => $items): ?>
                        <?php $active = $type === $selectedType; ?>
                        <div class="form-group" data-banner-target="<?= $type ?>" <?= $active ? '' : 'hidden' ?>>
                            <label for="banner_<?= $type ?>">Select <?= $type === 'event' ? 'an event' : 'a workshop' ?></label>
                            <select id="banner_<?= $type ?>" name="target_id" class="form-control" <?= $active ? 'required' : 'disabled' ?>>
                                <option value="">Choose <?= $type === 'event' ? 'an event' : 'a workshop' ?></option>
                                <?php if ($active && $selectedId && !in_array($selectedId, array_map('intval', array_column($items, 'id')), true)): ?>
                                    <option value="<?= $selectedId ?>" selected>Current selection is unavailable</option>
                                <?php endif; ?>
                                <?php foreach ($items as $item): ?>
                                    <option value="<?= (int) $item['id'] ?>" <?= $active && $selectedId === (int) $item['id'] ? 'selected' : '' ?>>
                                        <?= esc($item['name'].' · '.$item['start_date']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="form-group col-md-8">
                    <label for="banner_image">Banner image</label>
                    <input id="banner_image" type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                           <?= empty($banner['image']) ? 'required' : '' ?>>
                    <small>JPG or PNG, up to 5 MB and 25 megapixels.</small>
                    <?php if (!empty($banner['image'])): ?>
                        <div class="mt-2"><img width="220" class="rounded img-fluid" alt="Current banner image"
                             src="<?= esc(base_url('uploads/banner_image/big/'.rawurlencode(basename($banner['image'])))) ?>"></div>
                    <?php endif; ?>
                </div>
                <div class="form-group col-md-4">
                    <label for="banner_status">Status</label>
                    <select id="banner_status" class="form-control" name="status">
                        <option value="1" <?= (int) ($banner['status'] ?? 1) === 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= (int) ($banner['status'] ?? 1) === 0 ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-secondary" href="<?= $base ?>">Cancel</a>
        </form>
    </div>
</div></div></div>
<script>
    document.getElementById('banner_type').addEventListener('change', function () {
        document.querySelectorAll('[data-banner-target]').forEach(group => {
            const selected = group.dataset.bannerTarget === this.value;
            const select = group.querySelector('select');
            group.hidden = !selected;
            select.disabled = !selected;
            select.required = selected;
        });
    });
</script>
