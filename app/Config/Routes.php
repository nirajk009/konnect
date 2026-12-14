<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('team-invite/(:segment)', 'TeamInvite::show/$1');
$routes->get('admin', 'Admin\login\Login::index');
$routes->post('admin', 'Admin\login\Login::index');
$routes->get('admin/login', 'Admin\login\Login::index');
$routes->post('admin/login', 'Admin\login\Login::index');
$routes->get('admin/logout', 'Admin\login\Logout::index');
$routes->get('admin/dashboard', 'Admin\index\Dashboard::index');
$routes->get('admin/app_settings', 'Admin\app_settings\App_settings_control::index_get');
$routes->post('admin/app_settings/save', 'Admin\app_settings\App_settings_control::save_post');
$routes->get('admin/referral_management', 'Admin\referral_management\Referral_management_control::index_get');
$routes->get('admin/referral_management/form', 'Admin\referral_management\Referral_management_control::form_get');
$routes->post('admin/referral_management/save', 'Admin\referral_management\Referral_management_control::save_post');
$routes->post('admin/referral_management/delete', 'Admin\referral_management\Referral_management_control::delete_post');
$routes->get('admin/home_screen', 'Admin\home_screen\Home_screen_control::index_get');
$routes->get('admin/home_screen/form', 'Admin\home_screen\Home_screen_control::form_get');
$routes->post('admin/home_screen/save', 'Admin\home_screen\Home_screen_control::save_post');
$routes->post('admin/home_screen/delete', 'Admin\home_screen\Home_screen_control::delete_post');
$routes->get('admin/rules_management', 'Admin\rules_management\Rules_management_control::index_get');
$routes->get('admin/rules_management/form', 'Admin\rules_management\Rules_management_control::form_get');
$routes->post('admin/rules_management/save_charter', 'Admin\rules_management\Rules_management_control::save_charter_post');
$routes->post('admin/rules_management/save_article', 'Admin\rules_management\Rules_management_control::save_article_post');
$routes->post('admin/rules_management/delete_article', 'Admin\rules_management\Rules_management_control::delete_article_post');
$routes->get('admin/rules_management/document', 'Admin\rules_management\Rules_management_control::document_get');
$routes->get('admin/company_profiles', 'Admin\company_profiles\Company_profiles_control::index_get');
$routes->get('admin/kyc_requests', 'Admin\kyc_requests\Kyc_requests_control::index_get');
$routes->get('admin/kyc_requests/review', 'Admin\kyc_requests\Kyc_requests_control::review_get');
$routes->get('admin/kyc_requests/document', 'Admin\kyc_requests\Kyc_requests_control::document_get');
$routes->post('admin/kyc_requests/decide', 'Admin\kyc_requests\Kyc_requests_control::decide_post');
$routes->get('admin/company_profiles/form', 'Admin\company_profiles\Company_profiles_control::form_get');
$routes->post('admin/company_profiles/save', 'Admin\company_profiles\Company_profiles_control::save_post');
$routes->post('admin/company_profiles/save_cap', 'Admin\company_profiles\Company_profiles_control::save_cap_post');
$routes->post('admin/company_profiles/delete_cap', 'Admin\company_profiles\Company_profiles_control::delete_cap_post');
$routes->get('admin/visitor_fees', 'Admin\visitor_fees\Visitor_fees_control::index_get');
$routes->post('admin/visitors/review_guest', 'Admin\visitors\Visitors_control::review_guest_post');
$routes->get('admin/activity_registrations', 'Admin\activity_registrations\Activity_registrations_control::index_get');
$routes->get('admin/activity_registrations/form', 'Admin\activity_registrations\Activity_registrations_control::form_get');
$routes->post('admin/activity_registrations/save', 'Admin\activity_registrations\Activity_registrations_control::save_post');
$routes->post('admin/activity_registrations/checkin', 'Admin\activity_registrations\Activity_registrations_control::checkin_post');
$routes->post('admin/visitor_fees/save', 'Admin\visitor_fees\Visitor_fees_control::save_post');
$routes->post('admin/exhibition_management/remove_image', 'Admin\exhibition_management\Exhibition_management_control::remove_image_post');
$routes->post('admin/media_management/ajax_delete_all', 'Admin\media_management\Media_management_control::ajax_delete_all_post');
$routes->get('admin/user_certificate_management/document/(:num)', 'Admin\user_certificate_management\User_certificate_management_control::document_get/$1');

