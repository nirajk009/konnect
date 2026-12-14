<?php

helper('url');

if (!function_exists('config_item')) {
    function config_item($item) {
        $baseUrl = base_url();
        if (substr($baseUrl, -1) !== '/') {
            $baseUrl .= '/';
        }

        $items = [
            'base_url'          => $baseUrl,
            'admin_base_url'    => $baseUrl . 'admin/',
            'company_base_url'  => $baseUrl . 'company/',
            'front_base_url'    => $baseUrl . 'front/',
            'css_path'          => $baseUrl . 'css/',
            'js_path'           => $baseUrl . 'js/',
            'image_path'        => $baseUrl . 'images/',
            'upload_img_path'   => $baseUrl . 'uploads/',
            'asset_css'         => $baseUrl . 'assets/css/',
            'asset_js'          => $baseUrl . 'assets/js/',
            'asset_images'      => $baseUrl . 'assets/images/',
            'asset_img'         => $baseUrl . 'assets/images/',
            'asset_plugins'     => $baseUrl . 'assets/plugins/',
            'front_css_path'    => $baseUrl . 'assets/front/css/',
            'front_js_path'     => $baseUrl . 'assets/front/js/',
            'front_img_path'    => $baseUrl . 'assets/front/img/',
            'home_video_url'    => $baseUrl . 'assets/front/videos/',
            'home_video_path'   => $baseUrl . 'assets/front/videos/',
            'sample_excel_url'  => $baseUrl . 'assets/sample_document/',
            'sample_excel_path' => $baseUrl . 'assets/sample_document/',
            'sitename'          => 'Konnect CRM',
            'project_name'      => 'Konnect CRM',
            'konnect_team'      => 'Konnect Team',
            'admin_email'       => 'konnectahm@gmail.com',
            'company_email'     => 'konnectahm@gmail.com',
            'from_email'        => 'konnectwomen@gmail.com',
            'default_meta_title'      => 'Konnect Women',
            'default_meta_keyword'    => 'Konnect Women',
            'default_meta_description'=> 'Konnect Women',
            'image_site_logo_url'     => $baseUrl . 'images/',
            'admin_pic_big_url'       => $baseUrl . 'uploads/admin_images/big/',
            'admin_pic_thumb_url'     => $baseUrl . 'uploads/admin_images/thumb/',
            'user_pic_big_url'        => $baseUrl . 'uploads/user_image/big/',
            'user_pic_thumb_url'      => $baseUrl . 'uploads/user_image/thumb/',
            'user_header_big_url'     => $baseUrl . 'uploads/header_image/big/',
            'user_header_thumb_url'   => $baseUrl . 'uploads/header_image/thumb/',
            'user_business_big_url'   => $baseUrl . 'uploads/business_logo/big/',
            'user_business_thumb_url' => $baseUrl . 'uploads/business_logo/thumb/',
            'kyc_pic_big_url'         => $baseUrl . 'uploads/kyc_image/big/',
            'kyc_pic_thumb_url'       => $baseUrl . 'uploads/kyc_image/thumb/',
            'payment_proof_image_big_url'   => $baseUrl . 'uploads/payment_proof_image/big/',
            'payment_proof_image_thumb_url' => $baseUrl . 'uploads/payment_proof_image/thumb/',
            'renew_image_big_url'     => $baseUrl . 'uploads/renew_image/big/',
            'renew_image_thumb_url'   => $baseUrl . 'uploads/renew_image/thumb/',
            'redemption_image_big_url'  => $baseUrl . 'uploads/redemption_image/big/',
            'redemption_image_thumb_url'=> $baseUrl . 'uploads/redemption_image/thumb/',
            'promotion_pic_big_url'   => $baseUrl . 'uploads/promotion_image/big/',
            'promotion_pic_thumb_url' => $baseUrl . 'uploads/promotion_image/thumb/',
            'chat_media_big_url'      => $baseUrl . 'uploads/chat_media/big/',
            'chat_media_thumb_url'    => $baseUrl . 'uploads/chat_media/thumb/',
            'user_role_pic_big_url'   => $baseUrl . 'uploads/user_role_image/big/',
            'user_role_pic_thumb_url' => $baseUrl . 'uploads/user_role_image/thumb/',
            'certificate_pic_big_url' => $baseUrl . 'uploads/certificate_image/big/',
            'certificate_pic_thumb_url'=> $baseUrl . 'uploads/certificate_image/thumb/',
            'media_pic_big_url'       => $baseUrl . 'uploads/media_image/big/',
            'media_pic_thumb_url'     => $baseUrl . 'uploads/media_image/thumb/',
            'banner_pic_big_url'      => $baseUrl . 'uploads/banner_image/big/',
            'banner_pic_thumb_url'    => $baseUrl . 'uploads/banner_image/thumb/',
            'testimonial_pic_big_url' => $baseUrl . 'uploads/testimonials/big/',
            'testimonial_pic_thumb_url'=> $baseUrl . 'uploads/testimonials/thumb/',
            'blog_pic_big_url'        => $baseUrl . 'uploads/blogs/big/',
            'blog_pic_thumb_url'      => $baseUrl . 'uploads/blogs/thumb/',
            'cms_pic_big_url'         => $baseUrl . 'uploads/cms_image/big/',
            'cms_pic_thumb_url'       => $baseUrl . 'uploads/cms_image/thumb/',
            'business_pic_big_url'    => $baseUrl . 'uploads/business_photo/big/',
            'business_pic_thumb_url'  => $baseUrl . 'uploads/business_photo/thumb/',
            'product_pic_big_url'     => $baseUrl . 'uploads/product_photo/big/',
            'product_pic_thumb_url'   => $baseUrl . 'uploads/product_photo/thumb/',
            'exhibition_pic_big_url'  => $baseUrl . 'uploads/exhibition_image/big/',
            'exhibition_pic_thumb_url'=> $baseUrl . 'uploads/exhibition_image/thumb/',
            'workshop_pic_big_url'    => $baseUrl . 'uploads/workshop_image/big/',
            'workshop_pic_thumb_url'  => $baseUrl . 'uploads/workshop_image/thumb/',
            'event_pic_big_url'       => $baseUrl . 'uploads/event_image/big/',
            'event_pic_thumb_url'     => $baseUrl . 'uploads/event_image/thumb/',
            'announcement_pic_big_url'=> $baseUrl . 'uploads/announcement_image/big/',
            'announcement_pic_thumb_url'=> $baseUrl . 'uploads/announcement_image/thumb/',
            'dummy_image'             => $baseUrl . 'assets/images/users/avatar-1.jpg',
            'dummy_user_image'        => $baseUrl . 'assets/images/small/user_image.jpg',
            'user_thumb_image_width'  => 150,
            'user_thumb_image_height' => 150,
        ];

        if (isset($items[$item])) {
            return $items[$item];
        }

        // Dynamically resolve *_path configuration items to filesystem paths on disk
        if (str_ends_with($item, '_path')) {
            $urlKey = substr($item, 0, -5) . '_url';
            if (isset($items[$urlKey])) {
                $relPath = str_replace($baseUrl, '', $items[$urlKey]);
                if (defined('FCPATH') && is_dir(rtrim(str_replace('\\', '/', FCPATH), '/') . '/uploads')) {
                    $rootPath = rtrim(str_replace('\\', '/', FCPATH), '/') . '/';
                } elseif (defined('ROOTPATH') && is_dir(rtrim(str_replace('\\', '/', ROOTPATH), '/') . '/uploads')) {
                    $rootPath = rtrim(str_replace('\\', '/', ROOTPATH), '/') . '/';
                } else {
                    $rootPath = defined('FCPATH') ? rtrim(str_replace('\\', '/', FCPATH), '/') . '/' : (defined('ROOTPATH') ? rtrim(str_replace('\\', '/', ROOTPATH), '/') . '/' : '');
                }
                return $rootPath . ltrim($relPath, '/');
            }
        }

        return '';
    }
}

