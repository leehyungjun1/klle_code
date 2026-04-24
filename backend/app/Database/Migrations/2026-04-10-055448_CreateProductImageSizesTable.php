<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductImageSizesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT',         'unsigned' => true, 'auto_increment' => true],
            'image_type' => ['type' => 'VARCHAR',      'constraint' => 20,  'comment' => 'original/zoom/detail/thumb/list/list_group/simple/add_list1/add_list2/add1/add2'],
            'label'      => ['type' => 'VARCHAR',      'constraint' => 50,  'comment' => '이미지 타입 한글명'],
            'width'      => ['type' => 'INT UNSIGNED', 'default' => 0,      'comment' => '가로(px), 0=원본유지'],
            'height'     => ['type' => 'INT UNSIGNED', 'default' => 0,      'comment' => '세로(px), 0=원본유지'],
            'is_active'  => ['type' => 'TINYINT',      'constraint' => 1,   'default' => 1],
            'sort_order' => ['type' => 'INT UNSIGNED', 'default' => 0],
            'created_at' => ['type' => 'DATETIME',     'null' => true],
            'updated_at' => ['type' => 'DATETIME',     'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('image_type');
        $this->forge->createTable('product_image_sizes');

        // 기본 데이터 insert
        $this->db->table('product_image_sizes')->insertBatch([
            ['image_type' => 'original',   'label' => '원본 이미지',   'width' => 1000, 'height' => 1000, 'is_active' => 1, 'sort_order' =>  1],
            ['image_type' => 'zoom',       'label' => '확대 이미지',   'width' =>  800, 'height' =>  800, 'is_active' => 1, 'sort_order' =>  2],
            ['image_type' => 'detail',     'label' => '상세 이미지',   'width' =>  800, 'height' =>    0, 'is_active' => 1, 'sort_order' =>  3],
            ['image_type' => 'thumb',      'label' => '썸네일 이미지', 'width' =>  200, 'height' =>  200, 'is_active' => 1, 'sort_order' =>  4],
            ['image_type' => 'list',       'label' => '리스트 이미지', 'width' =>  300, 'height' =>  300, 'is_active' => 1, 'sort_order' =>  5],
            ['image_type' => 'list_group', 'label' => '리스트 그룹형', 'width' =>  600, 'height' =>  300, 'is_active' => 1, 'sort_order' =>  6],
            ['image_type' => 'simple',     'label' => '심플 이미지',   'width' =>  400, 'height' =>  400, 'is_active' => 1, 'sort_order' =>  7],
            ['image_type' => 'add_list1',  'label' => '추가 리스트1',  'width' =>  300, 'height' =>  300, 'is_active' => 1, 'sort_order' =>  8],
            ['image_type' => 'add_list2',  'label' => '추가 리스트2',  'width' =>  300, 'height' =>  300, 'is_active' => 1, 'sort_order' =>  9],
            ['image_type' => 'add1',       'label' => '추가 이미지1',  'width' =>  400, 'height' =>  400, 'is_active' => 1, 'sort_order' => 10],
            ['image_type' => 'add2',       'label' => '추가 이미지2',  'width' =>  400, 'height' =>  400, 'is_active' => 1, 'sort_order' => 11],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('product_image_sizes');
    }
}
