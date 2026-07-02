<?php

namespace App\Controllers\Admin;

use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Blog;
use App\Models\Testimonial;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!$this->isAuthenticated()) {
            return $this->redirectToLogin();
        }

        $servicesModel = new Service();
        $areasModel = new ServiceArea();
        $blogsModel = new Blog();
        $testimonialModel = new Testimonial();

        $data = [
            'total_services' => $servicesModel->countAll(),
            'active_services' => $servicesModel->where('is_active', 1)->countAllResults(),
            'total_areas' => $areasModel->countAll(),
            'total_blogs' => $blogsModel->countAll(),
            'recent_testimonials' => $testimonialModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
            'recent_blogs' => $blogsModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
        ];

        return $this->render('Dashboard', $data);
    }
}
