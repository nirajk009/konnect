<?php

namespace App\Controllers\Admin\rules_management;

use App\Controllers\AdminBaseController;
use Config\Database;

class Rules_management_control extends AdminBaseController
{
    private $categories = array(
        'ethics_conduct', 'fees', 'membership', 'meetings', 'business', 'other'
    );

    public function index_get()
    {
        $this->allowed('list_module');
        $db = Database::connect();
        $charter = $db->table('governance_charters')->select('id, title, version_label, intro, '
                .'ratified_on, ratified_by, revision, pdf_name, pdf_size, published, updated_at')
            ->where('id', 1)->get()->getRowArray();
        $search = trim((string) $this->request->getGet('q'));
        $query = $db->table('governance_articles')->select('id, code, title, category, summary, '
                .'content, is_mandatory, is_binding, sort_order, source_rule_number, '
                .'pdf_name, pdf_size, published, updated_at')
            ->where('is_deleted', 0);
        if ($search !== '') {
            $query->groupStart()->like('code', $search)->orLike('title', $search)
                ->orLike('content', $search)->groupEnd();
        }
        $articles = $query->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')
            ->limit(150)->get()->getResultArray();
        $this->load->view('admin/include/template', array(
            'title' => 'Rules & Regulations',
            'main_content' => 'admin/rules_management/list',
            'charter' => $charter, 'articles' => $articles,
            'search' => $search, 'notice' => $this->session->flashdata('rules_notice'),
            'can_add' => !empty($this->cms['add_module']),
            'can_edit' => !empty($this->cms['edit_module']),
            'can_delete' => !empty($this->cms['delete_module'])
        ));
    }

