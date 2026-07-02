<?php namespace App\Controllers\Admin; use App\Models\Gallery;

class Galleries extends BaseController {
    protected $galleryModel;
    public function __construct() { parent::__construct(); $this->galleryModel = new Gallery(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Gallery/List', ['items' => $this->galleryModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Gallery/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $item = $this->galleryModel->find($id); if (!$item) return redirect()->back()->with('error', 'Gallery item not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Gallery/Form', ['item' => $item]); }
    public function store() { $data = $this->request->getPost(); if ($this->galleryModel->validate($data)) { $this->galleryModel->save($data); return redirect()->to('/admin/gallery')->with('success', 'Gallery item created'); } return redirect()->back()->withInput()->with('errors', $this->galleryModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->galleryModel->validate($data)) { $this->galleryModel->save($data); return redirect()->to('/admin/gallery')->with('success', 'Gallery item updated'); } return redirect()->back()->withInput()->with('errors', $this->galleryModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->galleryModel->delete($id); return $this->response(true, 'Gallery item deleted'); }
}
