<?php namespace App\Controllers\Admin; use App\Models\BlogCategory;

class Categories extends BaseController {
    protected $categoryModel;
    public function __construct() { parent::__construct(); $this->categoryModel = new BlogCategory(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Categories/List', ['categories' => $this->categoryModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Categories/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $category = $this->categoryModel->find($id); if (!$category) return redirect()->back()->with('error', 'Category not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Categories/Form', ['category' => $category]); }
    public function store() { $data = $this->request->getPost(); if ($this->categoryModel->validate($data)) { $this->categoryModel->save($data); return redirect()->to('/admin/categories')->with('success', 'Category created'); } return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->categoryModel->validate($data)) { $this->categoryModel->save($data); return redirect()->to('/admin/categories')->with('success', 'Category updated'); } return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->categoryModel->delete($id); return $this->response(true, 'Category deleted'); }
}