    public function form_get()
    {
        $section = (string) ($this->request->getGet('section') ?: 'article');
        if ($section !== 'article' && $section !== 'charter') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $db = Database::connect();
        $charter = null;
        $edit = null;
        if ($section === 'charter') {
            $this->allowed('edit_module');
            $charter = $db->table('governance_charters')->select('id, title, version_label, intro, '
                    .'ratified_on, ratified_by, revision, pdf_name, pdf_size, published')
                ->where('id', 1)->get()->getRowArray();
            $title = 'Edit Charter';
        } else {
            $articleId = (int) $this->request->getGet('article_id');
            $this->allowed($articleId ? 'edit_module' : 'add_module');
            if ($articleId) {
                $edit = $db->table('governance_articles')->select('id, code, title, category, summary, '
                        .'content, is_mandatory, is_binding, sort_order, pdf_name, pdf_size, published')
                    ->where('id', $articleId)->where('is_deleted', 0)->get()->getRowArray();
                if (!$edit) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            $title = $edit ? 'Edit Article' : 'Create Article';
        }
        $this->load->view('admin/include/template', array(
            'title' => $title,
            'main_content' => 'admin/rules_management/form',
            'section' => $section, 'charter' => $charter, 'edit' => $edit,
            'notice' => $this->session->flashdata('rules_notice')
        ));
    }

    public function save_charter_post()
    {
        $this->allowed('edit_module');
        $title = trim((string) $this->request->getPost('title'));
        $version = trim((string) $this->request->getPost('version_label'));
        $intro = trim((string) $this->request->getPost('intro'));
        $ratified = trim((string) $this->request->getPost('ratified_on'));
        $ratifiedBy = trim((string) $this->request->getPost('ratified_by'));
        $published = $this->request->getPost('published') ? 1 : 0;
        if ($title === '' || mb_strlen($title) > 255 || $version === '' || mb_strlen($version) > 100
            || mb_strlen($intro) > 2000 || mb_strlen($ratifiedBy) > 150
            || ($ratified !== '' && !$this->validDate($ratified))) {
            return $this->back('Check the charter title, version and ratification date.', 'form?section=charter');
        }
        try {
            $pdf = $this->readPdf('pdf');
        } catch (\InvalidArgumentException $error) {
            return $this->back($error->getMessage(), 'form?section=charter');
        }
        $db = Database::connect();
        $old = $db->table('governance_charters')->where('id', 1)->get()->getRowArray();
        $fields = array(
            'title' => $title, 'version_label' => $version, 'intro' => $intro ?: null,
            'ratified_on' => $ratified ?: null, 'ratified_by' => $ratifiedBy ?: null,
            'published' => $published, 'updated_at' => $this->now(),
            'updated_by' => (int) $this->admin_session['id'],
            'revision' => $old ? (int) $old['revision'] + 1 : 1
        );
        if ($pdf) {
            $fields['pdf_name'] = $pdf['name'];
            $fields['pdf_size'] = $pdf['size'];
            $fields['pdf_data'] = $pdf['data'];
        } elseif ($this->request->getPost('remove_pdf')) {
            $fields['pdf_name'] = null;
            $fields['pdf_size'] = null;
            $fields['pdf_data'] = null;
        }
        if ($old) $db->table('governance_charters')->where('id', 1)->update($fields);
        else {
            $fields['id'] = 1;
            $db->table('governance_charters')->insert($fields);
        }
        return $this->back('Charter saved. Members must acknowledge the new revision.');
    }

    public function save_article_post()
    {
        $id = (int) $this->request->getPost('article_id');
        $this->allowed($id ? 'edit_module' : 'add_module');
        $code = strtoupper(trim((string) $this->request->getPost('code')));
        $title = trim((string) $this->request->getPost('title'));
        $category = trim((string) $this->request->getPost('category'));
        $summary = trim((string) $this->request->getPost('summary'));
        $content = trim((string) $this->request->getPost('content'));
        $order = filter_var($this->request->getPost('sort_order') ?: 0, FILTER_VALIDATE_INT);
        if (!preg_match('/^[A-Z0-9-]{3,30}$/', $code) || $title === '' || mb_strlen($title) > 255
            || !in_array($category, $this->categories, true) || mb_strlen($summary) > 500
            || $content === '' || mb_strlen($content) > 30000 || $order === false || $order < 0) {
            return $this->back('Check the article code, title, category, text and order.', $this->articleForm($id));
        }
        try {
            $pdf = $this->readPdf('pdf');
        } catch (\InvalidArgumentException $error) {
            return $this->back($error->getMessage(), $this->articleForm($id));
        }
        $db = Database::connect();
        $old = $id ? $db->table('governance_articles')->where('id', $id)
            ->where('is_deleted', 0)->get()->getRowArray() : null;
        if ($id && !$old) return $this->back('Article not found.');
        $duplicate = $db->table('governance_articles')->select('id')->where('code', $code)->get()->getRowArray();
        if ($duplicate && (int) $duplicate['id'] !== $id) return $this->back('Article code already exists.', $this->articleForm($id));
        $fields = array(
            'code' => $code, 'title' => $title, 'category' => $category,
            'summary' => $summary ?: null, 'content' => $content,
            'is_mandatory' => $this->request->getPost('is_mandatory') ? 1 : 0,
            'is_binding' => $this->request->getPost('is_binding') ? 1 : 0,
            'sort_order' => (int) $order,
            'published' => $this->request->getPost('published') ? 1 : 0,
            'updated_at' => $this->now(), 'updated_by' => (int) $this->admin_session['id']
        );
        if ($pdf) {
            $fields['pdf_name'] = $pdf['name'];
            $fields['pdf_size'] = $pdf['size'];
            $fields['pdf_data'] = $pdf['data'];
        } elseif ($this->request->getPost('remove_pdf')) {
            $fields['pdf_name'] = null;
            $fields['pdf_size'] = null;
            $fields['pdf_data'] = null;
        }
        $this->ensureCharter($db);
        $db->transStart();
        if ($old) $db->table('governance_articles')->where('id', $id)->update($fields);
        else $db->table('governance_articles')->insert($fields);
        $this->increaseRevision($db);
        $db->transComplete();
        if (!$db->transStatus()) return $this->back('Article could not be saved.', $this->articleForm($id));
        return $this->back('Article saved. Members must acknowledge the new revision.');
    }

    public function delete_article_post()
    {
        $this->allowed('delete_module');
        $id = (int) $this->request->getPost('article_id');
        $db = Database::connect();
        $article = $db->table('governance_articles')->select('id')->where('id', $id)
            ->where('is_deleted', 0)->get()->getRowArray();
        if (!$article) return $this->back('Article not found.');
        $db->transStart();
        $db->table('governance_articles')->where('id', $id)->update(array(
            'is_deleted' => 1, 'published' => 0, 'updated_at' => $this->now(),
            'updated_by' => (int) $this->admin_session['id']
        ));
        $this->increaseRevision($db);
        $db->transComplete();
        return $this->back($db->transStatus() ? 'Article deleted.' : 'Article could not be deleted.');
    }

    public function document_get()
    {
        $this->allowed('list_module');
        $db = Database::connect();
        if ($this->request->getGet('type') === 'charter') {
            $row = $db->table('governance_charters')->select('pdf_name, pdf_data')
                ->where('id', 1)->get()->getRowArray();
        } else {
            $id = (int) $this->request->getGet('article_id');
            $row = $db->table('governance_articles')->select('pdf_name, pdf_data')
                ->where('id', $id)->where('is_deleted', 0)->get()->getRowArray();
        }
        if (!$row || empty($row['pdf_data'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $row['pdf_name']);
        return $this->response->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="'.($name ?: 'rules.pdf').'"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store')->setBody($row['pdf_data']);
    }

    private function readPdf($field)
    {
        $file = $this->request->getFile($field);
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) return null;
        if (!$file->isValid() || $file->getSize() > 5 * 1024 * 1024 || $file->getSize() < 10) {
            throw new \InvalidArgumentException('Upload a PDF smaller than 5 MB.');
        }
        $data = file_get_contents($file->getTempName());
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($data);
        if ($mime !== 'application/pdf' || substr($data, 0, 5) !== '%PDF-') {
            throw new \InvalidArgumentException('The document must be a PDF.');
        }
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file->getClientName()));
        if (!str_ends_with(strtolower($name), '.pdf')) $name .= '.pdf';
        return array('name' => $name, 'size' => strlen($data), 'data' => $data);
    }

    private function ensureCharter($db)
    {
        if ($db->table('governance_charters')->where('id', 1)->countAllResults()) return;
        $db->table('governance_charters')->insert(array(
            'id' => 1, 'title' => 'Konnect Partner Rules & Regulations',
            'version_label' => 'Current edition', 'revision' => 1,
            'published' => 0, 'updated_at' => $this->now(),
            'updated_by' => (int) $this->admin_session['id']
        ));
    }

    private function increaseRevision($db)
    {
        $db->table('governance_charters')->where('id', 1)
            ->set('revision', 'revision + 1', false)
            ->set('updated_at', $this->now())
            ->set('updated_by', (int) $this->admin_session['id'])->update();
    }

    private function validDate($value)
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value;
    }

    private function now()
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
    }

    private function allowed($right)
    {
        if (empty($this->admin_session['id']) || empty($this->cms[$right])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    private function articleForm($id)
    {
        return 'form'.($id ? '?article_id='.$id : '');
    }

    private function back($message, $page = '')
    {
        $this->session->set_flashdata('rules_notice', $message);
        $url = site_url('admin/rules_management');
        if ($page !== '') $url .= '/'.$page;
        return redirect()->to($url);
    }
}
