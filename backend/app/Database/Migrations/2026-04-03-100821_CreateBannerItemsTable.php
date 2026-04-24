<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBannerItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'banner_id'    => ['type' => 'INT', 'unsigned' => true],
            'image_path'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],  // 이미지 경로
            'link_url'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],  // 링크 주소
            'link_target'  => ['type' => 'ENUM', 'constraint' => ['_self', '_blank'], 'default' => '_self'],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],  // 이미지 설명
            'display_type' => ['type' => 'ENUM', 'constraint' => ['always', 'period'], 'default' => 'always'],
            'start_at'     => ['type' => 'DATETIME', 'null' => true],
            'end_at'       => ['type' => 'DATETIME', 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'order_no'     => ['type' => 'INT', 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('banner_id');
        $this->forge->createTable('banner_items');
    }

    public function down()
    {
        $this->forge->dropTable('banner_items');
    }
}
