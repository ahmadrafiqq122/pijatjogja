<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\Pricing as PricingModel; use App\Models\Service;

class PricingPage extends Controller {
    public function index() { $pricingModel = new PricingModel(); $serviceModel = new Service(); return view('Frontend/Pricing', ['services' => $serviceModel->getActive()->findAll(), 'pricings' => $pricingModel->findAll()]); }
}