if (!function_exists('get_instance')) {
    function get_instance() {
        return new class() {
            public $session;
            public $db;
            public $load;
            public $config;
            public $input;
            public $lang;
            public $Common_function_model;
            public $common_function_model;
            public function __construct() {
                $this->session = new \App\Libraries\CI3SessionWrapper();
                $this->db = new \App\Libraries\CI3DbAdapter();
                $this->Common_function_model = new \App\Models\CommonFunctionModel();
                $this->common_function_model = $this->Common_function_model;
                $this->config = new class() {
                    public function item($item) {
                        return config_item($item);
                    }
                };
                $this->lang = new \App\Libraries\CI3LangWrapper();
                $this->input = new class() {
                    public function post($index = null) {
                        return \Config\Services::request()->getPost($index);
                    }
                    public function get($index = null) {
                        return \Config\Services::request()->getGet($index);
                    }
                };
            }
        };
    }
}

if (!function_exists('redirect')) {
    function redirect($uri = '', $method = 'auto', $code = null) {
        if (!preg_match('#^https?://#i', $uri)) {
            $uri = base_url($uri);
        }
        $code = $code ?: 302;

        // Ensure session is written to disk before we redirect
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        // Clear any output buffers so headers can be sent
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Location: ' . $uri, true, $code);
        exit();
    }
}

