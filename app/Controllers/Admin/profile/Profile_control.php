<?php
namespace App\Controllers\Admin\profile;
use App\Controllers\AdminBaseController;

/*
  @Description: tips controller
  @Author: Parag Joshi
  @Date: 14-04-17
 */

class Profile_control extends AdminBaseController
{
    public function __construct()
    {
        parent::__construct();
        $this->admin_session = $this->session->userdata($this->lang->line('admin_session'));
        $this->load->model('Common_function_model');
        $this->user_type = 'admin';
        $this->viewname = $this->router->uri->segments[2];
        $this->page_title = $this->lang->line('cg_pwd');
    }

    /*
      @Description: Function for Get password
      @Author: Parag Joshi
      @Datgetmultle: 14-04-17
     */

    public function index_get()
    {
        $id = !empty($this->admin_session['id']) ? (int) $this->admin_session['id'] : 0;
        if ($id <= 0) {
            return redirect()->to(base_url('admin/login'));
        }

        $join_table = array(
            "user_chapter_forum_transaction as ucft" => "ucft.user_id = lm.id",
            "forum_management as cfm" => "cfm.id = ucft.forum_id",
            "chapter_management as cfmp" => "cfmp.id = ucft.chapter_id",
            "user_role as ur" => "ur.id = lm.role_type",
            "user_badges as ub" => "ub.id = lm.user_badge",
        );

        $condition = "lm.id = " . $id;
        $fields = array(
            "lm.id",
            "lm.first_name",
            "lm.last_name",
            "lm.role_type as role",
            "ur.name as role_type",
            "lm.email",
            "lm.mobile_primary",
            "lm.mobile_secondary",
            "lm.address",
            "lm.country_id",
            "lm.state_id",
            "lm.city_id",
            "lm.area_id",
            "lm.postcode",
            "lm.dob",
            "lm.anniversary_date",
            "lm.join_date",
            "lm.expire_date",
            "lm.profile_photo",
            "lm.user_badge",
            "ub.name as badge_name",
            "cfmp.id as chapter_id",
            "cfm.id as forum_id",
            "cfmp.name as chapter_name",
            "cfm.name as forum_name",
        );

        $data["user_data"] = $this->Common_function_model->getmultiple_tables_records("login_master as lm", $fields, $join_table, "left", "", $condition);

        $fields = array("id", "state_name");
        $condition = "status = 1 AND is_deleted = 0";
        $data["state"] = $this->Common_function_model->getmultiple_tables_records("state_master", $fields, "", "", $condition);

        $state_id = !empty($data["user_data"][0]['state_id']) ? (int) $data["user_data"][0]['state_id'] : 0;
        $city_id = !empty($data["user_data"][0]['city_id']) ? (int) $data["user_data"][0]['city_id'] : 0;

        if (!empty($state_id)) {
            $condition = "state_id = " . $state_id . " AND status = 1 AND is_deleted = 0";
            $data['city'] = $this->Common_function_model->getmultiple_tables_records("city_management", array("id", "city_name"), "", "", "", $condition);
        }

        if (!empty($city_id)) {
            $condition = "city_id = " . $city_id . " AND status = 1 AND is_deleted = 0";
            $data['area'] = $this->Common_function_model->getmultiple_tables_records("area_management", array("id", "area_name"), "", "", "", $condition);
        }
        $fields = array("id", "name");
        $condition = "id != 1 and id != 8";
        $data["user_role"] = $this->Common_function_model->getmultiple_tables_records("user_role", array("id", "name"), "", "", "", $condition);
        $fields = array("cfm.id", "cfm.name as chapter_name", "sm.city_name as city_name");
        $join_table = array(
            "city_management as sm" => "sm.id = cfm.city_id",
        );
        $condition = "cfm.status = 1";
        $this->db->order_by("id", "desc");
        $data["chapter"] = $this->Common_function_model->getmultiple_tables_records("chapter_management as cfm", $fields, $join_table, "left", "", $condition);

        $selected_chapter = !empty($data["user_data"][0]['chapter_id']) ? (int) $data["user_data"][0]['chapter_id'] : 0;
        $fields = array("cfm.id", "cfm.name as forum_name");
        $join_table = array();
        $condition = "cfm.status = 1 AND cfm.is_deleted = 0 and cfm.chapter_id = " . $selected_chapter;
        $data["forum"] = $this->Common_function_model->getmultiple_tables_records("forum_management as cfm", $fields, $join_table, "left", "", $condition, "", "", "", "id", "desc", "id");

        $flash_response = $this->session->flashdata('response');
        if (is_object($flash_response) && method_exists($flash_response, 'toArray')) {
            $flash_response = $flash_response->toArray();
        }
        $data['flash_response'] = $flash_response;
        $data['title'] = $this->lang->line('agent_header');
        $data['footer_content'] = $this->user_type . '/' . $this->viewname . "/profile_js";
        $data['main_content'] = $this->user_type . '/' . $this->viewname . "/profile";
        $this->load->view("admin/include/template", $data);
    }

