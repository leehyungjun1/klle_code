<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserProfilesTable extends Migration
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
                'type'     => 'INT',
                'constraint' => 10,
                'unsigned' => true,
            ],
            'fax' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'job' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'gender' => [
                'type'       => 'ENUM',
                'constraint' => ['M', 'F'],
                'null'       => true,
            ],
            'birth_type' => [
                'type'       => 'ENUM',
                'constraint' => ['solar', 'lunar'],
                'default'    => 'solar',
            ],
            'birthday' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'marry_yn' => [
                'type'       => 'ENUM',
                'constraint' => ['Y', 'N'],
                'null'       => true,
            ],
            'anniversary' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'interests' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'privacy_period' => [
                'type'       => 'ENUM',
                'constraint' => ['1year', '3year', '5year', 'withdrawal'],
                'default'    => '1year',
            ],
            'memo' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addUniqueKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('user_profiles', false, [
            'ENGINE'        => 'InnoDB',
            'CHARACTER SET' => 'utf8mb4',
            'COLLATE'       => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('user_profiles', true);
    }
}
