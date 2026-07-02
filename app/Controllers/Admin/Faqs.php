<?php namespace App\Controllers\Admin; use App\Models\Faq;

class Faqs extends BaseController {
    protected $faqModel;
    public function __construct() { parent::__construct(); $this->faqModel = new Faq(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Faqs/List', ['faqs' => $this->faqModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Faqs/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $faq = $this->faqModel->find($id); if (!$faq) return redirect()->back()->with('error', 'FAQ not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Faqs/Form', ['faq' => $faq]); }
    public function store() { $data = $this->request->getPost(); if ($this->faqModel->validate($data)) { $this->faqModel->save($data); return redirect()->to('/admin/faqs')->with('success', 'FAQ created'); } return redirect()->back()->withInput()->with('errors', $this->faqModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->faqModel->validate($data)) { $this->faqModel->save($data); return redirect()->to('/admin/faqs')->with('success', 'FAQ updated'); } return redirect()->back()->withInput()->with('errors', $this->faqModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->faqModel->delete($id); return $this->response(true, 'FAQ deleted'); }
}
