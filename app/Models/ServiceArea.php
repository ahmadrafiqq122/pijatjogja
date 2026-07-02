<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceArea extends Model
{
    protected $table            = 'service_areas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'slug', 'description', 'image', 'seo_title', 'seo_description', 'is_active', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'name'   => 'required|string|max_length[255]',
        'slug'   => 'required|string|max_length[255]|is_unique[service_areas.slug,id,{id}]',
        'is_active' => 'in_list[0,1]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'              => 'integer',
        'is_active'       => 'boolean',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function getActive()
    {
        return $this->where('is_active', 1);
    }

    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }
}
