<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">App Settings</h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">App Settings</li>
        </ol>
    </div>
    <div class="card-box" style="max-width: 760px">
        <?php if ($notice): ?><div class="alert alert-success" role="status"><?= esc($notice) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif; ?>
        <form action="<?= site_url('admin/app_settings/save') ?>" method="post">
            <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
            <h5 class="mt-0">Mobile releases</h5>
            <div class="row">
                <?php foreach (array('android_version' => 'Android Version', 'ios_version' => 'iOS Version') as $key => $label): ?>
                    <div class="form-group col-md-6">
                        <label for="<?= $key ?>"><?= $label ?></label>
                        <input class="form-control" id="<?= $key ?>" name="<?= $key ?>" required maxlength="50"
                               placeholder="1.0.0" value="<?= esc($settings[$key]) ?>">
                    </div>
                <?php endforeach; ?>
                <?php foreach (array('playstore_link' => 'Play Store Link', 'appstore_link' => 'App Store Link') as $key => $label): ?>
                    <div class="form-group col-md-6">
                        <label for="<?= $key ?>"><?= $label ?></label>
                        <input class="form-control" type="url" id="<?= $key ?>" name="<?= $key ?>" maxlength="500"
                               placeholder="https://" value="<?= esc($settings[$key]) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <h5>Account options</h5>
            <p class="text-muted">Choose which actions the mobile app should show.</p>
            <div class="row">
                <?php foreach (array('is_signup' => 'Signup', 'is_delete' => 'Delete Account') as $key => $label): ?>
                    <div class="form-group col-md-6">
                        <label for="<?= $key ?>"><?= $label ?></label>
                        <select class="form-control" id="<?= $key ?>" name="<?= $key ?>" required>
                            <option value="1" <?= (int) $settings[$key] === 1 ? 'selected' : '' ?>>Yes</option>
                            <option value="2" <?= (int) $settings[$key] === 2 ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <div class="text-right">
                <a class="btn btn-secondary" href="<?= site_url('admin/dashboard') ?>">Cancel</a>
                <button class="btn btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
</div></div></div>
