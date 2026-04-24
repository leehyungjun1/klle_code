<?php

namespace App\Controllers\Api\Admin\Board;

use App\Models\Board\BoardModel;
use App\Models\Board\DynamicBoardModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class PostController extends ResourceController
{
    protected $format = 'json';

    // 게시글 목록
    public function index($boardCode = null)
    {
        $boardModel = new BoardModel();
        $board      = $boardModel->findByCode($boardCode);

        if (!$board) {
            return $this->respond([
                'status'  => false,
                'message' => '게시판을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $postModel  = new DynamicBoardModel($boardCode);

        // 필터
        $keyword    = $this->request->getGet('keyword')     ?? '';
        $searchType = $this->request->getGet('search_type') ?? 'title';
        $isUse      = $this->request->getGet('is_use');
        $isMain     = $this->request->getGet('is_main');
        $isNotice   = $this->request->getGet('is_notice');
        $parentId   = $this->request->getGet('parent_id');
        $depth      = $this->request->getGet('depth');
        $page       = (int)($this->request->getGet('page')     ?? 1);
        $perPage    = (int)($this->request->getGet('per_page') ?? 20);

        $postModel->where('deleted_at', null);

        if ($board['skin_type'] === 'qna' && ($parentId === null || $parentId === '')) {
            $postModel->where('depth', 0);
        } else if ($parentId !== null && $parentId !== '') {
            $postModel->where('parent_id', $parentId);
            if ($depth !== null && $depth !== '') {
                $postModel->where('depth', $depth);
            }
        }


        if ($keyword) {
            $postModel->groupStart()->like($searchType, $keyword)->groupEnd();
        }
        if ($isUse !== null && $isUse !== '')     $postModel->where('is_use', $isUse);
        if ($isNotice !== null && $isNotice !== '') $postModel->where('is_notice', $isNotice);
        if ($isMain !== null && $isMain !== '')   $postModel->where('is_main', $isMain);

        $isAbout = $this->request->getGet('is_about');
        if ($isAbout !== null && $isAbout !== '') $postModel->where('is_about', $isAbout);

        $total = $postModel->countAllResults(false);
        $list  = $postModel->orderBy('is_notice', 'DESC')
            ->orderBy('group_id', 'DESC')
            ->orderBy('order_no', 'ASC')
            ->findAll($perPage, ($page - 1) * $perPage);

        $db      = \Config\Database::connect();
        $headers = $db->table('board_headers')
            ->where('board_id', $board['id'])
            ->get()
            ->getResultArray();

        $headerMap = [];
        foreach ($headers as $header) {
            $headerMap[$header['id']] = $header;
        }

        $list = array_map(function($post) use ($headerMap) {
            $post['header'] = isset($post['header_id']) && $post['header_id']
                ? ($headerMap[$post['header_id']] ?? null)
                : null;
            return $post;
        }, $list);

        return $this->respond([
            'status' => true,
            'data'   => [
                'board'     => $board,
                'list'      => $list,
                'total'     => $total,
                'page'      => $page,
                'perPage'  => $perPage,
                'lastPage' => ceil($total / $perPage),
            ],
        ]);
    }

    // 게시글 상세
    public function show($boardCode = null, $id = null)
    {
        $boardModel = new BoardModel();
        $board      = $boardModel->findByCode($boardCode);

        if (!$board) {
            return $this->respond([
                'status'  => false,
                'message' => '게시판을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $postModel = new DynamicBoardModel($boardCode);
        $post      = $postModel->find($id);

        if (!$post) {
            return $this->respond([
                'status'  => false,
                'message' => '게시글을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $db = \Config\Database::connect();

        // 머리말
        if (!empty($post['header_id'])) {
            $post['header'] = $db->table('board_headers')
                ->where('id', $post['header_id'])
                ->get()->getRowArray();
        }

        // 파일
        $post['files'] = $db->table('board_files')
            ->where('post_id', $id)
            ->orderBy('order_no', 'ASC')
            ->get()->getResultArray();

        // 교육과정명 (reception, review)
        if (!empty($post['course_id'])) {
            $cat = $db->table('product_categories')
                ->where('id', $post['course_id'])
                ->get()->getRowArray();
            $post['course_name'] = $cat['name'] ?? '';
        }

        return $this->respond([
            'status' => true,
            'data'   => [
                'board' => $board,
                'post'  => $post,
            ],
        ]);
    }

    // 게시글 등록
    public function store($boardCode = null)
    {
        $boardModel = new BoardModel();
        $board      = $boardModel->findByCode($boardCode);

        if (!$board) {
            return $this->respond([
                'status'  => false,
                'message' => '게시판을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $json = $this->request->getJSON(true);

        $rules = [
            'title'   => 'required',
            'content' => 'required',
        ];

        if (!$this->validate($rules, $json)) {
            return $this->respond([
                'status'  => false,
                'message' => $this->validator->getErrors(),
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        $postModel = new DynamicBoardModel($boardCode);
        $db        = \Config\Database::connect();

        $decoded = \App\Libraries\JwtHelper::decodeToken(
            str_replace('Bearer ', '', $this->request->getHeaderLine('Authorization'))
        );

        $parentId = $json['parent_id'] ?? null;

        if ($parentId) {
            // ===== 답글 =====
            $parent  = $postModel->find($parentId);

            if (!$parent) {
                return $this->respond([
                    'status'  => false,
                    'message' => '원글을 찾을 수 없습니다.',
                ], ResponseInterface::HTTP_NOT_FOUND);
            }

            $groupId = $parent['group_id'];
            $depth   = $parent['depth'] + 1;

            // ✅ 같은 parent_id 자식 중 마지막 order_no 찾기
            $lastChild = $db->table("board_{$boardCode}")
                ->where('group_id', $groupId)
                ->where('parent_id', $parentId)
                ->where('deleted_at IS NULL', null, false)
                ->orderBy('order_no', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($lastChild) {
                // 마지막 자식의 하위 트리 끝 order_no 찾기
                $lastOrderNo = $db->table("board_{$boardCode}")
                    ->where('group_id', $groupId)
                    ->where('order_no >=', $lastChild['order_no'])
                    ->where('deleted_at IS NULL', null, false)
                    ->orderBy('order_no', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray()['order_no'] ?? $lastChild['order_no'];
            } else {
                // 자식 없으면 parent order_no 기준
                $lastOrderNo = $parent['order_no'];
            }

            $newOrderNo = $lastOrderNo + 1;

            // 새 답글 위치 이후 order_no 모두 +1
            $db->query(
                "UPDATE board_{$boardCode} SET order_no = order_no + 1 WHERE group_id = ? AND order_no >= ?",
                [$groupId, $newOrderNo]
            );

            $postId = $postModel->insert([
                'board_id'    => $board['id'],
                'group_id'    => $groupId,
                'parent_id'   => $parentId,
                'depth'       => $depth,
                'order_no'    => $newOrderNo,
                'writer_type' => 'admin',
                'writer_id'   => $decoded?->id ?? null,
                'writer'      => $decoded?->name ?? '관리자',
                'title'       => $json['title'],
                'content'     => $json['content'],
                'header_id'   => $json['header_id'] ?? null,
                'is_notice'   => 0,
                'is_secret'   => $json['is_secret'] ?? 0,
                'is_main'     => 0,
                'is_use'      => $json['is_use']     ?? 1,
                'status'      => 'normal',
                'thumbnail'   => null,
                'ip'          => $this->request->getIPAddress(),
            ], true);

            // 원글 comment_count 증가
            $db->query(
                "UPDATE board_{$boardCode} SET comment_count = comment_count + 1 WHERE id = ?",
                [$groupId]
            );

        } else {
            // ===== 원글 =====
            $insertData = [
                'board_id'    => $board['id'],
                'writer_type' => 'admin',
                'writer_id'   => $decoded?->id ?? null,
                'writer'      => $decoded?->name ?? '관리자',
                'title'       => $json['title'],
                'content'     => $json['content'],
                'is_notice'   => $json['is_notice']      ?? 0,
                'is_secret'   => $json['is_secret']      ?? 0,
                'is_main'     => $json['is_main']        ?? 0,
                'is_use'      => $json['is_use']         ?? 1,
                'status'      => $json['status']         ?? 'normal',
                'category_id' => $json['category_id']    ?? null,
                'thumbnail'   => $json['thumbnail']      ?? null,
                'event_start_at' => $json['event_start_at'] ?? null,
                'event_end_at'   => $json['event_end_at']   ?? null,
                'ip'          => $this->request->getIPAddress(),
            ];
            if (in_array($boardCode, ['reception', 'review'])) {
                $insertData['course_id'] = $json['course_id'] ?? null;
            }
            if ($boardCode === 'review') {
                $insertData['writer']   = $json['writer_name'] ?? ($decoded?->name ?? '관리자');
                $insertData['rating']   = $json['rating'] ?? 5;
                $insertData['admin_id'] = $json['admin_id'] ?? null;
                $insertData['is_about'] = $json['is_about'] ?? 0;
            }
            $postId = $postModel->insert($insertData, true);

            // group_id = 자신의 id, order_no = 0
            $postModel->update($postId, [
                'group_id' => $postId,
                'order_no' => 0,
                'depth'    => 0,
            ]);
        }

        // ===== 파일 저장 =====
        $db    = $db ?? \Config\Database::connect();
        $files = $json['files'] ?? [];
        if (!empty($files) && $postId) {
            foreach ($files as $index => $file) {
                $db->table('board_files')->insert([
                    'board_id'      => $board['id'],
                    'post_id'       => $postId,
                    'original_name' => $file['original_name'] ?? '',
                    'saved_name'    => $file['saved_name']    ?? '',
                    'file_path'     => $file['file_path']     ?? '',
                    'file_size'     => $file['file_size']     ?? 0,
                    'file_type'     => $file['file_type']     ?? '',
                    'order_no'      => $index,
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return $this->respond([
            'status'  => true,
            'message' => '등록되었습니다.',
            'id'      => $postId,
        ], ResponseInterface::HTTP_CREATED);
    }

    // 게시글 수정
    public function update($boardCode = null, $id = null)
    {
        $boardModel = new BoardModel();
        $board      = $boardModel->findByCode($boardCode);

        if (!$board) {
            return $this->respond([
                'status'  => false,
                'message' => '게시판을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $postModel = new DynamicBoardModel($boardCode);
        $post      = $postModel->find($id);

        if (!$post) {
            return $this->respond([
                'status'  => false,
                'message' => '게시글을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $json = $this->request->getJSON(true);

        $updateData = [
            'title'       => $json['title']       ?? $post['title'],
            'content'     => $json['content']     ?? $post['content'],
            'header_id'   => $json['header_id']   ?? null,
            'is_notice'   => $json['is_notice']   ?? $post['is_notice'],
            'is_secret'   => $json['is_secret']   ?? $post['is_secret'],
            'is_main'     => $json['is_main']     ?? $post['is_main'],
            'is_use'      => $json['is_use']      ?? $post['is_use'],
            'status'      => $json['status']      ?? $post['status'],
            'category_id' => $json['category_id'] ?? $post['category_id'],
            'thumbnail'      => $json['thumbnail']      ?? $post['thumbnail'],
            'event_start_at' => $json['event_start_at'] ?? $post['event_start_at'],
            'event_end_at'   => $json['event_end_at']   ?? $post['event_end_at'],
        ];
        if (in_array($boardCode, ['reception', 'review'])) {
            $updateData['course_id'] = $json['course_id'] ?? $post['course_id'];
        }
        if ($boardCode === 'review') {
            $updateData['writer']   = $json['writer_name'] ?? $post['writer'];
            $updateData['rating']   = $json['rating']      ?? $post['rating'];
            $updateData['admin_id'] = $json['admin_id']    ?? $post['admin_id'];
            $updateData['is_about'] = $json['is_about']    ?? $post['is_about'];
        }

        $db = \Config\Database::connect();
        $postModel->update($id, $updateData);

        // ===== 파일 저장 (새 파일만) =====
        $files = $json['files'] ?? [];
        if (!empty($files)) {
            $existingCount = $db->table('board_files')->where('post_id', $id)->countAllResults();
            foreach ($files as $index => $file) {
                if (!isset($file['id'])) {
                    $db->table('board_files')->insert([
                        'board_id'      => $board['id'],
                        'post_id'       => $id,
                        'original_name' => $file['original_name'] ?? '',
                        'saved_name'    => $file['saved_name']    ?? '',
                        'file_path'     => $file['file_path']     ?? '',
                        'file_size'     => $file['file_size']     ?? 0,
                        'file_type'     => $file['file_type']     ?? '',
                        'order_no'      => $existingCount + $index,
                        'created_at'    => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        return $this->respond([
            'status'  => true,
            'message' => '수정되었습니다.',
        ]);
    }

    // 게시글 삭제
    public function delete($boardCode = null, $id = null)
    {
        $boardModel = new BoardModel();
        $board      = $boardModel->findByCode($boardCode);

        if (!$board) {
            return $this->respond([
                'status'  => false,
                'message' => '게시판을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $postModel = new DynamicBoardModel($boardCode);
        $post      = $postModel->find($id);

        if (!$post) {
            return $this->respond([
                'status'  => false,
                'message' => '게시글을 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $postModel->delete($id);

        return $this->respond([
            'status'  => true,
            'message' => '삭제되었습니다.',
        ]);
    }
}