<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDeliveryTables extends Migration
{
    public function up()
    {
        // 배송비 그룹 (묶음배송 단위)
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
            // 배송비 타입: free/fixed/conditional_free/range
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['free', 'fixed', 'conditional_free', 'range'],
                'default'    => 'fixed',
            ],
            'base_fee' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
                'comment'  => '기본 배송비',
            ],
            'free_threshold' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
                'comment'  => '무료배송 기준금액',
            ],
            // 제주/도서산간 추가배송비
            'jejudo_fee' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'island_fee' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('delivery_groups', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);

        // 구간별 배송비 (range 타입일 때)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'delivery_group_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'min_amount' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'max_amount' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
                'comment'  => '0이면 이상',
            ],
            'fee' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('delivery_group_id');
        $this->forge->addForeignKey('delivery_group_id', 'delivery_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('delivery_ranges', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('delivery_ranges', true);
        $this->forge->dropTable('delivery_groups', true);
    }
}
