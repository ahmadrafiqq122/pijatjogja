<?php

namespace App\Models;

use CodeIgniter\Model;

class Testimonial extends Model
{
    protected $table            = 'testimonials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'rating', 'review', 'service_id', 'image', 'is_active', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'name'    => 'required|string|max_length[255]',
        'rating'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'review'  => 'required|string',
        'is_active' => 'in_list[0,1]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'           => 'integer',
        'service_id'   => 'integer',
        'rating'       => 'integer',
        'is_active'    => 'boolean',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function getService()
    {
        return $this->belongsTo('Service', 'service_id', 'id');
    }

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('rating', 'DESC');
    }

    public function getByService($serviceId)
    {
        return $this->where('service_id', $serviceId)->where('is_active', 1);
    }
}
