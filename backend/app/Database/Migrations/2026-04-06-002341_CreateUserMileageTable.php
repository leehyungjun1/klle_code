<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserMileageTable extends Migration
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
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            // 적립/차감 타입
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['earn', 'use', 'expire', 'admin'],
                'default'    => 'earn',
            ],
            'amount' => [
                'type'     => 'INT',
                'default'  => 0,
            ],
            'balance' => [
                'type'     => 'INT',
                'unsigned' => true,
                'default'  => 0,
            ],
            'reason' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'ref_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'comment'    => '관련 타입 (order, admin 등)',
            ],
            'ref_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
                'comment'    => '관련 ID',
            ],
            'expired_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id');
        $this->forge->addKey('type');
        $this->forge->addKey('created_at');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('user_mileage', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('user_mileage', true);
    }
}
