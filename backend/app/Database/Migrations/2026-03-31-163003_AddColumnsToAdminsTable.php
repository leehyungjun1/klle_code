<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddColumnsToAdminsTable extends Migration
{
    public function up()
    {
        $fields = [
            'nickname'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'name'],           // 닉네임
            'login_restrict' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'nickname'],        // 로그인제한 여부
            'emp_type'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'login_restrict'],  // 직원여부 (settings 참조)
            'department'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'emp_type'],       // 부서
            'position'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'department'],     // 직급
            'job_title'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'position'],       // 직책
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'job_title'],       // 전화번호
            'phone_ext'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'phone'],           // 내선번호
            'profile_img'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'phone_ext'],      // 프로필 이미지
        ];

        $this->forge->addColumn('admins', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('admins', [
            'nickname',
            'login_restrict',
            'emp_type',
            'department',
            'position',
            'job_title',
            'phone',
            'phone_ext',
            'profile_img',
        ]);
    }
}
