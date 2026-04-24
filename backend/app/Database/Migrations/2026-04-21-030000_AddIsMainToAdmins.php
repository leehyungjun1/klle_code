<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIsMainToAdmins extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admins', [
            'is_main' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
                'after'      => 'is_active',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admins', 'is_main');
    }
}
