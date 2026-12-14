<?php
/*
  @Description: Admin List
  @Author: Samkit Kanadia
  @Date: 25-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<?php
$viewname = $this->router->uri->segments[2];
$path_comman = $this->config->item('admin_base_url') . $viewname . '/';
?>

<style>
    #user_action_toast {
        position: fixed;
        top: 82px;
        right: 24px;
        z-index: 99999;
        width: 420px;
        max-width: calc(100vw - 32px);
        padding: 12px 16px;
        box-sizing: border-box;
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.4;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transform: translateY(-16px);
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }
    #user_action_toast.show {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }
    #user_action_toast.toast-success {
        background: linear-gradient(135deg, #10b981, #059669);
    }
    #user_action_toast.toast-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
    #user_action_toast.toast-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    @media (max-width: 576px) {
        #user_action_toast {
            top: 72px;
            right: 16px;
        }
    }
</style>

<link rel="stylesheet" href="<?= $this->config->item('asset_css') ?>user-management.css?v=1">
<div id="user_action_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<div class="content-page" id="user-directory">
    <div class="content" id="content">
        <div class="container-fluid">
            <div class="directory-heading">
                <h1 class="page-title"><?= $this->lang->line('user_management') ?></h1>
                <div class="directory-tools">
                    <?php if ($this->user_module['add_module'] && $adminRole !== 3) { ?>
                        <a href="<?= site_url('admin/discard_user_management') ?>"><?= $this->lang->line('discard_user_management') ?></a>
                    <?php } ?>
                    <?php if ($adminRole === 1) { ?>
                        <button class="btn import_user" type="button"><i class="fas fa-upload"></i> Import</button>
                    <?php } ?>
                    <button class="btn" type="submit" form="user-filters" name="export" value="Export User"><i class="fas fa-download"></i> Export</button>
                    <?php if ($this->user_module['add_module']) { ?>
                        <a class="btn btn-primary" href="<?= $add_link ?>"><i class="fas fa-plus"></i> Add user</a>
                    <?php } ?>
                </div>
            </div>
            <div class="directory-panel">
                <div class="directory-tabs" role="group" aria-label="Show users">
                    <button type="button" data-pending="0" aria-pressed="<?= $pending ? 'false' : 'true' ?>">All users</button>
                    <button type="button" data-pending="1" aria-pressed="<?= $pending ? 'true' : 'false' ?>">
                        <i class="far fa-bell" aria-hidden="true"></i> Pending requests
                        <span id="pending-count"><?= $summary['pending'] ?></span>
                    </button>
                    <button type="button" class="reset-filters">Reset filters</button>
                </div>
                <div id="user-updates" role="status" aria-live="polite" hidden>
                    <i class="fas fa-bell" aria-hidden="true"></i>
                    <span></span>
                    <button type="button" class="show-latest">View newest</button>
                    <button type="button" class="dismiss-update" aria-label="Dismiss notification">&times;</button>
                </div>
                <form id="user-filters" autocomplete="off" action="<?= $path_comman ?>exportUSER" method="post">
                    <input type="hidden" name="pending" id="pending" value="<?= (int) $pending ?>">
                    <input type="hidden" name="sortfield" id="sortfield" value="<?= esc($sortfield) ?>">
                    <input type="hidden" name="sortby" id="sortby" value="<?= esc($sortby) ?>">
                    <div class="directory-search">
                        <label for="searchtext">Search</label>
                        <input type="search" id="searchtext" name="searchtext" value="<?= esc($searchtext, 'attr') ?>" placeholder="Name, KRC, email or mobile">
                        <i class="fas fa-search" aria-hidden="true"></i>
                    </div>
                    <div>
                        <label for="city_id">City</label>
                        <select id="city_id" name="city_id">
                            <option value="">All cities</option>
                            <?php foreach ($city_list as $city) { ?>
                                <option value="<?= (int) $city['id'] ?>" <?= $city_id == $city['id'] ? 'selected' : '' ?>><?= esc(ucwords($city['city_name'])) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label for="chapter_id">Chapter</label>
                        <select id="chapter_id" name="chapter_id">
                            <option value="">All chapters</option>
                            <?php foreach ($chapter_list as $chapter) { ?>
                                <option value="<?= (int) $chapter['id'] ?>" <?= $chapter_id == $chapter['id'] ? 'selected' : '' ?>><?= esc(ucwords($chapter['name'])) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label for="user-sort">Sort by</label>
                        <div class="sort-controls">
                            <select id="user-sort">
                                <?php
                                $sortOptions = [
                                    'id' => ['Newest first', 'Oldest first'],
                                    'first_name' => ['Name Z–A', 'Name A–Z'],
                                    'unique_code' => ['KRC Z–A', 'KRC A–Z'],
                                    'chapter_name' => ['Chapter Z–A', 'Chapter A–Z'],
                                    'forum_name' => ['Circle Z–A', 'Circle A–Z'],
                                    'city_name' => ['City Z–A', 'City A–Z'],
                                    'user_type' => ['Role Z–A', 'Role A–Z'],
                                    'parent_user' => ['Parent Z–A', 'Parent A–Z'],
                                    'email' => ['Email Z–A', 'Email A–Z'],
                                    'mobile_primary' => ['Mobile 9–0', 'Mobile 0–9'],
                                    'status' => ['Status ↓', 'Status ↑'],
                                ];
                                foreach ($sortOptions as $field => $labels) {
                                    $direction = $field === $sortfield ? $sortby : ($field === 'id' ? 'desc' : 'asc');
                                    ?>
                                    <option value="<?= $field ?>" data-asc="<?= $labels[1] ?>" data-desc="<?= $labels[0] ?>" <?= $sortfield === $field ? 'selected' : '' ?>>
                                        <?= $labels[$direction === 'desc' ? 0 : 1] ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <button type="button" class="btn" id="reverse-sort" title="Reverse sort order" aria-label="Reverse sort order">
                                <i class="fas fa-sort-amount-<?= $sortby === 'asc' ? 'up' : 'down' ?>" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </form>
                <div id="common_div" aria-live="polite">
                    <?= view('admin/' . $viewname . '/ajax_list') ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="viewMembership" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="viewMembershipTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="viewMembershipTitle">Membership Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Member</dt>
                    <dd class="col-sm-8" id="membershipMember"></dd>
                    <dt class="col-sm-4">Plan</dt>
                    <dd class="col-sm-8" id="membershipPlan"></dd>
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8" id="membershipStatus"></dd>
                    <dt class="col-sm-4">Expiry date</dt>
                    <dd class="col-sm-8 mb-0" id="membershipExpiry"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div id="import_user_list" class="modal fade" tabindex="-1" role="dialog" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content" id="modal_content" style="padding: 0px;">
          <div class="modal-header" style="padding: 10px;">      
            <h4 class="modal-title modal_user_list_title">Import User</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>      
          </div>
        <div class="modal-body" style="padding: 15px;">
            <div class="import_user_content">
                <form method="post" action="<?=$this->config->item('admin_base_url').'user_management/import_user'?>" id="import_form" enctype="multipart/form-data">
                   <label>Select CSV File :</label>
                   <label><a href="<?php echo $this->config->item('sample_excel_url'); ?>user-import-sample.csv">Download Sample CSV</a></label>
                   <input type="file" class="select_user_file" name="file" id="file" required accept=".csv,text/csv" />
                    <input type="submit" name="import" value="Import" class="btn btn-primary import_user_btn" />
                </form>
            </div>
        </div>
      </div>
    </div>
</div>
