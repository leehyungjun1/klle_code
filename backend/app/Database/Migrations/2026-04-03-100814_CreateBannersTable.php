<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBannersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'banner_code'     => ['type' => 'VARCHAR', 'constraint' => 50], //배너 코드
            'title'           => ['type' => 'VARCHAR', 'constraint' => 100],               // 배너 제목
            'device_type'     => ['type' => 'ENUM', 'constraint' => ['pc', 'mobile', 'both'], 'default' => 'both'], // 구분
            'effect'          => ['type' => 'ENUM', 'constraint' => ['slide', 'fade'], 'default' => 'slide'],       // 효과
            'speed'           => ['type' => 'ENUM', 'constraint' => ['slow', 'normal', 'fast'], 'default' => 'normal'], // 전환 속도
            'interval'        => ['type' => 'INT', 'default' => 3],                        // 전환 시간(초)
            'show_arrow'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1], // 좌우 버튼
            'arrow_color'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '#ffffff'], // 버튼 색상
            'arrow_size'      => ['type' => 'INT', 'default' => 40],   // 버튼 사이즈
            'show_nav'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1], // 네비게이션
            'nav_type'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'dot'], // 네비 타입
            'nav_active_color'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '#ffffff'],
            'nav_inactive_color' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '#ffffff'],
            'nav_size'        => ['type' => 'ENUM', 'constraint' => ['sm', 'md', 'lg'], 'default' => 'sm'],
            'banner_width'    => ['type' => 'INT', 'default' => 600],                      // 배너 가로
            'banner_height'   => ['type' => 'INT', 'default' => 384],                      // 배너 세로
            'width_unit'      => ['type' => 'ENUM', 'constraint' => ['px', '%'], 'default' => 'px'],
            'display_type'    => ['type' => 'ENUM', 'constraint' => ['always', 'period'], 'default' => 'always'], // 노출 여부
            'start_at'        => ['type' => 'DATETIME', 'null' => true],
            'end_at'          => ['type' => 'DATETIME', 'null' => true],
            'is_active'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('banners');
    }

    public function down()
    {
        $this->forge->dropTable('banners');
    }
}