// Public mobile authentication APIs
$routes->get('api/settings', 'Api\App_settings_api::settings_get');
$routes->get('api/version', 'Api\App_settings_api::version_get');
$routes->get('api/member_certificates_api/overview', 'Api\Member_certificates_api::overview_get');
$routes->get('api/member_certificates_api/detail', 'Api\Member_certificates_api::detail_get');
$routes->get('api/member_certificates_api/preview', 'Api\Member_certificates_api::preview_get');
$routes->get('api/member_certificates_api/download', 'Api\Member_certificates_api::download_get');
$routes->get('api/member_reports_api/overview', 'Api\Member_reports_api::overview_get');
$routes->get('api/member_reports_api/preview', 'Api\Member_reports_api::preview_get');
$routes->get('api/member_reports_api/export', 'Api\Member_reports_api::export_get');
$routes->get('api/member_reports_api/export_all', 'Api\Member_reports_api::export_all_get');
$routes->post('api/notification_api/send', 'Api\Notification_test_api::send_post');
$routes->post('api/user_api/signup', 'Api\User_api::signup_post');
$routes->post('api/user_api/sigup', 'Api\User_api::signup_post');
$routes->get('api/user_api/registrationOptions', 'Api\User_api::registrationOptions_get');
$routes->get('api/user_api/home', 'Api\Home_api::home_get');
$routes->get('api/user_api/dashboard', 'Api\Member_dashboard_api::dashboard_get');
$routes->post('api/member_request_api/create', 'Api\Member_request_api::create_post');
$routes->get('api/member_request_api/mine', 'Api\Member_request_api::mine_get');
$routes->get('api/referral_earnings_api/overview', 'Api\Referral_earnings_api::overview_get');
$routes->get('api/referral_earnings_api/history', 'Api\Referral_earnings_api::history_get');
$routes->get('api/referral_earnings_api/detail', 'Api\Referral_earnings_api::detail_get');
$routes->get('api/user_api/activity', 'Api\Activity_api::activity_get');
$routes->post('api/user_api/activity', 'Api\Activity_api::activity_post');
$routes->get('api/user_api/activity_detail', 'Api\Activity_api::detail_get');
$routes->post('api/user_api/activity_update', 'Api\Activity_api::update_post');
$routes->post('api/user_api/activity_delete', 'Api\Activity_api::delete_post');
$routes->post('api/user_api/activity_cancel', 'Api\Activity_api::cancel_post');
$routes->post('api/user_api/activity_respond', 'Api\Activity_api::respond_post');
$routes->get('api/user_api/activity_members', 'Api\Activity_api::members_get');
$routes->get('api/user_api/activity_connected_members', 'Api\Activity_api::connected_members_get');
$routes->get('api/user_api/activity_business', 'Api\Activity_api::business_overview_get');
$routes->get('api/user_api/activity_eye_to_eye', 'Api\Activity_api::eye_to_eye_overview_get');
$routes->get('api/user_api/activity_referrals', 'Api\Activity_api::referral_overview_get');
$routes->get('api/user_api/activity_overview', 'Api\Activity_api::overview_get');
$routes->get('api/user_api/activity_download_slip', 'Api\Activity_api::download_get');
$routes->get('api/network_api/connections', 'Api\Network_api::connections_get');
$routes->get('api/network_api/my_network', 'Api\Network_api::my_network_get');
$routes->get('api/network_api/discover', 'Api\Network_api::discover_get');
$routes->get('api/network_api/requests', 'Api\Network_api::requests_get');
$routes->get('api/network_api/saved', 'Api\Network_api::saved_get');
$routes->get('api/network_api/profile', 'Api\Network_api::profile_get');
$routes->get('api/member_profile_api/view', 'Api\Network_api::member_profile_get');
$routes->get('api/member_profile_api/activity', 'Api\Network_api::member_activity_get');
$routes->post('api/network_api/request', 'Api\Network_api::request_post');
$routes->post('api/network_api/respond', 'Api\Network_api::respond_post');
$routes->post('api/network_api/remove', 'Api\Network_api::remove_post');
$routes->post('api/network_api/bookmark', 'Api\Network_api::bookmark_post');
$routes->get('api/network_chat_api/conversations', 'Api\Network_chat_api::conversations_get');
$routes->get('api/network_chat_api/unread', 'Api\Network_chat_api::unread_get');
$routes->get('api/network_chat_api/messages', 'Api\Network_chat_api::messages_get');
$routes->get('api/network_chat_api/mention_suggestions', 'Api\Network_chat_api::mention_suggestions_get');
$routes->post('api/network_chat_api/send', 'Api\Network_chat_api::send_post');
$routes->post('api/network_chat_api/edit', 'Api\Network_chat_api::edit_post');
$routes->post('api/network_chat_api/delete', 'Api\Network_chat_api::delete_post');
$routes->get('api/network_chat_api/changes', 'Api\Network_chat_api::changes_get');
$routes->post('api/network_chat_api/read', 'Api\Network_chat_api::read_post');
$routes->get('api/network_chat_api/preferences', 'Api\Network_chat_api::preferences_get');
$routes->post('api/network_chat_api/block', 'Api\Network_chat_api::block_post');
$routes->post('api/network_chat_api/unblock', 'Api\Network_chat_api::unblock_post');
$routes->post('api/network_chat_api/mute', 'Api\Network_chat_api::mute_post');
$routes->post('api/network_chat_api/unmute', 'Api\Network_chat_api::unmute_post');
$routes->post('api/network_chat_api/send_media', 'Api\Network_chat_api::send_media_post');
$routes->post('api/network_chat_api/send_images', 'Api\Network_chat_api::send_images_post');
$routes->get('api/network_chat_api/download', 'Api\Network_chat_api::download_get');
$routes->get('api/participation_api/events', 'Api\Participation_api::events_get');
$routes->get('api/participation_api/saved_events', 'Api\Participation_api::saved_events_get');
$routes->post('api/participation_api/save_event', 'Api\Participation_api::save_event_post');
$routes->get('api/participation_api/workshops', 'Api\Participation_api::workshops_get');
$routes->get('api/participation_api/event', 'Api\Participation_api::event_get');
$routes->get('api/participation_api/workshop', 'Api\Participation_api::workshop_get');
$routes->post('api/participation_api/register_event', 'Api\Participation_api::register_event_post');
$routes->post('api/participation_api/enroll_workshop', 'Api\Participation_api::enroll_workshop_post');
$routes->get('api/participation_api/event_status', 'Api\Participation_api::event_status_get');
$routes->get('api/participation_api/event_pass', 'Api\Participation_api::event_pass_get');
$routes->get('api/participation_api/workshop_status', 'Api\Participation_api::workshop_status_get');
$routes->get('api/participation_api/workshop_pass', 'Api\Participation_api::workshop_pass_get');
$routes->get('api/participation_api/my', 'Api\Participation_api::my_get');
$routes->post('api/participation_api/cancel', 'Api\Participation_api::cancel_post');
$routes->get('api/participation_api/pass_qr', 'Api\Participation_api::pass_qr_get');
$routes->post('api/participation_api/checkin', 'Api\Participation_api::checkin_post');
$routes->get('api/income_activity_api/overview', 'Api\Income_activity_api::overview_get');
$routes->get('api/income_activity_api/detail', 'Api\Income_activity_api::detail_get');
$routes->post('api/income_activity_api/create', 'Api\Income_activity_api::create_post');
$routes->post('api/income_activity_api/update', 'Api\Income_activity_api::update_post');
$routes->post('api/income_activity_api/delete', 'Api\Income_activity_api::delete_post');
$routes->get('api/income_activity_api/export', 'Api\Income_activity_api::export_get');
$routes->get('api/announcement_feed_api/list', 'Api\Announcement_feed_api::list_get');
$routes->get('api/announcement_feed_api/detail', 'Api\Announcement_feed_api::detail_get');
$routes->get('api/announcement_feed_api/attachment', 'Api\Announcement_feed_api::attachment_get');
$routes->get('api/directive_api/list', 'Api\Announcement_feed_api::directives_get');
$routes->get('api/directive_api/pdf', 'Api\Announcement_feed_api::directive_pdf_get');
$routes->post('api/announcement_feed_api/mark_read', 'Api\Announcement_feed_api::mark_read_post');
$routes->post('api/announcement_feed_api/mark_all_read', 'Api\Announcement_feed_api::mark_all_read_post');
$routes->get('api/visitor_fees_api/overview', 'Api\Visitor_fees_api::overview_get');
$routes->get('api/guest_requests_api/options', 'Api\Guest_requests_api::options_get');
$routes->get('api/guest_requests_api/overview', 'Api\Guest_requests_api::overview_get');
$routes->get('api/guest_requests_api/detail', 'Api\Guest_requests_api::detail_get');
$routes->post('api/guest_requests_api/submit', 'Api\Guest_requests_api::submit_post');
$routes->get('api/visitor_fees_api/detail', 'Api\Visitor_fees_api::detail_get');
$routes->post('api/visitor_fees_api/register', 'Api\Visitor_fees_api::register_post');
$routes->get('api/visitor_fees_api/payment_link', 'Api\Visitor_fees_api::payment_link_get');
$routes->get('api/visitor_fees_api/receipt', 'Api\Visitor_fees_api::receipt_get');
$routes->get('api/visitor_fees_api/export', 'Api\Visitor_fees_api::export_get');
$routes->post('api/user_api/change_password', 'Api\User_api::change_password_post');
$routes->post('api/user_api/changePassword', 'Api\User_api::change_password_post');
$routes->match(['post', 'delete'], 'api/user_api/delete_account', 'Api\User_api::delete_account_post');
$routes->match(['post', 'delete'], 'api/user_api/deleteAccount', 'Api\User_api::delete_account_post');
$routes->get('api/cms_api/introScreens', 'Api\Cms_api::introScreens_get');

