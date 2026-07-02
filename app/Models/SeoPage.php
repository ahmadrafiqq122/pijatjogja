<?php

namespace App\Models;

use CodeIgniter\Model;

class SeoPage extends Model
{
    protected $table            = 'seo_pages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['page_slug', 'meta_title', 'meta_description', 'keywords', 'canonical_url', 'schema_markup', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'page_slug'         => 'required|string|max_length[255]|is_unique[seo_pages.page_slug,id,{id}]',
        'meta_title'        => 'required|string|max_length[255]',
        'meta_description'  => 'required|string',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'         => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getBySlug($slug)
    {
        return $this->where('page_slug', $slug)->first();
    }
}
