<?php

namespace App\Controllers\Api\Admin\Managers;

use App\Models\Admin\AdminModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class AdminController extends ResourceController
{
    protected $format = 'json';

    // 관리자 목록
    public function index()
    {
        $adminModel = new AdminModel();

        // 필터 파라미터
        $keyword    = $this->request->getGet('keyword');
        $searchType = $this->request->getGet('search_type') ?? 'name';
        $isActive   = $this->request->getGet('is_active');
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');
        $dateType  = $this->request->getGet('date_type') ?? 'created_at';
        $adminLevel = $this->request->getGet('admin_level');
        $empType    = $this->request->getGet('emp_type');
        $page       = (int)($this->request->getGet('page') ?? 1);
        $perPage    = (int)($this->request->getGet('per_page') ?? 20);

        $adminModel->where('deleted_at', null);

        $allowed = ['created_at', 'last_login_at'];
        if (!in_array($dateType, $allowed)) {
            $dateType = 'created_at';
        }

        // 키워드 검색
        if ($keyword) {
            $adminModel->groupStart()->like($searchType, $keyword)->groupEnd();
        }

        // 필터
        if ($startDate && $endDate) {
            $adminModel->where("$dateType >=", $startDate . ' 00:00:00')
                ->where("$dateType <=", $endDate . ' 23:59:59');
        } else if ($startDate && !$endDate) {
            $adminModel->where("$dateType >=", $startDate . ' 00:00:00');
        } else if (!$startDate && $endDate) {
            $adminModel->where("$dateType <=", $endDate . ' 23:59:59');
        }

        if ($isActive)   $adminModel->where('is_active', $isActive);
        if ($adminLevel) $adminModel->where('admin_level', $adminLevel);
        if ($empType)    $adminModel->where('emp_type', $empType);

        // 전체 수
        $total = $adminModel->countAllResults(false);

        // 목록
        $list = $adminModel->select('id, admin_id, name, nickname, mobile, email, admin_level, is_active, emp_type, last_login_at, created_at')
            ->orderBy('id', 'DESC')
            ->findAll($perPage, ($page - 1) * $perPage);

        $list = array_map(function($admin) {
            if (!empty($admin['mobile'])) {
                try {
                    $decrypted = \App\Libraries\CryptoHelper::decrypt($admin['mobile']);
                    if ($decrypted) $admin['mobile'] = $decrypted;
                } catch (\Throwable $e) {}
            }
            if (!empty($admin['email'])) {
                try {
                    $decrypted = \App\Libraries\CryptoHelper::decrypt($admin['email']);
                    if ($decrypted) $admin['email'] = $decrypted;
                } catch (\Throwable $e) {}
            }
            return $admin;
        }, $list);

        return $this->respond([
            'status' => true,
            'data'   => [
                'list'      => $list,
                'total'     => $total,
                'page'      => $page,
                'per_page'  => $perPage,
                'last_page' => ceil($total / $perPage),
            ],
        ]);
    }

    // 관리자 승인/상태 변경
    public function updateStatus($id)
    {
        $adminModel = new AdminModel();
        $json       = $this->request->getJSON(true);

        $adminModel->update($id, [
            'is_active' => $json['is_active'],
        ]);

        return $this->respond([
            'status'  => true,
            'message' => '상태가 변경되었습니다.',
        ]);
    }

    // 관리자 삭제 (소프트)
    public function delete($id = null)
    {
        $adminModel = new AdminModel();

        $admin = $adminModel->find($id);
        if (!$admin) {
            return $this->respond([
                'status'  => false,
                'message' => '관리자를 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $adminModel->delete($id);

        return $this->respond([
            'status'  => true,
            'message' => '삭제되었습니다.',
        ]);
    }

    // 관리자 상세 조회
    public function show($id = null)
    {
        $adminModel = new AdminModel();
        $admin      = $adminModel->find($id);

        if (!$admin) {
            return $this->respond([
                'status'  => false,
                'message' => '관리자를 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $db      = \Config\Database::connect();
        $courses = $db->table('admin_courses')
            ->where('admin_id', $id)
            ->get()
            ->getResultArray();

        $admin['courses'] = array_column($courses, 'course_code');

        if (!empty($admin['mobile'])) {
            try {
                $decrypted = \App\Libraries\CryptoHelper::decrypt($admin['mobile']);
                if ($decrypted) $admin['mobile'] = $decrypted;
            } catch (\Throwable $e) {}
        }
        if (!empty($admin['email'])) {
            try {
                $decrypted = \App\Libraries\CryptoHelper::decrypt($admin['email']);
                if ($decrypted) $admin['email'] = $decrypted;
            } catch (\Throwable $e) {}
        }

        return $this->respond([
            'status' => true,
            'data'   => $admin,
        ]);
    }

    public function store($id = null)
    {
        $adminModel = new AdminModel();

        // ===== 수정 =====
        if ($id) {
            $json  = $this->request->getJSON(true);
            $admin = $adminModel->find($id);
            if (!$admin) {
                return $this->respond([
                    'status'  => false,
                    'message' => '관리자를 찾을 수 없습니다.',
                ], ResponseInterface::HTTP_NOT_FOUND);
            }

            $updateData = [
                'name'        => $json['name']        ?? $admin['name'],
                'nickname'    => $json['nickname']    ?? $admin['nickname'],
                'postcode'    => $json['postcode']    ?? $admin['postcode'],
                'address1'    => $json['address1']    ?? $admin['address1'],
                'address2'    => $json['address2']    ?? $admin['address2'],
                'emp_type'    => $json['emp_type']    ?? $admin['emp_type'],
                'department'  => $json['department']  ?? $admin['department'],
                'position'    => $json['position']    ?? $admin['position'],
                'job_title'   => $json['job_title']   ?? $admin['job_title'],
                'phone'       => $json['phone']       ?? $admin['phone'],
                'phone_ext'   => $json['phone_ext']   ?? $admin['phone_ext'],
                'admin_level' => $json['admin_level'] ?? $admin['admin_level'],
                'is_active'   => $json['is_active']   ?? $admin['is_active'],
                'is_main'     => $json['is_main']     ?? $admin['is_main'],
                'is_contents' => $json['is_contents'] ?? $admin['is_contents'],
                'introduce'   => $json['introduce']   ?? $admin['introduce'],
            ];

            // 프로필 이미지
            $file = $this->request->getFile('profile_img');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // 기존 이미지 삭제
                if (!empty($admin['profile_img'])) {
                    $oldPath = ROOTPATH . 'public/' . $admin['profile_img'];
                    if (file_exists($oldPath)) unlink($oldPath);
                }
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/admins', $newName);
                $updateData['profile_img'] = 'uploads/admins/' . $newName;
            }

            if (!empty($json['mobile']))   $updateData['mobile']   = $json['mobile'];
            if (!empty($json['email']))    $updateData['email']    = $json['email'];
            if (!empty($json['password'])) $updateData['password'] = password_hash($json['password'], PASSWORD_BCRYPT);

            $adminModel->update($id, $updateData);

            // 담당 교육과정 수정
            $courses = $json['courses'] ?? [];
            $db = \Config\Database::connect();
            $db->table('admin_courses')->where('admin_id', $id)->delete();
            foreach ($courses as $code) {
                $db->table('admin_courses')->insert([
                    'admin_id'    => $id,
                    'course_code' => $code,
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            }

            return $this->respond([
                'status'  => true,
                'message' => '수정되었습니다.',
            ]);
        }

        // ===== 등록 =====
        $data = [
            'admin_id'    => $this->request->getPost('admin_id'),
            'password'    => $this->request->getPost('password'),
            'name'        => $this->request->getPost('name'),
            'mobile'      => $this->request->getPost('mobile'),
            'email'       => $this->request->getPost('email') ?? '',
        ];

        $rules = [
            'admin_id' => 'required|min_length[4]|is_unique[admins.admin_id]',
            'password' => 'required|min_length[6]',
            'name'     => 'required|min_length[2]',
            'mobile'   => 'required',
            'email'    => 'required|valid_email',
        ];

        log_message('debug', 'email value: ' . var_export($this->request->getPost('email'), true));
        log_message('debug', 'all post: ' . var_export($this->request->getPost(), true));


        if (!$this->validate($rules, $data)) {
            return $this->respond([
                'status'  => false,
                'message' => $this->validator->getErrors(),
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        if ($adminModel->findByEmailHash($data['email'])) {
            return $this->respond([
                'status'  => false,
                'message' => ['email' => '이미 사용중인 이메일입니다.'],
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        if ($adminModel->findByMobileHash($data['mobile'])) {
            return $this->respond([
                'status'  => false,
                'message' => ['mobile' => '이미 사용중인 연락처입니다.'],
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // 프로필 이미지 처리
        $profileImgPath = null;
        $file = $this->request->getFile('profile_img');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadPath = ROOTPATH . 'public/uploads/admins';
            if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);
            $newName = $file->getRandomName();
            $file->move($uploadPath, $newName);
            $profileImgPath = 'uploads/admins/' . $newName;
        }

        $insertId = $adminModel->insert([
            'admin_id'    => $data['admin_id'],
            'password'    => password_hash($data['password'], PASSWORD_BCRYPT),
            'name'        => $data['name'],
            'nickname'    => $this->request->getPost('nickname')    ?? null,
            'mobile'      => $data['mobile'],
            'email'       => $data['email'],
            'postcode'    => $this->request->getPost('postcode')    ?? null,
            'address1'    => $this->request->getPost('address1')    ?? null,
            'address2'    => $this->request->getPost('address2')    ?? null,
            'emp_type'    => $this->request->getPost('emp_type')    ?? null,
            'department'  => $this->request->getPost('department')  ?? null,
            'position'    => $this->request->getPost('position')    ?? null,
            'job_title'   => $this->request->getPost('job_title')   ?? null,
            'phone'       => $this->request->getPost('phone')       ?? null,
            'phone_ext'   => $this->request->getPost('phone_ext')   ?? null,
            'admin_level' => $this->request->getPost('admin_level') ?? '30',
            'is_active'   => $this->request->getPost('is_active')   ?? '1002',
            'profile_img' => $profileImgPath,
        ]);

        // 담당 교육과정 저장
        $courses = json_decode($this->request->getPost('courses') ?? '[]', true);
        if (!empty($courses)) {
            $db = \Config\Database::connect();
            foreach ($courses as $code) {
                $db->table('admin_courses')->insert([
                    'admin_id'    => $insertId,
                    'course_code' => $code,
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return $this->respond([
            'status'  => true,
            'message' => '관리자가 등록되었습니다.',
        ], ResponseInterface::HTTP_CREATED);
    }

    public function uploadAvatar($id)
    {
        $adminModel = new AdminModel();
        $admin      = $adminModel->find($id);

        if (!$admin) {
            return $this->respond([
                'status'  => false,
                'message' => '관리자를 찾을 수 없습니다.',
            ], ResponseInterface::HTTP_NOT_FOUND);
        }

        $file = $this->request->getFile('profile_img');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->respond([
                'status'  => false,
                'message' => '이미지 파일이 없습니다.',
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // 기존 이미지 삭제
        if (!empty($admin['profile_img'])) {
            $oldPath = ROOTPATH . 'public/' . $admin['profile_img'];
            if (file_exists($oldPath)) unlink($oldPath);
        }

        // 업로드 폴더 없으면 생성
        $uploadPath = ROOTPATH . 'public/uploads/admins';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);
        $profileImgPath = 'uploads/admins/' . $newName;

        $adminModel->update($id, ['profile_img' => $profileImgPath]);

        return $this->respond([
            'status'      => true,
            'message'     => '프로필 사진이 업데이트되었습니다.',
            'profile_img' => $profileImgPath,
        ]);
    }

    // 플래너 목록 (admin_level 100001004)
    public function planners()
    {
        $db         = \Config\Database::connect();
        $isContents = $this->request->getGet('is_contents');

        $query = $db->table('admins')
                    ->where('admin_level', '100001004')
                    ->where('deleted_at IS NULL', null, false)
                    ->select('id, name, admin_level, profile_img, introduce, is_main, is_contents, is_active, department');

        if ($isContents !== null) {
            $query->where('is_contents', 1);
        }

        $list = $query->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $list,
        ]);
    }

    // 선생님 목록 (admin_level 100001004, 100001005)
    public function teachers()
    {
        $db   = \Config\Database::connect();
        $list = $db->table('admins')
                   ->whereIn('admin_level', ['100001004', '100001005'])
                   ->where('deleted_at IS NULL', null, false)
                   ->select('id, name, admin_level, profile_img, introduce, is_main')
                   ->get()
                   ->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $list,
        ]);
    }
}