<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlayersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'team_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'player_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'nickname' => ['type' => 'VARCHAR', 'constraint' => 100],
            'ml_id' => ['type' => 'VARCHAR', 'constraint' => 20],
            'server_id' => ['type' => 'VARCHAR', 'constraint' => 10],
            'role' => ['type' => 'VARCHAR', 'constraint' => 20],
            'current_rank' => ['type' => 'VARCHAR', 'constraint' => 30],
            'highest_rank' => ['type' => 'VARCHAR', 'constraint' => 30],
            'is_substitute' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('team_id');
        $this->forge->createTable('players');
    }

    public function down()
    {
        $this->forge->dropTable('players');
    }
}