// Meetings and private notes for the mobile Meetings screen
$routes->get('api/meeting_screen_api/overview', 'Api\Meeting_screen_api::overview_get');
$routes->get('api/meeting_screen_api/detail', 'Api\Meeting_screen_api::detail_get');
$routes->get('api/meeting_screen_api/schedule_options', 'Api\Meeting_screen_api::schedule_options_get');
$routes->post('api/meeting_screen_api/schedule', 'Api\Meeting_screen_api::schedule_post');
$routes->post('api/meeting_screen_api/respond', 'Api\Meeting_screen_api::respond_post');
$routes->post('api/meeting_screen_api/save_note', 'Api\Meeting_screen_api::save_note_post');
$routes->post('api/meeting_screen_api/delete_note', 'Api\Meeting_screen_api::delete_note_post');

// Published rules and member acknowledgement
$routes->get('api/rules_api/overview', 'Api\Rules_api::overview_get');
$routes->get('api/rules_api/detail', 'Api\Rules_api::detail_get');
$routes->get('api/rules_api/document', 'Api\Rules_api::document_get');
$routes->post('api/rules_api/acknowledge', 'Api\Rules_api::acknowledge_post');

// Companies owned by the signed-in member
$routes->get('api/my_companies_api/overview', 'Api\My_companies_api::overview_get');
$routes->get('api/my_companies_api/detail', 'Api\My_companies_api::detail_get');
$routes->get('api/my_companies_api/cap_table', 'Api\My_companies_api::cap_table_get');
$routes->get('api/my_companies_api/download', 'Api\My_companies_api::download_get');
$routes->post('api/my_companies_api/save', 'Api\My_companies_api::save_post');
$routes->post('api/my_companies_api/delete', 'Api\My_companies_api::delete_post');

