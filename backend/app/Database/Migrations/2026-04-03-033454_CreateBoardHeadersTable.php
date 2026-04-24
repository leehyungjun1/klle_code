<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardHeadersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_id'   => ['type' => 'INT', 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 50],   // 머리말 이름
            'color'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],  // 색상
            'order_no'   => ['type' => 'INT', 'default' => 0],
            'is_use'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('board_id');
        $this->forge->createTable('board_headers');
    }

    public function down()
    {
        $this->forge->dropTable('board_headers');
    }
}
