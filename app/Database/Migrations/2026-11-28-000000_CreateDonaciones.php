<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDonaciones extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nombre'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'monto'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'mensaje'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'estado'        => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'creada'],
            'preference_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'payment_id'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('donaciones');
    }

    public function down()
    {
        $this->forge->dropTable('donaciones');
    }
}
