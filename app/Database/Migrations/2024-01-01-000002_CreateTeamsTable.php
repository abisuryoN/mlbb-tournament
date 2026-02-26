<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeamsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'team_code' => ['type' => 'VARCHAR', 'constraint' => 10],
            'team_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'team_logo' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'captain_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'whatsapp' => ['type' => 'VARCHAR', 'constraint' => 20],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'city' => ['type' => 'VARCHAR', 'constraint' => 100],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'waiting_payment', 'verified', 'rejected', 'checked_in'], 'default' => 'pending'],
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'sender_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'payment_proof' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'access_token' => ['type' => 'VARCHAR', 'constraint' => 64],
            'agreed_rules' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'checked_in' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('team_code');
        $this->forge->addUniqueKey('team_name');
        $this->forge->addUniqueKey('access_token');
        $this->forge->createTable('teams');
    }

    public function down()
    {
        $this->forge->dropTable('teams');
    }
}
