<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateCategoriesTable extends Migration
{
    public function up()
    {
        $this->forge->dropTable('categories', true);

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'depth' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'sort_order' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            // 카테고리 타입: normal/group
            'category_type' => [
                'type'       => 'ENUM',
                'constraint' => ['normal', 'group'],
                'default'    => 'normal',
            ],
            // 노출 상태
            'is_pc_show' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'is_mobile_show' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            // 이미지
            'pc_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'mobile_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'hover_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            // 성인인증
            'is_adult' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            // 접근 권한: all/member/grade
            'access_type' => [
                'type'       => 'ENUM',
                'constraint' => ['all', 'member', 'grade'],
                'default'    => 'all',
            ],
            'access_grade_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            // 상품 진열 타입: auto/manual
            'display_type' => [
                'type'       => 'ENUM',
                'constraint' => ['auto', 'manual'],
                'default'    => 'auto',
            ],
            // PC 테마
            'pc_theme_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            // 모바일 테마
            'mobile_theme_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('parent_id');
        $this->forge->addKey('is_active');
        $this->forge->addKey('depth');

        $this->forge->createTable('categories', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);

        // category_themes 테이블
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            // pc/mobile
            'device_type' => [
                'type'       => 'ENUM',
                'constraint' => ['pc', 'mobile'],
                'default'    => 'pc',
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            // 상품 노출 개수
            'product_count' => [
                'type'    => 'INT',
                'default' => 20,
            ],
            // 품절상품 노출
            'show_soldout' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            // 아이콘 노출
            'show_icon' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            // 노출항목 JSON ['image','name','price']
            'display_items' => [
                'type' => 'JSON',
                'null' => true,
            ],
            // 디스플레이 유형: gallery/list
            'layout_type' => [
                'type'       => 'ENUM',
                'constraint' => ['gallery', 'list'],
                'default'    => 'gallery',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('device_type');

        $this->forge->createTable('category_themes', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);

        // recommended_themes 테이블
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'device_type' => [
                'type'       => 'ENUM',
                'constraint' => ['pc', 'mobile'],
                'default'    => 'pc',
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 300,
                'null'       => true,
            ],
            'product_count' => [
                'type'    => 'INT',
                'default' => 10,
            ],
            'show_soldout' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'show_icon' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'display_items' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'layout_type' => [
                'type'       => 'ENUM',
                'constraint' => ['gallery', 'list'],
                'default'    => 'gallery',
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('category_id');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('recommended_themes', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('recommended_themes', true);
        $this->forge->dropTable('category_themes',    true);
        $this->forge->dropTable('categories',         true);
    }
}
