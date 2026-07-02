<?php

namespace App\Models;

use CodeIgniter\Model;

class Faq extends Model
{
    protected $table            = 'faqs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['question', 'answer', 'category', 'display_order', 'created_at', 'updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public array $validate = [
        'question' => 'required|string|max_length[500]',
        'answer'   => 'required|string',
    ];

    protected $dates   = ['created_at', 'updated_at'];
    protected array $casts   = [
        'id'              => 'integer',
        'display_order'   => 'integer',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    public function getByCategory($category = null)
    {
        if ($category) {
            return $this->where('category', $category)->orderBy('display_order', 'ASC');
        }
        return $this->orderBy('display_order', 'ASC');
    }

    public function getCategories()
    {
        return $this->select('category')->distinct()->where('category IS NOT NULL')->get()->getResultArray();
    }
}
