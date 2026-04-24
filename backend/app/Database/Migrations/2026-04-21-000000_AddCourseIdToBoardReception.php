<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCourseIdToBoardReception extends Migration
{
    public function up()
    {
        $this->forge->addColumn('board_reception', [
            'course_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'default'    => null,
                'after'      => 'board_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('board_reception', 'course_id');
    }
}
