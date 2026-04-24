<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'parent_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null], // 부모 ID (NULL이면 최상위)
            'group_code' => ['type' => 'VARCHAR', 'constraint' => 50],                                // 그룹 코드 (admin_status, admin_level 등)
            'code'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],                // 실제 코드값
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],                               // 표시 이름
            'value'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],               // 추가 값 (색상코드 등)
            'depth'      => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 0],                // 깊이 (0=최상위, 1=자식, 2=손자)
            'order_no'   => ['type' => 'INT', 'unsigned' => true, 'default' => 0],                    // 정렬 순서
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                 // 사용 여부
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('parent_id', 'settings', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('settings');
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
