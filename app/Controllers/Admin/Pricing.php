<?php namespace App\Controllers\Admin; use App\Models\Pricing as PricingModel; use App\Models\Service;

class Pricing extends BaseController {
    protected $pricingModel, $serviceModel;
    public function __construct() { parent::__construct(); $this->pricingModel = new PricingModel(); $this->serviceModel = new Service(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Pricing/List', ['pricings' => $this->pricingModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Pricing/Form', ['services' => $this->serviceModel->findAll()]); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $pricing = $this->pricingModel->find($id); if (!$pricing) return redirect()->back()->with('error', 'Pricing not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Pricing/Form', ['pricing' => $pricing, 'services' => $this->serviceModel->findAll()]); }
    public function store() { $data = $this->request->getPost(); if ($this->pricingModel->validate($data)) { $this->pricingModel->save($data); return redirect()->to('/admin/pricing')->with('success', 'Pricing created'); } return redirect()->back()->withInput()->with('errors', $this->pricingModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->pricingModel->validate($data)) { $this->pricingModel->save($data); return redirect()->to('/admin/pricing')->with('success', 'Pricing updated'); } return redirect()->back()->withInput()->with('errors', $this->pricingModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->pricingModel->delete($id); return $this->response(true, 'Pricing deleted'); }
}
