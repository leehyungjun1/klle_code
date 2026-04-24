<?php

namespace App\Controllers\Api\Admin\Products;

use App\Models\Product\ProductModel;
use App\Models\Product\ProductNamesModel;
use App\Models\Product\ProductImagesModel;
use App\Models\Product\ProductCategoriesModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController
{
    protected $productModel;
    protected $format    = 'json';

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // products 테이블 필드
    private array $productFields = [
        'name', 'code', 'name_type', 'keyword_auto', 'keyword',
        'tax_type', 'tax_rate', 'weight', 'volume',
        'stock_type', 'stock', 'qty_type', 'qty_min', 'qty_max',
        'sale_period', 'sale_start_at', 'sale_end_at',
        'price', 'cost_price', 'price_text', 'sale_price', 'supply_price',
        'commission_rate', 'commission_price',
        'img_auto_resize', 'description', 'status', 'delivery_group_id',
    ];

    // product_names 테이블 필드
    private array $nameFields = [
        'name_basic', 'name_main', 'name_list', 'name_detail', 'name_partner',
    ];

    /**
     * 목록
     * GET /api/admin/products
     */
    public function index(): ResponseInterface
    {
        return $this->respond([
            'status' => true,
            'data'   => $this->productModel->getList($this->request->getGet()),
        ]);
    }

    /**
     * 단건 조회
     * GET /api/admin/products/:id
     */
    public function show($id = null): ResponseInterface
    {
        log_message('debug', 'product id: ' . $id);

        $product = $this->productModel->getDetail((int)$id);
        if (!$product) return $this->failNotFound('상품을 찾을 수 없습니다.');

        $categories = (new ProductCategoriesModel())->getByProductId((int)$id);

        return $this->respond(['status' => true, 'data' => $product, 'categories' => $categories]);
    }

    public function create(): ResponseInterface
    {
        $json = $this->request->getJSON(true);

        if (empty($json['name'])) return $this->fail('상품명을 입력해주세요.');
        // 상품코드 비어있으면 자동 생성
        if (empty($json['code'])) {
            $json['code'] = $this->generateCode();
        }

        // 중복 체크
        if ($this->productModel->where('code', $json['code'])->countAllResults() > 0) {
            return $this->fail('이미 사용 중인 상품코드입니다.');
        }

        if (!empty($json['sale_price']) && !empty($json['commission_rate'])) {
            $json['commission_price'] = (int)round($json['sale_price'] * $json['commission_rate'] / 100);
        }

        if (!empty($json['keyword_auto']) && !empty($json['name_basic'])) {
            $existing = $json['keyword'] ?? '';
            $json['keyword'] = $existing ? $existing . ',' . $json['name_basic'] : $json['name_basic'];
        }

        $productFields = [
            'name', 'code', 'name_type', 'keyword_auto', 'keyword',
            'tax_type', 'tax_rate', 'weight', 'volume',
            'stock_type', 'stock', 'qty_type', 'qty_min', 'qty_max',
            'sale_period', 'sale_start_at', 'sale_end_at',
            'price', 'cost_price', 'price_text', 'sale_price', 'supply_price',
            'commission_rate', 'commission_price',
            'img_auto_resize', 'description', 'status', 'delivery_group_id', 'is_main', 'is_contents',
        ];

        $productData = array_intersect_key($json, array_flip($productFields));
        $this->productModel->insert($productData);
        $productId = $this->productModel->getInsertID();

        // 카테고리 저장
        if (!empty($json['categories'])) {
            (new ProductCategoriesModel())->saveCategories($productId, $json['categories']);
        }

        // 확장 상품명 저장
        if (($json['name_type'] ?? '') === 'extended') {
            $nameFields  = ['name_basic', 'name_main', 'name_list', 'name_detail', 'name_partner'];
            $nameData    = array_intersect_key($json, array_flip($nameFields));
            if (!empty(array_filter($nameData))) {
                (new ProductNamesModel())->saveNames($productId, $nameData);
            }
        }

        // 이미지 저장
        $imageTypes = ['original', 'zoom', 'detail', 'thumb', 'list', 'list_group', 'simple', 'add_list1', 'add_list2', 'add1', 'add2'];
        $images     = array_intersect_key($json, array_flip($imageTypes));
        if (!empty(array_filter($images))) {
            (new ProductImagesModel())->saveImages($productId, $images);
        }

        return $this->respondCreated([
            'status'  => true,
            'message' => '상품이 등록되었습니다.',
            'data'    => ['id' => $productId],
        ]);
    }

    public function update($id = null): ResponseInterface
    {
        $product = $this->productModel->find((int)$id);
        if (!$product) return $this->failNotFound('상품을 찾을 수 없습니다.');

        $json = $this->request->getJSON(true);
        if (empty($json['name'])) return $this->fail('상품명을 입력해주세요.');
        if (empty($json['code'])) $json['code'] = 'DEFAULT';

        if (!empty($json['sale_price']) && !empty($json['commission_rate'])) {
            $json['commission_price'] = (int)round($json['sale_price'] * $json['commission_rate'] / 100);
        }

        $productFields = [
            'name', 'code', 'name_type', 'keyword_auto', 'keyword',
            'tax_type', 'tax_rate', 'weight', 'volume',
            'stock_type', 'stock', 'qty_type', 'qty_min', 'qty_max',
            'sale_period', 'sale_start_at', 'sale_end_at',
            'price', 'cost_price', 'price_text', 'sale_price', 'supply_price',
            'commission_rate', 'commission_price',
            'img_auto_resize', 'description', 'status', 'delivery_group_id', 'is_main', 'is_contents',
        ];

        $productData = array_intersect_key($json, array_flip($productFields));
        $this->productModel->update((int)$id, $productData);

        if (isset($json['categories'])) {
            (new ProductCategoriesModel())->saveCategories((int)$id, $json['categories']);
        }

        if (($json['name_type'] ?? '') === 'extended') {
            $nameFields = ['name_basic', 'name_main', 'name_list', 'name_detail', 'name_partner'];
            $nameData   = array_intersect_key($json, array_flip($nameFields));
            (new ProductNamesModel())->saveNames((int)$id, $nameData);
        }

        $imageTypes = ['original', 'zoom', 'detail', 'thumb', 'list', 'list_group', 'simple', 'add_list1', 'add_list2', 'add1', 'add2'];
        $images     = array_intersect_key($json, array_flip($imageTypes));
        if (!empty(array_filter($images))) {
            (new ProductImagesModel())->saveImages((int)$id, $images);
        }

        return $this->respond(['status' => true, 'message' => '수정되었습니다.']);
    }

    public function delete($id = null): ResponseInterface
    {
        if (!$this->productModel->find((int)$id)) {
            return $this->failNotFound('상품을 찾을 수 없습니다.');
        }
        $this->productModel->delete((int)$id);
        return $this->respond(['status' => true, 'message' => '삭제되었습니다.']);
    }

    private function generateCode(): string
    {
        do {
            // P + 날짜 + 랜덤 4자리 예: P20260410A3F2
            $code = 'P' . date('Ymd') . strtoupper(substr(uniqid(), -4));
        } while ($this->productModel->where('code', $code)->countAllResults() > 0);

        return $code;
    }

}
