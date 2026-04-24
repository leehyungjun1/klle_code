<?php

namespace App\Controllers\Api\Admin;

use App\Libraries\JwtHelper;
use App\Models\Admin\AdminModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class AdminAuthController extends ResourceController
{
    protected $format = 'json';

    // 관리자 가입
    public function register()
    {
        $json = $this->request->getJSON(true);

        $rules = [
            'admin_id' => 'required|min_length[4]|is_unique[admins.admin_id]',
            'password' => 'required|min_length[6]',
            'name'     => 'required|min_length[2]',
            'mobile'   => 'required',
            'email'    => 'required|valid_email',
        ];

        if (!$this->validate($rules, $json)) {
            return $this->respond([
                'status'  => false,
                'message' => $this->validator->getErrors(),
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        $adminModel = new AdminModel();

        // 평문으로 넘기면 모델이 알아서 해시 변환
        if ($adminModel->findByEmailHash($json['email'])) {
            return $this->respond([
                'status'  => false,
                'message' => ['email' => '이미 사용중인 이메일입니다.'],
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        if ($adminModel->findByMobileHash($json['mobile'])) {
            return $this->respond([
                'status'  => false,
                'message' => ['mobile' => '이미 사용중인 연락처입니다.'],
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        // 평문으로 넣으면 모델이 알아서 암호화 + 해시 생성
        $adminModel->insert([
            'admin_id'    => $json['admin_id'],
            'password'    => password_hash($json['password'], PASSWORD_BCRYPT),
            'name'        => $json['name'],
            'mobile'      => $json['mobile'],   // 모델이 암호화
            'email'       => $json['email'],    // 모델이 암호화
            'postcode'    => $json['postcode']  ?? null,
            'address1'    => $json['address1']  ?? null,
            'address2'    => $json['address2']  ?? null,
            'admin_level' => '30',
            'is_active'   => '1001',
        ]);

        return $this->respond([
            'status'  => true,
            'message' => '가입 신청이 완료되었습니다. 최고 관리자 승인 후 로그인 가능합니다.',
        ], ResponseInterface::HTTP_CREATED);
    }

    // 관리자 로그인
    public function login()
    {
        $json = $this->request->getJSON(true);

        $rules = [
            'admin_id' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules, $json)) {
            return $this->respond([
                'status'  => false,
                'message' => $this->validator->getErrors(),
            ], ResponseInterface::HTTP_BAD_REQUEST);
        }

        $adminModel = new AdminModel();
        $admin      = $adminModel->findByAdminId($json['admin_id']);

        log_message('debug', 'admin: ' . json_encode($admin));
        log_message('debug', 'password verify: ' . (password_verify($json['password'], $admin['password'] ?? '') ? 'true' : 'false'));


        if (!$admin || !password_verify($json['password'], $admin['password'])) {
            return $this->respond([
                'status'  => false,
                'message' => '아이디 또는 비밀번호가 올바르지 않습니다.',
            ], ResponseInterface::HTTP_UNAUTHORIZED);
        }

        if ($admin['is_active'] === '1001') {
            return $this->respond([
                'status'  => false,
                'message' => '승인 대기 중입니다. 최고 관리자 승인 후 로그인 가능합니다.',
            ], ResponseInterface::HTTP_UNAUTHORIZED);
        }

        if ($admin['is_active'] === '1004') {
            return $this->respond([
                'status'  => false,
                'message' => '사용이 중지된 계정입니다.',
            ], ResponseInterface::HTTP_UNAUTHORIZED);
        }

        $token = JwtHelper::generateToken([
            'id'          => $admin['id'],
            'admin_id'    => $admin['admin_id'],
            'name'        => $admin['name'],
            'admin_level' => $admin['admin_level'],
            'is_admin'    => true,
        ]);

        // last_login 업데이트 (암호화 대상 아니라서 직접 update)
        $adminModel->update($admin['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $this->request->getIPAddress(),
        ]);

        return $this->respond([
            'status'  => true,
            'message' => '로그인 성공',
            'token'   => $token,
            'admin'   => [
                'id'          => $admin['id'],
                'admin_id'    => $admin['admin_id'],
                'name'        => $admin['name'],
                'admin_level' => $admin['admin_level'],
                'email'       => $admin['email'],
                'mobile'      => $admin['mobile'],
            ],
        ]);
    }


    // 로그인 상태 확인 (서버 검증)
    public function me()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);

        $decoded = \App\Libraries\JwtHelper::decodeToken($token);
        if (!$decoded) {
            return $this->respond(['status' => false, 'message' => 'Invalid token'], 401);
        }

        $adminModel = new \App\Models\Admin\AdminModel();
        $adminData = $adminModel->find($decoded->id);
        return $this->respond(['status' => true, 'admin' => $adminData]);
    }
}