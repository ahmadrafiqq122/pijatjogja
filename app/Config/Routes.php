<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Frontend Routes
$routes->group('', ['namespace' => 'App\Controllers\Frontend'], function($routes) {
    $routes->get('/', 'Home::index', ['as' => 'home']);
    
    // Services
    $routes->get('layanan/(:slug)', 'Services::show/$1', ['as' => 'service.show']);
    $routes->get('layanan', 'Services::index', ['as' => 'service.index']);
    
    // Areas
    $routes->get('area-layanan/(:slug)', 'Areas::show/$1', ['as' => 'area.show']);
    $routes->get('area-layanan', 'Areas::index', ['as' => 'area.index']);
    
    // Pages
    $routes->get('pricing', 'PricingPage::index', ['as' => 'pricing']);
    $routes->get('testimonials', 'Testimonials::index', ['as' => 'testimonials']);
    $routes->get('blog', 'Blogs::index', ['as' => 'blog.index']);
    $routes->get('blog/kategori/(:slug)', 'Blogs::category/$1', ['as' => 'blog.category']);
    $routes->get('blog/(:slug)', 'Blogs::show/$1', ['as' => 'blog.show']);
    $routes->get('faq', 'Faqs::index', ['as' => 'faq']);
    $routes->get('tentang', 'About::index', ['as' => 'about']);
    $routes->get('kontak', 'Contact::index', ['as' => 'contact']);
    $routes->post('kontak/kirim', 'Contact::index', ['as' => 'contact.send']);
});

// Admin Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    // Dashboard
    $routes->get('/', 'Dashboard::index', ['as' => 'admin.dashboard']);
    $routes->get('dashboard', 'Dashboard::index', ['as' => 'admin.dashboard.alt']);
    
    // Services CRUD
    $routes->resource('services', ['controller' => 'Services']);
    
    // Areas CRUD
    $routes->resource('areas', ['controller' => 'Areas']);
    
    // Pricing CRUD
    $routes->resource('pricing', ['controller' => 'Pricing']);
    
    // Blogs CRUD
    $routes->resource('blogs', ['controller' => 'Blogs']);
    
    // Blog Categories
    $routes->resource('categories', ['controller' => 'Categories']);
    
    // Testimonials
    $routes->resource('testimonials', ['controller' => 'Testimonials']);
    
    // FAQs
    $routes->resource('faqs', ['controller' => 'Faqs']);
    
    // Banners
    $routes->resource('banners', ['controller' => 'Banners']);
    
    // Gallery
    $routes->resource('gallery', ['controller' => 'Galleries']);
    
    // Settings
    $routes->resource('settings', ['controller' => 'Settings']);
    
    // SEO Pages
    $routes->resource('seo-pages', ['controller' => 'SeoPages']);
});

// 404 handler
$routes->set404Override();

