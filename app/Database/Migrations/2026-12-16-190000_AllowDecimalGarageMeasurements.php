<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AllowDecimalGarageMeasurements extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('property', [
            'm_long' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'm_wide' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('property', [
            'm_long' => [
                'type' => 'INT',
                'null' => true,
            ],
            'm_wide' => [
                'type' => 'INT',
                'null' => true,
            ],
        ]);
    }
}
