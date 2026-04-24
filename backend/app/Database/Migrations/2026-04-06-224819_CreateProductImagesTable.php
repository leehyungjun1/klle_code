<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductImagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_id'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            // original/zoom/detail/thumb/list/list_group/simple/add_list1/add_list2/add1/add2
            'image_type'  => [
                'type'       => 'ENUM',
                'constraint' => [
                    'original', 'zoom', 'detail', 'thumb',
                    'list', 'list_group', 'simple',
                    'add_list1', 'add_list2', 'add1', 'add2',
                ],
                'default' => 'original',
            ],
            'path'        => ['type' => 'VARCHAR', 'constraint' => 300],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('product_id');
        $this->forge->addKey('image_type');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('product_images', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('product_images', true);
    }
}
