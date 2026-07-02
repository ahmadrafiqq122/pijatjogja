<?php

namespace App\Models;

use CodeIgniter\Model;

class Service extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'slug', 'description', 'benefits', 'duration', 'price', 'image', 'icon', 'display_order', 'is_active', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'name'           => 'required|string|max_length[255]',
        'slug'           => 'required|string|max_length[255]|is_unique[services.slug,id,{id}]',
        'price'          => 'required|numeric',
        'duration'       => 'required|integer',
        'is_active'      => 'in_list[0,1]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'              => 'integer',
        'price'           => 'float',
        'duration'        => 'integer',
        'display_order'   => 'integer',
        'is_active'       => 'boolean',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function getPricings()
    {
        return $this->hasMany('Pricing', 'service_id', 'id');
    }

    public function getTestimonials()
    {
        return $this->hasMany('Testimonial', 'service_id', 'id');
    }

    public function getActive()
    {
        return $this->where('is_active', 1);
    }
}
