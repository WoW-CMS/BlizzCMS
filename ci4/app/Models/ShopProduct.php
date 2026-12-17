<?php

namespace App\Models;

use CodeIgniter\Model;

class ShopProduct extends Model
{
    protected $table = 'shop_products';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = ['name', 'description', 'item_entry', 'dp_price', 'vp_price', 'image', 'enabled'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function activeCatalog(): array
    {
        return $this->where('enabled', 1)->orderBy('id', 'DESC')->findAll();
    }
}
