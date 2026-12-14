<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="page-title-box">
                <h4 class="page-title">Review Guest Request</h4>
                <ol class="breadcrumb p-0 m-0">
                    <li class="breadcrumb-item"><a href="<?= site_url('admin/visitors') ?>">Visitors</a></li>
                    <li class="breadcrumb-item active">Review Guest Request</li>
                </ol>
            </div>
            <?php if ($notice): ?><div class="alert alert-info"><?= esc($notice) ?></div><?php endif ?>
            <div class="card">
                <div class="card-body">
                    <h4><?= esc(trim($guest['first_name'].' '.$guest['last_name'])) ?></h4>
                    <dl class="row mt-3">
                        <dt class="col-sm-3">Email</dt><dd class="col-sm-9"><?= esc($guest['email']) ?></dd>
                        <dt class="col-sm-3">Mobile</dt><dd class="col-sm-9"><?= esc($guest['mobile_primary']) ?></dd>
                        <dt class="col-sm-3">Company</dt><dd class="col-sm-9"><?= esc($guest['profession'] ?: '—') ?></dd>
                        <dt class="col-sm-3">Notes / Profession</dt><dd class="col-sm-9"><?= esc($guest['speciality'] ?: '—') ?></dd>
                        <dt class="col-sm-3">Invited by</dt><dd class="col-sm-9"><?= esc($host) ?></dd>
                        <dt class="col-sm-3">Event or Workshop</dt>
                        <dd class="col-sm-9"><?= esc(ucfirst($guest['activity_type'] ?? '').' · '.$guest['event_title']) ?></dd>
                        <dt class="col-sm-3">Scheduled visit</dt><dd class="col-sm-9"><?= esc($guest['visit_at']) ?> IST</dd>
                        <dt class="col-sm-3">Decision</dt><dd class="col-sm-9"><?= esc(ucfirst($guest['request_status'])) ?></dd>
                        <?php if ($guest['reviewed_at']): ?>
                            <dt class="col-sm-3">Reviewed at</dt><dd class="col-sm-9"><?= esc($guest['reviewed_at']) ?> IST</dd>
                            <dt class="col-sm-3">Review reason</dt><dd class="col-sm-9"><?= esc($guest['review_reason'] ?: '—') ?></dd>
                        <?php endif ?>
                    </dl>
                    <?php if ($guest['request_status'] === 'pending' && (int) $guest['visitor_status'] === 1): ?>
                        <form action="<?= site_url('admin/visitors/review_guest') ?>" method="post">
                            <input type="hidden" name="visitor_id" value="<?= (int) $guest['id'] ?>">
                            <input type="hidden" name="form_token" value="<?= esc($form_token, 'attr') ?>">
                            <div class="form-group">
                                <label for="review-reason">Reason (optional, visible to the host)</label>
                                <textarea id="review-reason" name="reason" class="form-control" rows="2" maxlength="500"></textarea>
                            </div>
                            <button class="btn btn-success" name="decision" value="accepted" type="submit">Approve</button>
                            <button class="btn btn-danger" name="decision" value="rejected" type="submit">Reject</button>
                            <a class="btn btn-secondary" href="<?= site_url('admin/visitors') ?>">Back to Visitors</a>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-secondary" href="<?= site_url('admin/visitors') ?>">Back to Visitors</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>
