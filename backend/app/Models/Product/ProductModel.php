<?php

namespace App\Models\Product;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'category_id1', 'category_id2', 'category_id3', 'category_id4',
        'name', 'code', 'name_type', 'keyword_auto', 'keyword',
        'tax_type', 'tax_rate', 'weight', 'volume',
        'stock_type', 'stock', 'qty_type', 'qty_min', 'qty_max',
        'sale_period', 'sale_start_at', 'sale_end_at',
        'price', 'cost_price', 'price_text', 'sale_price', 'supply_price',
        'commission_rate', 'commission_price',
        'img_auto_resize', 'description', 'status',
        'delivery_group_id', 'sort_order', 'is_main', 'is_contents',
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

    public function getList(array $params): array
    {
        $perPage = (int)($params['per_page'] ?? 20);
        $page    = (int)($params['page']     ?? 1);
        $offset  = ($page - 1) * $perPage;

        $builder = $this->db->table('products p')
            ->select('p.*, pi_thumb.path as thumb_path, pi_orig.path as original_path, pc.category_id1, c1.name as cat1_name')
            ->join('product_images pi_thumb', "pi_thumb.product_id = p.id AND pi_thumb.image_type = 'thumb'",    'left')
            ->join('product_images pi_orig',  "pi_orig.product_id  = p.id AND pi_orig.image_type  = 'original'", 'left')
            ->join('product_categories pc', 'pc.product_id = p.id AND pc.sort_order = 1',       'left')
            ->join('categories c1',         'c1.id = pc.category_id1',                          'left')
            ->where('p.deleted_at IS NULL');

        if (!empty($params['keyword'])) {
            $builder->groupStart()
                ->like('p.name', $params['keyword'])
                ->orLike('p.code', $params['keyword'])
                ->groupEnd();
        }

        if (!empty($params['status'])) {
            $builder->where('p.status', $params['status']);
        }

        if (isset($params['is_contents']) && $params['is_contents'] !== '') {
            $builder->where('p.is_contents', (int)$params['is_contents']);
        }

        // 카테고리 필터 - product_categories 테이블 기준
        if (!empty($params['category_id1'])) {
            $builder->where('pc.category_id1', $params['category_id1']);
        }

        $total = $builder->countAllResults(false);
        $list  = $builder->orderBy('p.id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        return [
            'list'     => $list,
            'total'    => $total,
            'lastPage' => (int)ceil($total / $perPage),
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public function getDetail(int $id): ?array
    {
        $product = $this->find($id);
        if (!$product) return null;

        // 확장 상품명
        $product['names'] = (new ProductNamesModel())
            ->where('product_id', $id)
            ->first() ?? [];

        // 이미지 - image_type별로 정리
        $images  = (new ProductImagesModel())
            ->where('product_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $product['images'] = [];
        foreach ($images as $img) {
            $product['images'][$img['image_type']] = $img['path'];
        }

        return $product;
    }
}