if (!function_exists('check_admin_login')) {
    function check_admin_login() {
        $session = new \App\Libraries\CI3SessionWrapper();
        $admin_session = $session->userdata('admin_session');
        if (empty($admin_session['active']) || $admin_session['active'] !== true) {
            redirect('admin/login');
        }
    }
}

if (!function_exists('check_user_login')) {
    function check_user_login() {
        $session = new \App\Libraries\CI3SessionWrapper();
        $user_session = $session->userdata('user_session');
        if (empty($user_session['active']) || $user_session['active'] !== true) {
            redirect('user/login');
        }
    }
}

if (!function_exists('get_user_role')) {
    function get_user_role($role) {
        $role_name = '';
        $CI = get_instance();
        if ($role == 1) {
            $role_name = $CI->lang->line('common_superadmin_role');
        } else if ($role == 2) {
            $role_name = $CI->lang->line('common_admin_role');
        } else if ($role == 3) {
            $role_name = $CI->lang->line('common_president_role');
        } else if ($role == 4) {
            $role_name = $CI->lang->line('common_vice_president_role');
        } else if ($role == 5) {
            $role_name = $CI->lang->line('common_forum_leader_role');
        } else if ($role == 6) {
            $role_name = $CI->lang->line('common_deputy_forum_leader_role');
        } else if ($role == 7) {
            $role_name = $CI->lang->line('common_members_role');
        } else if ($role == 9) {
            $role_name = $CI->lang->line('common_DE_oprator_role');
        }
        return $role_name;
    }
}

if (!function_exists('get_percentage')) {
    function get_percentage($total_user, $field = '') {
        $CI = get_instance();
        $condition = (int)$total_user . ' >= start_from_member and end_from_member != ""';
        $per = $CI->Common_function_model->getmultiple_tables_records("percentage_chart", array("id,partner_percentage,bonus_percentage,max_percentage,designation"), "", "", "", $condition, "", "1", "", "id", "desc");
        if ($field == 'partner') {
            return !empty($per[0]['partner_percentage']) ? $per[0]['partner_percentage'] : '0';
        } elseif ($field == 'bonus') {
            return !empty($per[0]['bonus_percentage']) ? $per[0]['bonus_percentage'] : '0';
        } elseif ($field == 'max_percentage') {
            return !empty($per[0]['max_percentage']) ? $per[0]['max_percentage'] : '0';
        } elseif ($field == 'designation') {
            return !empty($per[0]['designation']) ? $per[0]['designation'] : '';
        } elseif ($field == 'id') {
            return !empty($per[0]['id']) ? $per[0]['id'] : '';
        } else {
            return $per;
        }
    }
}

if (!function_exists('get_setting_percentage')) {
    function get_setting_percentage($field = '') {
        $CI = get_instance();
        $per = $CI->Common_function_model->getmultiple_tables_records("settings", array("max_percentace_increase_points,eye_to_eye_diffrent_days,increase_percentage,max_income_percentage"), "", "", "", "", "", "1", "", "id", "desc");
        if ($field == 'max_percentace_increase_points') {
            return !empty($per[0]['max_percentace_increase_points']) ? $per[0]['max_percentace_increase_points'] : 0;
        } else if ($field == 'eye_to_eye_diffrent_days') {
            return !empty($per[0]['eye_to_eye_diffrent_days']) ? $per[0]['eye_to_eye_diffrent_days'] : 0;
        } else if ($field == 'increase_percentage') {
            return !empty($per[0]['increase_percentage']) ? $per[0]['increase_percentage'] : 0;
        } else if ($field == 'max_income_percentage') {
            return !empty($per[0]['max_income_percentage']) ? $per[0]['max_income_percentage'] : 0;
        } else {
            return $per;
        }
    }
}

