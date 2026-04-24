<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'admin_id'      => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],           // 로그인 아이디
            'password'      => ['type' => 'VARCHAR', 'constraint' => 255],                            // bcrypt 암호화
            'name'          => ['type' => 'VARCHAR', 'constraint' => 50],                             // 이름
            'mobile'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],             // 연락처
            'mobile_hash'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],            // 연락처 해시 (중복체크용)
            'email'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],            // 이메일
            'email_hash'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],            // 이메일 해시 (중복체크용)
            'postcode'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],             // 우편번호
            'address1'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],            // 기본주소
            'address2'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],            // 상세주소
            'admin_level'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],             // settings.code 참조 (10, 20, 30)
            'is_active'     => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => '1001'],        // settings.code 참조 (1001=승인대기)
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],                               // 마지막 로그인 시간
            'last_login_ip' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],             // 마지막 로그인 IP (IPv6 대비 45자)
            'is_ip_check'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],              // IP 체크 여부
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],                               // 소프트 딜리트
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('admins');
    }

    public function down()
    {
        $this->forge->dropTable('admins');
    }
}
