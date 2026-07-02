<?php namespace App\Controllers\Admin; use App\Models\SeoPage;

class SeoPages extends BaseController {
    protected $seoModel;
    public function __construct() { parent::__construct(); $this->seoModel = new SeoPage(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('SeoPages/List', ['pages' => $this->seoModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('SeoPages/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $page = $this->seoModel->find($id); if (!$page) return redirect()->back()->with('error', 'SEO page not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('SeoPages/Form', ['page' => $page]); }
    public function store() { $data = $this->request->getPost(); if ($this->seoModel->validate($data)) { $this->seoModel->save($data); return redirect()->to('/admin/seo-pages')->with('success', 'SEO page created'); } return redirect()->back()->withInput()->with('errors', $this->seoModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->seoModel->validate($data)) { $this->seoModel->save($data); return redirect()->to('/admin/seo-pages')->with('success', 'SEO page updated'); } return redirect()->back()->withInput()->with('errors', $this->seoModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->seoModel->delete($id); return $this->response(true, 'SEO page deleted'); }
}
