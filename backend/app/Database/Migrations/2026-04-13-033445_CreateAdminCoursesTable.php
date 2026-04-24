<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminCoursesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'admin_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'admins.id FK',
            ],
            'course_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'comment'    => 'settings.code (103으로 시작하는 9자리)',
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['admin_id', 'course_code'], false, true); // UNIQUE
        $this->forge->addForeignKey('admin_id', 'admins', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('admin_courses');
    }

    public function down()
    {
        $this->forge->dropTable('admin_courses', true);
    }
}
