<?php
namespace App\Models;
use CodeIgniter\Model;
class NewsModel extends Model
{
    protected $table = 'news';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = [];
    protected $useTimestamps = false;
    public function latest(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll(max(1, min($limit, 50)));
    }
}
