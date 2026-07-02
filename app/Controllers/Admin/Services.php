<?php

namespace App\Controllers\Admin;

use App\Models\Service;

class Services extends BaseController
{
    protected $serviceModel;

    public function __construct()
    {
        parent::__construct();
        $this->serviceModel = new Service();
    }

    public function index()
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }

        $data = [
            'services' => $this->serviceModel->orderBy('display_order', 'ASC')->findAll(),
        ];

        return $this->render('Services/List', $data);
    }

    public function create()
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }

        if ($this->request->getMethod() === 'post') {
            return $this->store();
        }

        return $this->render('Services/Form');
    }

    public function edit($id)
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }

        $service = $this->serviceModel->find($id);
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found');
        }

        if ($this->request->getMethod() === 'post') {
            return $this->update($id);
        }

        return $this->render('Services/Form', ['service' => $service]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        
        if ($this->serviceModel->validate($data)) {
            $this->serviceModel->save($data);
            return redirect()->to('/admin/services')->with('success', 'Service created successfully');
        }

        return redirect()->back()->withInput()->with('errors', $this->serviceModel->errors());
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        $data['id'] = $id;

        if ($this->serviceModel->validate($data)) {
            $this->serviceModel->save($data);
            return redirect()->to('/admin/services')->with('success', 'Service updated successfully');
        }

        return redirect()->back()->withInput()->with('errors', $this->serviceModel->errors());
    }

    public function delete($id)
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }

        $service = $this->serviceModel->find($id);
        if (!$service) {
            return $this->response(false, 'Service not found');
        }

        $this->serviceModel->delete($id);
        return $this->response(true, 'Service deleted successfully');
    }
}
