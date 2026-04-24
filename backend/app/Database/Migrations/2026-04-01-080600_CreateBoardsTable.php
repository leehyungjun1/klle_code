<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBoardsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'board_code'   => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],   // 게시판 코드 (테이블명 suffix)
            'board_name'   => ['type' => 'VARCHAR', 'constraint' => 100],                    // 게시판 이름
            'skin_type'    => ['type' => 'ENUM', 'constraint' => ['normal', 'gallery', 'qna', 'event'], 'default' => 'normal'], // 스킨
            'description'  => ['type' => 'TEXT', 'null' => true],                            // 게시판 설명
            'use_comment'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],      // 댓글 사용여부
            'use_rating'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],      // 별점 사용여부
            'use_file'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],      // 파일첨부 사용여부
            'use_secret'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],      // 비밀글 사용여부
            'file_count'   => ['type' => 'INT', 'default' => 3],                             // 첨부파일 최대 개수
            'file_size'    => ['type' => 'INT', 'default' => 10],                            // 첨부파일 최대 크기(MB)
            'list_count'   => ['type' => 'INT', 'default' => 20],                            // 목록 게시글 수
            'new_days'     => ['type' => 'INT', 'default' => 3],                            // 신규글 표시 기간(일)
            'best_count'   => ['type' => 'INT', 'default' => 100],                            // 베스트글 조회수 기준
            'order_no'     => ['type' => 'INT', 'default' => 0],                             // 정렬순서
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],      // 사용여부
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('boards');
    }

    public function down()
    {
        $this->forge->dropTable('boards');
    }
}
