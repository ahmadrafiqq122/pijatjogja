<?php namespace App\Controllers\Admin; use App\Models\Setting;

class Settings extends BaseController {
    protected $settingModel;
    public function __construct() { parent::__construct(); $this->settingModel = new Setting(); }
    public function index() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); return $this->render('Settings/List', ['settings' => $this->settingModel->findAll()]); }
    public function create() { if (!$this->isAuthenticated()) return $this->redirectToLogin(); if ($this->request->getMethod() === 'post') return $this->store(); return $this->render('Settings/Form'); }
    public function edit($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $setting = $this->settingModel->find($id); if (!$setting) return redirect()->back()->with('error', 'Setting not found'); if ($this->request->getMethod() === 'post') return $this->update($id); return $this->render('Settings/Form', ['setting' => $setting]); }
    public function store() { $data = $this->request->getPost(); if ($this->settingModel->validate($data)) { $this->settingModel->save($data); return redirect()->to('/admin/settings')->with('success', 'Setting created'); } return redirect()->back()->withInput()->with('errors', $this->settingModel->errors()); }
    public function update($id) { $data = $this->request->getPost(); $data['id'] = $id; if ($this->settingModel->validate($data)) { $this->settingModel->save($data); return redirect()->to('/admin/settings')->with('success', 'Setting updated'); } return redirect()->back()->withInput()->with('errors', $this->settingModel->errors()); }
    public function delete($id) { if (!$this->isAuthenticated()) return $this->redirectToLogin(); $this->settingModel->delete($id); return $this->response(true, 'Setting deleted'); }
}
