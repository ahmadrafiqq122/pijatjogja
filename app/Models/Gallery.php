<?php

namespace App\Models;

use CodeIgniter\Model;

class Gallery extends Model
{
    protected $table            = 'gallery';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'image', 'display_order', 'is_active', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'title'   => 'required|string|max_length[255]',
        'image'   => 'required|string',
        'is_active' => 'in_list[0,1]',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'              => 'integer',
        'display_order'   => 'integer',
        'is_active'       => 'boolean',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('display_order', 'ASC');
    }
}
