<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsAboutToBoardReview extends Migration
{
    public function up()
    {
        $this->forge->addColumn('board_review', [
            'is_about' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'is_main',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('board_review', 'is_about');
    }
}
