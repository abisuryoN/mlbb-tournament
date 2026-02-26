<?php

namespace App\Models;

use CodeIgniter\Model;

class MatchModel extends Model
{
    protected $table = 'matches';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'round', 'match_number', 'team1_id', 'team2_id',
        'winner_id', 'score_team1', 'score_team2', 'scheduled_at', 'status'
    ];
    protected $useTimestamps = true;

    public function generateBracket($teamIds)
    {
        // Shuffle for random seeding
        shuffle($teamIds);

        // Delete existing matches
        $this->truncate();

        $round = 1;
        $matchNumber = 1;
        $totalTeams = count($teamIds);

        // First round
        for ($i = 0; $i < $totalTeams; $i += 2) {
            $data = [
                'round' => $round,
                'match_number' => $matchNumber,
                'team1_id' => $teamIds[$i],
                'team2_id' => isset($teamIds[$i + 1]) ? $teamIds[$i + 1] : null,
                'status' => 'pending',
            ];

            // BYE - auto-advance
            if (!isset($teamIds[$i + 1])) {
                $data['winner_id'] = $teamIds[$i];
                $data['status'] = 'completed';
            }

            $this->insert($data);
            $matchNumber++;
        }

        // Generate empty slots for subsequent rounds
        $matchesInRound = (int) ceil($totalTeams / 2);
        while ($matchesInRound > 1) {
            $round++;
            $matchesInRound = (int) ceil($matchesInRound / 2);
            for ($i = 0; $i < $matchesInRound; $i++) {
                $this->insert([
                    'round' => $round,
                    'match_number' => $matchNumber,
                    'status' => 'pending',
                ]);
                $matchNumber++;
            }
        }

        return true;
    }

    public function getBracketData()
    {
        return $this->orderBy('round', 'ASC')
                     ->orderBy('match_number', 'ASC')
                     ->findAll();
    }

    public function advanceWinner($matchId, $winnerId, $score1, $score2)
    {
        $match = $this->find($matchId);
        if (!$match) return false;

        $this->update($matchId, [
            'winner_id' => $winnerId,
            'score_team1' => $score1,
            'score_team2' => $score2,
            'status' => 'completed',
        ]);

        // Find next round match
        $currentRound = $match['round'];
        $currentMatch = $match['match_number'];

        // Calculate which match in next round
        $matchesInCurrentRound = $this->where('round', $currentRound)->countAllResults();
        $firstMatchOfRound = $this->where('round', $currentRound)
                                   ->orderBy('match_number', 'ASC')
                                   ->first();

        if (!$firstMatchOfRound) return true;

        $posInRound = $currentMatch - $firstMatchOfRound['match_number'];
        $nextRoundPos = (int) floor($posInRound / 2);

        $nextRoundMatches = $this->where('round', $currentRound + 1)
                                  ->orderBy('match_number', 'ASC')
                                  ->findAll();

        if (isset($nextRoundMatches[$nextRoundPos])) {
            $nextMatch = $nextRoundMatches[$nextRoundPos];
            $field = ($posInRound % 2 === 0) ? 'team1_id' : 'team2_id';
            $this->update($nextMatch['id'], [$field => $winnerId]);
        }

        return true;
    }
}
