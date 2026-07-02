<?php namespace App\Controllers\Admin; use App\Models\Testimonial;

class Testimonials extends BaseController {
    protected $testimonialModel;
    public function __construct() { parent::__construct(); $this->testimonialModel = new Testimonial(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Testimonials/List', ['testimonials' => $this->testimonialModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Testimonials/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $testimonial = $this->testimonialModel->find($id); if (!$testimonial) return redirect()->back()->with('error', 'Testimonial not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Testimonials/Form', ['testimonial' => $testimonial]); }
    public function store() { $data = $this->request->getPost(); if ($this->testimonialModel->validate($data)) { $this->testimonialModel->save($data); return redirect()->to('/admin/testimonials')->with('success', 'Testimonial created'); } return redirect()->back()->withInput()->with('errors', $this->testimonialModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->testimonialModel->validate($data)) { $this->testimonialModel->save($data); return redirect()->to('/admin/testimonials')->with('success', 'Testimonial updated'); } return redirect()->back()->withInput()->with('errors', $this->testimonialModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->testimonialModel->delete($id); return $this->response(true, 'Testimonial deleted'); }
}