// User profile APIs
$routes->match(['get', 'post'], 'api/user_api/profile', 'Api\User_api::profile');
$routes->get('api/user_api/get_profile', 'Api\User_api::profile_get');
$routes->get('api/user_api/getProfile', 'Api\User_api::profile_get');
$routes->get('api/user_api/GetProfileDetails', 'Api\User_api::GetProfileDetails_get');
$routes->get('api/user_api/GetContactDetails', 'Api\User_api::GetContactDetails_get');
$routes->get('api/user_api/GetAccountDetails', 'Api\User_api::GetAccountDetails_get');
$routes->get('api/user_api/GetCompanyDetails', 'Api\User_api::GetCompanyDetails_get');
$routes->post('api/user_api/addAccount', 'Api\User_api::addAccount_post');
$routes->post('api/user_api/updateKYC', 'Api\User_api::updateKYC_post');
$routes->post('api/user_api/update_profile', 'Api\User_api::profile_post');
$routes->post('api/user_api/updateProfile', 'Api\User_api::updateProfile_post');
$routes->match(['get', 'post'], 'api/profile', 'Api\User_api::profile');

// Membership Management APIs
$routes->get('api/membership_api/plans', 'Api\Membership_api::plans_get');
$routes->get('api/membership_api/access', 'Api\Membership_api::access_get');
$routes->get('api/membership/plans', 'Api\Membership_api::plans_get');
$routes->match(['get', 'post'], 'api/membership_api/select_plan', 'Api\Membership_api::select_plan_post');
$routes->match(['get', 'post'], 'api/membership_api/selectPlan', 'Api\Membership_api::select_plan_post');
$routes->get('api/membership_api/renewal_quote', 'Api\Membership_api::renewal_quote_get');
$routes->get('api/membership_api/get_renew_data', 'Api\Membership_api::renewal_quote_get');
$routes->get('api/membership_api/getRenewdata', 'Api\Membership_api::renewal_quote_get');
$routes->post('api/membership_api/renew', 'Api\Membership_api::renew_post');
$routes->post('api/membership_api/renew_membership', 'Api\Membership_api::renew_post');
$routes->get('api/membership_api/history', 'Api\Membership_api::history_get');
$routes->get('api/membership_api/history_detail', 'Api\Membership_api::history_detail_get');
$routes->get('api/membership_api/getPaymentHistory', 'Api\Membership_api::history_get');
$routes->get('api/membership_api/getPaymentHistoryDetail', 'Api\Membership_api::history_detail_get');
$routes->get('api/membership_api/details', 'Api\Membership_api::details_get');
$routes->get('api/membership_api/status', 'Api\Membership_api::details_get');
$routes->get('api/membership_api', 'Api\Membership_api::details_get');
$routes->get('api/membership', 'Api\Membership_api::details_get');

