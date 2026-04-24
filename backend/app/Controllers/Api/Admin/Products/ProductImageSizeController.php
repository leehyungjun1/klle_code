<?php

namespace App\Controllers\Api\Admin\Products;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductImageSizeController extends ResourceController
{
    protected $modelName = 'App\Models\Product\ProductImageSizesModel';
    protected $format    = 'json';

    // __construct 제거 ← 여기가 핵심

    public function index(): ResponseInterface
    {
        return $this->respond([
            'status' => true,
            'data'   => $this->model->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function updateAll(): ResponseInterface
    {
        $json = $this->request->getJSON(true);

        if (empty($json) || !is_array($json)) {
            return $this->fail('잘못된 요청입니다.');
        }

        $allowedFields = ['label', 'width', 'height', 'is_active', 'sort_order'];

        foreach ($json as $item) {
            if (empty($item['id'])) continue;

            $data = array_intersect_key($item, array_flip($allowedFields));
            if (empty($data)) continue;

            $this->model->update((int)$item['id'], $data);
        }

        return $this->respond([
            'status'  => true,
            'message' => '이미지 사이즈 설정이 저장되었습니다.',
        ]);
    }
}