if (!function_exists('get_points')) {
    function get_points($id, $field = '') {
        $CI = get_instance();
        $condition = 'id = ' . (int) $id;
        $points = $CI->Common_function_model->getmultiple_tables_records("point_type", array("id,point_type,amount_or_point,amount_points,points"), "", "", "", $condition, "", "1", "", "id", "desc");
        if ($field !== '' && isset($points[0][$field])) {
            return $points[0][$field];
        }
        return $points;
    }
}

if (!function_exists('pr')) {
    function pr($data) {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}

if (!function_exists('lq')) {
    function lq() {
        $db = \Config\Database::connect();
        return $db->getLastQuery();
    }
}

if (!function_exists('config_pagination')) {
    function config_pagination() {
        return [
            'per_page'          => 10,
            'uri_segment'       => 3,
            'num_links'         => 2,
            'use_page_numbers'  => FALSE,
            'page_query_string' => FALSE,
            'full_tag_open'     => '<ul class="pagination">',
            'full_tag_close'    => '</ul>',
            'first_link'        => false,
            'first_tag_open'    => '<li class="paginate_button page-item">',
            'first_tag_close'   => '</li>',
            'last_link'         => false,
            'last_tag_open'     => '<li class="paginate_button page-item">',
            'last_tag_close'    => '</li>',
            'next_link'         => '&gt;',
            'next_tag_open'     => '<li class="paginate_button page-item">',
            'next_tag_close'    => '</li>',
            'prev_link'         => '&lt;',
            'prev_tag_open'     => '<li class="paginate_button page-item">',
            'prev_tag_close'    => '</li>',
            'current_tag_open'  => '<li class="paginate_button page-item active"><a href="#" class="page-link">',
            'current_tag_close' => '</a></li>',
            'num_tag_open'      => '<li class="paginate_button page-item">',
            'num_tag_close'     => '</li>',
            'attributes'        => ['class' => 'page-link'],
        ];
    }
}

if (!function_exists('form_error')) {
    function form_error($field = '', $prefix = '', $suffix = '') {
        if (empty($field)) {
            return '';
        }
        // Try our CI3 adapter first (populated by set_rules/run)
        $adapter = \App\Libraries\CI3FormValidationAdapter::getActiveInstance();
        if ($adapter !== null) {
            $errors = $adapter->getErrors();
            if (isset($errors[$field])) {
                return ($prefix ?: '') . $errors[$field] . ($suffix ?: '');
            }
            return '';
        }
        // Fallback: CI4 native validation service
        $validation = \Config\Services::validation();
        if ($validation->hasError($field)) {
            return ($prefix ?: '') . $validation->getError($field) . ($suffix ?: '');
        }
        return '';
    }
}

if (!function_exists('validation_errors')) {
    function validation_errors($prefix = '', $suffix = '') {
        // Try our CI3 adapter first
        $adapter = \App\Libraries\CI3FormValidationAdapter::getActiveInstance();
        if ($adapter !== null) {
            $errors = $adapter->getErrors();
            if (empty($errors)) return '';
            $out = '';
            foreach ($errors as $err) {
                $out .= ($prefix ?: '') . $err . ($suffix ?: "\n");
            }
            return $out;
        }
        // Fallback: CI4 native validation service
        $validation = \Config\Services::validation();
        $errors = $validation->getErrors();
        if (empty($errors)) return '';
        $out = '';
        foreach ($errors as $err) {
            $out .= ($prefix ?: '') . $err . ($suffix ?: "\n");
        }
        return $out;
    }
}

if (!function_exists('set_value')) {
    /**
     * CI3-compatible set_value() — re-populates a form field from $_POST
     * after a failed validation submit. Falls back to $default if not set.
     */
    function set_value(string $field, string $default = '', bool $html_escape = true): string {
        $value = isset($_POST[$field]) ? $_POST[$field] : $default;
        return $html_escape ? htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8') : (string)$value;
    }
}

if (!function_exists('dateformat')) {
    function dateformat($date = '') {
        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '';
        }
        $timestamp = strtotime(str_replace('/', '-', $date));
        return $timestamp ? date('d-m-Y', $timestamp) : '';
    }
}

if (!function_exists('dateformat_d_m_Y')) {
    function dateformat_d_m_Y($date = '') {
        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '';
        }
        $timestamp = strtotime(str_replace('/', '-', $date));
        return $timestamp ? date('d-m-Y', $timestamp) : '';
    }
}

if (!function_exists('databasedateformat')) {
    function databasedateformat($date = '') {
        if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return '';
        }
        $timestamp = strtotime(str_replace('/', '-', $date));
        return $timestamp ? date('Y-m-d', $timestamp) : '';
    }
}

