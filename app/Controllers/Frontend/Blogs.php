<?php namespace App\Controllers\Frontend; use CodeIgniter\Controller; use App\Models\Blog; use App\Models\BlogCategory;

class Blogs extends Controller {
    public function index() { $blogModel = new Blog(); $categoryModel = new BlogCategory(); return view('Frontend/Blog/List', ['blogs' => $blogModel->getActive()->findAll(), 'categories' => $categoryModel->findAll()]); }
    public function show($slug) { $blogModel = new Blog(); $blog = $blogModel->getBySlug($slug); if (!$blog) throw new \CodeIgniter\Exceptions\PageNotFoundException('Blog not found'); return view('Frontend/Blog/Detail', ['blog' => $blog]); }
    public function category($categorySlug) { $categoryModel = new BlogCategory(); $blogModel = new Blog(); $category = $categoryModel->getBySlug($categorySlug); if (!$category) throw new \CodeIgniter\Exceptions\PageNotFoundException('Category not found'); return view('Frontend/Blog/List', ['blogs' => $blogModel->getByCategory($category['id'])->findAll(), 'categories' => $categoryModel->findAll(), 'current_category' => $category]); }
}
