<?php
$safe = function ($value) { return esc((string) ($value ?? '')); };
$base = site_url('admin/rules_management');
$categoryNames = array(
    'ethics_conduct' => 'Ethics & Conduct',
    'fees' => 'Fees & Payments',
    'membership' => 'Membership',
    'meetings' => 'Meetings',
    'business' => 'Business Activity',
    'other' => 'Other'
);
?>
<style>.rules-create-action .create_newbtn { position: static; display: inline-block; float: none; margin-left: 0; }</style>
<div class="content-page"><div class="content"><div class="container-fluid">
    <div class="page-title-box"><h4 class="page-title">Rules &amp; Regulations</h4></div>
    <?php if ($notice): ?><div class="alert alert-info"><?= $safe($notice) ?></div><?php endif; ?>

    <div class="card-box">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4>Charter</h4>
                <p><strong><?= $safe($charter['title'] ?? 'No charter yet') ?></strong></p>
                <?php if ($charter): ?>
                    <p>Version: <?= $safe($charter['version_label']) ?> &nbsp;|&nbsp; Revision: <?= (int) $charter['revision'] ?> &nbsp;|&nbsp; <?= $charter['published'] ? 'Published' : 'Draft' ?></p>
                    <?php if ($charter['pdf_name']): ?><p><a href="<?= $base.'/document?type=charter' ?>" target="_blank" rel="noopener">View full charter PDF</a></p><?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="col-md-4 text-md-right rules-create-action">
                <?php if ($can_edit): ?><a class="btn btn-primary" href="<?= $base.'/form?section=charter' ?>">Edit Charter</a><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card-box">
        <div class="row align-items-center mb-3">
            <div class="col-md-8"><h4>Articles</h4></div>
            <div class="col-md-4 text-md-right">
                <?php if ($can_add): ?><a class="create_newbtn" href="<?= $base.'/form' ?>">Create New</a><?php endif; ?>
            </div>
        </div>
        <form method="get" action="<?= $base ?>" class="form-inline mb-3">
            <input class="form-control mr-2" name="q" value="<?= $safe($search) ?>" placeholder="Search code or article">
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
        <div class="table-responsive"><table class="table table-bordered table-striped">
            <thead><tr><th>Order</th><th>Code and title</th><th>Category</th><th>PDF</th><th>Status</th><th>Updated</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= (int) $article['sort_order'] ?></td>
                    <td><strong><?= $safe($article['code']) ?></strong><br><?= $safe($article['title']) ?></td>
                    <td><?= $safe($categoryNames[$article['category']] ?? 'Other') ?></td>
                    <td><?php if ($article['pdf_name']): ?><a href="<?= $base.'/document?article_id='.(int) $article['id'] ?>" target="_blank" rel="noopener">View PDF</a><?php else: ?>—<?php endif; ?></td>
                    <td><?= $article['published'] ? 'Published' : 'Draft' ?></td>
                    <td><?= $safe($article['updated_at']) ?></td>
                    <td>
                        <?php if ($can_edit): ?><a class="btn btn-sm btn-primary" href="<?= $base.'/form?article_id='.(int) $article['id'] ?>">Edit</a><?php endif; ?>
                        <?php if ($can_delete): ?><form method="post" action="<?= $base.'/delete_article' ?>" style="display:inline" onsubmit="return confirm('Delete this article?')">
                            <?= csrf_field() ?><input type="hidden" name="article_id" value="<?= (int) $article['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$articles): ?><tr><td colspan="7">No articles found.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <p class="text-muted">Showing up to 150 articles. Use search to find older entries.</p>
    </div>
</div></div></div>
