<?php

namespace App\Controllers\Frontend;

use CodeIgniter\Controller;
use App\Models\Banner;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Gallery;

class Home extends Controller
{
    public function index()
    {
        $bannerModel = new Banner();
        $serviceModel = new Service();
        $areaModel = new ServiceArea();
        $testimonialModel = new Testimonial();
        $faqModel = new Faq();
        $galleryModel = new Gallery();

        $data = [
            'banners' => $bannerModel->getActive()->findAll(),
            'featured_services' => $serviceModel->getActive()->limit(8)->findAll(),
            'areas' => $areaModel->getActive()->findAll(),
            'testimonials' => $testimonialModel->getActive()->limit(6)->findAll(),
            'faqs' => $faqModel->getByCategory()->limit(8)->findAll(),
            'gallery' => $galleryModel->getActive()->limit(12)->findAll(),
        ];

        return view('Frontend/Home_New', $data);
    }
}