    public function update_data_post()
    {
        $id = !empty($this->admin_session['id']) ? (int) $this->admin_session['id'] : 0;
        if ($id <= 0) {
            return $this->profile_error('Session expired. Please log in again.');
        }

        $first_name = trim((string) $this->input->post('first_name'));
        $last_name = trim((string) $this->input->post('last_name'));
        $mobile_primary = trim((string) $this->input->post('mobile_primary'));
        $mobile_secondary = trim((string) $this->input->post('mobile_secondary'));

        if (empty($first_name) || !preg_match("/^[A-Za-z\s]+$/", $first_name)) {
            return $this->profile_error('First name can contain letters only.');
        }

        if (empty($last_name) || !preg_match("/^[A-Za-z\s]+$/", $last_name)) {
            return $this->profile_error('Last name can contain letters only.');
        }

        if (strlen($mobile_primary) !== 10 || !ctype_digit($mobile_primary)) {
            return $this->profile_error('Primary mobile number must contain exactly 10 digits.');
        }

        if ($mobile_secondary !== '' && (strlen($mobile_secondary) !== 10 || !ctype_digit($mobile_secondary))) {
            return $this->profile_error('Secondary mobile number must contain exactly 10 digits.');
        }

        $state_id = (int) $this->input->post('state');
        $city_id = (int) $this->input->post('city');
        $area_id = (int) $this->input->post('area');
        $join_date_input = trim((string) $this->input->post('join_date'));

        if ($state_id <= 0 || $city_id <= 0 || $area_id <= 0 || empty($join_date_input)) {
            return $this->profile_error('Please fill all required profile fields (State, City, Area, Date of Joining).');
        }

        $existing = $this->Common_function_model->getmultiple_tables_records(
            'login_master',
            array('profile_photo'),
            '',
            '',
            '',
            'id = ' . $id
        );
        $old_profile_pic = !empty($existing[0]['profile_photo']) ? $existing[0]['profile_photo'] : '';
        $thumb_dir = $this->config->item('user_pic_thumb_path');
        $bgImgPath = $this->config->item('user_pic_big_path');

        $profile_pic = '';
        $this->load->model('Imageupload_model');
        if (!empty($_FILES['profile']['name'])) {
            $uploadFile = 'profile';
            $thumb = "thumb";
            $hiddenImage = '';
            $small_image_size = array(
                array(
                    'imagepath' => $thumb_dir,
                    'width' => $this->config->item("user_thumb_image_width"),
                    'Height' => $this->config->item("user_thumb_image_height")
                )
            );
            $image_name = $this->Imageupload_model->uploadBigImage($uploadFile, $bgImgPath, $thumb, $hiddenImage, $small_image_size, TRUE);
            if (!empty($image_name)) {
                $profile_pic = $image_name;
            }
        }

        $dob = trim((string) $this->input->post('dob'));
        $anniversary_date = trim((string) $this->input->post('anniversary_date'));
        $expire_date = trim((string) $this->input->post('expire_date'));

        $dob_val = NULL;
        if (!empty($dob)) {
            $dob_time = strtotime($dob);
            if ($dob_time !== false && $dob_time > 0) {
                $dob_val = date("Y-m-d", $dob_time);
            }
        }

        $anni_val = NULL;
        if (!empty($anniversary_date)) {
            $anni_time = strtotime($anniversary_date);
            if ($anni_time !== false && $anni_time > 0) {
                $anni_val = date("Y-m-d", $anni_time);
            }
        }

        $join_val = NULL;
        if (!empty($join_date_input)) {
            $join_time = strtotime($join_date_input);
            if ($join_time !== false && $join_time > 0) {
                $join_val = date("Y-m-d", $join_time);
            }
        }

        $expire_val = NULL;
        if (!empty($expire_date)) {
            $expire_time = strtotime($expire_date);
            if ($expire_time !== false && $expire_time > 0) {
                $expire_val = date("Y-m-d", $expire_time);
            }
        }

        $user_data = array(
            "first_name" => $first_name,
            "last_name" => $last_name,
            "mobile_primary" => $mobile_primary,
            "mobile_secondary" => $mobile_secondary,
            "address" => trim((string) $this->input->post('address')),
            "state_id" => $state_id,
            "city_id" => $city_id,
            "area_id" => $area_id,
            "postcode" => trim((string) $this->input->post('postcode')),
            "dob" => $dob_val,
            "anniversary_date" => $anni_val,
            "join_date" => $join_val,
            "expire_date" => $expire_val,
            "modified_by" => $id,
            "modified_at" => date('Y-m-d H:i:s'),
        );

        $remove_photo = $this->input->post('remove_profile_photo') === '1';

        if (!empty($profile_pic)) {
            $user_data["profile_photo"] = $profile_pic;
        } elseif ($remove_photo) {
            $user_data['profile_photo'] = '';
        }

        $condition = "id = " . $id;
        $updated = $this->Common_function_model->update("login_master", $user_data, $condition);
        if (!$updated) {
            return $this->profile_error($this->lang->line('common_error_msg'));
        }

        if (($profile_pic !== '' || $remove_photo) && !empty($old_profile_pic)) {
            $this->delete_profile_image($old_profile_pic);
        }

        $session_data = $this->session->userdata($this->lang->line('admin_session'));
        if (is_array($session_data)) {
            $session_data['name'] = $first_name . ' ' . $last_name;
            if (array_key_exists('profile_photo', $user_data)) {
                $session_data['profile_pic'] = $user_data['profile_photo'];
            }
            $this->session->set_userdata($this->lang->line('admin_session'), $session_data);
        }

        $chapter_id = $this->input->post('chapter');
        $forum_id = $this->input->post('forum');
        $role_type = $this->input->post('chapter_role');

        if (!empty($chapter_id) && !empty($forum_id) && !empty($role_type)) {
            $user_chapter_forum = array(
                "user_id" => $id,
                "chapter_id" => (int) $chapter_id,
                "forum_id" => (int) $forum_id,
                "role_type" => (int) $role_type,
                "modified_by" => $id,
                "modified_at" => date("Y-m-d H:i:s"),
            );

            $condition = "user_id = " . $id;
            $this->Common_function_model->update("user_chapter_forum_transaction", $user_chapter_forum, $condition);
        }

        $response = array(
            'status' => $this->lang->line('message_type_success'),
            'message' => 'Profile updated successfully.'
        );
        $this->session->set_flashdata('response', $response);
        redirect($this->user_type . '/' . $this->viewname);
    }

