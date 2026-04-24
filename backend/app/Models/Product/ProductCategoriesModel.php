<?php

namespace App\Models\Product;

use CodeIgniter\Model;

class ProductCategoriesModel extends Model
{
    protected $table            = 'product_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'product_id',
        'category_id1', 'category_id2', 'category_id3', 'category_id4',
        'sort_order',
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

    /**
     * 상품 카테고리 저장 (전체 교체)
     * $categories = [{ id1, id2, id3, id4 }, ...]
     */
    public function saveCategories(int $productId, array $categories): void
    {
        // 기존 삭제
        $this->where('product_id', $productId)->delete();

        // 새로 insert
        foreach ($categories as $index => $cat) {
            $this->insert([
                'product_id'   => $productId,
                'category_id1' => $cat['id1'] ?: null,
                'category_id2' => $cat['id2'] ?: null,
                'category_id3' => $cat['id3'] ?: null,
                'category_id4' => $cat['id4'] ?: null,
                'sort_order'   => $index + 1,
            ]);
        }
    }

    /**
     * 상품 카테고리 목록 조회
     */
    public function getByProductId(int $productId): array
    {
        return $this->db->table('product_categories pc')
            ->select('pc.*, c1.name as name1, c2.name as name2, c3.name as name3, c4.name as name4')
            ->join('categories c1', 'c1.id = pc.category_id1', 'left')
            ->join('categories c2', 'c2.id = pc.category_id2', 'left')
            ->join('categories c3', 'c3.id = pc.category_id3', 'left')
            ->join('categories c4', 'c4.id = pc.category_id4', 'left')
            ->where('pc.product_id', $productId)
            ->orderBy('pc.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }
}
