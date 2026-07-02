<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogCategory extends Model
{
    protected $table            = 'blog_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'slug', 'description', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'name' => 'required|string|max_length[255]',
        'slug' => 'required|string|max_length[255]|is_unique[blog_categories.slug,id,{id}]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'         => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getBlogs()
    {
        return $this->hasMany('Blog', 'category_id', 'id');
    }

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
