<?php namespace App\Controllers\Admin; use App\Models\Banner;

class Banners extends BaseController {
    protected $bannerModel;
    public function __construct() { parent::__construct(); $this->bannerModel = new Banner(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Banners/List', ['banners' => $this->bannerModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Banners/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $banner = $this->bannerModel->find($id); if (!$banner) return redirect()->back()->with('error', 'Banner not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Banners/Form', ['banner' => $banner]); }
    public function store() { $data = $this->request->getPost(); if ($this->bannerModel->validate($data)) { $this->bannerModel->save($data); return redirect()->to('/admin/banners')->with('success', 'Banner created'); } return redirect()->back()->withInput()->with('errors', $this->bannerModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->bannerModel->validate($data)) { $this->bannerModel->save($data); return redirect()->to('/admin/banners')->with('success', 'Banner updated'); } return redirect()->back()->withInput()->with('errors', $this->bannerModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->bannerModel->delete($id); return $this->response(true, 'Banner deleted'); }
}
