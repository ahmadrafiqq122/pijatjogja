<?php namespace App\Controllers\Admin; use App\Models\Blog; use App\Models\BlogCategory;

class Blogs extends BaseController {
    protected $blogModel, $categoryModel;
    public function __construct() { parent::__construct(); $this->blogModel = new Blog(); $this->categoryModel = new BlogCategory(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Blogs/List', ['blogs' => $this->blogModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Blogs/Form', ['categories' => $this->categoryModel->findAll()]); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $blog = $this->blogModel->find($id); if (!$blog) return redirect()->back()->with('error', 'Blog not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Blogs/Form', ['blog' => $blog, 'categories' => $this->categoryModel->findAll()]); }
    public function store() { $data = $this->request->getPost(); if ($this->blogModel->validate($data)) { $this->blogModel->save($data); return redirect()->to('/admin/blogs')->with('success', 'Blog created'); } return redirect()->back()->withInput()->with('errors', $this->blogModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->blogModel->validate($data)) { $this->blogModel->save($data); return redirect()->to('/admin/blogs')->with('success', 'Blog updated'); } return redirect()->back()->withInput()->with('errors', $this->blogModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->blogModel->delete($id); return $this->response(true, 'Blog deleted'); }
}
