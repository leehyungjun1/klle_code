<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardFilesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_id'       => ['type' => 'INT', 'unsigned' => true],                    // boards.id
            'post_id'        => ['type' => 'INT', 'unsigned' => true],                    // board_[code].id
            'original_name'  => ['type' => 'VARCHAR', 'constraint' => 255],               // 원본 파일명
            'saved_name'     => ['type' => 'VARCHAR', 'constraint' => 255],               // 저장 파일명
            'file_path'      => ['type' => 'VARCHAR', 'constraint' => 255],               // 파일 경로
            'file_size'      => ['type' => 'INT', 'default' => 0],                        // 파일 크기(byte)
            'file_type'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true], // MIME 타입
            'download_count' => ['type' => 'INT', 'default' => 0],                        // 다운로드 횟수
            'order_no'       => ['type' => 'INT', 'default' => 0],                        // 정렬순서
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('board_id', 'boards', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('board_files');
    }

    public function down()
    {
        $this->forge->dropTable('board_files');
    }
}
