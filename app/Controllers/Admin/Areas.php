<?php

namespace App\Controllers\Admin;

use App\Models\ServiceArea;

class Areas extends BaseController
{
    protected $areaModel;

    public function __construct()
    {
        parent::__construct();
        $this->areaModel = new ServiceArea();
    }

    public function index()
    {
        if (!$this->isAuthenticated()) return $this->redirectToLogin();
        return $this->render('Areas/List', ['areas' => $this->areaModel->findAll()]);
    }

    public function create()
    {
        if (!$this->isAuthenticated()) return $this->redirectToLogin();
        if ($this->request->getMethod() === 'post') return $this->store();
        return $this->render('Areas/Form');
    }

    public function edit($id)
    {
        if (!$this->isAuthenticated()) return $this->redirectToLogin();
        $area = $this->areaModel->find($id);
        if (!$area) return redirect()->back()->with('error', 'Area not found');
        if ($this->request->getMethod() === 'post') return $this->update($id);
        return $this->render('Areas/Form', ['area' => $area]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        if ($this->areaModel->validate($data)) {
            $this->areaModel->save($data);
            return redirect()->to('/admin/areas')->with('success', 'Area created successfully');
        }
        return redirect()->back()->withInput()->with('errors', $this->areaModel->errors());
    }

    public function update($id)
    {
        $data = $this->request->getPost();
        $data['id'] = $id;
        if ($this->areaModel->validate($data)) {
            $this->areaModel->save($data);
            return redirect()->to('/admin/areas')->with('success', 'Area updated successfully');
        }
        return redirect()->back()->withInput()->with('errors', $this->areaModel->errors());
    }

    public function delete($id)
    {
        if (!$this->isAuthenticated()) return $this->redirectToLogin();
        $this->areaModel->delete($id);
        return $this->response(true, 'Area deleted successfully');
    }
}
