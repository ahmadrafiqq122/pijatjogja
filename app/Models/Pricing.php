<?php

namespace App\Models;

use CodeIgniter\Model;

class Pricing extends Model
{
    protected $table            = 'pricing';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['service_id', 'package_name', 'duration', 'price', 'description', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'service_id'   => 'required|integer',
        'package_name' => 'required|string|max_length[255]',
        'price'        => 'required|numeric',
        'duration'     => 'required|integer',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'           => 'integer',
        'service_id'   => 'integer',
        'price'        => 'float',
        'duration'     => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function getService()
    {
        return $this->belongsTo('Service', 'service_id', 'id');
    }
}
