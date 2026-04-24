<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardRatingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_id'   => ['type' => 'INT', 'unsigned' => true],                       // boards.id
            'post_id'    => ['type' => 'INT', 'unsigned' => true],                       // board_[code].id
            'user_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],       // users.id
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],   // 비회원 IP
            'rating'     => ['type' => 'TINYINT', 'default' => 0],                       // 별점 (1~5)
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('board_id', 'boards', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('board_ratings');
    }

    public function down()
    {
        $this->forge->dropTable('board_ratings');
    }
}