// Public master data APIs (Signup / Onboarding dropdowns - no token required)
$routes->match(['get', 'post'], 'api/country_api/get_countries', 'Api\Country_api::get_countries_get');
$routes->match(['get', 'post'], 'api/state_api/get_state', 'Api\State_api::get_state_get');
$routes->match(['get', 'post'], 'api/city_api/get_cities', 'Api\City_api::get_cities_get');
$routes->match(['get', 'post'], 'api/area_api/get_area', 'Api\Area_api::get_area_get');
$routes->match(['get', 'post'], 'api/district_api/get_district', 'Api\District_api::get_district_get');

// Dynamic API handler
$routes->add('api/(:segment)/(:segment)/(.*)', function ($controller, $method, ...$params) {
    $realParams = [];
    foreach ($params as $p) {
        if (is_string($p) && strpos($p, '/') !== false) {
            foreach (explode('/', $p) as $subP) {
                if ($subP !== '') $realParams[] = $subP;
            }
        } elseif ($p !== null && $p !== '') {
            $realParams[] = $p;
        }
    }

    $className = "\\App\\Controllers\\Api\\" . ucfirst($controller);
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Api\\" . $controller;
    }

    if (class_exists($className)) {
        $httpMethod = strtolower(\Config\Services::request()->getMethod());
        if (!method_exists($className, $method . '_' . $httpMethod) && !method_exists($className, $method)) {
            return \Config\Services::response()->setStatusCode(404)->setJSON([
                'success' => false, 'status' => 404, 'message' => 'API endpoint not found.', 'data' => []
            ]);
        }
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap($method, ...$realParams);
    }
    return \Config\Services::response()->setStatusCode(404)->setJSON([
        'success' => false, 'status' => 404, 'message' => 'API endpoint not found.', 'data' => []
    ]);
});

