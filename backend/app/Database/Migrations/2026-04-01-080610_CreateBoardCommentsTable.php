<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardCommentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_id'        => ['type' => 'INT', 'unsigned' => true],                  // boards.id
            'post_id'         => ['type' => 'INT', 'unsigned' => true],                  // board_[code].id
            'parent_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],  // 대댓글
            'user_id'         => ['type' => 'INT', 'unsigned' => true, 'null' => true],  // users.id
            'admin_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],  // admins.id
            'author_name'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],   // 비회원 작성자명
            'author_password' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],  // 비회원 비밀번호
            'content'         => ['type' => 'TEXT'],                                     // 댓글 내용
            'is_secret'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0], // 비밀 댓글
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1], // 사용여부
            'depth'           => ['type' => 'TINYINT', 'default' => 0],                  // 0=댓글, 1=대댓글
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('board_id', 'boards', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('board_comments');
    }

    public function down()
    {
        $this->forge->dropTable('board_comments');
    }
}
