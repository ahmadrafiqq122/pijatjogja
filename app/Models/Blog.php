<?php

namespace App\Models;

use CodeIgniter\Model;

class Blog extends Model
{
    protected $table            = 'blogs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['category_id', 'title', 'slug', 'content', 'excerpt', 'author', 'featured_image', 'is_active', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'category_id'    => 'required|integer',
        'title'          => 'required|string|max_length[255]',
        'slug'           => 'required|string|max_length[255]|is_unique[blogs.slug,id,{id}]',
        'content'        => 'required|string',
        'author'         => 'required|string|max_length[255]',
        'is_active'      => 'in_list[0,1]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'              => 'integer',
        'category_id'     => 'integer',
        'is_active'       => 'boolean',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function getCategory()
    {
        return $this->belongsTo('BlogCategory', 'category_id', 'id');
    }

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('created_at', 'DESC');
    }

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->where('is_active', 1)->first();
    }

    public function getByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)->where('is_active', 1)->orderBy('created_at', 'DESC');
    }
}
