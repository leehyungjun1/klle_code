<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductNamesTable extends Migration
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
            'product_id'   => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'name_basic'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'comment' => '기본'],
            'name_main'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'comment' => '메인'],
            'name_list'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'comment' => '리스트'],
            'name_detail'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'comment' => '상세'],
            'name_partner' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'comment' => '제휴'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('product_id');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('product_names', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('product_names', true);
    }
}
