<form data-parsley-validate novalidate autocomplete="off" action="<?php echo $this->config->item('admin_base_url').'profile/update_data' ?>" enctype="multipart/form-data" method="post">
    <div class="content-page">
        <!-- Start content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                      <div class="page-title-box">
                          <h4 class="page-title">Profile</h4>
                          <ol class="breadcrumb p-0 m-0">
                              <li class="breadcrumb-item"><a href="<?php echo $this->config->item('admin_base_url').'dashboard'; ?>">Dashboard</a></li>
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
                                        <input type="text" tabindex="1" name="first_name" parsley-trigger="change" required placeholder="First Name" class="form-control first_name" value="<?php echo $user_data[0]['first_name'] ?>" id="userName">
                                        <div class="error hidden first_name_error">Plese enter first name</div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="lastName">Last Name<span class="text-danger">*</span></label>
                                        <input type="text" tabindex="2" name="last_name" parsley-trigger="change" required placeholder="Enter last name" class="form-control last_name" value="<?php echo $user_data[0]['last_name'] ?>" id="lastName">
                                        <div class="error hidden last_name_error">Please enter last name</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="emailAddress">Email address  
                                            <span class="text-danger">*</span>
                                        </label>
										<lable class="text-common"><?php echo $user_data[0]['email'] ?></lable>
                                    </div>
                                </div>
                            </div>
                           <div class="row"> 
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">Role :</label>
										<lable class="text-common"><?php echo $user_data[0]['role_type']; ?></lable>
                                    </div>
                                </div>

                                <?php //pr($user_data); 
                                    $role = $user_data[0]['role'] ?>
                                <div class="col-lg-3 chaptercls <?php if((empty($user_data[0]['chapter_name'])) || ($role == 2)) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">Chapter Name :</label>
										<lable class="text-common"><?php echo $user_data[0]['chapter_name']; ?></lable>
                                        <!-- <div class="error hidden chapter_error">Please enter Chapter</div> -->
                                    </div>
                                </div>
                                <div class="col-lg-3 forumcls <?php if((empty($user_data[0]['forum_name'])) || ($role == 2 || $role == 3 || $role == 4)) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">Circle Name : </label>
										<lable class="text-common"><?php echo $user_data[0]['forum_name']; ?></lable>
                                        <!-- <div class="error hidden forum_error">Please select forum</div> -->
                                    </div>
                                </div>
                                <div class="col-lg-3 user_badge <?php if((empty($user_data[0]['badge_name'])) || ($role == 2 || $role == 3 || $role == 4 || $role == 5 || $role == 6)) echo 'hidden'; ?>">
                                    <div class="form-group">
                                        <label for="heard">User Badge : </label>
                                        <lable class="text-common"><?php echo $user_data[0]['badge_name']; ?></lable>
                                        <!-- <div class="error hidden user_badge_error">Please select user badge</div> -->
                                    </div>
                                </div>
                              </div> 
                              <div class="row">   
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="mobile">Mobile Number
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" tabindex="4" name="mobile_primary" parsley-trigger="change" required value="<?php echo $user_data[0]['mobile_primary'] ?>" placeholder="Enter mobile" class="form-control mobile_primary" id="mobile">
                                        <div class="error hidden mobile_primary_error">Please enter phone number</div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="mobile">Secondary Mobile Number</label>
                                        <input type="text" tabindex="9" maxlength="10" onkeypress="return isNumberKey(event)" name="mobile_secondary" value="<?php  echo $user_data[0]['mobile_secondary'] ?>" parsley-trigger="change" placeholder="Enter secondary mobile number" class="form-control" id="mobile_secondary">

                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address :</label>
                                        <textarea id="address" class="form-control" name="address"><?php echo $user_data[0]['address'] ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">State <span class="text-danger">*</span></label>
                                        <select id="heard" name="state" class="form-control state" tabindex="13" required="">
                                            <option value="">Select State</option>
                                            <?php if(!empty($state)){
                                              foreach($state as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if($user_data[0]['state_id'] == $val['id']) echo 'selected'; ?>><?php echo $val['state_name']; ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden state_error">Please select State</div>
                                    </div>
                                </div>
                                 <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">City <span class="text-danger">*</span></label>
                                        <select id="heard" name="city" class="form-control city citycls" tabindex="14" required="">
                                            <option value="">Select City</option>
                                            <?php if(!empty($city)){
                                              foreach($city as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if($user_data[0]['city_id'] == $val['id']) echo 'selected'; ?>><?php echo $val['city_name']; ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden city_error">Please select City</div>
                                    </div>
                                </div>

                                 <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="heard">Area <span class="text-danger">*</span></label>
                                        <select id="heard" name="area" class="form-control area areacls" tabindex="14" required="">
                                            <option value="">Select Area</option>
                                            <?php if(!empty($area)){
                                              foreach($area as $val){
                                                ?>
                                                <option value="<?php echo $val['id']; ?>" <?php if($user_data[0]['area_id'] == $val['id']) echo 'selected'; ?>><?php echo $val['area_name']; ?></option>
                                                <?php
                                              }
                                            } ?>
                                        </select>
                                        <div class="error hidden area_error">Please select City</div>
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="postcode">Postcode</label>
                                        <input id="postcode" name="postcode" type="text" placeholder="Postcode" value="<?php echo $user_data[0]['postcode'] ?>" class="form-control postcode">
                                       
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="dob">Date of Birth</label>
                                        <input id="dob" name="dob" type="text" value="<?php echo (!empty($user_data[0]['dob'])?date("d-m-Y",strtotime($user_data[0]['dob'])):NULL)  ?>" placeholder="Date Of Birth" class="form-control datepicker">
                                    </div>
                                </div>

                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="anni">Anniversary Date</label>
                                        <input id="anni" name="anniversary_date" value="<?php echo (!empty($user_data[0]['anniversary_date'])?date("d-m-Y",strtotime($user_data[0]['anniversary_date'])):NULL) ?>" type="text" placeholder="Anniversary Date" class="form-control datepicker">
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="join_date">Date of Joining<span class="text-danger">*</span></label>
                                        <input id="join_date" name="join_date" tabindex="18" type="text" value="<?php echo (!empty($user_data[0]['join_date'])?date("d-m-Y",strtotime($user_data[0]['join_date'])):NULL) ?>" placeholder="Date Of Joining" class="form-control join_date datepicker">
                                        <div class="error hidden join_date_error">Please Select Date of Joining</div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="expire_date">Expire Date<span class="text-danger">*</span></label>
                                        <input id="expire_date" name="expire_date" tabindex="18" type="text" value="<?php echo (!empty($user_data[0]['expire_date'] && $user_data[0]['expire_date'] !== '1970-01-01')?date("d-m-Y",strtotime($user_data[0]['expire_date'])):"") ?>" placeholder="Expire Date" class="form-control expire_date datepicker">
                                        <div class="error hidden join_date_error">Please Select Expire Date</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card-box user-profile">
                            <div class="row">
                                <div class="col-lg-12 col-md-12">
								<?php
								$loggedin_user_path = $this->config->item('user_pic_thumb_path').$user_data[0]['profile_photo'];
								$loggedin_img_url = $this->config->item('user_pic_big_url').$user_data[0]['profile_photo'];
								?>
                                    <h4 class="header-title m-b-20">Profile Picture</h4>
                                    <input type="file" class="dropify" accept=".jpg,.jpeg,.png" name="profile" data-default-file="<?php if(!empty($user_data[0]['profile_photo']) && (file_exists($loggedin_user_path))) echo $loggedin_img_url; else echo $this->config->item('asset_images').'small/user_image.png'; ?>"/>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row nav-row">
                    <div class="col-lg-12 col-md-12">
                        <div class="form-group m-b-0">
                            <button class="btn btn-primary waves-effect waves-light submitbtncls" type="submit" name="save" value="submitForm">
                                Submit
                            </button>
                            <button type="button" class="btn btn-secondary waves-effect m-l-5 cancel_form">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
