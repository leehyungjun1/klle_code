<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminIdToBoardReview extends Migration
{
    public function up()
    {
        $this->forge->addColumn('board_review', [
            'admin_id' => [
                'type'    => 'INT',
                'null'    => true,
                'default' => null,
                'after'   => 'course_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('board_review', 'admin_id');
    }
}