$routes->add('api/(:segment)/(:segment)', function ($controller, $method) {
    $className = "\\App\\Controllers\\Api\\" . ucfirst($controller);
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Api\\" . $controller;
    }

    if (class_exists($className)) {
        $httpMethod = strtolower(\Config\Services::request()->getMethod());
        if (!method_exists($className, $method . '_' . $httpMethod) && !method_exists($className, $method)) {
            return \Config\Services::response()->setStatusCode(404)->setJSON([
                'success' => false, 'status' => 404, 'message' => 'API endpoint not found.', 'data' => []
            ]);
        }
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap($method);
    }
    return \Config\Services::response()->setStatusCode(404)->setJSON([
        'success' => false, 'status' => 404, 'message' => 'API endpoint not found.', 'data' => []
    ]);
});

$routes->add('api/(:segment)', function ($controller) {
    $className = "\\App\\Controllers\\Api\\" . ucfirst($controller);
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Api\\" . $controller;
    }

    if (class_exists($className)) {
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap('index');
    }
    return \Config\Services::response()->setStatusCode(404)->setJSON([
        'success' => false, 'status' => 404, 'message' => 'API endpoint not found.', 'data' => []
    ]);
});

// Admin module dynamic routing
$routes->add('admin/(:segment)/(:segment)/(.*)', function ($controller, $method, ...$params) {
    $realParams = [];
    foreach ($params as $p) {
        if (is_string($p) && strpos($p, '/') !== false) {
            foreach (explode('/', $p) as $subP) {
                if ($subP !== '') $realParams[] = $subP;
            }
        } elseif ($p !== null && $p !== '') {
            $realParams[] = $p;
        }
    }

    $controllerStudly = ucfirst($controller);
    $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}_control";
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\" . ucfirst($method);
    }
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}";
    }

    if (class_exists($className)) {
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap($method, ...$realParams);
    }
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Admin Controller or method not found: {$controller}/{$method}");
});

$routes->add('admin/(:segment)/(:segment)', function ($controller, $method) {
    $controllerStudly = ucfirst($controller);
    $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}_control";
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\" . ucfirst($method);
    }
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}";
    }

    if (class_exists($className)) {
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap($method);
    }
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Admin Controller or method not found: {$controller}/{$method}");
});

$routes->add('admin/(:segment)', function ($controller) {
    $controllerStudly = ucfirst($controller);
    $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}_control";
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\{$controllerStudly}";
    }
    if (!class_exists($className)) {
        $className = "\\App\\Controllers\\Admin\\{$controller}\\" . ucfirst($controller);
    }

    if (class_exists($className)) {
        $instance = new $className();
        $req = \Config\Services::request();
        $res = \Config\Services::response();
        $logger = \Config\Services::logger();
        $instance->initController($req, $res, $logger);
        return $instance->_remap('index');
    }
    throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Admin Controller not found: {$controller}");
});

