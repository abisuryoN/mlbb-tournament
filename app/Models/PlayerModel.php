<?php

namespace App\Models;

use CodeIgniter\Model;

class PlayerModel extends Model
{
    protected $table = 'players';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'team_id', 'player_name', 'nickname', 'ml_id',
        'server_id', 'role', 'current_rank', 'highest_rank', 'is_substitute'
    ];
    protected $useTimestamps = false;

    public function isDuplicatePlayer($mlId, $serverId, $excludeTeamId = null)
    {
        $builder = $this->where('ml_id', $mlId)->where('server_id', $serverId);
        if ($excludeTeamId) {
            $builder->where('team_id !=', $excludeTeamId);
        }
        return $builder->countAllResults() > 0;
    }
}