if (!function_exists('getCategoryTree')) {
    function getCategoryTree($id, $prefix = '') {
        $CI = get_instance();
        $condition = "status != 0 and is_deleted = 0 and parent_user = ".(int)$id;
        $parent_user = $CI->Common_function_model->getmultiple_tables_records("login_master",array('id,parent_user,profile_photo,concat(first_name," ",last_name) as user_name,profession'),"","","",$condition,"","","","id","desc");

        $category = '';
        if (!empty($parent_user) && count($parent_user) > 0) {
            foreach ($parent_user as $user) {
                $user_img_path = $CI->config->item('user_pic_thumb_path').$user['profile_photo'];
                $user_img_url = $CI->config->item('user_pic_thumb_url').$user['profile_photo'];
                $img = (!empty($user['profile_photo']) && (file_exists($user_img_path)))?$user_img_url: $CI->config->item('asset_images').'small/user_image.png';
                $category .= '{ id: '.$user['id'].', pid: '.$user['parent_user'].', name: "'.ucfirst($user['user_name']).'", profession: "'.$user['profession'].'", img: "'.$img.'" },'. "\n";
                $category .= getCategoryTree($user['id'], '');
            }
        }
        return $category;
    }
}

if (!function_exists('getNetworkTree')) {
    function getNetworkTree($id, $prefix = '') {
        $CI = get_instance();
        $fields = array(
            "distinct(lm.id) as id",
            "lm.parent_user",
            "concat(lm.first_name,' ',lm.last_name) as user_name",
            "lm.last_name",
            "lm.profile_photo",
            "lm.email",
            "lm.mobile_primary as telephone",
            "lm.address",
            "lm.office_phone",
            "lm.join_date",
            "lm.expire_date",
            "ui.my_points",
            "ui.total_income",
            "ui.renewal_wallat_amount",
            "ui.paid_amount",
            "ui.outstanding_amount",
            "pc.designation",
            "lm.status",
            "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice chapter head' when lm.role_type = 5 then 'Forum Leader' when lm.role_type = 6 then 'Deputy Forum Leader' when lm.role_type then 'Member' end as role_type",
        );
        $condition = "lm.is_deleted = 0 and lm.parent_user = ".(int)$id;
        $join_tables = array(
            "user_income as ui"  =>  "lm.id = ui.user_id",
            "percentage_chart as pc"  =>  "pc.id = lm.partnership_level",
        );
        $parent_user = $CI->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"","","","id","desc");

        $category = '';
        if (!empty($parent_user) && count($parent_user) > 0) {
            foreach ($parent_user as $user) {
                $user_img_path = $CI->config->item('user_pic_thumb_path').$user['profile_photo'];
                $user_img_url = $CI->config->item('user_pic_thumb_url').$user['profile_photo'];
                $img = (!empty($user['profile_photo']) && (file_exists($user_img_path)))?$user_img_url: $CI->config->item('asset_images').'small/user_image.png';
                $status ='';
                if($user['status'] == '1') {
                    $status = 'A';
                } else if($user['status'] == '2') {
                    $status = 'NU';
                } else {
                    $status = 'IA';
                }

                $userName = !empty($user['user_name']) ? addslashes(ucfirst($user['user_name'])) : '';
                $userEmail = !empty($user['email']) ? addslashes($user['email']) : '';
                $roleType = !empty($user['role_type']) ? addslashes($user['role_type']) : '';
                $designation = !empty($user['designation']) ? addslashes($user['designation']) : '';

                $category .= '{ id: '.$user['id'].', pid: '.$user['parent_user'].', Name: "'.$userName.'-'.$status.'", Email: "'.$userEmail.'", Designation: "'.$roleType.'", TotalIncome: "'.$user['total_income'].'", WalletIncome: "'.$user['renewal_wallat_amount'].'", PaidAmount: "'.$user['paid_amount'].'", OutstandingAmount: "'.$user['outstanding_amount'].'", PartnershipLevel: "'.$designation.'", JoinDate: "'.$user['join_date'].'", ExpaireDate: "'.$user['expire_date'].'", img: "'.$img.'" },'. "\n";
                $category .= getNetworkTree($user['id'], '');
            }
        }
        return $category;
    }
}

