<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\Faq;

class Faqs extends Controller {
    public function index() { $faqModel = new Faq(); return view('Frontend/Faq', ['faqs' => $faqModel->getByCategory()->findAll(), 'categories' => $faqModel->getCategories()]); }
}
