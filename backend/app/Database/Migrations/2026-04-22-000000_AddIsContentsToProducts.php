<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsContentsToProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'is_contents' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
                'after'      => 'is_main',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'is_contents');
    }
}
