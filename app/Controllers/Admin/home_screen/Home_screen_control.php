<?php

namespace App\Controllers\Admin\home_screen;

use App\Controllers\AdminBaseController;
use App\Libraries\ParticipationBooking;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Home_screen_control extends AdminBaseController
{
    public function index_get()
    {
        if (!$this->allowed('list_module')) return $this->denied();
        $rows = $this->banners()
            ->select('b.*, COALESCE(event.name, workshop.name) AS target_name', false)
            ->join('event_management as event', "event.id = b.target_id AND b.target_type = 'event'", 'left')
            ->join('workshop_management as workshop', "workshop.id = b.target_id AND b.target_type = 'workshop'", 'left')
            ->orderBy('b.id', 'DESC')->get()->getResultArray();
        $this->load->view('admin/include/template', array(
            'title' => 'Home Screen', 'main_content' => 'admin/home_screen/list',
            'banners' => $rows, 'form_token' => $this->formToken(),
            'notice' => session()->getFlashdata('home_screen_notice'),
            'can_add' => $this->allowed('add_module'), 'can_edit' => $this->allowed('edit_module'),
            'can_delete' => $this->allowed('delete_module')
        ));
    }

    public function form_get()
    {
        $id = $this->request->getGet('id');
        if ($id !== null && !$this->id($id)) throw PageNotFoundException::forPageNotFound();
        if (!$this->allowed($id === null ? 'add_module' : 'edit_module')) return $this->denied();
        $banner = $id === null ? array() : $this->bannerRow((int) $id);
        return $this->showForm($banner);
    }

    public function save_post()
    {
        $id = $this->request->getPost('id');
        if ($id !== null && !$this->id($id)) throw PageNotFoundException::forPageNotFound();
        if (!$this->allowed($id === null ? 'add_module' : 'edit_module') || !$this->validToken()) return $this->denied();
        $banner = $id === null ? array() : $this->bannerRow((int) $id);
        $title = $this->field('title');
        $description = $this->field('description');
        $button = $this->field('button_text');
        $type = $this->field('target_type');
        $targetId = $this->id($this->request->getPost('target_id'));
        $status = $this->field('status') === '1' ? 1 : 0;
        $fields = array(
            'title' => $title, 'description' => $description, 'button_text' => $button === '' ? 'Explore More' : $button,
            'target_type' => $type, 'target_id' => $targetId, 'status' => $status
        );

        $form = $fields + $banner;
        if ($title === '' || mb_strlen($title) > 120 || mb_strlen($description) > 240 || mb_strlen($button) > 50) {
            return $this->showForm($form, 'Enter a name up to 120 characters, a short description up to 240, and button text up to 50.');
        }
        if (!$targetId || !in_array($type, array('event', 'workshop'), true)) {
            return $this->showForm($form, 'Choose an event or workshop.');
        }
        $sameTarget = ($banner['target_type'] ?? null) === $type && (int) ($banner['target_id'] ?? 0) === $targetId;
        if (!$sameTarget && !$this->targets($type)->where('activity.id', $targetId)->countAllResults()) {
            return $this->showForm($form, 'Choose a published event or workshop that has not ended.');
        }

        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024) {
                return $this->showForm($form, 'Choose an image no larger than 5 MB.');
            }
            $size = @getimagesize($file->getTempName());
            if (!$size || !in_array($size[2], array(IMAGETYPE_JPEG, IMAGETYPE_PNG), true)
                || !in_array($file->guessExtension(), array('jpg', 'jpeg', 'png'), true) || $size[0] * $size[1] > 25000000) {
                return $this->showForm($form, 'Choose a valid JPG or PNG up to 25 megapixels.');
            }
            $this->load->model('Imageupload_model');
            try {
                $fields['image'] = $this->Imageupload_model->uploadBigImage('image',
                    $this->config->item('banner_pic_big_path'), '', '', array());
            } catch (\Throwable $error) {
                log_message('error', 'Home banner upload failed: '.$error->getMessage());
                return $this->showForm($form, 'The image could not be saved. Try again.');
            }
            if (!$fields['image']) return $this->showForm($form, 'The image could not be saved. Try again.');
        } elseif (empty($banner['image'])) {
            return $this->showForm($form, 'Add a banner image.');
        }

        $now = ParticipationBooking::now()->format('Y-m-d H:i:s');
        $adminId = (int) $this->admin_session['id'];
        if ($id === null) {
            $saved = Database::connect()->table('banner_management')->insert($fields + array(
                'created_by' => $adminId, 'created_date' => $now, 'is_deleted' => 0
            ));
        } else {
            $saved = $this->banners()->where('b.id', (int) $id)->update($fields + array(
                'modified_by' => $adminId, 'modified_date' => $now
            ));
        }
        if (!$saved) return $this->showForm($form, 'The banner could not be saved. Try again.');
        session()->setFlashdata('home_screen_notice', 'Banner saved.');
        return redirect()->to(site_url('admin/home_screen'));
    }

    public function delete_post()
    {
        if (!$this->allowed('delete_module') || !$this->validToken()) return $this->denied();
        $id = $this->id($this->request->getPost('id'));
        if (!$id) throw PageNotFoundException::forPageNotFound();
        $this->bannerRow($id);
        $deleted = $this->banners()->where('b.id', $id)->update(array(
            'status' => 0, 'is_deleted' => 1, 'deleted_by' => (int) $this->admin_session['id'],
            'deleted_at' => ParticipationBooking::now()->format('Y-m-d H:i:s')
        ));
        session()->setFlashdata('home_screen_notice', $deleted ? 'Banner deleted.' : 'The banner could not be deleted.');
        return redirect()->to(site_url('admin/home_screen'));
    }

    private function showForm($banner, $error = null)
    {
        $options = array();
        foreach (array('event', 'workshop') as $type) {
            $options[$type] = $this->targets($type)->select('activity.id, activity.name, activity.start_date')
                ->orderBy('activity.start_date')->orderBy('activity.id')->get()->getResultArray();
        }
        if ($error) $this->response->setStatusCode(400);
        $this->load->view('admin/include/template', array(
            'title' => 'Home Screen', 'main_content' => 'admin/home_screen/form',
            'banner' => $banner, 'options' => $options, 'form_token' => $this->formToken(), 'error' => $error
        ));
    }

    private function targets($type)
    {
        return ParticipationBooking::catalog(Database::connect(), $type)
            ->where('activity.end_date >=', ParticipationBooking::now()->format('Y-m-d'));
    }

    private function banners()
    {
        return Database::connect()->table('banner_management as b')->where('b.is_deleted', 0);
    }

    private function bannerRow($id)
    {
        $banner = $this->banners()->where('b.id', $id)->get()->getRowArray();
        if (!$banner) throw PageNotFoundException::forPageNotFound();
        return $banner;
    }

    private function field($name)
    {
        $value = $this->request->getPost($name);
        return is_string($value) ? trim($value) : '';
    }

    private function id($value)
    {
        return filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    }

    private function allowed($action)
    {
        return !empty($this->admin_session['id']) && !empty($this->banner[$action])
            && in_array((int) ($this->admin_session['role_type'] ?? 0), array(1, 2), true);
    }

    private function denied()
    {
        return $this->response->setStatusCode(403)->setBody('Access denied.');
    }

    private function formToken()
    {
        $token = session()->get('home_screen_form_token');
        if (!$token) {
            $token = bin2hex(random_bytes(24));
            session()->set('home_screen_form_token', $token);
        }
        return $token;
    }

    private function validToken()
    {
        $token = session()->get('home_screen_form_token');
        return is_string($token) && hash_equals($token, $this->field('form_token'));
    }
}
