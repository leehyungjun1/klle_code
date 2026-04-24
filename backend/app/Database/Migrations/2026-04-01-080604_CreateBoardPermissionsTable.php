<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardPermissionsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_id'    => ['type' => 'INT', 'unsigned' => true],                                              // boards.id
            'target_type' => ['type' => 'ENUM', 'constraint' => ['guest', 'user', 'admin'], 'default' => 'user'], // 대상
            'can_list'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                          // 목록 보기
            'can_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                          // 상세 보기
            'can_write'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                          // 글 작성
            'can_comment' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                          // 댓글 작성
            'can_file'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],                          // 파일 다운로드
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('board_id', 'boards', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('board_permissions');
    }

    public function down()
    {
        $this->forge->dropTable('board_permissions');
    }
}
