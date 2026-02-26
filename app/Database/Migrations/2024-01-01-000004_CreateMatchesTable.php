<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMatchesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'round' => ['type' => 'INT', 'constraint' => 3],
            'match_number' => ['type' => 'INT', 'constraint' => 5],
            'team1_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'team2_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'winner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'score_team1' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'score_team2' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'scheduled_at' => ['type' => 'DATETIME', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['pending', 'ongoing', 'completed'], 'default' => 'pending'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('matches');
    }

    public function down()
    {
        $this->forge->dropTable('matches');
    }
}