    public function remove_image_post()
    {
        $id = !empty($this->admin_session['id']) ? (int) $this->admin_session['id'] : 0;
        if ($id <= 0) {
            return $this->response->setStatusCode(400)->setJSON(array('success' => false, 'message' => 'Invalid session.'));
        }

        $existing = $this->Common_function_model->getmultiple_tables_records(
            'login_master',
            array('profile_photo'),
            '',
            '',
            '',
            'id = ' . $id
        );
        $old_profile_pic = !empty($existing[0]['profile_photo']) ? $existing[0]['profile_photo'] : '';
        if (!empty($old_profile_pic)) {
            $this->delete_profile_image($old_profile_pic);
        }

        $this->Common_function_model->update('login_master', array('profile_photo' => ''), 'id = ' . $id);

        $session_data = $this->session->userdata($this->lang->line('admin_session'));
        if (is_array($session_data)) {
            $session_data['profile_pic'] = '';
            $this->session->set_userdata($this->lang->line('admin_session'), $session_data);
        }

        return $this->response->setJSON(array('success' => true, 'message' => 'Profile picture removed successfully.'));
    }

    public function remove_image_get()
    {
        return $this->remove_image_post();
    }

    private function profile_error($message)
    {
        $this->session->set_flashdata('response', array(
            'status' => $this->lang->line('message_type_failed'),
            'message' => $message
        ));
        redirect($this->user_type . '/' . $this->viewname);
    }

    private function delete_profile_image($file_name)
    {
        $file_name = basename($file_name);
        if (empty($file_name)) {
            return;
        }

        $paths = array(
            $this->config->item('user_pic_big_path') . $file_name,
            $this->config->item('user_pic_thumb_path') . $file_name
        );

        foreach ($paths as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function get_city_get()
    {
        $state_id = (int) $this->input->get('state_id');
        $condition = "state_id = " . $state_id . " AND status = 1 AND is_deleted = 0";
        $city = $this->Common_function_model->getmultiple_tables_records("city_management", array("id", "city_name"), "", "", "", $condition);

        $html = '<option value="">Select City</option>';
        if (!empty($city)) {
            foreach ($city as $val) {
                $html .= "<option value='" . $val['id'] . "'>" . htmlspecialchars($val['city_name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
        }
        echo $html;
    }

    public function get_area_get()
    {
        $city_id = (int) $this->input->get('city_id');
        $condition = "city_id = " . $city_id . " AND status = 1 AND is_deleted = 0";
        $area = $this->Common_function_model->getmultiple_tables_records("area_management", array("id", "area_name"), "", "", "", $condition);
        $html = '<option value="">Select Area</option>';
        if (!empty($area)) {
            foreach ($area as $val) {
                $html .= "<option value='" . $val['id'] . "'>" . htmlspecialchars($val['area_name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
        }
        echo $html;
    }

    public function get_forum_get()
    {
        $chapter_id = (int) $this->input->get('chapter_id');
        $condition = "chapter_id = " . $chapter_id . " AND status = 1 AND is_deleted = 0";
        $forum = $this->Common_function_model->getmultiple_tables_records("forum_management", array("id", "name"), "", "", "", $condition);
        $html = '<option value="">Select Circle</option>';
        if (!empty($forum)) {
            foreach ($forum as $val) {
                $html .= "<option value='" . $val['id'] . "'>" . htmlspecialchars($val['name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
        }
        echo $html;
    }
}
