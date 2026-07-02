<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\ServiceArea;

class Areas extends Controller {
    public function index() { $areaModel = new ServiceArea(); return view('Frontend/Areas/List', ['areas' => $areaModel->getActive()->findAll()]); }
    public function show($slug) { $areaModel = new ServiceArea(); $area = $areaModel->getBySlug($slug); if (!$area) throw new \CodeIgniter\Exceptions\PageNotFoundException('Area not found'); return view('Frontend/Areas/Detail', ['area' => $area]); }
}
