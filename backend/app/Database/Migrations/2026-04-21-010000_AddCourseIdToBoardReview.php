<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCourseIdToBoardReview extends Migration
{
    public function up()
    {
        $this->forge->addColumn('board_review', [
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
        $this->forge->dropColumn('board_review', 'course_id');
    }
}
