<?php

namespace App\Controllers;

use App\Models\TeamModel;
use App\Models\MatchModel;

class Tournament extends BaseController
{
    public function index()
    {
        $teamModel = new TeamModel();
        $matchModel = new MatchModel();

        $bracket = $matchModel->getBracketData();
        $verifiedTeams = $teamModel->whereIn('status', ['verified', 'checked_in'])->findAll();

        // Get team names map
        $teamNames = [];
        foreach ($teamModel->findAll() as $t) {
            $teamNames[$t['id']] = $t;
        }

        // Organize bracket by rounds
        $rounds = [];
        foreach ($bracket as $match) {
            $rounds[$match['round']][] = $match;
        }

        $roundNames = [1 => 'Round of 128', 2 => 'Round of 64', 3 => 'Round of 32', 4 => 'Round of 16', 5 => 'Quarter Finals', 6 => 'Semi Finals', 7 => 'Grand Final'];

        $data = [
            'title' => 'Tournament',
            'css' => 'tournament.css',
            'active' => 'tournament',
            'rounds' => $rounds,
            'roundNames' => $roundNames,
            'teamNames' => $teamNames,
            'verifiedTeams' => $verifiedTeams,
            'totalMatches' => count($bracket),
            'completedMatches' => $matchModel->where('status', 'completed')->countAllResults(),
        ];

        return view('admin/tournament', $data);
    }

    public function generateBracket()
    {
        $teamModel = new TeamModel();
        $matchModel = new MatchModel();

        $verifiedTeams = $teamModel->whereIn('status', ['verified', 'checked_in'])->findAll();

        if (count($verifiedTeams) < 2) {
            return redirect()->to('/admin/tournament')->with('error', 'Minimal 2 tim terverifikasi untuk generate bracket.');
        }

        $teamIds = array_column($verifiedTeams, 'id');
        $matchModel->generateBracket($teamIds);

        return redirect()->to('/admin/tournament')->with('success', 'Bracket berhasil di-generate untuk ' . count($teamIds) . ' tim!');
    }

    public function submitResult()
    {
        $matchModel = new MatchModel();

        $matchId = $this->request->getPost('match_id');
        $winnerId = $this->request->getPost('winner_id');
        $score1 = (int) $this->request->getPost('score_team1');
        $score2 = (int) $this->request->getPost('score_team2');

        $matchModel->advanceWinner($matchId, $winnerId, $score1, $score2);

        return redirect()->to('/admin/tournament')->with('success', 'Hasil pertandingan berhasil diinput!');
    }
}
