<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\Testimonial;

class Testimonials extends Controller {
    public function index() { $testimonialModel = new Testimonial(); return view('Frontend/Testimonials', ['testimonials' => $testimonialModel->getActive()->findAll()]); }
}
