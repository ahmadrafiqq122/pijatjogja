<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    protected $session;
    protected $auth;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    protected function isAuthenticated()
    {
        return $this->session->has('user_id') && $this->session->get('role') === 'admin';
    }

    protected function redirectToLogin()
    {
        return redirect()->to('/admin/login')->with('error', 'Please login first');
    }

    protected function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }
    }

    protected function render($view, $data = [])
    {
        $data['user'] = [
            'id'   => $this->session->get('user_id'),
            'name' => $this->session->get('user_name'),
        ];
        return view("Admin/$view", $data);
    }

    protected function response($success = true, $message = '', $data = [])
    {
        return $this->response->setJSON([
            'success' => $success,
            'message' => $message,
            'data'    => $data,
        ]);
    }
}