// Front routes
$routes->add('send_inquiry', 'Front\ourteam\Ourteam_control::send_inquiry');
$routes->add('konnect-events', 'Front\events\Events_control::index');
$routes->add('event_detail/(:segment)', 'Front\events\Events_control::event_detail');
$routes->add('konnect-media', 'Front\media\Media_control::index');
$routes->add('media_detail/(:segment)', 'Front\media\Media_control::media_detail');
$routes->add('testimonials', 'Front\testimonials\Testimonials_control::index');
$routes->add('our-team', 'Front\ourteam\Ourteam_control::index');
$routes->add('workshops', 'Front\workshops\Workshops_control::index');
$routes->add('workshop_detail/(:segment)', 'Front\workshops\Workshops_control::workshop_detail');
$routes->add('blogs', 'Front\blogs\Blogs_control::index');
$routes->add('blog_detail/(:segment)', 'Front\blogs\Blogs_control::blog_detail');
$routes->add('blog_like/(:segment)', 'Front\blogs\Blogs_control::blog_like');
$routes->add('exhibitions', 'Front\exhibitions\Exhibitions_control::index');
$routes->add('exhibition_detail/(:segment)', 'Front\exhibitions\Exhibitions_control::exhibition_detail');
$routes->add('announcements', 'Front\announcements\Announcements_control::index');
$routes->add('follow-us', 'Front\cms\Cms_control::index');
$routes->add('about-us', 'Front\cms\Cms_control::index');
$routes->add('founder-message', 'Front\cms\Cms_control::index');
$routes->add('contact-us', 'Front\cms\Cms_control::index');
$routes->add('terms-and-conditions', 'Front\cms\Cms_control::index');
$routes->add('privacy-policy', 'Front\cms\Cms_control::index');

$routes->add('user/login', 'Front\login\Login_control::index');
$routes->add('user/logout', 'Front\login\Logout::index');
$routes->add('do_login', 'Front\login\Login_control::do_login');
$routes->add('user/dashboard', 'Front\user\User_control::index');
$routes->add('user/business', 'Front\business\Business_control::index');
$routes->add('user/products', 'Front\products\Products_control::index');
$routes->add('user/social-media', 'Front\user\User_control::social_media');
$routes->add('user/social-media-update', 'Front\user\User_control::social_media_update');
$routes->add('user/change-password', 'Front\user\User_control::change_password');
$routes->add('user/password_update', 'Front\user\User_control::password_update');
$routes->add('user/update_user_profile', 'Front\user\User_control::update_user_profile');

$routes->add('user/add_business', 'Front\business\Business_control::add_user_business');
$routes->add('user/edit_business/(:segment)', 'Front\business\Business_control::edit_user_business');
$routes->add('user/add_update_business', 'Front\business\Business_control::add_update_business');
$routes->add('user/delete_business/(:segment)', 'Front\business\Business_control::delete_business');

$routes->add('user/add_product', 'Front\products\Products_control::add_user_product');
$routes->add('user/edit_product/(:segment)', 'Front\products\Products_control::edit_user_product');
$routes->add('user/add_update_product', 'Front\products\Products_control::add_update_product');
$routes->add('user/delete_product/(:segment)', 'Front\products\Products_control::delete_product');

$routes->add('user/header_image', 'Front\user\User_control::header_image');
$routes->add('user/update_header_image', 'Front\user\User_control::update_header_image');

$routes->add('preview/profile/(:segment)', 'Front\profile\Profile_control::index');
$routes->add('preview/products/(:segment)', 'Front\profile\Profile_control::products');
$routes->add('preview/business/(:segment)', 'Front\profile\Profile_control::business');
$routes->add('preview/(:segment)/profile', 'Front\profile\Profile_control::index');
$routes->add('preview/(:segment)/products', 'Front\profile\Profile_control::products');
$routes->add('preview/(:segment)/business', 'Front\profile\Profile_control::business');
$routes->add('preview/(:segment)', 'Front\profile\Profile_control::index');

$routes->add('business_detail/(:segment)', 'Front\profile\Profile_control::business_detail');
$routes->add('product_detail/(:segment)', 'Front\profile\Profile_control::product_detail');

$routes->add('user/remove_user', 'Front\user_account_delete\User_account_delete_control::index');
$routes->add('user/remove_user_profile', 'Front\user_account_delete\User_account_delete_control::remove_user_profile');

$routes->add('reset_password', 'ResetPassword\reset_password_control::index');
$routes->add('reset_password_mobile', 'ResetPassword\Reset_password_mobile_control::index');
$routes->add('verify_management/verify_user', 'VerifyManagement\Verify_management_control::verify_user');

// Dynamic CMS fallback route for any front CMS page (e.g. /about-us, /contact-us)
$routes->add('(:segment)', 'Front\cms\Cms_control::index');
