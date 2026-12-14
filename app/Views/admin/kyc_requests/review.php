<?php
$base = site_url('admin/kyc_requests');
$id = (int) $submission['id'];
?>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box">
        <h4 class="page-title">Review Re-KYC #<?= $id ?></h4>
        <ol class="breadcrumb p-0 m-0">
            <li class="breadcrumb-item"><a href="<?= $base ?>">Re-KYC Requests</a></li>
            <li class="breadcrumb-item active">Review</li>
        </ol>
    </div>
    <div class="card-box">
        <h4 class="mt-0"><?= esc(trim($submission['first_name'].' '.$submission['last_name'])) ?></h4>
        <p><?= esc($submission['email']) ?> &middot; Submitted <?= esc($submission['submitted_at']) ?></p>
        <?php foreach ($submission['documents'] as $field => $filename): ?>
            <hr>
            <h5><?= esc($labels[$field]) ?></h5>
            <div class="row">
                <?php
                $images = array(
                    'On file at submission' => empty($previous[$field]) ? '' : config_item('kyc_pic_big_url').rawurlencode(basename($previous[$field])),
                    'Proposed replacement' => $base.'/document?id='.$id.'&field='.$field
                );
                foreach ($images as $label => $url): ?>
                    <div class="col-md-6">
                        <p class="text-muted mb-1"><?= $label ?></p>
                        <?php if ($url): ?>
                            <a href="<?= esc($url) ?>" target="_blank" rel="noopener noreferrer">
                                <img src="<?= esc($url) ?>" alt="<?= esc($labels[$field].' - '.$label) ?>"
                                     style="width:100%;height:240px;object-fit:contain;background:#f5f7fa">
                            </a>
                        <?php else: ?><p>No document on file</p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <hr>
        <form method="post" action="<?= $base ?>/decide">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="form_token" value="<?= esc($form_token) ?>">
            <div class="form-group">
                <label for="reason">Reason for rejection (optional, visible to the member)</label>
                <textarea id="reason" name="reason" rows="2" maxlength="500" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success" name="decision" value="approved">Approve</button>
            <button type="submit" class="btn btn-danger" name="decision" value="rejected">Reject</button>
            <a class="btn btn-secondary" href="<?= $base ?>">Cancel</a>
        </form>
    </div>
</div></div></div>
