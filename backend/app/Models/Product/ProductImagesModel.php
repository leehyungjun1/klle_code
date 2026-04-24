<?php

namespace App\Models\Product;

use CodeIgniter\Model;

class ProductImagesModel extends Model
{
    protected $table            = 'product_images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'product_id', 'image_type', 'path', 'sort_order',
    ];

    const TYPES = [
        'original', 'zoom', 'detail', 'thumb',
        'list', 'list_group', 'simple',
        'add_list1', 'add_list2', 'add1', 'add2',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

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

    public function saveImages(int $productId, array $images): void
    {
        foreach ($images as $type => $path) {
            if (!in_array($type, self::TYPES)) continue;

            $existing = $this->where('product_id', $productId)
                ->where('image_type', $type)
                ->first();

            if ($path === '' || $path === null) {
                // 빈 값이면 삭제
                if ($existing) $this->delete($existing['id']);
                continue;
            }

            if ($existing) {
                $this->update($existing['id'], ['path' => $path]);
            } else {
                $this->insert([
                    'product_id' => $productId,
                    'image_type' => $type,
                    'path'       => $path,
                    'sort_order' => array_search($type, self::TYPES),
                ]);
            }
        }
    }
}
