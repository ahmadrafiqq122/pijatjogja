<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\Service;

class Services extends Controller {
    public function index() { $serviceModel = new Service(); return view('Frontend/Services/List', ['services' => $serviceModel->getActive()->findAll()]); }
    public function show($slug) { $serviceModel = new Service(); $service = $serviceModel->where('slug', $slug)->first(); if (!$service) throw new \CodeIgniter\Exceptions\PageNotFoundException('Service not found'); return view('Frontend/Services/Detail', ['service' => $service]); }
}
