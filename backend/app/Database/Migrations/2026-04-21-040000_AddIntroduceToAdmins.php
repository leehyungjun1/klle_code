<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIntroduceToAdmins extends Migration
{
    public function up()
    {
        $this->forge->addColumn('admins', [
            'introduce' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'is_main',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('admins', 'introduce');
    }
}
