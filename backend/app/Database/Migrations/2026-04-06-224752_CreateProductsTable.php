<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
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
            // 기본정보
            'name'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'DEFAULT'],
            'name_type'    => ['type' => 'ENUM', 'constraint' => ['basic', 'extended'], 'default' => 'basic'],
            'keyword_auto' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'keyword'      => ['type' => 'TEXT', 'null' => true],
            // 과세
            'tax_type'     => ['type' => 'ENUM', 'constraint' => ['taxable', 'tax_free'], 'default' => 'taxable'],
            'tax_rate'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            // 무게/용량
            'weight'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'volume'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            // 판매재고
            'stock_type'   => ['type' => 'ENUM', 'constraint' => ['unlimited', 'limited'], 'default' => 'unlimited'],
            'stock'        => ['type' => 'INT', 'default' => 0],
            // 구매수량
            'qty_type'     => ['type' => 'ENUM', 'constraint' => ['unlimited', 'option'], 'default' => 'unlimited'],
            'qty_min'      => ['type' => 'INT', 'default' => 1],
            'qty_max'      => ['type' => 'INT', 'default' => 0],
            // 판매기간
            'sale_period'  => ['type' => 'ENUM', 'constraint' => ['unlimited', 'limited'], 'default' => 'unlimited'],
            'sale_start_at'=> ['type' => 'DATETIME', 'null' => true],
            'sale_end_at'  => ['type' => 'DATETIME', 'null' => true],
            // 가격
            'price'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '정가'],
            'cost_price'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '매입가'],
            'price_text'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'sale_price'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '판매가'],
            'supply_price'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0, 'comment' => '공급가'],
            'commission_rate'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'commission_price' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            // 기타
            'img_auto_resize'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'description'      => ['type' => 'LONGTEXT', 'null' => true],
            'status'           => ['type' => 'ENUM', 'constraint' => ['draft', 'active', 'inactive'], 'default' => 'draft'],
            'delivery_group_id'=> ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'sort_order'       => ['type' => 'INT', 'default' => 0],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->addKey('created_at');

        $this->forge->createTable('products', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('products', true);
    }
}