if (!function_exists('getNetworkTreeApi')) {
    function getNetworkTreeApi($id, $prefix = '') {
        global $userdata;
        $CI = get_instance();
        $fields = array(
            "distinct(lm.id) as id",
            "lm.parent_user",
            "concat(lm.first_name,' ',lm.last_name) as user_name",
            "lm.last_name",
            "lm.profile_photo",
            "lm.email",
            "lm.mobile_primary as telephone",
            "lm.address",
            "lm.office_phone",
            "lm.join_date",
            "lm.expire_date",
            "ui.my_points",
            "ui.total_income",
            "ui.renewal_wallat_amount",
            "ui.paid_amount",
            "ui.outstanding_amount",
            "pc.designation",
            "lm1.status",
            "concat(lm1.first_name,' ',lm1.last_name) as parent_user_name",
            "lm1.email as parent_email",
            "case when lm.role_type = 3 then 'President' when lm.role_type = 1 then 'Super admin' when lm.role_type = 2 then 'Admin' when lm.role_type = 4 then 'vice chapter head' when lm.role_type = 5 then 'Forum Leader' when lm.role_type = 6 then 'Deputy Circle Leader' when lm.role_type then 'Member' end as role_type",
        );
        $condition = "lm.is_deleted = 0 and lm.parent_user = ".(int)$id;
        $join_tables = array(
            "login_master as lm1"  =>  "lm.parent_user = lm1.id",
            "user_income as ui"  =>  "lm.id = ui.user_id",
            "percentage_chart as pc"  =>  "pc.id = lm.partnership_level",
        );
        $parent_user = $CI->Common_function_model->getmultiple_tables_records("login_master as lm",$fields,$join_tables,"left","",$condition,"","","","id","desc");

        if (!empty($parent_user) && count($parent_user) > 0) {
            foreach ($parent_user as $user) {
                $user_img_path = $CI->config->item('user_pic_thumb_path').$user['profile_photo'];
                $user_img_url = $CI->config->item('user_pic_thumb_url').$user['profile_photo'];
                $img = (!empty($user['profile_photo']) && (file_exists($user_img_path)))?$user_img_url: $CI->config->item('asset_images').'small/user_image.png';
                $status ='';
                if($user['status'] == '1') {
                    $status = 'A';
                    $statusa = 'Active';
                } else if($user['status'] == '2') {
                    $status = 'NU';
                    $statusa = 'New User';
                } else {
                    $status = 'IA';
                    $statusa = 'Inactive';
                }

                $userdata[]= array(
                    'id'=> $user['id'],
                    'pid'=>$user['parent_user'],
                    'Name'=>ucfirst($user['user_name'])."-".$status,
                    'ParentName'=>ucfirst($user['parent_user_name'])."(".$user['parent_email'].")",
                    'Email'=>$user['email'],
                    'Designation'=> $user['role_type'],
                    'TotalIncome'=> $user['total_income'],
                    'WalletIncome'=> $user['renewal_wallat_amount'],
                    'PaidAmount'=> $user['paid_amount'],
                    'OutstandingAmount'=> $user['outstanding_amount'],
                    'PartnershipLevel'=> $user['designation'],
                    'JoinDate'=> $user['join_date'],
                    'ExpaireDate'=> $user['expire_date'],
                    'img'=> $img,
                    'status'=>$statusa
                );
                getNetworkTreeApi($user['id'], '');
            }
        }

        return $userdata;
    }
}

if (!function_exists('base64_to_jpeg')) {
    /**
     * Convert a base64 encoded image string to a JPEG (or image) file on disk
     *
     * @param string $base64_string Base64 string, either raw or with data URI prefix
     * @param string $output_file   Full path where the image should be written
     * @return string|false Output file path on success, false on failure
     */
    function base64_to_jpeg($base64_string, $output_file) {
        if (empty($base64_string)) {
            return false;
        }

        $dir = dirname($output_file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        // Strip data URI scheme prefix if present (e.g., "data:image/jpeg;base64,")
        if (strpos($base64_string, ',') !== false) {
            $parts = explode(',', $base64_string, 2);
            $base64_string = $parts[1];
        }

        // Clean up spaces and newlines (spaces often replace '+' in URL-encoded post data)
        $base64_string = str_replace(' ', '+', trim($base64_string));
        $decoded = base64_decode($base64_string);

        if ($decoded === false) {
            return false;
        }

        $written = file_put_contents($output_file, $decoded);
        return ($written !== false) ? $output_file : false;
    }
}
