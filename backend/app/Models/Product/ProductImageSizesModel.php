<?php

namespace App\Models\Product;

use CodeIgniter\Model;

class ProductImageSizesModel extends Model
{
    protected $table            = 'product_image_sizes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'image_type', 'label', 'width', 'height', 'is_active', 'sort_order',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getActive(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }

    public function getByType(string $imageType): ?array
    {
        return $this->where('image_type', $imageType)->first();
    }

    public function getSizeMap(): array
    {
        $rows = $this->where('is_active', 1)->findAll();
        $map  = [];
        foreach ($rows as $row) {
            $map[$row['image_type']] = [
                'width'  => (int)$row['width'],
                'height' => (int)$row['height'],
            ];
        }
        return $map;
    }
}
