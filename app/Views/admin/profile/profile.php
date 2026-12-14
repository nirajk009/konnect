<?php
$profile_photo = !empty($user_data[0]['profile_photo']) ? $user_data[0]['profile_photo'] : '';
$profile_pic_disk = !empty($profile_photo) ? $this->config->item('user_pic_big_path') . $profile_photo : '';
$profile_pic_url = (!empty($profile_photo) && is_file($profile_pic_disk)) ? $this->config->item('user_pic_big_url') . $profile_photo : '';
$flash = !empty($flash_response) ? $flash_response : $this->session->flashdata('response');
?>

<style>
    #profile_action_toast {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 99999;
        min-width: 280px;
        max-width: 380px;
        padding: 12px 18px;
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transform: translateY(-16px);
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    #profile_action_toast.show {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    #profile_action_toast.toast-success {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    #profile_action_toast.toast-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }

    #profile_action_toast.toast-info {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .error {
        color: #ef4444;
        font-size: 12px;
        margin-top: 4px;
    }

    .hidden {
        display: none !important;
    }
</style>

<div id="profile_action_toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

<form id="profile_form" novalidate autocomplete="off"
    action="<?php echo $this->config->item('admin_base_url') . 'profile/update_data' ?>" enctype="multipart/form-data"
    method="post">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Profile</h4>
                            <ol class="breadcrumb p-0 m-0">
                                <li class="breadcrumb-item"><a
                                        href="<?php echo $this->config->item('admin_base_url') . 'dashboard'; ?>">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Profile</li>
                            </ol>
                        </div>
                    </div>
                    <div class="col-9">
                        <div class="card-box">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="first_name">First Name<span class="text-danger">*</span></label>
                                        <input type="text" tabindex="1" name="first_name" maxlength="50"
                                            placeholder="First Name" class="form-control first_name"
                                            value="<?php echo htmlspecialchars($user_data[0]['first_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            id="first_name">
                                        <div class="error hidden first_name_error">First name must contain letters only
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="last_name">Last Name<span class="text-danger">*</span></label>
                                        <input type="text" tabindex="2" name="last_name" maxlength="50"
                                            placeholder="Enter last name" class="form-control last_name"
                                            value="<?php echo htmlspecialchars($user_data[0]['last_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            id="last_name">
                                        <div class="error hidden last_name_error">Last name must contain letters only
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="emailAddress">Email address <span
                                                class="text-danger">*</span></label>
                                        <label
                                            class="text-common"><?php echo htmlspecialchars($user_data[0]['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">Role :</label>
                                        <label
                                            class="text-common"><?php echo htmlspecialchars($user_data[0]['role_type'] ?? '', ENT_QUOTES, 'UTF-8'); ?></label>
                                    </div>
                                </div>

                                <?php $role = $user_data[0]['role'] ?? ''; ?>
                                <div
                                    class="col-lg-3 chaptercls <?php if ((empty($user_data[0]['chapter_name'])) || ($role == 2))
                                        echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">Chapter Name :</label>
                                        <label
                                            class="text-common"><?php echo htmlspecialchars($user_data[0]['chapter_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></label>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-3 forumcls <?php if ((empty($user_data[0]['forum_name'])) || ($role == 2 || $role == 3 || $role == 4))
                                        echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">Circle Name : </label>
                                        <label
                                            class="text-common"><?php echo htmlspecialchars($user_data[0]['forum_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></label>
                                    </div>
                                </div>
                                <div
                                    class="col-lg-3 user_badge <?php if ((empty($user_data[0]['badge_name'])) || ($role == 2 || $role == 3 || $role == 4 || $role == 5 || $role == 6))
                                        echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">User Badge : </label>
                                        <label
                                            class="text-common"><?php echo htmlspecialchars($user_data[0]['badge_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="mobile">Mobile Number <span class="text-danger">*</span></label>
                                        <input type="text" tabindex="4" name="mobile_primary" maxlength="10"
                                            inputmode="numeric" pattern="[0-9]{10}" required
                                            value="<?php echo htmlspecialchars($user_data[0]['mobile_primary'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            placeholder="Enter 10 digit mobile number"
                                            class="form-control mobile_primary" id="mobile">
                                        <div class="error hidden mobile_primary_error">Please enter exactly 10 digits (0-9)</div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="mobile_secondary">Secondary Mobile Number</label>
                                        <input type="text" tabindex="9" maxlength="10" inputmode="numeric" pattern="[0-9]{10}"
                                            name="mobile_secondary"
                                            value="<?php echo htmlspecialchars($user_data[0]['mobile_secondary'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            placeholder="Enter secondary mobile number"
                                            class="form-control mobile_secondary" id="mobile_secondary">
                                        <div class="error hidden mobile_secondary_error">Please enter exactly 10 digits (0-9)</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address :</label>
                                        <textarea id="address" class="form-control"
                                            name="address"><?php echo htmlspecialchars($user_data[0]['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="state">State <span class="text-danger">*</span></label>
                                        <select id="state" name="state" class="form-control state" tabindex="13">
                                            <option value="">Select State</option>
                                            <?php if (!empty($state)) {
                                                foreach ($state as $val) {
                                                    ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if (($user_data[0]['state_id'] ?? '') == $val['id'])
                                                           echo 'selected'; ?>>
                                                        <?php echo htmlspecialchars($val['state_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </option>
                                                    <?php
                                                }
                                            } ?>
                                        </select>
                                        <div class="error hidden state_error">Please select State</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="city">City <span class="text-danger">*</span></label>
                                        <select id="city" name="city" class="form-control city citycls" tabindex="14">
                                            <option value="">Select City</option>
                                            <?php if (!empty($city)) {
                                                foreach ($city as $val) {
                                                    ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if (($user_data[0]['city_id'] ?? '') == $val['id'])
                                                           echo 'selected'; ?>>
                                                        <?php echo htmlspecialchars($val['city_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </option>
                                                    <?php
                                                }
                                            } ?>
                                        </select>
                                        <div class="error hidden city_error">Please select City</div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="area">Area <span class="text-danger">*</span></label>
                                        <select id="area" name="area" class="form-control area areacls" tabindex="15">
                                            <option value="">Select Area</option>
                                            <?php if (!empty($area)) {
                                                foreach ($area as $val) {
                                                    ?>
                                                    <option value="<?php echo $val['id']; ?>" <?php if (($user_data[0]['area_id'] ?? '') == $val['id'])
                                                           echo 'selected'; ?>>
                                                        <?php echo htmlspecialchars($val['area_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </option>
                                                    <?php
                                                }
                                            } ?>
                                        </select>
                                        <div class="error hidden area_error">Please select Area</div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="postcode">Postcode</label>
                                        <input id="postcode" name="postcode" type="text" placeholder="Postcode"
                                            maxlength="10"
                                            value="<?php echo htmlspecialchars($user_data[0]['postcode'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            class="form-control postcode">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="dob">Date of Birth</label>
                                        <input id="dob" name="dob" type="text"
                                            value="<?php echo (!empty($user_data[0]['dob']) && $user_data[0]['dob'] !== '1970-01-01' && $user_data[0]['dob'] !== '0000-00-00') ? date("d-m-Y", strtotime($user_data[0]['dob'])) : ''; ?>"
                                            placeholder="DD-MM-YYYY" class="form-control datepicker_dob">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="anni">Anniversary Date</label>
                                        <input id="anni" name="anniversary_date"
                                            value="<?php echo (!empty($user_data[0]['anniversary_date']) && $user_data[0]['anniversary_date'] !== '1970-01-01' && $user_data[0]['anniversary_date'] !== '0000-00-00') ? date("d-m-Y", strtotime($user_data[0]['anniversary_date'])) : ''; ?>"
                                            type="text" placeholder="DD-MM-YYYY" class="form-control datepicker_anni">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="join_date">Date of Joining<span class="text-danger">*</span></label>
                                        <input id="join_date" name="join_date" tabindex="18" type="text"
                                            value="<?php echo (!empty($user_data[0]['join_date']) && $user_data[0]['join_date'] !== '1970-01-01' && $user_data[0]['join_date'] !== '0000-00-00') ? date("d-m-Y", strtotime($user_data[0]['join_date'])) : ''; ?>"
                                            placeholder="DD-MM-YYYY" class="form-control join_date datepicker_join">
                                        <div class="error hidden join_date_error">Please Select Date of Joining</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="expire_date">Expire Date</label>
                                        <input id="expire_date" name="expire_date" tabindex="19" type="text"
                                            value="<?php echo (!empty($user_data[0]['expire_date']) && $user_data[0]['expire_date'] !== '1970-01-01' && $user_data[0]['expire_date'] !== '0000-00-00') ? date("d-m-Y", strtotime($user_data[0]['expire_date'])) : ''; ?>"
                                            placeholder="DD-MM-YYYY" class="form-control expire_date datepicker_expire">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
                                    <h4 class="header-title m-b-20">Profile Picture</h4>
                                    <input type="file" class="dropify profile_image" accept=".jpg,.jpeg,.png"
                                        name="profile" data-show-remove="true"
                                        data-default-file="<?php echo $profile_pic_url; ?>" />
                                    <input type="hidden" name="remove_profile_photo" id="remove_profile_photo"
                                        value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            <button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit"
                                id="submit_profile_btn" name="save" value="submitForm">
                                Submit
                            </button>
                            <button type="button"
                                class="btn btn-secondary waves-effect m-l-5 cancel_form">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
